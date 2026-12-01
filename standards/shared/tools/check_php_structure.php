<?php

declare(strict_types=1);

/** Report unusually large PHP functions before independent code review. */
final class PhpStructureCheck
{
    private const SOFT_FUNCTION_LINES = 60;
    private const MAX_FUNCTION_LINES = 120;
    private const HIGH_BRANCH_COUNT = 15;

    /** Return a token's raw text for source analysis. */
    private static function text(array|string $token): string
    {
        return is_array($token) ? $token[1] : $token;
    }

    /** Find source files while excluding generated and vendor directories. */
    private static function files(string $location): array
    {
        if (is_file($location)) {
            return str_ends_with($location, '.php') ? [$location] : [];
        }
        if (!is_dir($location)) {
            throw new RuntimeException("Missing PHP source path: {$location}");
        }
        $files = [];
        $walker = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($location));
        foreach ($walker as $entry) {
            $path = $entry->getPathname();
            if (!$entry->isFile() || !str_ends_with($path, '.php')) {
                continue;
            }
            if (preg_match('~(^|/)(vendor|node_modules|build|dist|\.git)(/|$)~', str_replace('\\', '/', $path))) {
                continue;
            }
            $files[] = $path;
        }
        return $files;
    }

    /** Return the named function body and its approximate branch count. */
    private static function scanFunction(array $tokens, int $start): ?array
    {
        $name = '(anonymous)';
        $parameterOpened = false;
        $parameterDepth = 0;
        $bodyStart = null;
        for ($i = $start + 1; $i < count($tokens); $i++) {
            $token = $tokens[$i];
            $value = self::text($token);
            if (!$parameterOpened && is_array($token) && $token[0] === T_STRING && $name === '(anonymous)') {
                $name = $value;
            }
            if ($value === '(') {
                $parameterOpened = true;
                $parameterDepth++;
            } elseif ($value === ')') {
                $parameterDepth--;
            }
            if ($parameterOpened && $parameterDepth === 0 && $value === '{') {
                $bodyStart = $i;
                break;
            }
            if ($parameterOpened && $parameterDepth === 0 && $value === ';') {
                return null;
            }
        }
        if ($bodyStart === null) {
            return null;
        }
        $depth = 0;
        $branches = 0;
        for ($i = $bodyStart; $i < count($tokens); $i++) {
            $token = $tokens[$i];
            $value = self::text($token);
            if ($value === '{' || (is_array($token) && in_array($token[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) {
                $depth++;
            } elseif ($value === '}') {
                $depth--;
                if ($depth === 0) {
                    return ['name' => $name, 'end' => $i, 'branches' => $branches];
                }
            }
            if (is_array($token) && in_array($token[0], [T_IF, T_ELSEIF, T_FOR, T_FOREACH, T_WHILE, T_DO, T_CASE, T_CATCH], true)) {
                $branches++;
            }
        }
        return null;
    }

    /** Inspect a PHP source file and return hard failures and review warnings. */
    private static function inspect(string $file): array
    {
        $source = file_get_contents($file);
        if ($source === false) {
            throw new RuntimeException("Cannot read PHP file: {$file}");
        }
        $tokens = token_get_all($source, TOKEN_PARSE);
        $failures = [];
        $warnings = [];
        $line = 1;
        $lines = [];
        foreach ($tokens as $index => $token) {
            $lines[$index] = $line;
            $line += substr_count(self::text($token), "\n");
        }
        foreach ($tokens as $index => $token) {
            if (!is_array($token) || $token[0] !== T_FUNCTION) {
                continue;
            }
            $found = self::scanFunction($tokens, $index);
            if ($found === null) {
                continue;
            }
            $length = $lines[$found['end']] - $lines[$index] + 1;
            $prefix = "{$file}:{$lines[$index]}: function {$found['name']} ({$length} lines)";
            if ($length > self::MAX_FUNCTION_LINES) {
                $failures[] = "{$prefix}: BLOCK: exceeds " . self::MAX_FUNCTION_LINES . ' lines';
            } elseif ($length > self::SOFT_FUNCTION_LINES) {
                $warnings[] = "{$prefix}: REVIEW: exceeds " . self::SOFT_FUNCTION_LINES . ' lines';
            }
            if ($found['branches'] > self::HIGH_BRANCH_COUNT) {
                $warnings[] = "{$prefix}: REVIEW: {$found['branches']} branch points";
            }
        }
        return [$failures, $warnings];
    }

    /** Scan the requested paths and fail for oversized functions or unreadable sources. */
    public static function run(array $paths): int
    {
        $failures = [];
        $warnings = [];
        $count = 0;
        foreach ($paths as $path) {
            try {
                foreach (self::files($path) as $file) {
                    $count++;
                    [$errors, $notes] = self::inspect($file);
                    array_push($failures, ...$errors);
                    array_push($warnings, ...$notes);
                }
            } catch (Throwable $error) {
                $failures[] = $error->getMessage();
            }
        }
        if ($count === 0) {
            $failures[] = "No PHP source files found in the supplied paths.";
        }
        foreach ($failures as $failure) {
            fwrite(STDERR, $failure . PHP_EOL);
        }
        foreach ($warnings as $warning) {
            fwrite(STDERR, $warning . PHP_EOL);
        }
        echo "PHP STRUCTURE: {$count} files; " . count($failures) . " failures; " . count($warnings) . " warnings.\n";
        echo "Function length and branch counts are heuristics. Independent review is still required.\n";
        return $failures === [] ? 0 : 1;
    }
}

exit(PhpStructureCheck::run(array_slice($argv, 1) ?: ['.']));
