<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: What a Month Plan Row Shows

- **Plan**: context/changes/month-plan-row-decision/plan.md
- **Scope**: Full plan (both phases; every Automated row is `[x]`, the three Manual rows are still `[ ]`)
- **Reviewed phases**: 1, 2
- **Date**: 2026-12-15
- **Verdict**: APPROVED
- **Findings**: 0 critical, 2 warnings, 2 observations

The change is documents only (commits 79af3d6a, 735ec294, eab32a5e; no file outside `context/`). The review read ADR-0119, the glossary, design-system, PRD v4 and roadmap diffs, re-ran every Automated command of the plan, recomputed the ADR's worked examples and checked the "as today" claims against `MonthItemDeviation`, `monthItemDeviationTone` and `monthItemStatus`. Two subagents were not used: the diff is about 110 changed lines of prose.

## Verification

| Step | Command result |
|------|----------------|
| 1.1 one ADR 0119 | `1` ✓ |
| 1.2 relations named | nothing missing ✓ |
| 1.3 worked examples | `7` (≥ 6) ✓ |
| 1.4 glossary cites ADR | `7` (≥ 6) ✓ |
| 1.5 Month Remaining name | `1` ✓ |
| 1.6 older ADRs + design system | `9` ✓ |
| 1.7 / 2.4 only documents | no path outside `context/` in `79af3d6a^..735ec294` ✓ |
| 2.1 Open Question 2 in PRD | `1` ✓ |
| 2.2 PRD cites ADR | `3` (≥ 2) ✓ |
| 2.3 roadmap cites ADR | `6` (≥ 3) and Open Roadmap Question 2 resolved `1` ✓ |

Worked examples recomputed: 2 700 − 1 311,43 = 1 388,57; 36 000 − 33 000 − 1 311,43 = 1 688,57; 4 800 − 3 900 − 616,67 = 283,33; 4 800 − 4 600 − 300 = −100; 4 800 − 3 900 − 120 = 780 (Zostało 2 900 − 120 = 2 780); min(450, 520 − 150) = 370 and Collected end 80; 400 − (100 + 150) = 150; 6 405,20 − 6 205,20 = 200; 6 205,20 − 5 900 = 305,20; 2 500 − 600 = 1 900. All correct. "As today" claims hold: Even Annual over plan is `yearExecution > currentPlan` (`MonthItemDeviation.php:74-75`), Irregular over plan is the surplus (`:78-79`), `monthItemStatus` returns `ponad plan` first for an over-plan expense.

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | PASS |
| Scope Discipline | PASS |
| Safety & Quality | PASS |
| Architecture | WARNING |
| Pattern Consistency | PASS |
| Success Criteria | WARNING |

Plan Adherence: all eight decisions, the nine rejected options, the relation paragraph, the glossary entries (Month Plan, Month Remaining, Year after the Month, Available Limit, Rhythm, To Pay, Planned Purchase), the one-line notes on eight ADRs, the design-system bullet and colour rows, PRD v4 (FR-017, F-10, S-49, Open Question 2) and the roadmap are present. The working-tree changes to `roadmap.md` (S-62 `in-progress`) and `planned-purchase-list/plan.md` belong to another change and were not reviewed here.

## Findings

### F1 — „do zapłaty” appears twice in one Fixed Charge row

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Architecture
- **Location**: context/foundation/adr/0119-month-plan-row-readings.md (decision „Fixed Charge in „Zostało””; example „Czynsz”); `lang/pl/ui.php:603` (`status_due` = „do zapłaty”)
- **Detail**: ADR-0119 puts „do zapłaty X” in „Zostało” and keeps the Status column „as today”. Today an unpaid Fixed Charge in an open month has the badge „do zapłaty” (`monthItemStatus`, `status_due`). So „Czynsz” reads „do zapłaty 972,36” in one cell and „do zapłaty” in the next. The same happens for a Running item over plan: „ponad o X” beside the „ponad plan” badge, which the ADR keeps on purpose. ADR-0120 (landed 2026-12-15, after ADR-0119) removes elements that repeat what the screen already says. ADR-0119 does not say whether the repeat is intended; S-49 would have to decide it without a product answer, which the plan's goal was to avoid.
- **Fix A ⭐ Recommended**: Amend ADR-0119 (one sentence in the Fixed Charge paragraph and a line in the rejected options or Consequences): in an open month an unpaid Fixed Charge keeps no „do zapłaty” badge, because „Zostało” says it with the amount; „Zapłacone”, „niezapłacone” and „ponad plan” stay.
  - Strength: removes the repeat without a new reading; the amount stays where it is useful.
  - Tradeoff: changes `monthItemStatus` and its tests in S-49, and the Status column of a Fixed Charge is empty until paid; ADR-0114's badge rule loses a case.
  - Confidence: MED — depends on how the user wants the row to scan; the badge also serves the phone layout where „Zostało” may be a popover or a second line.
  - Blind spot: not checked how the badge is placed below `xl`.
