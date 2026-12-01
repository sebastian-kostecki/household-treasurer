# Agenda and To Pay (S-61) — Plan Brief

> Full plan: `context/changes/agenda-to-pay/plan.md`
> Decision (frame equivalent): `context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md`
> Research (code map): `context/archive/2026-11-30-agenda-to-pay-decision/plan.md`, „Code places for S-61”

## What & Why

The user's pain: „nie widzę co mam jeszcze do zapłacenia w jednym miejscu” (issue #299). S-61 builds ADR-0114. One server reading, To Pay, feeds three surfaces:

- a new „Agenda” page for the current month;
- a „Do zapłaty” measure on the Dashboard;
- the Month Plan badge of a Fixed Charge.

A shortfall of more than 10% of the plan leaves the rest to pay. The slice is release 1.7.0, with a hard date of 2026-12-31.

## Starting Point

The rule, the terms and the code map exist; no code reads To Pay yet. The Month Plan marks a Fixed Charge „Zapłacone” after its first positive operation (`MonthItemDeviation::isSettled`), so Ubezpieczenia na życie with 56,95 of 135,14 reads as paid. `MonthToSpend` already holds the plan, the net actual and the Rhythm of every line, so the new reading needs no query.

## Desired End State

„Agenda” sits in the menu after „Plan miesiąca” with shortcut 5. It lists „Do zapłaty” (e.g. „zapłacone 56,95 · do zapłaty 78,19”), then „Zapłacone”, with the total. Names link to that month's Operations, and „Niezatwierdzony” shows while the plan is a Proposal. The Dashboard shows the same total beside „Do wydania” with „Agenda →”. The Month Plan badge agrees with Agenda, and an edited Fixed Charge row has no paid badge until saved. Every amount, To Spend and MCP stay equal to the grosz.

## Key Decisions Made

| Decision | Choice | Why (1 sentence) | Source |
| --- | --- | --- | --- |
| Rule | To Pay = P − max(0, A) when 10 × (P − A) > P, else 0; one rule for Agenda, tile and badge | Two screens must not disagree about one charge | Frame (ADR-0114) |
| Month and Budget | Current month of the App Day year's Budget in execution, never the session year | Same reading and absence as the To Spend tile | Frame (ADR-0114) |
| TS copy | None; an edited Fixed Charge row hides the paid badge (`isPlanEditedSinceRead`), except a row change mode raised to its actual amount | `.ai/rules/month-calculators.md`: readings stay on the server; raising to the actual never changes a paid state | Frame + Research + Plan review |
| Menu place | After „Plan miesiąca”, shortcut 5; Konta…Raporty move to 6–9, E2E updated | Month matters stand together | Plan |
| Unapproved Proposal | „Niezatwierdzony” on the tile and on Agenda | A lowered Proposal must not pass unnoticed, and it matches „Do wydania” | Plan |
| Dashboard tile | Second measure of the existing StatPanel (4 of 4) with „Agenda →” | Reuses StatPanel and puts the two month numbers side by side, as S-53 will | Plan |
| Agenda lines | „Do zapłaty” group first, then „Zapłacone”, Month Plan order; name links to that month's Operations | What is still to pay comes first, and one click shows what was paid | Plan |
| Unreadable typed plan | Counts as edited (no paid badge) | Same as `yearStale`; the ADR says „differs from the plan the server read” | Plan |

## Scope

**In scope:**
- `FixedChargeToPay` (arithmetic) and `MonthToPay` (month reading)
- `is_settled` of a Fixed Charge via To Pay
- the edited-row badge rule
- the Agenda page, route and prop, plus its menu entry
- the Dashboard measure
- three kitchen sinks: Agenda new, Dashboard and Month Plan extended
- guards and tests
- removal of the „not in the code” markers, and path rules

**Out of scope:**
- To Spend, Deviation, Proposal rule or any amount (FR-018)
- MCP changes
- planned purchases or overdue (F-13 / S-62)
- label renames (F-11)
- the Dashboard redesign (S-53)
- the deploy date

## Architecture / Approach

`CurrentMonthReading::forUser(user, AppDay::today())` gives `MonthToSpend`, and `MonthToPay::of()` loops its Fixed Charge lines through `FixedChargeToPay`. The same object feeds `AgendaController` and `DashboardController`, so the totals are one number. `MonthPlanItemRow` passes plan and actual into `MonthItemDeviation::isSettled`, which delegates Fixed Charges to `FixedChargeToPay::isPaid`. The client only groups, formats and hides the badge on an edited row.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. To Pay reading and the server badge | Arithmetic, month reading, `is_settled` via To Pay | An existing badge test encodes the old rule and must change on purpose |
| 2. No paid badge on an edited row | `planEdited` in `monthItemStatus`, Month Plan sink states | The raised-row exception must not turn into a TS copy of the rule |
| 3. The Agenda page | Route, prop, page, menu at 5, sink, tests | Shifting shortcuts 5–8 changes the user's habits and two E2E specs |
| 4. „Do zapłaty” on the Dashboard | Second measure with „Niezatwierdzony” and „Agenda →” | Four columns at md squeeze the To Spend label |
| 5. Documents, rules, gate | Markers gone, path rules, full gate | Sloppy or PostgreSQL-only failures late before the hard date |

**Prerequisites:** F-12 done (ADR-0114, glossary), on `development` at `1c60a8cd` or later.
**Estimated effort:** ~3–4 sessions across 5 phases.

## Open Risks & Assumptions

- Hard date 2026-12-31: the last deploy day is still the user's open question (roadmap Open Question 7).
- A lowered Proposal (P = last month's partial payment) reads „Zapłacone” until the user corrects the plan. This is accepted in ADR-0114, and „Niezatwierdzony” signals it.
- Ninth menu item: the sidebar, the palette and the landing preview must fit nine entries; checked in the sidebar sink.

## Success Criteria (Summary)

- With December figures, Agenda, the Dashboard and the Month Plan agree: Kredyt and Czesne paid, six charges „do zapłaty”, total 1 337,87.
- Ubezpieczenia na życie with 56,95 of 135,14 reads „zapłacone 56,95 · do zapłaty 78,19” on Agenda and „do zapłaty” on the Month Plan, while To Spend counts 56,95.
- Every other amount and the MCP answers are unchanged to the grosz.
