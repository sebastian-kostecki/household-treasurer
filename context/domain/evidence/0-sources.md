# Sources: code

- repo_root: /home/sebastian/my-projects/household-treasurer
- code_scope: . (whole repository; one application)
- head at inventory: 59a5da80 (dirty: context/foundation/development-directions.md, roadmap.md, shape-notes.md modified; untracked context/audits/ux/, context/changes/counterparty-icons/, context/foundation/archive/shape-notes-2026-11-22-1321.md, context/foundation/prd-v4.md — documents only, no code)
- head at synthesis: dd48576f (clean apart from context/domain/). Between the inventory and the synthesis the untracked documents above disappeared from the working tree — and with them the first copy of this file and of `0-documents.md`, rewritten here from the same content — and HEAD moved by docs-only commits; the code changed in one comment only (`app/Support/ControlNumbers.php`).
- files listed with `git ls-files --cached --others --exclude-standard`: 3006 in the repo, ~1055 source files in the code scope (app, resources, routes, database, lang/pl, tests, config), excluding generated and vendored trees

## Stack

- PHP 8.4/8.5, Laravel 13 (Fortify for sign-in, Passport for OAuth, laravel/mcp for an MCP server, spatie/laravel-backup, phpoffice/phpspreadsheet, sentry-laravel SDK)
- Inertia 3 + Vue 3 + TypeScript, shadcn-vue components, Tailwind, Vite (`vp`); Wayfinder generates typed route helpers
- PostgreSQL in CI and production; SQLite default in `phpunit.xml`
- Pest (PHP tests), `*.test.ts` next to TS logic, Playwright for E2E

## Layers

| layer | path patterns | notes |
| --- | --- | --- |
| entry points (HTTP) | `routes/web.php`, `routes/settings.php`, `routes/error-tracking.php`, `app/Http/Controllers/**`, `app/Http/Middleware/**`, `app/Http/Requests/**` (form validation), `app/Http/Responses/**` | 37 controllers, 38 form requests |
| entry points (CLI) | `routes/console.php`, `app/Console/Commands/**` | 20 artisan commands (administration, loading, backup/restore, demo seed) |
| entry points (MCP/AI) | `routes/ai.php`, `app/Mcp/Servers/**`, `app/Mcp/Tools/**` | MCP server with read tools and one write tool |
| application logic (writes) | `app/Actions/**` | 42 action classes; one per write use case |
| application logic (reads, calculations) | `app/Support/**` (top-level files and subfolders `CsvImport/`, `SheetLoad/`, `CategoryList/`, `Categories/`, `UserSnapshot/`, `Backup/`, `ErrorTracking/`, `Console/`) | 160 files; readings and calculators |
| validation rules shared | `app/Concerns/**` | validation rule traits used by requests |
| authorization | `app/Policies/**` | 9 policies |
| domain types | `app/Models/**` (Eloquent models, 15), `app/Enums/**` (12 enums) | no separate domain layer: models are ORM records; logic sits in Actions and Support — a finding, not a gap |
| persistence | `database/migrations/**` (38), `database/factories/**`, `database/seeders/**` | constraints in migrations; raw SQL may appear in Support |
| UI | `resources/js/pages/**` (42), `resources/js/components/**` (291; `components/ui/**` is vendored shadcn-vue), `resources/js/lib/**` (138 pure TS logic + tests), `resources/js/composables/**`, `resources/js/types/**`, `resources/js/layouts/**` | client-side calculators mirror some server calculators |
| copy / translations | `lang/pl.json`, `lang/pl/ui.php`, `lang/pl/validation.php` | Polish UI copy |
| tests | `tests/Feature/**` (159), `tests/Unit/**` (50), `tests/e2e/**` (20, Playwright), `tests/Fixtures/**`, `resources/js/**/*.test.ts` | Pest; names are behaviour sentences |

## Excluded

| path | reason |
| --- | --- |
| `context/domain/` | output of this distillation |
| `context/archive/*-domain-distillation/` | none exist; would feed earlier conclusions back |
| `context/**` (all other) | documents, not code — read by the docs agent only |
| `CLAUDE.md`, `AGENTS.md`, `README.md`, `CHANGELOG.md` | reference documents — docs agent only |
| `.ai/rules/**`, `.claude/**`, `.mcp.json`, `boost.json` | agent configuration; `.ai/rules` describes product rules → reference document, docs agent only |
| `vendor/`, `node_modules/`, `public/build/`, `resources/js/actions/`, `resources/js/routes/`, `resources/js/wayfinder/` | vendored or generated (gitignored) |
| `resources/js/components/ui/**` | vendored shadcn-vue primitives; no business logic |
| `lang/vendor/**` | vendored translations |
| `resources/js/pages/dev/**` | developer kitchen-sink pages with fixtures; not product behaviour |
| `scripts/**`, `docker/**`, `.github/**`, `compose.yaml`, `docker-compose.prod.yml`, `bootstrap/`, `public/` | build, deploy, CI tooling |
| `storage/**` | runtime |
| `config/**` | framework configuration; read only if a rule depends on a setting |
