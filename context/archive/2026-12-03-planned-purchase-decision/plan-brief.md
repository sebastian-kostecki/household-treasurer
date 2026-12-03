# Planned Purchase — Plan Brief

> Full plan: `context/changes/planned-purchase-decision/plan.md`

## What & Why

Foundation F-13 of M-6 (issue #347) writes the decision that S-62…S-65 build in release 1.8.0: a new ADR-0118 and the glossary entry **Planned Purchase**. A Planned Purchase is a one-off purchase with a month, a description, an expense Category and an exact or „ok.” amount, which the Month Plan Proposal of its month reads. The user's need is „listy zakupowej … chce aby inne widoki to wykorzystywały”. The area touches the removed Agenda / Cash Expectation designs (ADR-0104), so `AGENTS.md` requires the entry and the ADR before code.

## Starting Point

The code has no per-Category record for a future month. The Proposal is computed live:
- Running copies the previous month.
- Fixed Charge proposes the last paid amount.
- Even Annual and Irregular take floor(annual plan / 12).

An extra amount in a Running month therefore returns every month after it. A Fixed Charge counts one bill, both in To Spend and in To Pay.

## Desired End State

ADR-0118 and the glossary decide how a purchase acts on:
- the Proposal, for each Rhythm;
- an Irregular Category, against Collected;
- a month whose plan is approved, through the questions;
- „Kupione” and overdue.

The ADR carries worked examples on the user's numbers. PRD v4 and the roadmap say the same, Open Questions 4 and 5 are closed, and S-62…S-65 start from a code map. With no purchase, every amount stays equal to the grosz.

## Key Decisions Made

| Decision | Choice | Why (1 sentence) |
| --- | --- | --- |
| Name | Planned Purchase; UI „zakup”, „Planowane zakupy”, „zaległy zakup” | Matches the „zakupy ok. Y” and „Kupione” already written, and is short enough for totals and the tile. |
| Which Rhythms | Running, Even Annual, Irregular; never a Fixed Charge | On a Fixed Charge the purchase would show twice on Agenda and drop out of To Spend once the bill is paid. |
| Running copy | The next Proposal copies the month minus the purchases that amount contains (in-plan month when approved, its Proposal's purchases otherwise), never below 0 | A one-off Grill of 600 must not become a monthly plan; this needs no new column. |
| Even Annual and the year signal | The purchase goes on top of the month's share; year readings unchanged | No year rule changes; the overrun shows in the purchase month, and the annual plan is the user's to raise. |
| Irregular expected bill | „zebrane X · nadwyżka ok. Y” with X = Collected at the start of the purchase month + its rate − actual so far | It matches the surplus To Spend will count when the bill is paid. |
| Edit in an approved month | Ask about the difference („Zmienić plan o +150?”); a Category change = remove + add | One rule: the Current Month Plan changes only after a „tak”, and stays in step with the purchase. |
| „Kupione” before its month | Moves the purchase to the month of buying and leaves the old Proposal | One step; June does not reserve money already spent in May, and FR-008's „same month” holds. |

Decided without a question, open to correction in review:
- an in-plan month on the purchase (which month's plan holds its amount), so moving, early „Kupione” and overdue keep the Running copy right;
- the Rhythm of the purchase month decides, including after a later change, archive or merge;
- totals at full amounts, „ok.” when any amount is approximate;
- a new purchase starts in the current month or later.

## Scope

**In scope:**
- ADR-0118 and the glossary entry Planned Purchase (marked not in the code yet).
- One sentence in `AGENTS.md`; amendment lines in ADR-0066, 0114 and 0104.
- PRD v4 (FR-005, FR-006, FR-008, Business Logic, Open Questions 4 and 5), roadmap (F-13, S-63…S-65, Open Questions) and development-directions row 38.
- The code map for S-62…S-65.

**Out of scope:**
- Any code, migration, test or translation (S-62…S-65).
- Changes to To Pay, To Spend, Collected, Year after the Month or MCP.
- The Month Plan row layout (F-10).
- Recurring purchases or purchases on a Fixed Charge.
- Settlement in Import.

## Architecture / Approach

The decision first: ADR-0118, the glossary, `AGENTS.md` and the amendment notes. Then the PRD, the roadmap and the hand-off. This follows the F-12 change (ADR-0114). The ADR's worked examples become the test cases of S-62…S-65.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. ADR-0118 and the glossary | The rules, examples and the term; AGENTS.md and older ADRs point at it | A rule decided without a question (in-plan month, Rhythm change) that the user reads differently |
| 2. PRD v4, roadmap, hand-off | Product documents match the ADR; S-62…S-65 start from a code map | FR-005 loses Fixed Charge, which the PRD's Socratic round did not consider |

**Prerequisites:** F-12 done (ADR-0114, Agenda in code since S-61).
**Estimated effort:** one session, two document commits.

## Open Risks & Assumptions

- The Irregular „zebrane” for a future month assumes no other bill before it; a bill in between changes the number shown.
- Removing Fixed Charge from FR-005 narrows what the PRD promised; a bill with a one-off extra (wpisowe) is typed into the month plan, as today.
- The Running copy subtracts from the plan as it stands, so a hand-changed month gives a smaller copy (900 → 300).

## Success Criteria (Summary)

- From ADR-0118 alone, a reader of S-63 gets three answers: July for Dom after a June Grill of 600 is 400; Opony in March read „zebrane ok. 750 · nadwyżka ok. 850”; wpisowe cannot go on Czesne.
- PRD v4, the roadmap and the glossary say the same thing as the ADR.
- With no purchase, nothing the app shows changes.
