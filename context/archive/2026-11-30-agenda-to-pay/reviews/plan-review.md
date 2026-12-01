<!-- PLAN-REVIEW-REPORT -->
# Plan Review: Agenda and To Pay (S-61)

- **Plan**: context/changes/agenda-to-pay/plan.md
- **Mode**: Deep
- **Date**: 2026-11-30
- **Verdict**: REVISE → SOUND after fixes
- **Findings**: 0 critical, 5 warnings, 2 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | PASS |
| Lean Execution | PASS |
| Architectural Fitness | PASS |
| Blind Spots | WARNING |
| Plan Completeness | WARNING |

## Grounding

11/12 paths ✓ (`resources/js/lib/dashboard-fixtures.ts` ✗, it is in `pages/dev/`), 8/8 symbols ✓, brief↔plan ✓, Progress↔Phase ✓ (28/28). The code check confirmed:

- `MonthToSpend::rowAmounts` gives the same P and A as `MonthPlanItemRow`.
- `monthItemStatus` is the only behavioural consumer of `is_settled`, and MCP leaves it out.
- `month_to_pay` is null exactly when `month_to_spend` is null.
- The panel has 3 metrics today, so the new one makes 4.
- The December To Pay is 133 787.

## Findings

### F1 — Change mode hides „Zapłacone” on overpaid Fixed Charges

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Blind Spots
- **Location**: Phase 2 — Badge mapping, Page
- **Detail**: `startChanging` raises a row with A > P to A (`changeModeAmountInputs`, `month-plan-match-actual.ts:13-38`). That makes `yearStale` true, and the live over-plan check (A > A) is false. Such a row shows „Zapłacone” today and would show no badge after Phase 2, although the user typed nothing. Raising the plan to the actual amount never changes a paid state: To Pay at P = A is 0, and A > 0.
- **Fix A ⭐ Recommended**: Use `isPlanEditedSinceRead`: a row raised in change mode that still holds its start value (the actual amount) is not edited.
  - Strength: no badge disappears when change mode opens, and there is no TS copy of the rule.
  - Tradeoff: it departs from the literal ADR wording („differs from the plan the server read”), so the plan justifies it.
  - Confidence: HIGH, because the raise condition is checked in the code.
  - Blind spot: none significant.
- **Fix B**: Keep the rule and document the effect.
  - Strength: literal to ADR-0114.
  - Tradeoff: every entry into change mode hides „Zapłacone” on overpaid charges.
  - Confidence: HIGH.
  - Blind spot: how often December charges are overpaid.
- **Decision**: FIXED (Fix A). The helper is in Phase 2 §1, used by the page and the sink, with Vitest cases, sink fixtures and manual step 2.5. The brief is updated.

### F2 — Phase 4: wrong fixtures path and unclear null rule

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 4 §3, criterion 4.2
- **Detail**: The fixtures are `resources/js/pages/dev/dashboard-fixtures.ts` and `.test.ts`, so the vitest command would not find them. The plan names null only for `empty-new-user` and `no-month-plan`, while `month_to_spend` is also null in `no-budget`, `draft` and the year-turn scenarios. The plan also does not say which scenario shows 0.
- **Fix**: Correct the paths. State the rule „null exactly where `month_to_spend` is null”, asserted in `dashboard-fixtures.test.ts`. Show 0 in `month-end`.
- **Decision**: FIXED

### F3 — Shifted shortcuts break tests the plan does not name

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 3 §3
- **Detail**: `tests/e2e/reports.spec.ts:130` presses `8` for `/reports`, which moves to 9. These also depend on the view list: `global-shortcuts.test.ts:28-39`, `command-palette-items.test.ts:19-50`, `ui-contract.test.ts:445`. The spec comment is already stale.
- **Fix**: Add these files to Phase 3 §3, and run them in criteria 3.4 and 3.5.
- **Decision**: FIXED

### F4 — `has_operations` source and eager load unspecified

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 1 §2, Phase 3 §1, Performance Considerations
- **Detail**: `has_operations` had no source, and a non-zero paid amount is not the same thing, because a net refund gives 0. Nothing eager-loads `category` today (`MonthToSpend::forMonth`, `BudgetLine` without `$with`), so „No new query” was inaccurate.
- **Fix**: Take `has_operations` from `actuals->hasOperations($line->id)` and call `loadMissing('category')` once in `MonthToPay::of()`. Rewrite Performance to match.
- **Decision**: FIXED

### F5 — Criterion 5.1 grep misses the AGENTS.md marker

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 5, criterion 5.1
- **Detail**: `AGENTS.md:10` says „Until S-61 merges”, and the grep is case-sensitive.
- **Fix**: Use `grep -in`.
- **Decision**: FIXED

### F6 — „Hand-counted 1 337,87” without the paid amounts

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 1 §2, Phase 3 §5, Phase 4 §1
- **Detail**: No document gives the paid amounts of Kredyt and Czesne.
- **Fix**: Put the December fixture table (eight charges, P and A, total 133 787, partly paid variant 128 092) in Phase 1 §2. The three tests share it.
- **Decision**: FIXED

### F7 — Month Plan sink has a per-config `yearStale`, not a per-row one

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 2 §2
- **Detail**: In the sink, `yearStale` is a flag on the table configuration (`MonthPlanSink.vue:393`), so the sink cannot compute it „the same way” as the page.
- **Fix**: The sink calls `isPlanEditedSinceRead` for each row, with a `changing` flag on `TableConfig`, and keeps `yearStale` as the per-config flag.
- **Decision**: FIXED (together with F1)
