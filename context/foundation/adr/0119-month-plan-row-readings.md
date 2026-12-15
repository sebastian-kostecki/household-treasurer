# A Month Plan row reads what is left in words

A Month Plan expense row shows „Zatwierdzony”, „Plan”, „Faktycznie” and a signed „Odchylenie” (actual − plan). „Artykuły spożywcze” with plan 2 700 and 1 311,43 spent reads a green −1 388,57, so the User has to read a sign and a colour to learn how much is left. The caption under the name is Year after the Month, which counts the whole plan of this month: on a Fixed Charge it can read „zostaje 0,00” (issue #310) although the bill is not paid. Month Remaining is not on the page, but its name „Pozostało w miesiącu” is too close to „Pozostały limit” and to „zostało” (ADR-0116). PRD v4 FR-017 and Open Question 2 leave the row to this decision (issue #308, F-10), and ADR-0118 leaves to it how a row shows a Planned Purchase. S-49 builds the row, in release 1.9.0. Decided on 2026-12-14.

„Zostało”. A „Zostało” column stands in place of „Odchylenie”, with one header for both type sections. A cell carries its own words when it is not a plain amount. On a Running and an Even Annual item it is plan − actual as a plain amount with no tone, so no expense is green. When the actual amount exceeds the plan it reads „ponad o X”. A Running item over plan stays `destructive` with the „ponad plan” badge.

Even Annual and the year. A month over plan while the year is within it reads „ponad o X” with no tone and no badge. `destructive` and „ponad plan” stand only when Execution of the year exceeds Current Plan: the over-plan rule of the glossary does not change, and the Dashboard notice reads the same one. A month within plan while the year is over it reads the plain amount (plan − actual) in `destructive` with „ponad plan”, as today (ADR-0092).

Caption under the name. It is the Available Limit, in current and future months only:

- Running and Fixed Charge: „Pozostały limit X”;
- Even Annual: „Pozostały limit X na Y mies.”, in place of „zostało X na Y mies.”;
- income: „Do zrealizowania X” (ADR-0116).

A negative X is shown as in the „Pozostały limit” of the Budget. An Irregular item keeps „zebrane X” in every month, past months included (ADR-0073). A row without a Budget Line (a Category from outside the Budget) has no limit caption, so it never reads „Pozostały limit 0,00”. A past month shows the Month Summary card and the rows, as today: its rows read „Zostało” by the same rules and have no limit caption.

Year after the Month. It shows only in the total row of a type section. It merges into the new section total of S-49 as the line „W roku po tym miesiącu X z Y · zostaje Z / ponad rok o Z / ponad plan roczny o Z”, still in the current month only. It leaves the row caption and the separate „Razem w roku” row. The section total sums Plan and Faktycznie over all the rows of the section: rows in a collapsed group or in the collapsed idle section, archived rows and rows outside the plan included. It is the plain sum of the plans, so it can differ from „Dochody” and „Wydatki” in the stat panel, which are the To Spend breakdown: there a paid Fixed Charge or a received income counts the actual amount, Running and Even Annual the greater of plan and actual, and Irregular the plan plus the surplus. Neither number changes. The section total does not sum „Zostało”, because its meaning differs by Rhythm.

Approved amount. The „Zatwierdzony” column goes. When the Current Month Plan differs from the Approved Month Plan, the „Plan” cell shows the arrow of ADR-0060 and, below the amount, „zatw. X” in `muted-foreground`. When the two are equal, before the approval and in a Proposal, nothing shows. In change mode the arrow compares the value of the field, as ADR-0060 says. The colours, the tooltip and the `aria-label` of the arrow stay.

Month Remaining. Its Polish UI name is „pozostałość miesiąca”. The entry and Import warnings keep their wording, the title „Pozostało w miesiącu” of the welcome page becomes „Pozostałość miesiąca”, the unused key `dashboard.month_remaining` goes in S-49, and „Pozostało w miesiącu” is _Avoid_. Month Remaining never shows on the Month Plan, so „Zostało” of a row cannot be taken for it.

Fixed Charge in „Zostało”.

- „ponad o X” in `destructive` when the actual amount exceeds the plan (the over-plan rule as today).
- „do zapłaty X” while To Pay is above 0 (ADR-0114, the 10% rule), in every month. A closed month keeps the words and the amount, beside „niezapłacone” in the Status column.
- While the typed plan differs from the plan the server read, no „do zapłaty”: the cell is empty until the save, as the badge is (ADR-0114). „ponad o X” follows the typed plan, as „ponad plan” does.
- Empty otherwise. The Status column stays as today („Zapłacone” when paid, nothing for a plan of 0).
- In an open month an unpaid Fixed Charge therefore reads „do zapłaty” twice, in the Status column and in „Zostało”: the badge is the state, „Zostało” the amount that goes with it. The repeat is kept on purpose, as „ponad plan” stands beside „ponad o X” on a Running item; S-49 does not drop either one without a new decision.

Irregular in „Zostało”. The first case that matches wins:

1. a booked surplus above 0: „nadwyżka X” in `destructive`, with „ponad plan” (the rule as today);
2. an expected surplus Y above 0 from unbought Planned Purchases: „nadwyżka ok. Y” in `warning`, which keeps its meaning of within bounds and not booked. Y is defined by ADR-0118: X = max(0, Collected at the start of the month + Irregular Rate − actual amount so far), Y = max(0, unbought purchases − X);
3. a bill covered from Collected, K above 0: „z zebranych K”. K = min(Collected at the start of the month, max(0, actual amount − Irregular Rate)). It is a new derived reading, equal to max(0, Collected at the start of the month − Collected at its end);
4. otherwise the cell is empty.

Income in „Zostało”. „—” before the first inflow. After it „brakuje X” when the actual amount is below the plan, „ponad o X” in `success` when it is above, and empty when they are equal.

Group rows leave „Zostało” empty, as they leave „Odchylenie” today (ADR-0079).

Planned Purchase in the row. On a Running and an Even Annual item the „Plan” cell has a second line „w tym zakupy X” in `muted-foreground`, with „ok.” when any of the purchases is approximate. X is the purchase part of the item in an approved month, or the purchases the Proposal added; the line shows when X > 0. The ⓘ lists the purchases. „Zostało” counts the whole plan, purchases included. On an Irregular item a purchase shows only through „nadwyżka ok. Y” and the ⓘ. When both lines apply, „zatw. X” comes before „w tym zakupy”. S-49 lays out the two-line cell at 390 px. This is the row of 1.9.0: in 1.8.0 the Month Plan shows purchases as ADR-0118 and PRD v4 FR-017 have it.

Examples. The plans are those of December 2026, the spending is illustrative.

- „Artykuły spożywcze” (Running): plan 2 700, actual 1 311,43, Current Plan 36 000, Execution January–November 33 000. Today the row reads a green „−1 388,57” and „W roku 35 700,00 z 36 000,00 · zostaje 300,00”. It will read „1 388,57” under „Zostało” and „Pozostały limit 1 688,57”.
- „Paliwo” (Running): approved 200, plan raised to 236,50, actual 236,50. The „Plan” cell reads „236,50 ↑ / zatw. 200,00” and „Zostało” 0,00. At a plan of 200 the cell would read „ponad o 36,50” in `destructive`.
- „Wyposażenie” (Even Annual): Current Plan 4 800, Execution January–November 3 900, December plan 400, actual 616,67. The row reads „ponad o 216,67” with no tone and „Pozostały limit 283,33 na 1 mies.”. With Execution January–November 4 600 and actual 300 the year is over plan, and the row reads „100,00” in `destructive` with „ponad plan” and „Pozostały limit −100,00 na 1 mies.”.
- „Czynsz” (Fixed Charge): plan 972,36, unpaid, reads „do zapłaty 972,36”.
- „Prąd” (Irregular): rate 150, Collected at the start 450, bill 520, reads „z zebranych 370,00” with the caption „zebrane 80,00”.
- „Eksploatacja auta” (Irregular): rate 150, Collected 100, bill 400, reads „nadwyżka 150,00” in `destructive`.
- „Sebastian” (income): plan 6 205,20. Before the inflow „—”; with 6 405,20 received „ponad o 200,00” in `success`; with 5 900,00 „brakuje 305,20”.
- „Pralka, ok. 2 500” in December on „Wyposażenie” (actual 120): the plan reads „2 900,00 ⓘ / w tym zakupy ok. 2 500,00”, „Zostało” 2 780,00 and the caption „Pozostały limit 780,00 na 1 mies.”. The month has more left than the year, because the annual plan does not expect the purchase (ADR-0118).
- The same purchase on „Elektronika i AGD” taken as Irregular (rate 0, Collected 600) reads „nadwyżka ok. 1 900,00” in `warning` with the caption „zebrane 600,00”.

Relation to other ADRs. Supersedes the „Zatwierdzony” column and the Month Plan layout part of ADR-0060; its arrow stays. Amends ADR-0066 and ADR-0072 (the caption of an Even Annual item), ADR-0062 (the arrow no longer stands in a „Zatwierdzony” column) and ADR-0079 (the empty cells of a group row). Supersedes in part ADR-0092: the tone table of the row and its four-amount layout; the tone of the past-month summary card stays. Amends ADR-0118: from S-49 „nadwyżka ok. Y” stands in „Zostało”, not after „zebrane X”. Completes ADR-0116 (the name of Month Remaining, which it left to F-10) and ADR-0118 (the purchase in the row). The To Pay rule of ADR-0114 and the popover of ADR-0117 do not change.

Consequences. S-49 builds the row in release 1.9.0 and changes no amount: apart from the Planned Purchase readings of ADR-0118, every number in it is a reading the code computes today, or a sum or difference of such readings, and equals today's to the grosz (PRD v4 FR-018). The over-plan rules, To Spend, To Pay, Collected, Available Limit, Month Remaining, the Dashboard notices and the MCP fields stay as they are, and no colour token or colour meaning is added. Left to S-49, with no new rule: the To Spend formula with its amounts, the meaning of a column by click or tap (`ui/popover`, ADR-0117), the layout below `xl` and the kitchen-sink states. Until S-49 merges, the glossary marks the new wording of the row „from S-49”.

We rejected:

- „Zostało” as a caption under „Faktycznie” in place of a column: what is left could not be read down one column;
- `warning` or `destructive` for an Even Annual month overrun within the year: the row and the Dashboard notice would follow two rules, and nothing is exceeded;
- keeping Year after the Month in the caption: beside a row it reads as what is left of the month („zostaje 0,00”);
- removing Year after the Month, or showing it in a popover: it is the only check whether the year closes with the plan of this month;
- the arrow without „zatw. X”: it tells the direction, not the approved amount;
- „zapas miesiąca” and „limit miesiąca” for Month Remaining: new words, where the only warnings that show it already say „pozostałość miesiąca”;
- an empty „Zostało” on a Fixed Charge and an Irregular item: the row would not say what is still to be paid or where the money came from;
- the ⓘ only, or a sub-row per purchase: the first hides that „Zostało” includes the purchase, the second makes the table longer;
- a signed income column: two ways of reading one table.
