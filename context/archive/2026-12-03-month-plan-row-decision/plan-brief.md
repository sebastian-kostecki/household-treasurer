# What a Month Plan Row Shows — Plan Brief

> Full plan: `context/changes/month-plan-row-decision/plan.md`

## What & Why

A new ADR-0119 decides what a Month Plan row shows, before S-49 rebuilds it in release 1.9.0. It changes ADR-0060. It answers PRD v4 Open Question 2: the name of Month Remaining, the Even Annual month overrun, and where Year after the Month stays. It also fixes how a Planned Purchase shows in the row. `AGENTS.md` requires the glossary and an ADR before a recorded reading changes. This is foundation F-10 (#308).

## Starting Point

An expense row today has these columns: Rytm, „Zatwierdzony”, Plan, Faktycznie, a signed „Odchylenie” (a green −1 388,57 for Artykuły spożywcze) and Status. The caption under the name is Year after the Month („W roku … z … · zostaje 0,00”). Month Remaining („Pozostało w miesiącu”) is not on the page at all. It shows only in the past-month warnings and on the landing page.

## Desired End State

ADR-0119 and the glossary describe the row S-49 will build, with examples on the user's December 2026 plan:
- a „Zostało” column that reads in words;
- the caption as the Available Limit;
- the year check only in the section total;
- „zatw. X” at the plan instead of a column;
- „w tym zakupy ok. X” for a purchase.

The PRD, the roadmap and the design-system page agree with the ADR. S-49 can be planned with no product question left.

## Key Decisions Made

| Decision | Choice | Why (1 sentence) |
| --- | --- | --- |
| Running / Even Annual | „Zostało” column in place of „Odchylenie”: plan − actual, „ponad o X” over plan, no green | Read down one column with no sign; matches #310 |
| Even Annual month overrun, year within plan | „ponad o X” with no colour; red only when the year is over plan, also on a month within plan | Row and Dashboard notice keep one rule; no new colour meaning |
| Caption under the name | Available Limit: „Pozostały limit X”, Even Annual „… na Y mies.”, Irregular „zebrane X” (past months too), income „Do zrealizowania X”; none on a row without a Budget Line | One year remainder across Budget, Dashboard and Month Plan; the misleading „zostaje 0,00” goes |
| Year after the Month | Only in the section total: „W roku po tym miesiącu X z Y · zostaje Z” | Keeps the only „will the year close with this month's plan” check, without noise in rows; the section sum is the plain plan sum, not the stat panel's To Spend breakdown |
| Approved amount | „Zatwierdzony” column goes; arrow + „zatw. X” under the plan only when they differ | Visible without a tap, only where something changed |
| Month Remaining name | „pozostałość miesiąca”; „Pozostało w miesiącu” to _Avoid_ | Already the wording of the only warnings that show it |
| Fixed Charge / Irregular | „do zapłaty X” (To Pay); Irregular „nadwyżka X” › „nadwyżka ok. Y” › „z zebranych K” | Each row says what is still due or where the money came from (#310); „do zapłaty” is hidden while the plan is typed, like the badge |
| Income | „—” before inflow, then „brakuje X” / „ponad o X” (success) | One way of reading the whole table |
| Planned Purchase in the row | Second line „w tym zakupy ok. X” at the plan + ⓘ list; Irregular via „nadwyżka ok. Y” in `warning` | Shows that „Zostało” includes the washing machine; warns before the bill |

## Scope

**In scope:**
- ADR-0119;
- the glossary entries Month Plan, Month Remaining, Year after the Month, Available Limit, Rhythm, To Pay and Planned Purchase;
- notes in ADRs 0060, 0062, 0066, 0072, 0079, 0092, 0116 and 0118;
- the `.month-plan-grid` bullet and the `success`, `destructive` and `warning` uses in `design-system.md`;
- PRD v4 (FR-017, F-10, S-49, Open Question 2);
- the roadmap (F-10, S-49, Open Question 2);
- a code map for S-49.

**Out of scope:**
- any code, copy or test (S-49);
- arithmetic and over-plan rules;
- MCP fields;
- new colour tokens;
- the To Spend formula, column hints and phone layout (S-49);
- editing GitHub issues.

## Architecture / Approach

The plan follows the F-12 and F-13 decision changes: ADR and glossary first, then the documents that cite them. Changed glossary entries mark the new wording „from S-49 (ADR-0119)”, so the glossary still describes the code until S-49 merges. Every figure in the new row is a reading the code already computes, or the difference of two of them:
- −deviation;
- To Pay;
- Available Limit;
- Collected and surplus („z zebranych” is Collected start − end);
- Year after the Month.

S-49 can therefore keep every amount equal to today's to the grosz.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. ADR-0119 and the glossary | The eight decisions with worked examples; glossary, older ADRs and design system in step | A detail decided without a question (Irregular order, one „Zostało” header) does not match the user's reading |
| 2. PRD v4, roadmap, hand-off to S-49 | Open Question 2 resolved, F-10/S-49 text aligned, S-49 code map | S-49 text in the PRD and roadmap drifts from the ADR |

**Prerequisites:** F-13 done (ADR-0118, archived 2026-12-03).
**Estimated effort:** about 1 session, 2 phases, documents only.

## Open Risks & Assumptions

- Some details were decided in planning without a question. The user confirms them in Phase 1:
  - one column header „Zostało” for both sections;
  - the Irregular cell order;
  - the caption only for current and future months;
  - the section total summing Plan and Faktycznie only;
  - an empty Fixed Charge cell while its plan is typed, and „do zapłaty X” kept in a closed month;
  - red for a month within plan when the year is over plan;
  - no limit caption on a row without a Budget Line.
- The two-line Plan cell („zatw. X” + „w tym zakupy”) must fit at 390 px. S-49 designs it, and ADR-0119 only fixes the order.
- Decision 8 depends on the purchase part S-62 adds to the Month Plan item and on the S-63 ⓘ. S-49 waits for S-63, as the roadmap already says.

## Success Criteria (Summary)

- The user reads ADR-0119 and recognises each of the nine answers in their own December figures.
- S-49 can be planned from ADR-0119 and the code map without asking a product question.
- No amount, rule or MCP field changes until S-49, and then every amount equals today's reading.