- **Fix B**: Keep both and say so in the ADR ("the badge is the state, „Zostało” the amount").
  - Strength: no change to ADR-0114 or the badge; the badge column stays scannable by state alone.
  - Tradeoff: the repeated words stay on screen, against ADR-0120.
  - Confidence: MED — a one-line clarification, but it records a repeat the user may not want.
  - Blind spot: none significant.
- **Decision**: FIXED via Fix B (not the recommended A: it is the smaller, reversible edit and A would change ADR-0114's badge rule and `monthItemStatus`, a design choice the user has not seen). ADR-0119 now says the repeat is intended; Fix A stays open for S-49.

### F2 — Manual confirmations of the plan are still open

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Success Criteria
- **Location**: context/changes/month-plan-row-decision/plan.md:406-407, 420 (rows 1.8, 1.9, 2.5)
- **Detail**: Rows 1.8, 1.9 and 2.5 are `[ ]`: the user confirming the eight decisions, the eight details decided without a question, and FR-017 / S-49 text. Yet the ADR says „Decided on 2026-12-14”, PRD Open Question 2 reads „Resolved on 2026-12-14”, the roadmap Backlog Handoff says „Implemented 2026-12-14” and `change.md` is `implemented`. The details list includes choices only the user can make (one header for both sections, `destructive` for a month within plan when the year is over, „zatw.” before „w tym zakupy”). Nothing observable shows that the user confirmed them.
- **Fix**: The user confirms (or corrects) the listed details, then rows 1.8, 1.9, 2.5 are ticked, before `/10x-archive`; S-49 is planned from an unconfirmed ADR otherwise.
- **Decision**: PENDING — the confirmation is the user's: rows 1.8, 1.9 and 2.5 stay `[ ]` until they confirm or correct the listed details.

### F3 — Anchors for `lang/pl/ui.php` in „Code places for S-49” moved

- **Severity**: 👁 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/changes/month-plan-row-decision/plan.md:332 (and the same numbers in Current State, lines 43-45)
- **Detail**: ui-smell-cleanup (2026-12-15, c4563721) shifted the copy file after this change closed. Now: `dashboard.month_remaining` is `lang/pl/ui.php:267` (plan: 274), `feature_month_title` is `:1217` (plan: 1234), the two Month Remaining warnings are `:1159-1160` (plan: 1171-1172). `year_total(_hint)` `:674-675`, `deviation` `:664` and `even_annual_remaining` `:667` still match. All code anchors outside `lang/` match (`MonthItemDeviation`, `FixedChargeToPay`, `CollectedCalculator`, `MonthPlanController` `year_totals`, `MonthPlanTable` and `MonthPlanItemRow` ranges). `dashboard.month_remaining` is still unreferenced in `resources/js` and `app`.
- **Fix**: Update the four numbers in the „Code places” section; S-49 re-checks anchors anyway.
- **Decision**: FIXED — the four numbers in plan.md (lines 43-45, 332, 378, 386) updated to `:1159-1160`, `:1217`, `:267`.

### F4 — _Avoid_ list of Month Remaining lacks the „until S-49” qualifier for „Pozostało w miesiącu”

- **Severity**: 👁 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: context/foundation/glossary.md:94
- **Detail**: The entry adds „Pozostało w miesiącu” to _Avoid_ at once, while the welcome page title still uses it until S-49 (`lang/pl/ui.php:1217`, `Welcome.vue:37`) and `dashboard.month_remaining` still holds it (`:267`). „Zostało” has the qualifier „(from S-49)” and „Odchylenie” in Month Plan has one; this term has it only in the body sentence. `AGENTS.md` says never to use an _Avoid_ term, so a 1.8.0 slice (S-62…S-65) could read the line as a ban on text that is still live. No test parses the glossary, so nothing breaks.
- **Fix**: Add „(the welcome page title until S-49)” after „Pozostało w miesiącu” in the _Avoid_ line.
- **Decision**: FIXED — qualifier added to the _Avoid_ line (glossary.md:94).
