<!-- PLAN-REVIEW-REPORT -->
# Plan Review: Planned Purchase — Implementation Plan

- **Plan**: context/changes/planned-purchase-decision/plan.md
- **Mode**: Deep
- **Date**: 2026-12-03
- **Verdict**: REVISE → SOUND after fixes
- **Findings**: 2 critical, 2 warnings, 1 observation

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | WARNING |
| Lean Execution | PASS |
| Architectural Fitness | WARNING |
| Blind Spots | FAIL |
| Plan Completeness | WARNING |

## Grounding
11/11 paths ✓, 7/7 symbols ✓ (SNAPSHOT_VERSION 13, ChangeMonthPlan:40-44, Running copy MonthPlanProposal.php:259-281, AnnualPlanShare, MergeCategories, rollback.sh:113-126, To Pay _Avoid_ within `-A2`), brief↔plan ✓, Progress↔Phase ✓

## Findings

### F1 — The Running copy misses purchases when the source month is not approved

- **Severity**: ❌ CRITICAL
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Blind Spots
- **Location**: Desired End State, decision 3 and "In the plan"; ADR §Proposal
- **Detail**: Decision 3 subtracted only purchases that "entered the plan", and that mark is set only by approval or a „tak”. An unapproved source month's amount is its own Proposal, which already holds the purchases (`MonthPlanProposal.php:141-146`, `ProposalSource` `from: 'approved'|'proposal'`). July can be viewed with June unapproved (`BudgetViewedMonth.php:11-16`), and January can be approved before December. In that case July would be 1 000, not 400.
- **Fix**: The Running copy subtracts the purchases the source amount contains. For an approved source month, those are the purchases whose in-plan month is that month. For a source month that is not approved, they are the unbought purchases its Proposal added. The ADR gets the example "July 400 with June approved or not".
- **Decision**: FIXED

### F2 — A yes/no in-plan mark loses which month's plan holds the purchase

- **Severity**: ❌ CRITICAL
- **Impact**: 🔬 HIGH — architectural stakes; think carefully before deciding
- **Dimension**: Blind Spots
- **Location**: "In the plan", decisions 6 and 7; ADR §Approved month, §Bought and overdue
- **Detail**: Moving an overdue in-plan purchase out of a past month would ask „Zdjąć z planu?” on a plan that `ChangeMonthPlan.php:40-44` refuses to change. Also, after a move, an early „Kupione” or a „nie”, the source month's plan keeps the amount, but the purchase is no longer in that month, so the next Running copy subtracts nothing.
- **Fix A ⭐ Recommended**: Store the in-plan month (nullable). The Running copy subtracts by in-plan month. A past month asks no question, and a „nie” keeps both the plan and the mark.
  - Strength: One record serves both the copy and the questions; moves and early „Kupione” keep the copy right.
  - Tradeoff: S-62 needs a nullable month column instead of a boolean, and the ADR needs two more rules.
  - Confidence: HIGH — the past-month refusal is in the code.
  - Blind spot: Which month the mark shows after a Category Merge.
- **Fix B**: Keep the boolean, forbid moving an in-plan purchase out of a past month, and clear the mark on „nie”.
  - Strength: A simpler record.
  - Tradeoff: It contradicts FR-009 and still gives 1 000 after a „nie”.
  - Confidence: MED — it fixes only the past-month case.
  - Blind spot: Early „Kupione” remains unsolved.
- **Decision**: FIXED (Fix A)

### F3 — The S-63 code map and „What does not change” miss what reads the Proposal

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Architectural Fitness
- **Location**: What We're NOT Doing, ADR §What does not change, Phase 2 §Code places (S-63)
- **Detail**: `MonthPlanProposal::forBudget` feeds `MonthToSpend` (Month Plan, cash entry, `CurrentMonthReading` → Dashboard, Agenda, MCP), `EntryToSpendInputs` (Operations, CSV Import warnings), MCP `MonthPlanTool:60` and `ApproveMonthPlan`. A purchase changes their numbers before approval. The plan said "no change" and listed only four places.
- **Fix**: The ADR says these readers show the new amounts without naming purchases, and the S-63 code map lists them together with the two parity tests.
- **Decision**: FIXED

### F4 — The Opony example holds only under unstated assumptions

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Desired End State (question 2), ADR §Examples
- **Detail**: Collected carries over across the year (`IrregularCollected.php:69-85`), but the rate is 0 while the 2027 Budget is not in execution (`:145-173`), and in that case the answer is 300 and „brak budżetu 2027”.
- **Fix**: The example states the 2027 Budget in execution, an annual plan of 1 800, no bills in January–February, and Opony ok. 1 600.
- **Decision**: FIXED

### F5 — FR-004 is narrowed in the ADR but missing from the Phase 2 edits

- **Severity**: OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Desired End State "Months" vs Phase 2 §1
- **Detail**: The PRD says "once that Budget exists", while the plan says "in execution" (which matches the code).
- **Fix**: Phase 2 §1 also rewrites FR-004 to "once that Budget is in execution".
- **Decision**: FIXED
