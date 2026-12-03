# Agenda and To Pay of a Fixed Charge

The User cannot see in one place what is still to be paid: „nie widzę co mam jeszcze do zapłacenia w jednym miejscu” (issue #299, PRD v4 FR-001 and FR-002). ADR-0104 removed the old Agenda and says that a return starts with a new glossary entry and a new ADR. The Month Plan has a paid badge, „Zapłacone”, but it shows it on a Fixed Charge after the first operation with a positive amount. Ubezpieczenia na życie, plan 135,14 with 56,95 paid for one of two people, therefore shows as paid while the second payment is still to be made. Decided on 2026-11-30.

Rule. To Pay is a reading of one Fixed Charge in one month, in Minor units, never stored. Its inputs are the plan P of the month (Current Month Plan, or the Proposal before approval) and the paid amount A: the Execution of its Budget Line from operations dated in the month, refunds netted. To Pay = P − max(0, A) when 10 × (P − A) > P, otherwise 0. So a shortfall of at most 10% of P counts as paid, a shortfall of exactly 10% included, and To Pay is never above P. A net refund (A < 0) counts as nothing paid. Plan 0 never has To Pay, and an overpayment (A ≥ P) is paid. The state is „do zapłaty” when To Pay > 0 and „Zapłacone” when To Pay = 0 and A > 0; there is no state when P = 0 and A ≤ 0. The month's To Pay total is the sum of To Pay over its Fixed Charges. Items are the Fixed Charges of the month by the Rhythm of that month, out of the set that To Spend reads: Budget Lines with a plan amount or with operations in the month, archived ones included as To Spend includes them. A month without a plan (state `none`: a past month without an approved plan) has no reading, as To Spend has none.

Lowered Proposal. Before approval P is the Proposal, and the Proposal of a Fixed Charge is the amount paid in the previous month (ADR-0066). After a partly paid month the next Proposal is therefore lowered to the partial amount, and To Pay reads against it. The User corrects such a Proposal before approving it. This ADR does not change the Proposal rule, because that would change amounts (FR-018); a change belongs to a separate decision.

Agenda. A page for the current month (App Day, ADR-0103) of the Budget of the current year in execution, independent of the session Budget year. It lists the Fixed Charges of the month that have a state and shows the month's To Pay total. A line reads „zapłacone A · do zapłaty T” when 0 < A and T (its To Pay) > 0, „do zapłaty P” when nothing is paid, and „Zapłacone” when paid. Agenda stores nothing and changes nothing. When the year of the App Day has no Budget in execution (none, or still a draft), there is no reading and Agenda shows why instead of the list; the current month of a Budget in execution always reads its plan or its Proposal. It is reached from the sidebar and the ⌘K palette through `useAppViews` (ADR-0055); its place in that order is the choice of S-61. A simple Dashboard tile shows the same total and leads to Agenda; it is absent when there is no reading, like the To Spend tile. Whether the tile and Agenda mark a total read from an unapproved Proposal, as the To Spend tile does with „Niezatwierdzony”, is the choice of S-61. The total on the tile and on Agenda are equal to the grosz (PRD v4, non-functional requirements). Polish UI copy: „Agenda”, „do zapłaty”, „zapłacone” (the amount on a line), „Zapłacone” (the state, today's badge label).

Month Plan badge. The badge of a Fixed Charge („Zapłacone” / „do zapłaty”, „niezapłacone” in a closed month) follows To Pay in every month, not the first operation with a positive amount. Its labels do not change. „Ponad plan” still wins over it. The income badge („czeka” / „nie wpłynęło”) does not change. The badge is computed on the server. While the plan is edited (an editable Proposal or change mode), a Fixed Charge row whose typed plan differs from the plan the server read shows neither „Zapłacone” nor „do zapłaty” until the plan is saved („Zapisz zmiany”) or approved („Zatwierdź”). This includes rows changed by „Ustaw plan na wydatki” (ADR-0062). One exception: a row that change mode raised to its actual amount on entry, and that still holds that start value, counts as not edited and keeps „Zapłacone”, because a plan equal to a positive paid amount is paid and the User typed nothing (amended 2026-11-30 in the S-61 implementation review; the first wording hid the badge on these rows too). „Ponad plan” from the live reading still shows. A row with the plan the server read keeps the reading of the server. There is no TypeScript copy of the rule (`.ai/rules/month-calculators.md`).

