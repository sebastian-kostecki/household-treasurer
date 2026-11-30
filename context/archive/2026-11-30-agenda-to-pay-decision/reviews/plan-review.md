<!-- PLAN-REVIEW-REPORT -->
# Plan Review: Agenda and To Pay of a Fixed Charge

- **Plan**: context/changes/agenda-to-pay-decision/plan.md
- **Mode**: Deep
- **Date**: 2026-11-30
- **Verdict**: REVISE (after fixes: SOUND)
- **Findings**: 0 critical, 3 warnings, 1 observation

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | WARNING |
| Lean Execution | PASS |
| Architectural Fitness | PASS |
| Blind Spots | WARNING |
| Plan Completeness | WARNING |

## Grounding
13/13 paths ✓, 3/3 symbols ✓ (`isSettled` :46, `is_settled` :86/:89), brief↔plan ✓, Progress↔phases ✓ (1.1–1.8, 2.1–2.6). No `lessons.md`, no `contract-surfaces.md`.

## Findings

### F1 — The badge goes stale while the plan is edited, also after „Ustaw plan na wydatki”

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Blind Spots
- **Location**: Phase 1 — ADR-0114, „Month Plan badge”
- **Detail**: Under To Pay the badge depends on the plan, which live editing changes. The row passes the server's `is_settled` beside the typed plan (`resources/js/pages/MonthPlan.vue:470-484`, sink `pages/dev/MonthPlanSink.vue:385-390`). Live editing exists in an editable Proposal and in change mode (`MonthPlan.vue:97-102`), and the plan named only change mode. „Ustaw plan na wydatki” (`resources/js/lib/month-plan-match-actual.ts:47-71`, ADR-0062) sets P = A, so To Pay is 0, but the badge would still say „do zapłaty”.
- **Fix A ⭐ Recommended**: A Fixed Charge row whose typed plan differs from the saved plan has no paid badge until „Zapisz zmiany”; ADR-0114 names both editing states and ADR-0062.
  - Strength: The badge never shows a stale reading, and no TS copy is needed (`.ai/rules/month-calculators.md`).
  - Tradeoff: The badge disappears while a row is edited.
  - Confidence: MED — whether the saved plan reaches the row props is unverified.
  - Blind spot: How `rowState` knows the saved plan amount.
- **Fix B**: A TS copy of the To Pay state with a parity fixture, so the badge reacts live.
  - Strength: The effect of an edit shows at once.
  - Tradeoff: A new TS calculator and parity test in S-61 before 2026-12-31.
  - Confidence: HIGH — the formula is trivial and the parity pattern exists.
  - Blind spot: None significant.
- **Decision**: FIXED via Fix A

### F2 — PRD Business Logic gets no badge sentence, but criterion 2.6 expects one

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: End-State Alignment
- **Location**: Phase 2 — PRD v4 wording
- **Detail**: `prd-v4.md:192` says „It is a reading on Agenda and its tile”; the contract added the badge sentence only to FR-001, while 2.6 checks it in Business Logic too.
- **Fix**: The contract also adds the badge sentence to Business Logic (:192).
- **Decision**: FIXED

### F3 — The S-61 code map misses the files that read `is_settled` while editing, and the badge tests

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 2 — „Code places for S-61”
- **Detail**: Missing `MonthPlan.vue:97-102,470-484`, `MonthPlanItemRow.vue:286-288`, `month-plan-match-actual.ts:47-71`, `dev/MonthPlanSink.vue:385-390`, and tests `MonthPlanPageTest.php:1045-1129,1566`, `MonthItemDeviationTest.php:27-55`, `month-plan-status.test.ts`, `month-plan-match-actual.test.ts:26`.
- **Fix**: Add them to the code map.
- **Decision**: FIXED

### F4 — „Execution of that Category”: in code, A is per Budget Line

- **Severity**: ℹ️ OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Implementation Approach
- **Detail**: Plan and actuals are keyed by `budget_line_id` (`MonthCategoryActuals.php:40-56`, `MonthPlanProposal.php:167-169`); `unique(budget_id, category_id)` makes them equal within one Budget.
- **Fix**: Write „Execution of its Budget Line (one per Category in a Budget)”.
- **Decision**: FIXED
