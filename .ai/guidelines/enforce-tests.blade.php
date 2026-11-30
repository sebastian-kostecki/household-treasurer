# Test Enforcement

- A behavior change in `app/Actions`, `app/Support`, `app/Http`, `app/Mcp` or `resources/js/lib` ships with a Pest test (`tests/Feature`, `tests/Unit`) or a `*.test.ts` next to the file. A bug fix starts with a test that fails before the fix.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- Run the affected tests and make them pass; tests that touch migrations, raw SQL, dates, JSON or constraints run on PostgreSQL (see "Commands" at the top of this file).
- Cover the changed behavior and the failure paths the code handles explicitly (validation errors, policy denials, thrown domain exceptions), and no more.
- Read the `testing-best-practices` skill before writing tests.
