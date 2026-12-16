# Planned Purchase

The User has no place for what is still to be bought: „nie widzę co mam jeszcze do zapłacenia w jednym miejscu, potrzbuje czegos w rodzaju tez listy zakupowej - czyli określam przyblizoną datę (np. miesiac) - tresc zakupu, kategorie oraz dokladną lub przybliżoną kwotę - chce aby inne widoki to wykorzystywały” (PRD v4, Problem Statement; issue #347; FR-003 to FR-010). ADR-0104 says that a return to dated records starts with a new glossary entry and a new ADR, and „a Category with a due month” is _Avoid_. Two rules in the code shape the answer: a Running Proposal copies the previous month, so a one-off amount in one month would return in every later month; and a Fixed Charge counts one bill, in To Spend by its actual amount from the first positive operation and in To Pay against its plan (ADR-0114). Decided on 2026-12-03.

Name. A Planned Purchase is a one-off purchase planned for a month. Polish UI copy: „zakup” / „zakupy” in lines and totals, „Planowane zakupy” as the list heading, „zaległy zakup” for an overdue one, „Kupione” for bought, „ok.” for an approximate amount.

Record. A Planned Purchase has a month (year and month, no day), a description, an expense Category, an amount in Minor units (> 0) and a mark that the amount is approximate. It also has its in-plan month and in-plan amount (empty, or the month whose plan holds it and how much of it that plan holds) and a bought state with an optional link to one Financial Operation. It is private per User. A new Planned Purchase takes the current month (App Day, ADR-0103) or a later one, with no horizon limit. A purchase in a year without a Budget in execution (none, or a draft) waits, marked „brak budżetu RRRR”, and enters the Proposal once that Budget is in execution. Several purchases of one Category and month add up in the Proposal, in the Irregular expected bill and in the totals.

Rhythms. A Planned Purchase can sit only on an expense Category whose Rhythm in the purchase month is Running, Even Annual or Irregular. It cannot sit on a Fixed Charge: a one-off extra on a bill is typed into the plan of that month, as today. The Rhythm of the purchase month decides, also after a later change:

- the Category becomes a Fixed Charge in that month: the purchase stays on the list, enters no Proposal, and Agenda asks for another Category;
- the Category becomes Irregular or stops being Irregular: the purchase follows the new Rhythm;
- the Budget Line is archived before the first day of the purchase month: the purchase stays on the list and enters no Proposal, as such lines leave Proposals (ADR-0063);
- a Category Merge: the purchases of the source pass to the target, and the Rhythm of the target decides; the purchase parts of merged Month Plan items add up.

Category. A purchase joins its Category to the Budget in execution of its year, as the first use of a Category does; a waiting purchase joins it when that Budget goes into execution. A Category with a Planned Purchase cannot be deleted or change its type.

In-plan. Two records, because a purchase can change or disappear while a plan keeps its money.

- The Month Plan item stores its purchase part: how much of its amount comes from purchases. Only an approval and a „tak” change it, so it survives the purchase being edited, moved, deleted or given another Category.
- The purchase stores its in-plan month and in-plan amount, which the questions read.
- At approval, with P the proposed amount, S the purchases the Proposal added and V the approved amount, the purchase part is min(S, max(0, V − (P − S))): an amount typed lower is read as cutting the purchases first. Several purchases fill the part in the order they were added; one that gets nothing has no in-plan month.
- „Tak” to „Dodać do planu?” adds the amount to the purchase part and sets both in-plan fields. „Tak” to „Zdjąć z planu?” lowers the plan and the part by the in-plan amount, never below 0, and clears both fields. „Tak” to „Zmienić plan o ±D?” moves the plan, the part and the in-plan amount by D.
- After „nie”, and when the in-plan month is past (no question, as a past plan cannot change), the plan, the part and the in-plan fields stay.
- A hand change of the plan in change mode leaves the part as it is.
- An Irregular item has a purchase part of 0, and its approval sets no in-plan month. When a Category becomes Irregular, a part already stored stays and no question removes it.

Proposal. On a Running or Even Annual Category the Proposal of a month adds the sum of that month's purchases of the Category, bought or not, to the amount its Rhythm gives. A purchase marked „Kupione” stays in the Proposal of its month, so a month approved after the buying still plans it; only an early buy leaves a month, by moving.

- Running copy. The Running Proposal copies the amount of the source month minus the purchases that amount contains, never below 0, and then adds the purchases of its own month. An approved source month contains the purchase part of its item. A source month that is still a Proposal contains the purchases that Proposal added. A past month never approved is no source, as today: the amount is then floor(Current Plan / 12) plus the purchases. January copies December of the previous Budget in execution by the same rules.
- Even Annual. The Proposal of the purchase month adds the purchases on top of floor(Current Plan / 12), December the remainder. Year after the Month, „zostało X na Y mies.” and the over-plan rule of Even Annual stay as they are, so the overrun shows in the purchase month. The annual plan is the User's to raise in the Budget; the year signal does not expect purchases (PRD v4, Open Question 4: no).
- Fixed Charge. It takes no purchase, and its Proposal rule does not change. Where it falls back to copying the source month (no last paid amount), the copy subtracts the contained purchases as the Running copy does.
- The „where from” hint (ADR-0117) names the purchases in the proposed amount and, for a Running copy, the subtraction.

Irregular. The plan of an Irregular item stays the Irregular Rate, and the purchases of the month show as an expected bill: „zebrane X · nadwyżka ok. Y”. In Minor units, with C the Collected at the start of the purchase month (from the chain of ADR-0073, future months counted without operations), R the Irregular Rate of that month, A its actual amount so far and S the sum of the unbought purchases of that Category and month:

- X = max(0, C + R − A);
- Y = max(0, S − X).

Two limits of this reading are accepted. C counts no purchase of an earlier future month, so two purchases in a row can each rely on the same money. A bill already paid for a purchase not yet marked „Kupione” is in A while the purchase is still in S, so the surplus reads too high until it is marked.

The Irregular Rate and Collected do not change. To Spend feels a surplus only at payment, as today.

Approved month. The Approved Month Plan never changes. The Current Month Plan changes only after „tak”.

- Adding a purchase to an approved month, or moving one into it, asks „Dodać do planu?”. „Tak” raises the Current Month Plan of the Category by the amount.
- Moving or deleting a purchase that is in the plan asks „Zdjąć z planu?”. „Tak” lowers the plan of the in-plan month by the in-plan amount, never below 0.
- Changing the amount of a purchase in the plan asks „Zmienić plan o ±D?” for the difference D between the new amount and the in-plan amount.
- Changing the Category of a purchase in the plan asks „Zdjąć z planu?” on the old Category and „Dodać do planu?” on the new one.
- None of these questions is asked on an Irregular Category.
- When the in-plan month is past, no question is asked; nothing about it changes. „Nie” changes nothing either.

Bought and overdue.

- „Kupione” before the purchase month moves the purchase to the month of buying (the month of the App Day), with an optional link to one Financial Operation of that Category in that month. The purchase leaves the Proposal of its former month and enters that of the month of buying. If the former month is approved with the purchase in its plan, Agenda asks „Zdjąć z planu?”; if the month of buying is approved, it asks „Dodać do planu?”, as for any move (not on Irregular).
- „Kupione” in the purchase month, or later for an overdue purchase, keeps its month. The link offers operations of that Category from the purchase month through the current month.
- A purchase not bought when its month ends is overdue („zaległy zakup”) until it is moved, marked bought or deleted. The Proposal of the next month ignores it until it is moved.
- Deleting the linked operation drops only the link, and the purchase stays bought. A Category change of the operation keeps the link (PRD v4 FR-008).
- Whether „Kupione” can be undone is not decided here; the plan of S-65 decides it.
- Import and the operation dialogs say nothing about purchases (PRD v4 FR-019).

Agenda. The unbought purchases of the current month stand beside the Fixed Charges, with two totals: „stałe opłaty do zapłaty X · zakupy ok. Y” (PRD v4 FR-007; the name of the first total is in ADR-0116). The overdue purchases stand on top, and Agenda also lists the purchases of later months, with no horizon limit. The purchase list shows also without a Budget in execution, when there is no Fixed Charge reading. Y is the sum of the unbought purchases of the current month at their full amounts, Irregular ones and those of an archived Category included. A purchase whose Category became a Fixed Charge is listed but not summed, as the bill is already in X. „ok.” shows when any amount in the sum is approximate.

What does not change. With no Planned Purchase every amount is equal to the grosz to what it is without this ADR (PRD v4 FR-018). To Pay, the To Spend rule of each Rhythm, Collected, Year after the Month, the MCP connector and Import stay as they are. A purchase moves To Spend only through the plan amount it adds (Running, Even Annual) or through the surplus at payment (Irregular). Everything that reads the Proposal shows the new amounts without naming purchases: To Spend before approval (`MonthToSpend`), the To Spend warnings on an entry and in Import (`EntryToSpendInputs`), the Dashboard and the MCP `MonthPlanTool` and `MonthToSpendTool`, the MCP cash write (`RecordCashOperation`) and the approval itself. Their rules and code stay as they are.

Examples.

- „Dom” (Running) plans 400 and has „Grill, czerwiec, 600”. June proposes 400 + 600 = 1 000. July proposes 400, whether June is approved or still a Proposal. If the User typed 400 when approving June, its purchase part is 0 and July proposes 400. If June is approved at 1 000 and Grill is then deleted with „nie”, the part stays 600 and July proposes 400. If the User had changed an approved June to 900, July proposes 900 − 600 = 300.
- The same Grill, not bought in an approved June, is moved to August on 3 July. No question is asked, as June is past: June keeps 1 000 and June keeps its purchase part of 600, so the July Proposal stays 400. August proposes 400 + 600 = 1 000.
- „Pralka, czerwiec, ok. 2 500” on „Elektronika i AGD” (Even Annual, 3 000 a year). The June Proposal is 250 + 2 500 = 2 750. With 250 spent in each month from January to May, the June row reads, while June is the current month, „W roku 1 250 + 2 750 = 4 000 z 3 000 · ponad rok o 1 000”. July proposes 250.
- PRD v4 US-02: no purchase exists, the June 2027 plan is not approved and the User adds „Pralka, czerwiec 2027, Elektronika i AGD, ok. 2 500”. With „Elektronika i AGD” Running or Even Annual in June 2027, the June 2027 Proposal is 2 500 higher on it with the purchase as its source, the purchase is on the June list, and after „Kupione” with the 2 389,00 operation it leaves the list.
- „Opony, marzec 2027, ok. 1 600” on „Eksploatacja auta” (Irregular). Collected is 300 at the end of December 2026, the 2027 Budget is in execution with an annual plan of 1 800, so the Irregular Rate is 150, and January and February have no bills. Collected at the start of March is 300 + 150 + 150 = 600, so March reads „zebrane ok. 750 · nadwyżka ok. 850” (X = 600 + 150 − 0 = 750, Y = 1 600 − 750 = 850). The plan stays 150. While the 2027 Budget is still a draft, the purchase waits as „brak budżetu 2027”.
- Wpisowe of 500 on „Czesne” (Fixed Charge) in September is refused as a Planned Purchase. The User types 500 more into the September plan.
- December is approved and „Dom” has 1 000, with Grill (600) in the plan. Changing Grill to 750 asks „Zmienić plan o +150?”. Deleting it instead asks „Zdjąć z planu?”, and „tak” leaves 400.
- Pralka planned for June is bought on 20 May for 2 389: it moves to May, links the May operation and leaves the June Proposal for the May one.
- June is not approved, „Dom” 400 and Grill 600. Grill is bought on 1 June: June still proposes 1 000, and July 400.
- Agenda with the 1 337,87 of Fixed Charges to pay (PRD v4 US-01) and „Grill, ok. 600” in the month reads „stałe opłaty do zapłaty 1 337,87 · zakupy ok. 600”.

Relation to other ADRs. Amends ADR-0033 and ADR-0066: the Running Proposal no longer copies the source amount as it is, but subtracts the purchases it contains; the Proposals of Fixed Charge, Even Annual and Irregular keep their rules, with Even Annual purchases added on top. ADR-0062: the raise in change mode is unaffected; „tak” writes the Current Month Plan as „Zapisz zmiany” does. ADR-0073: Collected is unchanged, and the expected bill reads it. ADR-0104: a Planned Purchase is not a Cash Expectation (no day, no settlement in Import), and the rules of ADR 0017–0022 stay out. ADR-0114: Agenda is extended with the purchases and a second total; To Pay is unchanged, because no purchase sits on a Fixed Charge. ADR-0117: the „where from” hint gains the purchases. ADR-0104 rejected marks in place for terms that were never built. A Planned Purchase is instead a decision with slices that build it (S-62 to S-65, release 1.8.0), so until S-62 merges, `AGENTS.md` and the glossary entry say that the code does not have the term yet.

Consequences.

- S-62: the record, with a nullable in-plan month and amount, and the purchase part on the Month Plan item (0 by default), both in the snapshot; the Category rules (join, no delete, no type change); the Agenda list and totals; backup and restore with snapshot version 14 (older versions restore with no purchases); the rollback refusing while any purchase exists (PRD v4 FR-010). S-62 removes the „not in the code yet” marks.
- S-63: the Proposal, the Running copy, the „where from” hint, the Irregular expected bill, the ⓘ on the Month Plan, and the amount invariants on PostgreSQL with and without purchases.
- S-64: the questions in an approved month.
- S-65: „Kupione”, the early move, the link and overdue purchases.
- F-10: how a Month Plan row shows a purchase.

We rejected:

- purchases on a Fixed Charge, with the To Pay and To Spend rules unchanged or changed: a double count on Agenda (in the Fixed Charges and in the purchases), and the purchase leaves To Spend after the bill is paid;
- a bought purchase leaving the Proposal of its month: a month approved after the buying would plan 400 and read the planned 600 as over plan;
- a Running copy without the subtraction: a one-off purchase becomes a monthly plan;
- subtracting the purchases as they are now, with no purchase part on the item: a deleted or edited purchase would return in, or vanish from, every later month;
- a separate contribution record per purchase and item: more than the readings need;
- Year after the Month expecting future purchases, or Even Annual purchases inside the annual plan: they change a year rule or the Even Annual formula;
- today's Collected for the expected bill: it overstates the surplus and disagrees with To Spend at payment;
- editing a purchase in the plan without asking, or never adjusting the plan: the first changes the Current Month Plan without a „tak”, the second leaves the plan out of step with the purchase;
- „Kupione” only in the purchase month, or a bought purchase kept in a later month: two steps, or a broken PRD v4 FR-008;
- „planowany zakup” everywhere, and „wydatek planowany”: too long for totals and the Dashboard tile, or confused with the Month Plan.

Amended by ADR-0119: from S-49 the „Plan” cell of a Running or Even Annual row shows „w tym zakupy X”, and „nadwyżka ok. Y” stands under „Zostało”, not after „zebrane X”.
