# Agenda and To Pay of a Fixed Charge — Plan Brief

> Full plan: `context/changes/agenda-to-pay-decision/plan.md`

## What & Why

Foundation F-12 of M-6 writes the decision that S-61 builds before 2026-12-31: a new ADR-0114 and the glossary entries **Agenda** and **To Pay**. The user's pain is „nie widzę co mam jeszcze do zapłacenia w jednym miejscu”. ADR-0104 removed the old Agenda, so `AGENTS.md` requires a new glossary entry and ADR before any code.

## Starting Point

There is no Agenda in the glossary or the code. The Month Plan already shows a Fixed Charge as „Zapłacone” after its first positive operation (`MonthItemDeviation::isSettled`), the same switch To Spend uses. So Ubezpieczenia na życie (plan 135,14, 56,95 paid for one of two people) reads as paid.

## Desired End State

ADR-0114 and the glossary define To Pay: plan − max(0, paid) while the month's operations paid less than the plan by more than 10% of it, otherwise 0. Agenda is the current month's list of Fixed Charges with To Pay and the month's total, also on a Dashboard tile. The Month Plan badge reads the same To Pay. To Spend, Deviation, the MCP connector and every amount stay as today. PRD v4 and the roadmap say „do zapłaty” instead of „czeka” for bills.

## Key Decisions Made

| Decision | Choice | Why (1 sentence) |
| --- | --- | --- |
| Month Plan badge vs Agenda | One rule: the Fixed Charge badge follows To Pay | Two screens must not say „Zapłacone” and „do zapłaty 78,19” about the same charge. |
| To Spend and Deviation | Unchanged (first positive operation) | They are amounts, and FR-018 keeps every amount equal to the grosz. |
| When the glossary gets the term | Now, in F-12, with a sentence in `AGENTS.md` | Matches the roadmap and the App Day precedent; F-13 extends the term before S-61 merges. |
| Name | To Pay / „do zapłaty”, „zapłacone” (amount), „Zapłacone” (state) | Pairs with To Spend / „do wydania”; „do zapłaty” and „Zapłacone” are today's Month Plan badge labels (`lang/pl/ui.php:561,616`); „czeka” already means income not received. |
| Threshold arithmetic | To Pay = P − max(0, A) when 10 × (P − A) > P, else 0 | Exactly 10% short counts as paid, a net refund never lifts To Pay above the plan, plan 0 never waits. |
| Month and items | Current month (App Day), the items To Spend reads, no reading without a plan | Same set and same absence as the To Spend tile, so the two never disagree on which charges exist. |
| Editing the plan | A row whose typed plan differs from the saved plan has no paid badge until it is saved or approved (also after „Ustaw plan na wydatki” and the raise on entering change mode) | The badge never shows a stale reading, and no TS copy is needed (`.ai/rules/month-calculators.md`). |

## Scope

**In scope:**
- ADR-0114 with rule, Agenda, badge, examples on the user's figures, relations and consequences for S-61
- Glossary entries To Pay and Agenda; To Pay in the _Avoid_ of To Spend
- One sentence in `AGENTS.md`; trailing notes in ADR-0104 and ADR-0019
- PRD v4 and roadmap wording („do zapłaty”), Open Question 5 resolved for bills
- A checked list of code places for S-61

**Out of scope:**
- Any code, test, translation or README change (S-61)
- Planned purchases, overdue, the purchase half of the totals (F-13)
- Restoring ADR 0017–0022 or any stored, dated record
- The final one-name pass (F-11 / S-51)

## Architecture / Approach

Decision first, then the documents that point at it. Phase 1 writes ADR-0114 in the style of ADR-0109 and ADR-0113 (labelled paragraphs, worked examples, „We rejected:”) and the glossary entries. Phase 2 aligns PRD v4 and the roadmap and records the code map. All checks are `grep` on documents.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. ADR-0114 and the glossary | The rule, the page, the badge, the terms | The glossary runs ahead of the code until S-61 merges |
| 2. PRD v4 and the roadmap say „do zapłaty”, hand-off to S-61 | Product documents on the decided name, code map for S-61 | Missing a „waiting” mention that a later plan reads |

**Prerequisites:** none (F-12 has no prerequisites).
**Estimated effort:** one short session, two phases, documents only.

## Open Risks & Assumptions

- S-61 must land before 2026-12-31. Until then the glossary describes Agenda and To Pay that the code does not have yet, which was accepted on 2026-11-30; `AGENTS.md` and both entries say so until S-61 merges.
- Before approval the Proposal of a Fixed Charge is the previous month's paid amount (ADR-0066), so a partly paid month lowers the next Proposal and To Pay reads against it; the User corrects it before approval (impl-review F2).
- The badge change makes a partly paid Fixed Charge read „do zapłaty” on the Month Plan where it read „Zapłacone”. That is intended, but S-61 must show it in the kitchen sink.
- F-11 may rename „do zapłaty” / „Zapłacone”; ADR-0114 states that S-51 renames everywhere at once.

## Success Criteria (Summary)

- From ADR-0114 alone, a reader answers what Agenda, the Month Plan badge and To Spend say for Ubezpieczenia with 56,95 of 135,14 paid: „zapłacone 56,95 · do zapłaty 78,19”, „do zapłaty”, 56,95.
- The glossary, `AGENTS.md`, PRD v4 and the roadmap use To Pay / „do zapłaty” for bills, and none brings back the old Agenda rules.
