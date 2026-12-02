#!/usr/bin/env bash
#
# Builds the release ZIP from the last commit: dist/lobbyboard-{version}.zip
#
# The ZIP contains only the plugin. .distignore lists the files it leaves out.
# The script stops when the version numbers do not match or when files have
# uncommitted changes, because the ZIP is built from the last commit.
#
# Usage: bin/build-zip.sh
set -euo pipefail

cd "$(dirname "$0")/.."

version=$(sed -n 's/^ \* Version: *//p' lobbyboard.php | head -n 1)
constant=$(sed -n "s/^define( 'LOBBYBOARD_VERSION', '\(.*\)' );/\1/p" lobbyboard.php)
stable=$(sed -n 's/^Stable tag: *//p' readme.txt)

if [ -z "$version" ] || [ "$version" != "$constant" ] || [ "$version" != "$stable" ]; then
	echo "Version mismatch: header '$version', LOBBYBOARD_VERSION '$constant', readme.txt Stable tag '$stable'." >&2
	exit 1
fi

if [ -n "$(git status --porcelain --untracked-files=no)" ]; then
	echo "Commit your changes first. The ZIP is built from the last commit." >&2
	exit 1
fi

build=$(mktemp -d)
trap 'rm -rf "$build"' EXIT

mkdir "$build/lobbyboard"
git archive HEAD | tar -x -C "$build/lobbyboard"

while IFS= read -r path; do
	path="${path#/}"
	[ -n "$path" ] && rm -rf "$build/lobbyboard/$path"
done < .distignore

mkdir -p dist
zip_file="dist/lobbyboard-$version.zip"
rm -f "$zip_file"
(cd "$build" && zip -qr - lobbyboard) > "$zip_file"

echo "Built $zip_file from commit $(git rev-parse --short HEAD)."
echo "Files: $(unzip -l "$zip_file" | tail -n 1 | awk '{print $2}')"
echo "SHA-256: $(shasum -a 256 "$zip_file" | awk '{print $1}')"