What does not change. To Spend still counts a Fixed Charge at plan until the first operation with a positive amount, then at the actual amount. Deviation, Month Summary, Collected, Execution and every amount stay equal to the grosz (PRD v4 FR-018). The MCP connector keeps its tools and fields. So To Spend and To Pay differ on purpose for a partly paid Fixed Charge: To Spend reads what was spent, To Pay what is still to be paid.

Examples.

- November 2026, Ubezpieczenia na życie: P 135,14, A 56,95, shortfall 78,19 > 13,51, so Agenda reads „zapłacone 56,95 · do zapłaty 78,19” and the Month Plan badge „do zapłaty”, while To Spend counts 56,95.
- Internet, if its plan were 61,00 (production has 60,97): A 60,97, shortfall 0,03 ≤ 6,10, so „Zapłacone”.
- Boundary: P 100,00 with A 90,00 is „Zapłacone”; with A 89,99 it is „do zapłaty 10,01”.
- Net refund: P 100,00 with +100,00 and −100,00 in the month gives A 0, so „do zapłaty 100,00” (before this ADR: „Zapłacone”).
- Lowered Proposal: while December is a Proposal, Ubezpieczenia na życie has P 56,95 (November's payment), so one payment of 56,95 reads „Zapłacone” until the User sets the plan to 135,14.
- December 2026 (PRD v4 US-01, plan approved): Kredyt and Czesne are paid; Czynsz, Ubezpieczenia na życie, Zajęcia pozalekcyjne, Telefony, Internet and Streaming are not. The month's To Pay is 923,07 + 135,14 + 133,70 + 70,00 + 60,97 + 14,99 = 1 337,87.

Relation to other ADRs. Amends ADR-0104: Agenda returns as a new term with a different meaning. Cash Expectation, Settlement candidate and the rules of ADR 0017–0022 stay out (no stored record, no dates, no settlement), and ADR-0019 stays superseded. ADR-0104 rejected marks in place for terms that were never built. To Pay and Agenda are instead a decision with a slice that builds them (S-61, release 1.7.0), so until S-61 merges, `AGENTS.md` and both glossary entries say that the code does not have them yet. ADR-0062: „Ustaw plan na wydatki” and the raise on entering change mode stay; an edited row has no paid badge until it is saved, and a raised row at its start value is not edited. ADR-0066: the To Spend row of its Rhythm table and the Proposal of a Fixed Charge (the last paid amount) are unchanged; this ADR adds a reading beside them. ADR-0103: the current month is the month of the App Day. ADR-0055: the sidebar and the palette take Agenda from the shared list of views.

Consequences. S-61 builds one server reading of To Pay in `app/Support` that feeds Agenda, the tile and `is_settled` of a Fixed Charge (`MonthItemDeviation::isSettled` or its successor; income unchanged). It changes no badge label. It adds:

- an Inertia prop on both sides with an `assertInertia` test;
- an Agenda kitchen sink under `/dev/...` with `npm run check:ui`;
- the Month Plan kitchen sink showing a partly paid Fixed Charge and an edited row without a badge;
- tests at the boundary: exactly 10%, 10% + 1 grosz, net refund, plan 0, overpayment, a lowered Proposal, a year without a Budget in execution.

S-61 also removes the „not in the code yet” markers from `AGENTS.md` and the glossary. F-13 extends Agenda with planned purchases. F-11 / S-51 may rename „do zapłaty” / „Zapłacone” everywhere at once.

We rejected:

- two rules (the Month Plan badge stays on the first operation with a positive amount while Agenda uses 10%): two screens would say opposite things about the same charge;
- a third badge state „częściowo”: a new label before F-11, and more states;
- renaming the badge „Zapłacone” to „opłacony”: a label change before F-11, which owns one name per concept;
- „czeka” / Waiting: „czeka” already means income not received;
- „Unpaid Remainder” / „zostało”: Remainder and „Zostało” are taken (Year Remainder, Month Remaining, F-10);
- changing To Spend to the 10% rule: it changes amounts (FR-018);
- no tolerance: Internet 60,97 against 61,00 would show „do zapłaty 0,03”;
- an ADR-only F-12 with the glossary entry landing in S-61: F-13 extends the term before S-61 merges, and the content would sit in two places.

Amended by ADR-0118: Agenda also lists Planned Purchases with a second total; To Pay is unchanged.
