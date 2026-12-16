<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: Planned Purchase List (S-62)

- **Plan**: context/changes/planned-purchase-list/plan.md
- **Scope**: Full plan (Phases 1–6; phases 1, 2 and 6 still have an unticked Manual row in Progress, reviewed anyway because all their code and automated criteria have landed)
- **Reviewed phases**: 1, 2, 3, 4, 5, 6
- **Date**: 2026-12-16
- **Verdict**: APPROVED
- **Findings**: 0 critical, 2 warnings, 5 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | PASS |
| Scope Discipline | PASS |
| Safety & Quality | WARNING |
| Architecture | PASS |
| Pattern Consistency | PASS |
| Success Criteria | WARNING |

## Automated criteria re-run (2026-12-16, PostgreSQL via Sail unless noted)

- PlannedPurchaseMigrationTest: 5 passed. Category / merge / budget / unload / reset / profile tests: 138 passed.
- `tests/Feature/Migrations` + `ControlNumbersCommandTest`: 39 passed. `UserSnapshotCommandTest`: 114 passed. `PlannedPurchaseTest`: 14 passed.
- `AgendaPageTest` + `AgendaKitchenSinkTest` + `AgendaHardcodedUiTest`: 27 passed. Amount invariants / parity tests: 40 passed.
- Routes `planned-purchases.{store,update,destroy}` exist. `grep "version 13|wersja 13"` empty; old glossary marker count 0; `AgendaPurchases` in index.md count 1.
- Pint `--test`: passed. `npm run test`: 868 passed, 1 skipped. `check:ui`, `types:check`, `npx vp check`: pass.
- `vendor/bin/sloppy ci`: passed, no new findings in the change's files (the 6 existing medium/low findings sit in files the change did not introduce).
- Not re-run: `npx playwright test tests/e2e/agenda-planned-purchase.spec.ts` (needs a running app and credentials) and the full `composer ci:check`.

## Findings

### F1 — Manual rows 1.5 and 2.4 never ticked while later phases landed

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Success Criteria
- **Location**: context/changes/planned-purchase-list/plan.md:703, :715 (and :762, which is waiting for the user by design)
- **Detail**: Phase 1 and Phase 2 end with "pause for manual confirmation before the next phase". Progress rows 1.5 (control numbers before/after `migrate` on a copy of local data) and 2.4 (local `user:backup` → `user:restore` with a purchase, plus a v13 file) are still `[ ]`, yet phases 3–6 were implemented on top. These two checks are the only proof on real data that the migration changes no amount and that a restore keeps purchases. The automated tests cover the logic, but not a restore of a real snapshot.
- **Fix**: Run both checks on a copy of local data before the release PR, and tick 1.5 and 2.4 in Progress (or record why they were skipped).
- **Decision**: PENDING — a manual run on local data; queued in follow-ups/review-fixes.md

### F2 — Bulk `insert` where the sibling join uses `insertOrIgnore`

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: app/Actions/RestoreCategory.php:51, app/Actions/StartBudgetExecution.php:54
- **Detail**: Both read "Categories without a line in this Budget" and then do a plain `BudgetLine::query()->insert(...)`. `JoinBudgetAtFirstUse` (line 82-84) documents that a parallel save of the same pair loses on `unique(budget_id, category_id)` and uses `insertOrIgnore` for that reason. A `CreatePlannedPurchase` joining the same Category between the read and the insert makes the batch fail on the unique key, so restoring a Category or starting a Budget's execution ends in a 500 instead of a no-op. A single-User app makes the window small, but the repo already settled this pattern.
- **Fix**: Use `insertOrIgnore` in both places, and add one test of the second run adding no duplicate line.
- **Decision**: FIXED — `insertOrIgnore` in `RestoreCategory` and `StartBudgetExecution` (behaviour-preserving; the existing start-of-execution and restore tests stay green, a race is not reproducible in a test)

### F3 — No upper bound on a purchase amount

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: app/Concerns/PlannedPurchaseValidationRules.php:38, app/Support/UserSnapshot/PlannedPurchaseRows.php (`isWholeNumber`)
- **Detail**: The rule is `integer|min:1`, so up to `PHP_INT_MAX` passes, while the client already rejects values above `Number.MAX_SAFE_INTEGER`. Two purchases near 9e18 make `$total += ...` in `AgendaPurchases` overflow to a `float`, which the project forbids in money code. The sibling expense rules have no maximum either, so this is consistent but not safe, and it only affects a User against themselves.
- **Fix**: Add a `max:` (for example the 1e12 used for `opening_collected_minor_units` in `CategoryValidationRules`) to the rule and to the snapshot check.
- **Decision**: FIXED — `PlannedPurchase::MAX_AMOUNT_MINOR_UNITS` (1e12) in the validation rule and in `PlannedPurchaseRows`; tests: store refusal and a snapshot data-provider case

