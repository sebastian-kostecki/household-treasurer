# One Polish UI name per concept

PRD v4 FR-012 asks for one Polish name per concept in every view and message, and its Open Question 1 asks which names (issue #309; this decision is F-11, the renaming of the views is S-51). The issue points at a consistency table of a UX review that was never committed and was later removed; a draft decision of 2026-11-23, never committed either, is re-decided here on 2026-12-01. Today one Dashboard shows „Realizacja” both as the Budget phase and as an executed amount, the dialog „Dodaj dochód” ends in the toast „Przychód zapisany.”, and the views say „Transfer własny” where the toasts say „Przelew własny”.

Rule. In the UI each concept below has one Polish name. The names in „Replaces” are not used for that concept.

| # | Concept (glossary term) | Polish UI name | Replaces | Views |
| --- | --- | --- | --- | --- |
| 1 | Actual amount of the month (Execution of a Category from operations dated in the month) | „Faktycznie”, in both sections | „Wydane”; „Wpłynęło” as a column (it stays the income badge) | Month Plan, Month Summary |
| 2 | Executed amount of the year or a period (Execution) | „Wykonanie” | „Realizacja” and „Zrealizowano” as an amount; „Kwota” as the Reports column | Dashboard, Budget, Reports |
| 3 | Execution as a percent of Current Plan | „% planu” | „Wykonanie” as a percent; „Postęp” („Postęp roku” stays Year Elapsed) | Dashboard, Budget |
| 4 | Year remainder (Available Limit; income: Current Plan − Execution) | „Pozostały limit” (expense), „Do zrealizowania” (income) | „Pozostało” as the year remainder, „Roczny limit kategorii”, „Dostępny limit” | Dashboard, Budget, entry dialogs |
| 5 | Income (type) | „Przychody / przychód” | „Dochody / dochód” (also „Planowane dochody”, „Suma dochodów”, „Kategoria dochodowa”, „dochody − wydatki − odkładanie”) | every view, toast and message |
| 6 | Budget phase | draft: „szkic” / „w szkicu”; execution: „realizacja” („Realizacja”, „w realizacji”, „Rozpocznij realizację”, toast „Realizacja budżetu rozpoczęta.”) | „Budżet w przygotowaniu”; „wykonanie budżetu”, „w wykonaniu”, „rozpocznij jego wykonanie”, „rozpoczęciu wykonania” | Budget, Dashboard, Reports, Import, toasts, MCP message |
| 7 | Own Transfer | „Transfer własny” | „Przelew własny” | Operations, Import, reconciliation, toasts |
| 8 | Capital Movement | „Ruch kapitału” | „Ruch kapitałowy” | Operations, Import, Term Deposits, toasts |
| 9 | Spendable Liquidity | „Płynność dysponowalna”, caption „konta, bez lokat” | — | Dashboard, Accounts |
| 10 | Total funds | „Łączne środki”, caption „konta i lokaty” | „z lokatami” | Dashboard, Accounts, Term Deposits |
| 11 | Set-aside (and Draw) | noun „Odkładanie / dobieranie”; the switch stays „Odkładam \| Dobieram”; Default Set-aside Percent „Domyślne odkładanie”, „% planowanych przychodów” | „Odkładam / dobieram” as a name, „Domyślne odkładam”, „jako odkładam” | Month Plan, Month Summary, Settings |
| 12 | Fixed Charge | „stała opłata / stałe opłaty”; the To Pay total of a month „stałe opłaty do zapłaty” | „rachunki” for Fixed Charges („rachunki wg faktu”, „rachunki do zapłaty”) | Month Plan, Agenda, Dashboard tile (S-53) |
| 13 | Counterparty | „Nadawca / odbiorca” | „kontrahent” | Operations, entry dialogs, Import mapping |
| 14 | Going to the Budget | „Przejdź do budżetu” (lower case, also „Przejdź do budżetu :year”) | „Otwórz budżet”, „Otwórz budżet na rok :year”, „Przejdź do Budżetu” | Dashboard, Agenda, Month Plan, Reports, Import |
| 15 | Current Plan | „Plan bieżący” | „Plan aktualny”, „Aktualny plan” | Budget, Dashboard, Category Merge |
| 16 | Month Result in the Month Summary | „Wynik” | „Faktycznie (Wynik)” | Month Summary |
| 17 | Sum of the visible rows of the Dashboard Accounts panel (ADR-0043), not Spendable Liquidity | „Suma kont” | „Łączna płynność” | Dashboard |

Row 17 is not Spendable Liquidity: the footer sums the rows the panel shows, which leave archived Accounts out, while Spendable Liquidity includes them and an Account can be archived with a balance (ADR-0043). It is named like its neighbour „Suma lokat”.

Unchanged:

- the Month Plan family („Plan”, „Zatwierdzony”, „Końcowy”, „propozycja” / „niezatwierdzony”);
- To Pay „do zapłaty” / „Zapłacone” (ADR-0114);
- the draft column „Plan” and the Category form fields „Planowana kwota” / „Limit” (a draft has one plan);
- the Import file-format column labels (BNP „Nadawca / odbiorca”), which name columns of the bank file, not the concept.

The Month Plan row readings (Month Remaining, Year after the Month and their copy) are not decided here; they belong to F-10.

Examples:

- the header of the Dashboard expense table changes from „Plan bieżący | Realizacja | Pozostało | Wykonanie” to „Plan bieżący | Wykonanie | Pozostały limit | % planu”; for Artykuły spożywcze in 2026 the row reads 36 000,00 | 32 640,29 | 3 359,71 | 91%, and the income table reads „Do zrealizowania” in place of „Pozostały limit”;
- the formula caption reads „przychody − wydatki − odkładanie”: in December 2026, 11 884,01 − 11 139,88 − 500,00 = 244,13 of To Spend;
- the tile of S-53 reads „Stałe opłaty do zapłaty 3 404,88” on 1 December 2026;
- the toast reads „Transfer własny usunięty.”

Relation to other ADRs. This amends the names stated in ADR-0038, ADR-0043, ADR-0044, ADR-0045, ADR-0050, ADR-0079, ADR-0084 and ADR-0093; their decisions stay. ADR-0066 keeps the Rhythm names. ADR-0114 keeps „do zapłaty” / „Zapłacone”. ADR-0097 and ADR-0099 already say „Przychody”. ADR-0051 already says „konta i lokaty”.

Consequences. The glossary entries carry the names. No rule, prop, token, calculation or MCP field changes now. S-51 changes `lang/pl/ui.php`, `lang/pl.json`, the string assertions in the tests, `.ai/rules/js.md`, `.ai/rules/js-month-plan.md`, `.ai/rules/js-operations.md`, `context/foundation/design-system.md` and `README.pl.md`, starting from the code map in the plan of change `one-ui-name-per-concept`; the „Replaces” column is its search list. The Dashboard has one remainder header for both types, so S-51 splits it by type. S-53 builds its tile with „Stałe opłaty do zapłaty”. The unused keys `dashboard.execution_title`, `dashboard.initial_plan`, `dashboard.month_remaining`, `budget.remaining` and `budget.month_income` are for S-51 to remove or rename.

We rejected:

- „Płynność dysponowalna” for the Accounts footer (two different amounts could stand under one name on one Dashboard);
- the footer showing Spendable Liquidity (it would stop matching its visible rows, which ADR-0043 rejected);
- „Wydane” / „Wpłynęło” for the month (one value under two names by section, and „Wpłynęło” is the income badge);
- „Dochody” (the user chose „Przychody”);
- „Wykonanie %” and „Postęp” for the percent (a near-twin of the amount column, and a collision with „Postęp roku”);
- „wykonanie” for the phase (it collides with the amount);
- „Pozostało” for the year remainder (it collides with „Pozostało w miesiącu” and with „Zostało” of F-10, and is already _Avoid_ for To Spend and Year Result);
- „Do planu” for the income remainder (a new phrase that reads oddly when over plan);
- „Odkładam / dobieram” as a name (a verb inside a formula);
- „Rachunki do zapłaty” as an exception (a second name for Fixed Charges and a second meaning of „rachunek”);
- „Kontrahent” (the user keeps the descriptive „Nadawca / odbiorca”).

Amended by ADR-0119: Month Remaining is „pozostałość miesiąca”, and the Month Plan row column is „Zostało”.
