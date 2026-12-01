<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: One Polish UI name per concept (F-11)

- **Plan**: context/changes/one-ui-name-per-concept/plan.md
- **Scope**: Full plan
- **Reviewed phases**: 1, 2
- **Date**: 2026-12-01
- **Verdict**: REJECTED (one critical finding, in the decision itself; the planned edits are all in place)
- **Findings**: 1 critical, 4 warnings, 4 observations
- **Commits reviewed**: dc62249c..e3bed7e1
- **Triage**: 2026-12-01, F1–F5 and F7–F9 fixed, F6 accepted; automated checks 1.1–1.8 and 2.1–2.3, 2.5 pass after the fixes

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | WARNING |
| Scope Discipline | PASS |
| Safety & Quality | FAIL |
| Architecture | PASS |
| Pattern Consistency | PASS |
| Success Criteria | PASS |

Success criteria: all 13 automated checks (1.1–1.8, 2.1–2.5) re-run and pass. Manual rows 1.9, 1.10 and 2.6 are pending and unchecked.

## Findings

### F1 — Row 9 gives one name to two different numbers

- **Severity**: ❌ CRITICAL
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: context/foundation/adr/0116-one-polish-ui-name-per-concept.md:17
- **Detail**: ADR-0116 replaces „Łączna płynność” with „Płynność dysponowalna”, on the plan's claim that the Dashboard Accounts footer shows the same number (plan.md:33). It does not always. The footer sums the visible rows (`resources/js/components/DashboardHoldings.vue`, `accountsTotalMinorUnits`), and `DashboardController` leaves archived Accounts out of them. `SpendableLiquidity::forUser` includes archived Accounts, and `AccountPolicy::archive` does not require a zero balance. ADR-0043 rejected server footers for exactly this reason. After S-51, an archived Account holding money would put two amounts under one name on one Dashboard. The dev database has no archived Account today; production was not checked. The same claim sits in the glossary (Spendable Liquidity `_Avoid_`) and in the ADR-0043 „Amended by” line.
- **Fix A ⭐ Recommended**: Give the footer its own name as a row sum (for example „Suma kont”, beside „Suma lokat”) and correct ADR-0116 row 9, the glossary, the ADR-0043 line and the code map.
  - Strength: No behaviour change; keeps ADR-0043 and the glossary definition of Spendable Liquidity.
  - Tradeoff: One more name, which the user has not chosen yet.
  - Confidence: HIGH — the sum and the archive rule were read in the code.
  - Blind spot: Production data not checked.
- **Fix B**: Keep one name and make the footer show Spendable Liquidity.
  - Strength: One figure and one name on the Dashboard.
  - Tradeoff: A behaviour change in S-51; the footer stops matching its visible rows, which ADR-0043 rejected.
  - Confidence: MED — needs a new ADR and a prop or reuse of the existing one.
  - Blind spot: The Accounts page footer was not checked.
- **Decision**: FIXED (via Fix A: the footer reads „Suma kont”, ADR-0116 row 17; the user delegated the fixes, so the name is open to change)

### F2 — The S-51 code map misses places

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/changes/one-ui-name-per-concept/plan.md („Code places for S-51”)
- **Detail**: Missing: `lang/pl.json:103` („…jednym z kont przelewu”) and `:115` („Data przelewu…”), both Own Transfer validation messages that a search for „Przelew własny” does not find; `context/foundation/design-system.md:18,19,72,99,100,102`, where `:100` is the main Dashboard line („Otwórz budżet”, „Dochody”, „Plan bieżący | Realizacja | Pozostało | Wykonanie”); dev sinks and fixtures `DialogsKitchenSink.vue:216-219`, `BudgetKitchenSink.vue:576,596,621`, `MonthPlanSink.vue:296`, `SettingsKitchenSink.vue:110`, `OperationsSink.vue:85`, `import-preview-fixtures.ts:124`; CSS comments `resources/css/app.css:1613,2458,2501`.
- **Fix**: Add these places and tell S-51 to search for „przelew” as well.
- **Decision**: FIXED

