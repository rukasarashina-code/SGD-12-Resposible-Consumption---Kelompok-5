# Repository layout

- The root holds only `README.md`; the actual project is the Laravel app in `trashpoint/kelompok-5/`. Run every command below from that directory — there is no root `composer.json` or `package.json`.
- `trashpoint/kelompok-5/AGENTS.md` (and its identical `CLAUDE.md`) is the Laravel Boost bootstrap and applies when working inside the app. It requires `composer require laravel/boost --dev && php artisan boost:install` before making application changes. Boost is not in `composer.lock` yet, and installing it rewrites that `AGENTS.md`, so read it again afterwards.

# Commands (from `trashpoint/kelompok-5/`)

- `composer setup` — first-time install: composer install, copy `.env.example` → `.env`, `key:generate`, `migrate`, npm install, build.
- `composer dev` runs `php artisan dev`, Laravel 13's dev-process runner (server, queue, logs, Vite); `php artisan dev:list` shows the processes.
- `composer test` runs `php artisan config:clear` then `php artisan test`. For one test use `php artisan test --filter=<name>` or `php artisan test tests/Feature/SomeTest.php`.
- `vendor/bin/pint` is the formatter (default preset; no `pint.json` in the repo).
- Front end: `npm run dev` / `npm run build` — Vite 8 + Tailwind 4 via `@tailwindcss/vite`; entries are `resources/css/app.css` and `resources/js/app.js`.

# Environment quirks

- `.env` and `database/database.sqlite` already exist locally but are gitignored; don't delete or commit them.
- `.env` uses `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, so migrations must be run for local development.
- Tests need no database setup: `phpunit.xml` overrides them with in-memory SQLite and array/sync drivers.
- `node_modules` is absent and gitignored; `trashpoint/kelompok-5/.npmrc` sets `ignore-scripts=true`, so npm lifecycle scripts do not run on install.
- `bootstrap/cache/packages.php`, `bootstrap/cache/services.php`, compiled Blade views in `storage/framework/views/`, and `public/build/` are generated/untracked — ignore them when reviewing diffs.
- `bootstrap/app.php` makes `api/*` and JSON-expecting requests render JSON errors; don't assert Blade error pages for those routes.

## Coding guidelines (Karpathy)

Behavioral guidelines to reduce common LLM coding mistakes. Merge with project-specific instructions as needed.

**Tradeoff:** These guidelines bias toward caution over speed. For trivial tasks, use judgment.

### 1. Think Before Coding

**Don't assume. Don't hide confusion. Surface tradeoffs.**

Before implementing:
- State your assumptions explicitly. If uncertain, ask.
- If multiple interpretations exist, present them - don't pick silently.
- If a simpler approach exists, say so. Push back when warranted.
- If something is unclear, stop. Name what's confusing. Ask.

### 2. Simplicity First

**Minimum code that solves the problem. Nothing speculative.**

- No features beyond what was asked.
- No abstractions for single-use code.
- No "flexibility" or "configurability" that wasn't requested.
- No error handling for impossible scenarios.
- If you write 200 lines and it could be 50, rewrite it.

Ask yourself: "Would a senior engineer say this is overcomplicated?" If yes, simplify.

### 3. Surgical Changes

**Touch only what you must. Clean up only your own mess.**

When editing existing code:
- Don't "improve" adjacent code, comments, or formatting.
- Don't refactor things that aren't broken.
- Match existing style, even if you'd do it differently.
- If you notice unrelated dead code, mention it - don't delete it.

When your changes create orphans:
- Remove imports/variables/functions that YOUR changes made unused.
- Don't remove pre-existing dead code unless asked.

The test: Every changed line should trace directly to the user's request.

### 4. Goal-Driven Execution

**Define success criteria. Loop until verified.**

Transform tasks into verifiable goals:
- "Add validation" → "Write tests for invalid inputs, then make them pass"
- "Fix the bug" → "Write a test that reproduces it, then make it pass"
- "Refactor X" → "Ensure tests pass before and after"

For multi-step tasks, state a brief plan:
```
1. [Step] → verify: [check]
2. [Step] → verify: [check]
3. [Step] → verify: [check]
```

Strong success criteria let you loop independently. Weak criteria ("make it work") require constant clarification.

---

**These guidelines are working if:** fewer unnecessary changes in diffs, fewer rewrites due to overcomplication, and clarifying questions come before implementation rather than after mistakes.
