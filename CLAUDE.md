# CLAUDE.md

## Codebase Navigation
**Always read `CODEBASE_INDEX.md` before opening any source file.**
It contains the complete file map with exports and purpose for every file.
Use it to locate the exact file you need, then read only that file.

### Working rules
1. **Start with `CODEBASE_INDEX.md`** — do not read files blindly.
2. **Read precisely** — only the line ranges you actually need.
3. **Never run** `ls -R`, `find .`, or `grep -r` across the repo — use the index instead.
4. **Read at most 3 files per task** unless the user explicitly asks for more.
5. **After significant changes** — run `npx tokenmiser update`.
6. **Do not touch** `vendor/`, `node_modules/`, `dist/`.
7. **Cite files as** `path:line` in all answers.

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A Laravel 11 application that runs multiple Telegram bots ("accounts") side by side. Each bot forwards incoming
group/private/business messages to an "appeal" tracking system, logs message history, supports reactions,
mailings (broadcast messages) to groups of chats, and reports — all managed through a MoonShine 3.x admin panel.

## Commands

Run all commands from the project root (`telegram-alert-bot/`).

```bash
# Install
composer install
npm install

# Local dev (server + queue worker + log tailer + vite, all at once)
composer run dev

# Individually
php artisan serve
php artisan queue:listen --tries=1
php artisan pail --timeout=0
npm run dev          # vite dev server
npm run build         # production frontend build

# Tests (PHPUnit, not Pest)
php artisan test
vendor/bin/phpunit
vendor/bin/phpunit --filter TestName
vendor/bin/phpunit tests/Feature/SomeTest.php

# Lint / format (Laravel Pint)
vendor/bin/pint
vendor/bin/pint --test    # check only, no changes

# Migrations
php artisan migrate