<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: Agenda and To Pay (S-61)

- **Plan**: context/changes/agenda-to-pay/plan.md
- **Scope**: Full plan (commits `1c60a8cd..f70a53e8`, rebased onto `development` as `c760bdf4..32ff2efb`; every Automated row checked, every Manual row still pending)
- **Reviewed phases**: 1, 2, 3, 4, 5
- **Date**: 2026-11-30
- **Verdict**: NEEDS ATTENTION
- **Findings**: 0 critical, 4 warnings, 4 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | PASS |
| Scope Discipline | PASS |
| Safety & Quality | WARNING |
| Architecture | FAIL |
| Pattern Consistency | WARNING |
| Success Criteria | WARNING |

Plan Adherence: the code follows the plan. The one departure, no `loadMissing('category')` in `MonthToPay::of()`, is correct: `BudgetLine` already has `$with = ['category']`, so the plan's premise was wrong.

## Success criteria run for this review

Run through `scripts/worktree-run.sh testing_agenda_to_pay` and the host CLI, not Sail (the Sail stack serves the main checkout).

| Check | Result |
|-------|--------|
| `npm run build` | pass |
| `composer ci:check` (check, check:ui, types, Vitest 68 files, PostgreSQL suite) | pass: 2252 passed, 4 skipped |
| Pint `--test` on the changed PHP files | pass |
| `vendor/bin/sloppy ci` | pass (6 medium/low findings) |
| Criteria 5.1 and 5.2 (grep) | pass |
| Playwright `global-shortcuts.spec.ts` + `reports.spec.ts` | first run 18 passed, 2 failed (F4); `global-shortcuts.spec.ts` rerun 8/8 |

`npm run e2e:gate` was not rerun for this review. The 8 Manual rows (1.5, 2.4, 2.5, 3.6, 3.7, 4.4, 4.5, 5.6) are pending and none is falsely checked. No view was looked at in a browser.

## After the fixes (2026-11-30)

All findings were fixed on the user's instruction. The verdicts above describe the state that was reviewed. Rerun after the fixes: `composer ci:check` 2256 passed, 4 skipped; `vendor/bin/sloppy ci` passed; `global-shortcuts.spec.ts` + `reports.spec.ts` 20/20; `npm run e2e:gate` 6/6. The Manual rows were pending then; the user confirmed all eight on the worktree preview on 2026-11-30.

## Findings

### F1 — Raised rows keep „Zapłacone” against ADR-0114

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Architecture
- **Location**: resources/js/lib/month-plan-match-actual.ts:56-60; context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md:11
- **Detail**: ADR-0114 says an edited Fixed Charge row shows neither badge, and "This includes rows that change mode raises to the actual amount on entry and rows changed by „Ustaw plan na wydatki” (ADR-0062)". The code does the opposite for a raised row that holds its start value, also after the User lowers it and restores it with „Ustaw plan na wydatki”, and `month-plan-match-actual.test.ts` locks that in. The plan chose this (plan-review F1, Fix A), but that review weighed only the general wording "differs from the plan the server read" and missed the explicit sentence. The ADR was never changed, so the decision record is now false. The badge value itself is arithmetically right (plan = paid > 0 is paid).
- **Fix A ⭐ Recommended**: Record the exception in a decision: amend the sentence of ADR-0114 (not released yet) or add ADR-0116 (0115 is taken on `development`).
  - Strength: Keeps the reviewed behaviour; no „Zapłacone” disappears on entering change mode although nothing was typed.
  - Tradeoff: A documents-only change to a decision accepted the same day.
  - Confidence: HIGH — the code and its tests need no change.
  - Blind spot: Whether the ADR sentence was a deliberate user choice that should win.
- **Fix B**: Remove the exception from `isPlanEditedSinceRead`, its tests, the sink states and the plan.
  - Strength: Code matches ADR-0114 as written.
  - Tradeoff: Entering change mode hides „Zapłacone” on every overpaid Fixed Charge until the plan is saved.
  - Confidence: HIGH — one condition and its tests.
  - Blind spot: How often charges are overpaid.
- **Decision**: FIXED via Fix A — ADR-0114 amended in place (the sentence on raised rows and the ADR-0062 relation sentence); no code change.

### F2 — „Przejdź do budżetu” can open another year

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: resources/js/pages/Agenda.vue:86; lang/pl/ui.php (`agenda.draft_*`, `agenda.no_budget_*`)
- **Detail**: Agenda reads the App Day year, while `budget()` opens the session-resolved year (`SelectedBudgetYear`). On 1 January 2027 with only a 2026 Budget, Agenda says „Brak budżetu na rok 2027. Dodaj budżet na stronie Budżet…”, the button opens the 2026 Budget, and that page has no create action (`Budget.vue` shows `BudgetEmptyState` only when no Budget resolves). With 2025 chosen in the session and a 2026 draft, the button opens 2025. The plan asked only that each message point to „Budżet”.
- **Fix A ⭐ Recommended**: Follow `DashboardBudgetBlock.vue`: for a draft, post `BudgetController.selectYear` with `year`; without a Budget, open `CreateBudgetDialog` with `suggested-year = year`; adjust the copy and the sink states.
  - Strength: The button does what the message says; the pattern exists on the Dashboard.
  - Tradeoff: A form and a dialog instead of one link, plus tests.
  - Confidence: HIGH — same two cases the Dashboard block handles.
  - Blind spot: Not tried in a browser.
