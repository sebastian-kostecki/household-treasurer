# Laravel Sail

- Main checkout: run PHP, Artisan, Composer and Node commands through Sail (`vendor/bin/sail artisan …`, `vendor/bin/sail composer …`, `vendor/bin/sail npm …`).
- Worktree: the running Sail stack serves the main checkout, so `vendor/bin/sail` in a worktree does not reach the worktree's code. Use the `docker run … sail-8.5/app` commands from "Commands" at the top of this file and `context/foundation/agents/parallel-changes.md`.
- `vendor/bin/sail artisan test` runs on SQLite (`phpunit.xml`). Tests that touch migrations, raw SQL, dates, JSON or constraints use the PostgreSQL commands from "Commands".