### F4 — Reduced-motion assertion from the plan is missing in the e2e spec

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: tests/e2e/agenda-planned-purchase.spec.ts
- **Detail**: Plan Phase 5 §6 ends "With reduced motion, nothing animates on close." The spec checks `:focus-visible` at each step and the full add → edit → delete flow, but has no `reducedMotion` emulation and no close-animation assertion. Everything else in the contract is covered.
- **Fix**: Either add `test.use({ reducedMotion: 'reduce' })` with an assertion that the dialog is gone immediately after close, or strike the sentence from the plan.
- **Decision**: FIXED (plan) — reduced motion is global (ADR-0115) and covered by `tests/e2e/reduced-motion.spec.ts`; the plan sentence now says so, no duplicate spec

### F5 — Edit menu label comes from the Accounts copy section

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: resources/js/components/AgendaPurchaseRow.vue:103
- **Detail**: The „Edytuj” item uses `t.accounts.edit`. The plan says Agenda copy comes from `t.agenda.*`. Changing the Accounts wording would silently change Agenda.
- **Fix**: Add `agenda.edit_purchase` (or reuse an existing `t.agenda` key) in `lang/pl/ui.php` and use it.
- **Decision**: FIXED — new key `t.agenda.purchase_edit` used in `AgendaPurchaseRow.vue`

### F6 — No index on the `category_id` and `financial_operation_id` foreign keys

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: database/migrations/2026_12_14_120000_add_planned_purchases.php:24, :33
- **Detail**: PostgreSQL does not index FK columns. `CategoryTypeChange::lockedIds`, `MergeCategories::repointPurchases`, `RestoreCategory` and the RESTRICT check when a Category is deleted all filter on `category_id`; deleting an operation scans `financial_operation_id`. At a household's tens of purchases this costs nothing, so it is a note rather than a defect. Changing the migration after it has run needs a new one.
- **Fix**: Leave as is; if the table ever grows, add the indexes in a later migration.
- **Decision**: ACCEPTED — no index at household sizes; noted in follow-ups/review-fixes.md

### F7 — A bought or in-plan purchase is not guarded in Update, Delete and Merge

- **Severity**: 💡 OBSERVATION
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: app/Actions/UpdatePlannedPurchase.php, app/Actions/DeletePlannedPurchase.php, app/Actions/MergeCategories.php (`repointPurchases`)
- **Detail**: S-62 never writes `bought_on`, `in_plan_*` or `financial_operation_id`, and Agenda hides bought rows, so nothing is wrong today. But a restored v14 snapshot can contain such rows, and a hand-built PUT/DELETE by id then edits or deletes them. After S-64/S-65 that would silently invalidate in-plan data. Related: a merge re-points purchases of an archived source (which never got a line, because the join skips archived Categories) to an active target that then has no line in the execution Budget of the purchase year; S-63/S-65 must join the line at that point. `financial_operation_id` is `nullOnDelete`, so deleting the operation leaves `bought_on` without it, and the snapshot check does not couple the two.
- **Fix A ⭐ Recommended**: Record both points as constraints for S-64/S-65 in the roadmap or the S-65 plan, and decide the guards there
  - Strength: The fields are empty in S-62, so a guard now would be untestable code against states the UI cannot reach.
  - Tradeoff: The window between releasing S-62 and S-65 relies on the fields staying empty; 1.8.0 ships all of them together.
  - Confidence: HIGH — the plan says S-62 never writes these fields and all four slices ship in 1.8.0.
  - Blind spot: Whether anyone restores a hand-edited snapshot before then.
- **Fix B**: Refuse Update/Delete when any of the three fields is set, and make `PlannedPurchaseRows::assertValid` require `bought_on` and `financial_operation_id` to appear together
  - Strength: Closes the hole now.
  - Tradeoff: The S-65 ADR may want different semantics (an early move by buying, a bought purchase deletable from Agenda), so this may be reversed.
  - Confidence: MEDIUM — S-65's rules are not written yet.
  - Blind spot: ADR-0118's rules for editing a bought purchase.
- **Decision**: FIXED via Fix A — constraints recorded in follow-ups/review-fixes.md for S-64/S-65