- **Fix B**: Keep the link and change the copy to point to the year menu in the sidebar.
  - Strength: Copy-only change.
  - Tradeoff: The button still opens a year the message does not name.
  - Confidence: MEDIUM — relies on the User finding the year menu.
  - Blind spot: Phone layout of the year menu not checked.
- **Decision**: FIXED via Fix A — a draft posts `budget.select-year` with the App Day year, a missing Budget opens `CreateBudgetDialog` with that year; `agenda.go_to_budget` replaced by `open_budget` and `add_budget`; sink captions and `.ai/rules/agenda.md` updated. Checked in a browser on `/dev/ui/agenda`: the dialog starts at 2027, the draft button posts `year: 2027`.

### F3 — Five behaviours the tests would not catch

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: tests/Support/DecemberFixedCharges.php:45; tests/Feature/MonthToPayTest.php; tests/Feature/AgendaPageTest.php:142; tests/Unit/MonthItemDeviationTest.php:15; tests/Feature/DashboardTest.php
- **Detail**: Found by reading, not by mutation.
  1. Month Plan order: `sort_order` equals creation order, and both December groups are also in descending amount order, so sorting by id or amount would pass.
  2. `has_operations`: every listed row has it true exactly when paid ≠ 0, so deriving it from the paid amount (which the plan forbids) would pass; a charge netting to 0 with operations is missing.
  3. Another user's data: the acting user's Budget is created first, so an unscoped year lookup would likely still return it.
  4. Income: there is no partly received income case, so applying the 10% rule to income would pass.
  5. The Testing Strategy lists the Polish midnight boundary for `DashboardTest` too; only `AgendaPageTest` has it.
- **Fix**: Add the five cases: shuffled `sort_order`, a netted-to-zero charge with a plan, foreign data created first, a partly received income, and the midnight boundary for `month_to_pay`.
- **Decision**: FIXED — five tests added or tightened; each failed against broken code (items sorted by id, `has_operations` from the paid amount, unscoped Budget lookup, income by the 10% rule, the day taken in UTC).

### F4 — Shortcut E2E is flaky under load

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Success Criteria
- **Location**: tests/e2e/global-shortcuts.spec.ts:9-15
- **Detail**: Criterion 3.5 did not pass on the first run here: "a digit opens the view at its position" and "N opens the add operation menu" failed (load average about 7, another E2E server running). The trace of the first shows `GET /operations` sent after every key press and each request cancelled by the next press 1.2–2.1 s later: `pressUntilUrl` re-presses before a slow visit can finish. The shortcut itself works on `/agenda`. The "N" test, unchanged by this change, also failed once during implementation. The helper predates the change; the spec is not in the `@gate` project.
- **Fix**: In `pressUntilUrl`, give each press longer than a slow visit (for example `toHaveURL` timeout 5 s inside a `toPass` timeout of 20 s).
- **Decision**: FIXED — each press now waits 5 s inside a 20 s retry. The specs passed after the change at load average 3–4; the fix was not proven at the load (about 7) that failed.

### F5 — Two rule files do not know the new pieces

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: .ai/rules/js-month-plan.md:27-29; .ai/rules/js.md:51
- **Detail**: The status-badge rule describes `monthItemStatus` without `planEdited` / `isPlanEditedSinceRead`, and the list of component sandboxes lacks `/dev/ui/agenda`.
- **Fix**: Add one sentence and one list entry, then run `boost:index-rules`.
- **Decision**: FIXED — both rule files updated.

### F6 — Agenda name link does not say where it leads

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: resources/js/components/AgendaRow.vue:53-69
- **Detail**: The link's accessible name is only the Category name. The sibling `ReportRankingRow.vue` sets `aria-label` from `reports.operations_link_label` („Operacje kategorii :name, :period”). Also worth a look during manual check 3.6: the „Zapłacone” list has no footer, so the last row's bottom border may double the card border (not verified in a browser).
- **Fix**: Set the same `aria-label` with the month and year.
- **Decision**: FIXED — the link has the `aria-label` of the Reports ranking; the doubled bottom border was confirmed in a browser (row 1px on card 1px) and removed for the list without a footer.

### F7 — README and landing preview do not show To Pay

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: README.md and README.pl.md (Features); resources/js/components/LandingAppPreview.vue:36
- **Detail**: The feature lists do not mention Agenda. The landing mock-up lists Agenda in its menu but shows three Dashboard measures; the real Dashboard now has four.
- **Fix**: Add one feature line to both READMEs; decide separately whether the mock-up stays simplified.
- **Decision**: FIXED (partly) — both READMEs list Agenda. The landing mock-up and the README screenshots stay as they are: a separate decision.

### F8 — A tenth view would get a dead shortcut

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: resources/js/composables/useAppViews.ts:47; resources/js/lib/global-shortcuts.ts:69
- **Detail**: There are now nine views and digits 1–9 are used up. A tenth would be labelled "10", which no key triggers.
- **Fix**: Add a test that fails when `useAppViews` has more than nine entries.
- **Decision**: FIXED — `ui-contract.test.ts` fails on more than nine views (checked with a tenth entry).
