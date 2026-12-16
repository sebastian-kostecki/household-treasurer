# Planned Purchase List (S-62) — Plan Brief

> Full plan: `context/changes/planned-purchase-list/plan.md`
> Decision (frame equivalent): `context/foundation/adr/0118-planned-purchase.md`

## What & Why

The user's pain: „nie widzę co mam jeszcze do zapłacenia w jednym miejscu, potrzebuję czegoś w rodzaju listy zakupowej” (issue #347). S-62 builds the Planned Purchase record of ADR-0118 and lists it on Agenda. The current month's purchases stand beside the Fixed Charges with two totals, and later months are listed with no horizon limit. It is the first slice of 1.8.0 that writes new records, so backup, restore and a refusing rollback come with it.

## Starting Point

Agenda (S-61) reads only the Fixed Charges of the App Day month and shows nothing without a Budget in execution. No purchase record, month input or purchase-aware Category rule exists. Snapshot version 13. Rollback is an image swap plus `migrate:rollback`, with one precedent of a `down()` that refuses (`sheet_year`).

## Desired End State

„Dodaj zakup” on Agenda opens a dialog: what, a month and year, an expense Category (no Fixed Charges), the amount and „ok.”. The summary reads „Stałe opłaty do zapłaty 1 337,87 · Zakupy ok. 800”. „Pralka, czerwiec 2027” stands under „Planowane zakupy” with „brak budżetu 2027” while 2027 is a draft. An unbought purchase of a past month stands on top as „zaległy zakup”. A Category with a purchase cannot be deleted or change type, a merge moves its purchases, and starting 2027 joins their Categories. `user:backup` writes version 14, and `migrate:rollback` refuses while purchases exist. With no purchase, every amount is unchanged to the grosz.

## Key Decisions Made

| Decision | Choice | Why (1 sentence) | Source |
| --- | --- | --- | --- |
| Domain rules | Record, Rhythms, Category join and lock, Agenda totals as in ADR-0118 | Decided in F-13; the plan does not reopen them | Frame (ADR-0118) |
| Agenda layout | A: one column. Summary with two totals, then overdue, „Do zapłaty”, the month's purchases, „Zapłacone”, then „Planowane zakupy” by month | Everything visible at once, one layout for phone and desktop, fewest states | Plan |
| Month input | A native month select plus a year field, defaulting to the App Day month | Same in every browser and by keyboard; the year has no limit | Plan |
| Record scope | Full ADR record now; `bought_on` and the operation link stay empty until S-65 | One migration and one snapshot format (v14) for all of 1.8.0 | Plan |
| Overdue in S-62 | Shown on top as „zaległy zakup” with edit (move) and delete; S-65 adds „Kupione” | No purchase disappears from view when its month ends | Plan |
| Dashboard | Unchanged; S-53 builds the month tile with both totals | No work done twice, as on the roadmap | Plan |
| Category choice | Active expense Categories whose current Rhythm is not a Fixed Charge; the server checks `rhythmIn` for the month | Rhythm changes only from the current month, so future months read the latest entry | Research |
| Fixed Charge later | The purchase stays listed with „wybierz inną kategorię” and is left out of Y | ADR-0118 „Rhythms” and „Agenda” | Frame |
| Rollback | One migration; its `down()` refuses while a purchase exists and otherwise drops the table and the part column; new runbook section | FR-010: no purchase is lost; two migrations could roll back halfway | Frame + Research + plan review |
| Glossary marker | Narrowed to the parts built in S-63…S-65 rather than removed | The glossary describes only what the code has | Plan |

## Scope

**In scope:**
- the `planned_purchases` table and `month_plan_items.purchase_part_minor_units`, in one migration with a refusing `down()`
- the model and Category rules: lock, merge, unload, join at start of execution and on Category restore
- reset and account deletion
- snapshot v14
- store, update and delete with validation
- the `AgendaPurchases` reading and props
- the page, row and dialog, kitchen sinks, E2E keyboard test
- glossary, `AGENTS.md`, path rules, runbook, CHANGELOG

**Out of scope:**
- the Proposal, hint, Irregular expected bill and Month Plan ⓘ (S-63)
- approved-month questions (S-64)
- „Kupione” and the operation link (S-65)
- the Dashboard tile (S-53)
- MCP, Import and operation dialogs

## Architecture / Approach

A `PlannedPurchase` model is written by three Actions behind `PlannedPurchaseController`. The Actions join the Category to the Budget in execution of the purchase year, as a first use does. `AgendaPurchases::forUser(user, AppDay::today())` groups the unbought purchases into overdue, current and later months, computes Y with its „ok.” flag, and marks Fixed Charge and „brak budżetu”. `AgendaController` sends it beside the unchanged To Pay reading. The client only formats. Category rules hook into the existing single points: `CategoryTypeChange::lockedIds`, `MergeCategories`, `StartBudgetExecution`, `UnloadBudgetSheet`, `ResetUserData`.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. Record and data rules | One migration with a refusing `down()`, model, Category lock, merge, join at start, reset | A merge or unload path that misses the new foreign key |
| 2. Snapshot v14 and runbook | Backup/restore with Category and operation maps, v13 compatibility, rollback section | Restore order: purchases need maps that today are local or absent |
| 3. Writing over HTTP | Validation, Policy, Actions with the join, routes | Join on an archived line throws; must be skipped |
| 4. Agenda reading | Groups, Y with „ok.”, „brak budżetu”, Fixed Charge mark, props + types | Y must leave out Fixed Charge purchases but keep archived ones |
| 5. Agenda page | Layout A, row, dialog, delete, kitchen sinks, E2E | Page without a Budget must still show purchases |
| 6. Documents and gate | Glossary, `AGENTS.md`, rules, CHANGELOG, full gate on PostgreSQL | FR-018 regression caught only by the full invariant run |

**Prerequisites:** F-13 done (ADR-0118, archived 2026-12-03) and S-61 done (Agenda), on `development` at `d3314101` or later.
**Estimated effort:** ~4–5 sessions across 6 phases.

## Open Risks & Assumptions

- S-62 merges into `development` but ships only with S-63…S-65 in 1.8.0. A purchase made locally before S-63 does not yet change any Proposal.
- The in-plan fields, the purchase part, `bought_on` and the link exist with no writer in S-62 code. If S-64 or S-65 needs another column, snapshot 14 changes before release, which is acceptable while 1.8.0 is unreleased.
- A rollback that refuses until purchases are deleted is closer to the CHANGELOG's „Major” wording than to „Minor”. PRD v4 FR-010 settles it as minor because no purchase is lost.
- Once no purchase exists, the rollback drops the purchase parts of Month Plan items. After a later upgrade the Running copy would no longer subtract those purchases.
- S-65 has to extend the runbook's way back, because a bought purchase may not be listed on Agenda for deletion.

## Success Criteria (Summary)

- With the December figures and „Grill, ok. 600”, Agenda reads „Stałe opłaty do zapłaty 1 337,87 · Zakupy ok. 600”, and every other amount and MCP answer is unchanged to the grosz.
- „Pralka, czerwiec 2027, ok. 2 500” is listed with „brak budżetu 2027” until 2027 starts, and then its Category has a 2027 line.
- A v14 backup restores the purchases, a v13 backup still restores, and `migrate:rollback` refuses while any purchase exists.