### F3 — One remainder header serves income and expense

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: resources/js/components/DashboardExecutionPanel.vue:77
- **Detail**: The Dashboard renders both type tables from one template with `t.dashboard.remaining` (also `:113` and `CategoryMeterRow.vue:67`). Row 4 needs „Do zrealizowania” for income and „Pozostały limit” for expense. Renaming the string alone would label the income column „Pozostały limit”. The code map lists only `ui.php:245`, and the ADR example and the ADR-0045 line give only the expense header.
- **Fix**: Note in the code map that the key splits by type and name the two components; mark the ADR example as the expense table.
- **Decision**: FIXED

### F4 — The ADR-0050 amendment line is incomplete

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/foundation/adr/0050-dashboard-notice-labels-and-budget-block.md:38
- **Detail**: ADR-0050 also states „Realizacja” as the amount column (`:24`, `:32`) and „Pozostało” as the year remainder (`:24`). The plan's list for 0050 omitted both, so a reader would think they still hold.
- **Fix**: Add „Realizacja” → „Wykonanie” and „Pozostało” → „Pozostały limit” / „Do zrealizowania” to the line.
- **Decision**: FIXED

### F5 — The roadmap still shows the F-11 question as open

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/foundation/roadmap.md:305
- **Detail**: „Open Roadmap Questions” item 1 still asks „Faktycznie” or „Wydane” with „Block: F-11, then S-51”. The F-11 block and PRD v4 Open Question 1 say it is resolved. The plan named only the F-11 block.
- **Fix**: Mark item 1 resolved on 2026-12-01 with a pointer to ADR-0116.
- **Decision**: FIXED

### F6 — S-50 has its own ADR-0116

- **Severity**: OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Architecture
- **Location**: .claude/worktrees/month-plan-proposal-entry (commit 00e70d2d)
- **Detail**: The branch `worktree-month-plan-proposal-entry` has committed `0116-month-plan-enter-and-approval-bar.md`. This change is on `development` first, so S-50 takes the next free number at merge (`context/foundation/agents/parallel-changes.md`, „ADR number”).
- **Fix**: Tell the S-50 session to renumber its ADR and every reference to it before merging. Nothing to change in this change.
- **Decision**: ACCEPTED — nothing to change in this change; S-50 renumbers its ADR when it merges

### F7 — A README entry in the code map has the other sense of the word

- **Severity**: OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/changes/one-ui-name-per-concept/plan.md („Code places for S-51”, `README.pl.md:33`)
- **Detail**: „rejestrować jego wykonanie” means recording the amounts (Execution), not the Budget phase. Following the map would turn a correct phrase into „realizacja”.
- **Fix**: Drop `README.pl.md:33` from the list.
- **Decision**: FIXED

### F8 — A glossary line reference points at a replaced variant

- **Severity**: OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: context/foundation/glossary.md:110
- **Detail**: Current Month Plan cites `lang/pl/ui.php:310,316` as copies of „plan bieżący”. Line 316 reads „Aktualny plan na ten rok…”, a variant now on `_Avoid_`. The plan asked for this reference.
- **Fix**: Cite `lang/pl/ui.php:310` only.
- **Decision**: FIXED

### F9 — Three replaced variants are on no `_Avoid_` line

- **Severity**: OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/foundation/glossary.md (Budget, Set-aside, Default Set-aside Percent)
- **Detail**: ADR-0116 rows 6 and 11 also replace „rozpocznij jego wykonanie”, „rozpoczęciu wykonania” and „jako odkładam”. None is in the glossary; the plan's glossary table did not list them.
- **Fix**: Add the first two to Budget `_Avoid_` and the third to Default Set-aside Percent.
- **Decision**: FIXED
