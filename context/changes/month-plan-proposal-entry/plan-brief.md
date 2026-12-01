# Month Plan Proposal entry and the approval bar (S-50) — Plan Brief

> Full plan: `context/changes/month-plan-proposal-entry/plan.md`

## What & Why

In a Month Plan Proposal, Enter should move to the next amount field. The user should see where each proposed amount comes from and by when to approve. Approval should happen only by clicking „Zatwierdź” in a sticky bar with the live To Spend (S-50, #311, FR-013, release 1.7.0). Approval cannot be undone, so this protects the January 2027 approval and every later one.

## Starting Point

Enter approves the plan today (PRD v4 Open Question 3, read from the code):
- The whole Month Plan is one `<Form>`, and „Zatwierdź” in the title row is its only submit button.
- The browser's implicit submission clicks that button from any amount field.
- In change mode the same rule clicks „Zapisz zmiany”.

What else is there today:
- The sticky bar exists only in change mode and has no To Spend.
- The server knows the source of each proposed amount but does not send it.
- The deadline appears only on the Dashboard.

## Desired End State

- Enter walks the amount fields in screen order, skipping hidden ones, and never submits, in both modes.
- An approvable Proposal shows a sticky bar: „Zatwierdź do 31.01, 23:59” · „Do wydania 244,13 zł” (live) · [✓ Zatwierdź]. „Zatwierdź” leaves the title row.
- The change-mode bar also shows the live „Do wydania”.
- Every proposed amount has an ⓘ that opens a popover such as:
  - „Ostatnio zapłacone w grudniu 2026: 1 559,66 zł”
  - „Jak w planie grudnia 2026”
  - „Plan roczny 4 800,00 zł ÷ 12”
  - „Nie było w planie grudnia 2026” (a 0 because the line is missing from the source month)

## Key Decisions Made

| Decision | Choice | Why (1 sentence) |
| --- | --- | --- |
| Enter on the last field | Does nothing; Enter never submits | Two quick Enters must never approve an irreversible plan. |
| Enter in change mode | Same rule as the Proposal | One rule for the same field; saving only by clicking „Zapisz zmiany”. |
| „Where from” form | ⓘ per row with a Popover (tap, click, focus) | Rows keep their layout, it works on a phone (ADR-0088 rejects tooltip-only), and S-63 adds purchases to the same popover. |
| Source data | New props `proposal_source` per row and `set_aside_source`, from the server | Exceptions (Fixed Charge without a payment, January without a match) cannot be derived in the browser. |
| Deadline | In the bar, from the server's `approve_by` (ADR-0109) | Deadline, amount and decision stay on screen together while scrolling. |
| Title row | No „Zatwierdź” | FR-013 says „only” in the bar; one brand button per view (ADR-0042). |
| Change-mode bar | Also shows the live „Do wydania” | One component in two modes, and the effect of a change is visible while scrolling. |
| Regression test | Playwright `@gate` spec, red first, approval request intercepted | Only a real browser shows implicit submission; interception keeps the red run from approving for real. |
| Record | ADR-0116, amending ADR-0042:7 | The bar and the approval place are a recorded design decision. |

## Scope

**In scope:**
- Form-level Enter handling in both modes.
- The source of each proposed amount and `approve_by` in the props (PHP + TS).
- `MonthPlanEditBar` in `approve` / `change` modes with To Spend.
- The Popover ⓘ; kitchen sink states, UI guards, design-system page, rule, ADR-0116.
- The gate spec.

**Out of scope:**
- Shift+Enter or arrow navigation, Enter focusing „Zatwierdź”.
- Purchases in the ⓘ (S-63).
- Any change to proposed amounts or approval rules.
- ⓘ in an approved plan.
- The MCP answer.
- The Dashboard notice.

## Architecture / Approach

**Server.** `MonthPlanProposal::proposedAmount` returns its branch as a `ProposalSource` next to the amount (`last_paid`, `previous_month` from `approved` or `proposal`, `annual_share`, `not_in_previous_month`). `MonthPlanReading` carries it, `MonthPlanItemRow` and the controller expose it, and the controller adds `approve_by` for an approvable month.

**Browser.**
- One `keydown` listener on the form prevents implicit submission and moves the focus, using a pure helper in `lib/`.
- `MonthPlanEditBar` takes a mode and the live To Spend the page already computes.
- `MonthPlanProposalSource` renders the popover from a pure text function.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. Enter never submits | ADR-0116, a red→green gate spec, the Enter handler in both modes | The red run must not approve the e2e user's plan for real (interception). |
| 2. Source and deadline from the server | `proposal_source`, `set_aside_source`, `approve_by` with Pest and `assertInertia` on PostgreSQL | Any change to a proposed amount; the MCP answer gaining a field. |
| 3. Approval bar and ⓘ | The bar in two modes, „Zatwierdź” only in the bar, popover ⓘ, sink, guards, docs, screenshots | Negative To Spend readable on the `primary` bar; a 390 px bar covering the last row; a new button without `type="button"` becoming a submit that approves (the gate spec counts exactly one submit). |

**Prerequisites:** none (S-50 is independent in M-6). Phase 1 can merge alone as the protective fix before the January approval.
**Estimated effort:** about 3 sessions, one per phase.

## Open Risks & Assumptions

- ADR number 0116 may be claimed by F-11 in parallel; check before writing.
- The shadcn-vue Popover generator must work in the repo. If it does not, the implementer stops and asks instead of hand-writing `ui/`.
- An aborted, intercepted approval request must not raise a `pageerror` in the gate spec; otherwise the spec fulfills it with an error response.
- The local e2e database persists between runs: one leaked approval of the e2e user's current month breaks the spec's precondition until the database is reseeded. The spec checks the precondition first and says so.

## Success Criteria (Summary)

- Pressing Enter anywhere in the Month Plan never approves or saves; the gate spec proves it on every merge.
- The user approves a Proposal only by clicking „Zatwierdź” in the bar, seeing the deadline and the live „Do wydania” next to it.
- Every proposed amount explains its source in one sentence, on desktop and on a phone.
