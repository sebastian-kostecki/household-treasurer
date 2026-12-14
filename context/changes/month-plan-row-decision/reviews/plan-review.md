<!-- PLAN-REVIEW-REPORT -->
# Plan Review: What a Month Plan Row Shows

- **Plan**: context/changes/month-plan-row-decision/plan.md
- **Mode**: Deep
- **Date**: 2026-12-14
- **Verdict**: REVISE (SOUND after the fixes below)
- **Findings**: 1 critical, 5 warnings, 2 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | FAIL |
| Lean Execution | PASS |
| Architectural Fitness | WARNING |
| Blind Spots | WARNING |
| Plan Completeness | WARNING |

## Grounding

Paths ✓, symbols ✓, brief↔plan ✓, Progress↔Phases ✓.

The user asked for the fixes to be applied without a triage, so each finding took the recommended fix.

## Findings

### F1 — The section plan sum does not equal the stat panel

- **Severity**: ❌ CRITICAL
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: End-State Alignment
- **Location**: Decision 4
- **Detail**: The plan said the section plan sum equals the panel's income and expenses. The panel is the To Spend breakdown (`ToSpendCalculator::itemMinorUnits`), so S-49 would have had to break a test or change arithmetic (FR-018).
- **Fix**: Drop the sentence; state that the total is the plain plan sum of all rows and can differ from the panel.
- **Decision**: FIXED

### F2 — „do zapłaty” and „z zebranych” are not row readings today

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Blind Spots
- **Location**: Decision 7, Key Discoveries
- **Detail**: The row gets `is_settled` only, To Pay has no TS copy, the edited-plan and closed-month cells were undefined, and K does not exist in `CollectedCalculator`.
- **Fix A ⭐ Recommended**: The cell follows the badge (empty while the typed plan differs), a closed month keeps „do zapłaty X”, K is a new derived reading.
  - Strength: No new To Pay arithmetic; cell and badge cannot disagree.
  - Tradeoff: The cell is empty while the plan is typed.
  - Confidence: HIGH — the badge already works this way.
  - Blind spot: An empty cell in a Proposal may read as missing data.
- **Fix B**: A TS copy of To Pay with a live preview and parity tests.
  - Strength: The cell is live like the others.
  - Tradeoff: A new calculator, and the badge (ADR-0114) would have to change too.
  - Confidence: MEDIUM — the badge change is not scoped.
  - Blind spot: None significant.
- **Decision**: FIXED via Fix A

### F3 — Decision 3 removed „zebrane” from past months

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: End-State Alignment
- **Location**: Decision 3
- **Detail**: A past month shows the summary card and the rows, and its Irregular rows show „zebrane X” (ADR-0073).
- **Fix**: Limit captions to current and future months only for „Pozostały limit” and „Do zrealizowania”.
- **Decision**: FIXED

### F4 — „From S-63” was wrong, and ADR-0118 is amended

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Architectural Fitness
- **Location**: Decisions 7 and 8, relation paragraph
- **Detail**: The new column and cell line come with S-49. ADR-0118 puts „nadwyżka ok. Y” after „zebrane X”; the new decision moves it to „Zostało”.
- **Fix**: „From S-49”, and name the amendment of ADR-0118.
- **Decision**: FIXED

### F5 — Documents missing from the update list

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phases 1 and 2
- **Detail**: ADR-0092 (row tone table), ADR-0062, ADR-0072, ADR-0079, `design-system.md:57-58` and Open Roadmap Question 2 would still contradict the decisions.
- **Fix**: Add them to the phases, the relation paragraph and the success criteria.
- **Decision**: FIXED

### F6 — Month within plan, year over plan was undefined

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Decisions 1 and 2
- **Detail**: Decision 1 said no tone, decision 2 kept `destructive` for a year over plan.
- **Fix**: Keep the ADR-0092 rule: `destructive` with „ponad plan”; add a worked example.
- **Decision**: FIXED

### F7 — The Pralka example hid the second remainder

- **Severity**: 👁 OBSERVATION
- **Impact**: 🔎 MEDIUM — worth seeing before the confirmation
- **Dimension**: Blind Spots
- **Location**: Worked examples
- **Detail**: „Zostało 2 780,00” stands beside „Pozostały limit 780,00 na 1 mies.”.
- **Fix**: Add the caption to the example and to manual step 1.8.
- **Decision**: FIXED

### F8 — Rows without a Budget Line would read „Pozostały limit 0,00”

- **Severity**: 👁 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Decision 3
- **Detail**: `app/Support/MonthPlanJoinCandidates.php:84-92` sends constant zeros.
- **Fix**: No limit caption on a row without a Budget Line.
- **Decision**: FIXED
