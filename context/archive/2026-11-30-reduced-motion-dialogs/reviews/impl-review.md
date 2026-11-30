<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: Dialogs Respect Reduced Motion

- **Plan**: context/changes/reduced-motion-dialogs/plan.md
- **Scope**: Full plan
- **Reviewed phases**: 1, 2
- **Date**: 2026-11-30
- **Verdict**: NEEDS ATTENTION
- **Findings**: 0 critical, 3 warnings, 6 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | WARNING |
| Scope Discipline | PASS |
| Safety & Quality | WARNING |
| Architecture | PASS |
| Pattern Consistency | PASS |
| Success Criteria | PASS |

## Success criteria

Run on `development` at `c760bdf4` (S-59 merged after this change), with the F1 and F2 fixes in the working tree:

- `npm run check`, `npm run check:ui`, `npm run types:check`, `npm run build`: pass.
- `grep -n "expect: { timeout" playwright.config.ts`: no match.
- Red before fix (1.1): with the reduced-motion block removed, `reduced-motion.spec.ts` fails (`dialog-content` reads `enter`, expected `none`); the block was restored and the gate run below is green.
- `npm run e2e:gate`: 7/7 pass.
- `chromium` project: 73/73 pass.
- 20-round trial on a fresh, seeded database with `CI=1`: 120/120 pass (21.6 min). One earlier attempt was discarded: the review script had not seeded the database, so `setup` could not sign in.
- Local runs set `APP_LOCALE=pl` for the E2E server (the local `.env` has `en`; CI uses `pl`).
- Manual rows 1.5, 1.6 and 2.5 are unchecked (pending, none ticked without evidence).

## Findings

### F1 — Slow-server wait fixed in one spec only

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: tests/e2e/seed.spec.ts:31, tests/e2e/irregular-collected.spec.ts, tests/e2e/import-approve.spec.ts, tests/e2e/month-plan-groups.spec.ts
- **Detail**: `month-plan-groups.spec.ts` gives the expense dialog 10 s because the write plus the list reload took 7.5 s. Other gate specs wait for the same kind of response with the 5 s default; the removed global 10 s used to cover them. The gate runs with `retries: 0`.
- **Fix**: One shared, named timeout for gate assertions that wait for a server response.
  - Strength: Keeps the 5 s default everywhere else; one place states why the longer wait exists.
  - Tradeoff: More explicit timeouts in specs; a new server wait has to opt in.
  - Confidence: HIGH — the 7.5 s case was observed.
  - Blind spot: CI runner timing is unknown until the push.
- **Decision**: FIXED — `SERVER_RESPONSE_TIMEOUT` in `tests/e2e/support/timeouts.ts`, used by the gate specs and the helpers they call

### F2 — Toast waits keep about 0.8 s of margin

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: tests/e2e/categories.spec.ts, month-plan-groups.spec.ts, reports.spec.ts, reports-category-panel.spec.ts (every `[data-sonner-toast]` count-0 wait)
- **Detail**: A toast leaves after vue-sonner's 4000 ms plus 200 ms, and the app sets no other duration. The wait now has the 5 s default; it had 10 s.
- **Fix**: Give these waits an explicit, named timeout.
- **Decision**: FIXED — `TOAST_GONE_TIMEOUT` on all 9 toast waits

### F3 — Dragging may jump for users with reduced motion

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: tests/e2e/categories.spec.ts:461, resources/js/pages/Categories.vue:614, resources/js/components/BudgetCategoryList.vue:366
- **Detail**: With an instant swap, consecutive pointer moves made the whole group jump back and forth in the scripted test; the test now pauses 200 ms between moves. SortableJS still holds its 150 ms `animated` flag. Not checked with a real pointer. ADR-0115 only says that the swap is instant.
- **Fix**: Check by hand in Categories and the Budget with reduce motion on. If it jumps, decide between `:animation="0"` under reduced motion and SortableJS swap thresholds.
  - Strength: Decides on observed behaviour, not on a script's pointer path.
  - Tradeoff: Needs the user's hands.
  - Confidence: LOW — inferred from the test and the library code.
  - Blind spot: Real pointer behaviour.
- **Decision**: PENDING

### F4 — No spec runs with normal motion

- **Severity**: 🔍 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: playwright.config.ts:40
- **Detail**: Every project emulates `reduce`, so the default path (unmount after `animationend`, animated drag, sheet sliding out) is no longer exercised.
- **Fix**: One smoke test with `reducedMotion: 'no-preference'` that opens and closes a dialog.
- **Decision**: PENDING

### F5 — The regression spec guards only `animation-name`

- **Severity**: 🔍 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: tests/e2e/reduced-motion.spec.ts:24
- **Detail**: Removing `transition-duration`, `transition-delay` or the pseudo-element selectors would leave the spec green.
- **Fix**: Also assert `transitionDuration === '0s'` on one element that has a transition.
- **Decision**: PENDING

### F6 — The reason for the spinner exception is too narrow

- **Severity**: 🔍 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/foundation/adr/0115-reduced-motion.md:9, :25; context/foundation/design-system.md:178
- **Detail**: The docs say the spinner shows that a write is running. It also marks reads (balance reconciliation reading, merge preview, Operations search, 2FA QR code).
- **Fix**: Say "something is still loading or saving".
- **Decision**: FIXED — ADR-0115 and the design-system page say that something is still loading or saving

### F7 — Cleanup in `finally` can be skipped

- **Severity**: 🔍 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: tests/e2e/reports-category-panel.spec.ts:340, :443
- **Detail**: `selectBudgetYear` now asserts, so it can throw inside `finally`: that skips `deleteExpense` and replaces the original error.
- **Fix**: Use `withCleanup` from `tests/e2e/support/cleanup.ts`.
- **Decision**: PENDING

### F8 — A Unovis tooltip would never hide

- **Severity**: 🔍 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: node_modules/@unovis/ts/components/tooltip/index.js (`_hide`); resources/js/components/ui/chart/index.ts:29
- **Detail**: Unovis adds the tooltip's hidden class on `transitionend`, which does not fire with 0 s transitions. `ChartTooltip` is exported but unused today.
- **Fix**: Add the caveat to ADR-0115 or `.ai/rules/reports.md`.
- **Decision**: PENDING

### F9 — Roadmap baseline still describes the workaround

- **Severity**: 🔍 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/foundation/roadmap.md:83
- **Detail**: The line says `playwright.config.ts` keeps the global `expect.timeout` workaround. The plan did not list the file.
- **Fix**: Update the line when the change is closed.
- **Decision**: FIXED — roadmap baseline line updated
