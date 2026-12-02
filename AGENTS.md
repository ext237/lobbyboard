# LobbyBoard: instructions for AI assistants

LobbyBoard is a WordPress tenant directory plugin. Read [MAINTAINING.md](MAINTAINING.md) before you change anything. It has the project rules, coding rules, security and accessibility checklists, checks, and release steps.

Key rules:

- The maintainer approves every push, merge, release, and new package or tool.
- Use native WordPress APIs, PHP 8.0 or later, and plain JavaScript. No build step and no runtime libraries.
- Follow [docs/wordpress-standards.md](docs/wordpress-standards.md). Run `~/.composer/vendor/bin/phpcs` and keep it at 0 errors and 0 warnings.
- Increase the plugin version for every build that someone will test.
- This repository is public. Do not commit credentials, private data, or real tenant data.
- Do not log in to, change, or scan a production site.
