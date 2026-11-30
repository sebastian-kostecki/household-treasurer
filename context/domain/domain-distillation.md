---
artifact: domain-distillation
created: 2026-11-28
repo_root: /home/sebastian/my-projects/household-treasurer
code_scope: .
head: dd48576f
dirty: none (only context/domain/ untracked, this output)
path_alias: none
documents: 7 requirements (6 read), ~210 narrative (31 read in full, rest by title), 6 reference, 8 engineering (rules only)
previous: none
evidence: context/domain/evidence/
glossary: context/domain/glossary.md
---

# Destylacja domeny: Household Treasurer (Domowy Skarbnik)

## Podsumowanie

Domena to domowy budżet roku: roczny plan według kategorii i jego wykonanie, obok płynności, czyli rzeczywistych pieniędzy na kontach i lokatach. Rdzeń produktu to rozdzielenie tych dwóch perspektyw (`context/foundation/prd-mvp.md:7-10`). Rdzeń ma dwie poddomeny Core: **Budżet roczny i Plan miesiąca** (plan, wykonanie, Do wydania) oraz **Płynność** (konta, lokaty, Own Transfer, Capital Movement). Z 66 terminów Core i Supporting w tabeli **żaden nie jest missing in code**. Siedem z nich istnieje w kodzie tylko pośrednio, jako ciąg znaków, znak kwoty, rekord historii albo komentarz, bez własnego typu. Rozjazd nie leży więc w brakujących pojęciach, tylko w **wielu nazwach jednego pojęcia** i w **kilku ścieżkach zapisu, które omijają regułę pilnowaną gdzie indziej**. Najsilniejsza rozbieżność to D-01: dokumenty mówią, że rok wczytany z arkusza „still sums to its sheet” i że Sheet Account „keeps its balance” (`context/foundation/adr/0089-category-change-of-sheet-operations.md:5`), a usunięcie pojedynczej operacji arkusza (świadomie dozwolone, `adr/0085-sheet-load-of-past-years.md:22`) cofa tylko Execution linii i saldo Sheet Account, więc obie reguły przestają obowiązywać. To kandydat #1 (R-01, status contradicted). Właściciel produktu musi rozstrzygnąć, która z dwóch udokumentowanych reguł ma wygrać.

Rozbieżności według strony naprawy: **kod 3 / dokumentacja 0 / decyzja 6**. Otwartych pytań: **7**.

## Zmiany od poprzedniego przebiegu

Brak poprzedniego raportu: to pierwszy przebieg.

**Rozstrzygnięte po przebiegu (2026-11-28):** Q-01 ma odpowiedź: usuwanie pojedynczej operacji arkusza zostaje. ADR-0113 i słownik (Sheet Account, Sheet Load) mówią teraz, że rok sumuje się do arkusza tylko do pierwszego usunięcia. D-01 dostaje stronę naprawy **docs** i jest zamknięty. R-01 zmienia status z contradicted na enforced, bo kod robi to, co mówią dokumenty. Pozycja #1 rankingu jest rozstrzygnięta; następna w kolejce jest pozycja #2. Reszta raportu opisuje stan sprzed tej decyzji.

## Wszechobecny język

Rodzaje: entity, value, state, operation, measure, policy. Definicje to cytaty z `context/foundation/glossary.md`, chyba że wskazano inne źródło. „Implicit” znaczy, że pojęcie działa w kodzie, ale nie ma własnego typu ani identyfikatora.

### Core: Budżet roczny

| id | termin | rodzaj | definicja (cytat) | źródło | w kodzie (path:line) | inne nazwy w kodzie |
| --- | --- | --- | --- | --- | --- | --- |
| T-01 | Budget | entity | „The User’s plan and execution for one calendar year. At most one Budget per User per year.” | `glossary.md:32` | `app/Models/Budget.php:23` | „Rok budżetu”, „Budżet” |
| T-02 | Budget phase (draft / execution) | state | „Lives in draft, then execution.” | `glossary.md:32` | `app/Enums/BudgetPhase.php:5` | UI „Szkic”, „Budżet w przygotowaniu”, „Realizacja”, „Rozpocznij realizację”, toast „Wykonanie budżetu rozpoczęte.” (`lang/pl/ui.php:250-251`, `lang/pl.json:42`) |
| T-03 | Budget waiting for its year | state | „A Budget in execution of a year later than the current calendar year waits for its year” | `glossary.md:32` | implicit: `resources/js/lib/budget-year-menu.ts:52` (tylko TS) | „od 1.01” |
| T-04 | Budget Line | entity | „One Category in one Budget (ADR-0063). Holds that year's Initial Plan, Current Plan and Execution.” | `glossary.md:52` | `app/Models/BudgetLine.php:39` | `$category` typu BudgetLine (`app/Actions/ManageFinancialOperation.php:268`), `CreateCategory`/`UpdateCategory`, UI „pozycja w budżecie” |
| T-05 | Category | entity | „An income or expense bucket that belongs to the User, one for all years (ADR-0063).” | `glossary.md:56` | `app/Models/Category.php:45` | — |
| T-06 | Initial Plan | value | „frozen when execution starts, held per Budget Line … Immutable afterwards, except that a Category Merge adds…” | `glossary.md:40` | `budget_lines.initial_plan_minor_units` (`database/migrations/2026_09_07_180001_create_categories_table.php:24`) | „Plan początkowy” |
| T-07 | Current Plan | value | „The live planned income amounts and expense limits.” | `glossary.md:44` | `budget_lines.planned_amount_minor_units` (`…create_categories_table.php:23`) | prop `current_plan_minor_units`, „Plan bieżący”, „Plan aktualny”, „Planowana kwota”, „Limit” (`lang/pl/ui.php:260,851,337,339`) |
| T-08 | Execution | measure | „Booked income and expense amounts against a Budget Line in a Budget that has started execution.” | `glossary.md:85` | `budget_lines.execution_minor_units` (`…create_categories_table.php:25`) | „Wykonanie”, na Dashboardzie „Realizacja” (`lang/pl/ui.php:191,220`) |
| T-09 | Available Limit | measure | „Current Plan of an expense Category minus booked expenses. Not cash on Accounts.” | `glossary.md:89` | `app/Support/CategoryExecutionMetrics.php:7` | `remaining_minor_units`, `available_limit_minor_units`, „Pozostało”, „Pozostały limit”, „Dostępny limit”, „Roczny limit kategorii” |
| T-10 | Align | operation | „Sets the Current Plan of one Budget Line in a Budget in execution to max(0, Execution)” | `glossary.md:48` | `app/Http/Controllers/CategoryController.php:120` | „Wyrównaj” |
| T-11 | Join (first use) | operation | „It joins a Budget in execution … at its first use in that year, again with plan 0” | `glossary.md:52` | `app/Actions/JoinBudgetAtFirstUse.php:57` | — |
| T-12 | Planned Balance | measure | „Income Current Plan minus expense Current Plan for one Budget.” | `glossary.md:161` | `app/Support/BudgetPlanSummary.php:60` | „Bilans” |
| T-13 | Budget deficit warning | policy | „ostrzeżenie, jeżeli planowany deficyt nie ma pokrycia w saldach kont” | `prd-mvp.md:155-156` | `app/Support/BudgetDeficitWarning.php:12` | — |
| T-14 | Month Result | measure | „Execution income minus Execution expense for one calendar month” | `glossary.md:165` | `app/Support/BudgetMonthResult.php:9` | `result_minor_units`, „Wynik” |
| T-15 | Year Result | measure | „Execution income minus Execution expense for one Budget year.” | `glossary.md:169` | implicit: `result_minor_units` w trybie roku (`app/Support/PeriodReport.php:125`), ten sam klucz co T-14 | „Wynik roku” (`lang/pl/ui.php:473`) |
| T-16 | Year Elapsed | measure | „The fraction of calendar days of a Budget year that have passed as of an as-of date” | `glossary.md:97` | `app/Support/YearElapsed.php:22` | — |

### Core: Plan miesiąca i Do wydania

| id | termin | rodzaj | definicja (cytat) | źródło | w kodzie (path:line) | inne nazwy w kodzie |
| --- | --- | --- | --- | --- | --- | --- |
| T-17 | Month Plan | entity | „The plan of one calendar month of a Budget in execution, beside the annual Current Plan” | `glossary.md:101` | `app/Models/MonthPlan.php:24` | — |
| T-18 | Proposal | state | „Is either a Proposal (not approved; amounts by Rhythm …) or Approved.” | `glossary.md:101` | implicit: ciąg `'proposal'\|'approved'\|'none'` (`app/Support/MonthPlanReading.php:10`), czwarty stan `'summary'` (`app/Support/MonthPlanProposal.php:125`); `app/Support/MonthPlanProposal.php:21` | „Niezatwierdzony”, „propozycja planu” |
| T-19 | Approved Month Plan | value | „The amounts of a Month Plan frozen at approval, immutable afterwards” | `glossary.md:105` | `month_plan_items.approved_amount_minor_units` (`database/migrations/2026_11_02_091922_create_month_plan_items_table.php:18`) | „Zatwierdzony” |
| T-20 | Current Month Plan | value | „The live amounts of a Month Plan after approval, editable during the month” | `glossary.md:109` | `month_plan_items.current_amount_minor_units` (`…create_month_plan_items_table.php:19`) | `plan_minor_units` (TS), „Plan” |
| T-21 | Rhythm (Fixed Charge, Running, Even Annual, Irregular) | value | „An attribute of an expense Category, held as a history of entries (Rhythm, start month)” | `glossary.md:68` | `app/Enums/Rhythm.php:5-10`, `app/Models/CategoryRhythm.php:33` | dawne `'bill'`, `settled_bill`, klucz UI `kind_column`, „rachunki wg faktu” |
| T-22 | Irregular period | state | „Every Irregular entry starts a Collected period”; „Removing „nieregularna” ends it; marking again starts anew.” | `glossary.md:73,137` | implicit: wiersze `category_rhythms` (`database/migrations/2026_11_10_120000_create_category_rhythms_table.php:16-24`) | — |
| T-23 | Irregular Rate | value | „The amount of an Irregular item in the Month Plan of a month” | `glossary.md:133` | implicit: `app/Support/AnnualPlanShare.php:6-9` (nazwa tylko w komentarzu) | „stawka” |
| T-24 | Collected | measure | „A reading, never stored, of the running total of an Irregular Category” | `glossary.md:137` | `app/Support/CollectedCalculator.php:15` | „zebrane” |
| T-25 | Opening Collected | value | „The amount typed when a Category is marked Irregular (≥ 0, default 0)” | `glossary.md:141` | `category_rhythms.opening_collected_minor_units` (`database/migrations/2026_11_11_073254_add_opening_collected_to_category_rhythms.php:21`) | „Zebrane startowe” (patrz B-05) |
| T-26 | Surplus | measure | „max(0, actual amount − (Collected at the start of the month + Irregular Rate))” | `glossary.md:137` | `app/Support/CollectedCalculator.php:28` | „nadwyżka” |
| T-27 | Collected Coverage | measure | „whether the money that Irregular Categories have collected lies on the Accounts” | `glossary.md:145` | `app/Support/CollectedCoverage.php:17` | „Zebrane bez pokrycia” |
| T-28 | Set-aside / Draw | value | „One signed amount per Month Plan: positive („odkładam”) lowers To Spend, negative is a Draw” | `glossary.md:125` | `month_plans.*_set_aside_minor_units` (`database/migrations/2026_11_02_112841_add_set_aside_to_month_plans_table.php:15-16`); Draw implicit jako znak (`app/Support/MonthPlanReading.php:11`) | „Odkładam / dobieram” |
| T-29 | Default Set-aside Percent | value | „A setting of the User: a whole number from 0 to 100, or none” | `glossary.md:129` | `app/Support/DefaultSetAside.php:13` | — |
| T-30 | To Spend | measure | „A signed reading … income … − items by Rhythm − Set-aside.” | `glossary.md:117` | `app/Support/ToSpendCalculator.php:15` (+ `resources/js/lib/to-spend-calculator.ts`) | „Do wydania” |
| T-31 | Month Pace | measure | „the sum of actual amounts … over the sum of plan amounts of the pool of items with Rhythm Running” | `glossary.md:149` | `app/Support/MonthPaceCalculator.php:12` | „Tempo” |
| T-32 | Month Elapsed | measure | „The day of the month of the as-of date over the number of days in that month.” | `glossary.md:153` | `app/Support/MonthElapsed.php:7` | — |
| T-33 | Month Remaining | measure | „A signed reading … of leftover Current Plan for one calendar month … read only for past months without a Month Plan” | `glossary.md:93` | `app/Support/MonthRemainingCalculator.php:8` | „Pozostało w miesiącu” |
| T-34 | Year after the Month / Year Remainder | measure | „Execution of a Category before the current month plus the amount its month item counts with … Year Remainder = Current Plan − Year after the Month” | `glossary.md:121` | `app/Support/MonthYearComparison.php:22`, prop `year_comparison` (`app/Support/MonthPlanItemRow.php:100`) | „W roku”, „zostaje”, „Razem w roku” (`lang/pl/ui.php:619,622,625`) |
| T-35 | Month Summary | measure | „A reading of a month from its Month Plan … no carry-over and no closing.” | `glossary.md:157` | `app/Support/MonthSummary.php:14` | — |
| T-36 | Deviation | measure | „Deviation of totals = Execution − Current Month Plan” | `glossary.md:157` | `app/Support/MonthItemDeviation.php:15` | „Odchylenie” |
| T-37 | Item over plan | state | „an expense Category whose actual amount in the month exceeds its plan amount” | `glossary.md:117` | `app/Support/DashboardNotices.php:181` (`month_item_over_plan`) | osobny rodzaj `even_annual_over_limit` (`DashboardNotices.php:38`) |
| T-38 | Match actual | operation | „sets the plan of an expense row … to the actual amount, only when that is greater” | `glossary.md:109` | `resources/js/lib/month-plan-match-actual.ts:13` | „Ustaw plan na wydatki” |
| T-39 | Actual amount | measure | „Execution of that Category from operations dated in that month (refunds netted).” | `glossary.md:117` | `actual_minor_units` (`resources/js/types/month-plan.ts:35`) | „Faktycznie” |

### Core: Płynność

| id | termin | rodzaj | definicja (cytat) | źródło | w kodzie (path:line) | inne nazwy w kodzie |
| --- | --- | --- | --- | --- | --- | --- |
| T-40 | Account | entity | „A liquid holding the User owns: a bank account or a cash account.” | `glossary.md:12` | `app/Models/Account.php:41` | „konto” (też login, B-01) |
| T-41 | Term Deposit | entity | „A holding of the User’s money in a bank term-deposit product. Not an Account and not a Category.” | `glossary.md:24` | `app/Models/TermDeposit.php:37` | „lokata” |
| T-42 | Spendable Liquidity | measure | „The sum of Account current balances (bank and cash).” | `glossary.md:228` | `app/Support/SpendableLiquidity.php:13` | `liquidity_total_minor_units`, „Płynność dysponowalna”, „Łączna płynność” (`lang/pl/ui.php:650-651`) |
| T-43 | Total funds | measure | „Spendable Liquidity plus the current balances of Term Deposits.” | `glossary.md:233` | `app/Support/TotalFunds.php:13` | „Łączne środki” |
| T-44 | Own Transfer | entity | „A move of money between two of the User’s Accounts. No Category. Does not affect Execution.” | `glossary.md:204` | `app/Models/OwnTransfer.php:51` | „Transfer własny”, „Przelew własny” (`lang/pl/ui.php:715`) |
| T-45 | Capital Movement | entity | „A move of capital between one of the User’s liquid Accounts and one Term Deposit.” | `glossary.md:208` | `app/Models/CapitalMovement.php:44` | „Ruch kapitału”, „Ruch kapitałowy” (`lang/pl.json:45`) |
| T-46 | Negative Balance Warning | policy | „A non-blocking notice before saving … that would make an Account’s or a Term Deposit’s current balance negative.” | `glossary.md:212` | `resources/js/lib/hand-entry-warning-preview.ts` (copy `lang/pl/ui.php:1101`) | „Saldo ujemne” |
| T-47 | Balance on a Date | measure | „A reading, never stored, of what an Account held at the end of a day D” | `glossary.md:216` | `app/Support/AccountBalanceOnDate.php:15` | — |
| T-48 | Balance Reconciliation | entity | „A record that the User compared an Account with its bank on a day” | `glossary.md:220` | `app/Models/BalanceReconciliation.php:30` | „Uzgodnij saldo…” |
| T-49 | Sheet Account | entity | „The archived Account of one past year written by a Sheet Load” | `glossary.md:16` | `app/Models/Account.php:142` (`isSheetAccount`) | „Arkusz RRRR” |

### Supporting

| id | termin | rodzaj | definicja (cytat) | źródło | w kodzie (path:line) | inne nazwy w kodzie |
| --- | --- | --- | --- | --- | --- | --- |
| T-50 | Financial Operation | entity | „An income, expense, or expense refund … the Budget of the year of its date must be in execution” | `glossary.md:188` | `app/Models/FinancialOperation.php:48` | „operacja” (też parasol, B-08) |
| T-51 | Expense refund | value | „A negative amount on an expense Category … not a fourth persisted type.” | `glossary.md:192` | implicit: znak kwoty; komentarz `app/Actions/RecordCashOperation.php:32`, literał `'refund'` (`app/Http/Requests/StoreCsvImportRequest.php:25`) | „Zwrot wydatku” |
| T-52 | Counterparty | value | „The other party of a Financial Operation … Optional. Absent on Own Transfer.” | `glossary.md:196` | `financial_operations.counterparty` (`database/migrations/2026_09_07_180003_create_financial_operations_table.php:24`) | „Nadawca / odbiorca” |
| T-53 | Raw Statement Description | value | „Immutable text from the Import file row” | `glossary.md:200` | `…create_financial_operations_table.php:25` | — |
| T-54 | Interest | value | „Interest credited to an Account is Income on that Account … not a Capital Movement.” | `glossary.md:188` | `app/Support/CsvImport/CapitalMovementInterestImportValidator.php:5` | „Odsetki” |
| T-55 | Import | process | „The controlled creation of Financial Operations, Own Transfers, and Capital Movements from rows in a CSV or XLSX file” | `glossary.md:245` | `app/Actions/ImportFinancialOperations.php:18` | „Import operacji” |
| T-56 | Import format | value | „A named layout of a bank export file” | `glossary.md:249` | `app/Enums/ImportFormat.php:5` | — |
| T-57 | Import duplicate | state | „A preview row that is the same Import row as an already-committed Import-born” record | `glossary.md:253` | `app/Support/CsvImport/ImportDuplicateDetector.php:10` | „Duplikat importu” |
| T-58 | Import pair candidate | state | „A later Import row that is the other Account’s view of an existing Import-born Financial Operation or Own Transfer.” | `glossary.md:257` | `app/Support/CsvImport/ImportPairCandidateDetector.php:13` | „Kandydat do pary”, „pierwsza noga” |
| T-59 | Import category suggestion | value | „A Category preselected on an Import preview row … never stored” | `glossary.md:261` | `app/Support/CsvImport/ImportCategorySuggester.php:7` | „✦ podpowiedź” |
| T-60 | Category Group | entity | „An optional named group of Categories of one type … Has no plan” | `glossary.md:60` | `app/Models/CategoryGroup.php:36` | „Grupa” |
| T-61 | Category Merge | operation | „Folding one Category (the source) into another of the same type (the target)” | `glossary.md:64` | `app/Actions/MergeCategories.php:31` | „Scal” |
| T-62 | Name key | value | „the name trimmed and case-insensitive (Unicode); diacritics count” | `glossary.md:56` | `app/Models/Category.php:52-56` | — |
| T-63 | Sheet Load | operation | „A one-off administrative command that writes a past year from an `xlsx` sheet as a Budget in execution” | `glossary.md:20` | `app/Actions/LoadBudgetSheet.php:32` | `budget:load-sheet`, „wczytanie arkusza” |
| T-64 | Period Report | measure | „A reading of one Budget for one calendar month or for the whole year, or of the last twelve closed months” | `glossary.md:173` | `app/Support/PeriodReport.php:51` | „Raport” |
| T-65 | Dashboard notice | event | severity „exceeded or warning” | `.ai/rules/support.md:11` (brak hasła w słowniku) | `app/Support/DashboardNotices.php:14`, `app/Enums/DashboardNoticeSeverity.php` | — |
| T-66 | App Day | policy | „The calendar date of the current instant in Europe/Warsaw (ADR-0103).” | `glossary.md:36` | `app/Support/AppDay.php:15` | — |

Pozostałe terminy z dowodów, policzone zbiorczo. Supporting/peripheral: First Run (`app/Support/ShellState.php:17`), Selected Budget year (`app/Support/SelectedBudgetYear.php:10`), Share (`app/Support/TenthsPercent.php:10`), raporty Ranking, Category Panel, Trend, Years i Last twelve months, Same-day Cut i Full Years (tylko etykiety UI, `lang/pl/ui.php:430`), User snapshot, Cash operation MCP. Generic: User, Administrator, sign-in, OAuth, kopie zapasowe. Tezy, wymienione bez liczenia: dwie perspektywy budżet i płynność, założenia budżetowe, „nie więcej, niż zarobiono”, narzędzie dla jednego użytkownika.

**Liczby.** Dowody dokumentów zawierają około 90 pojęć, tabela 66 terminów Core i Supporting. **Missing in code: 0.** Przeszukano `app`, `database`, `resources/js/{lib,types,pages,components}` i `lang/pl` wariantami nazw z kodu i z UI. **Implicit: 7** (3 stany, 3 wartości, 1 miara): T-03, T-15, T-18, T-22, T-23, T-28 (Draw), T-51.

**Pojęcia tylko w kodzie:**
- Import identity: grupa kolumn `import_identity_*` w trzech tabelach. W dokumentach jest jako fraza „Import identity” (`glossary.md:20,253`), ale bez własnego hasła, więc przeszukano dokumenty.
- Hand entry: `HandEntryMonthRemainingInputs` i `resources/js/lib/hand-entry-*.ts`. W dokumentach tylko jako fraza „hand-entry” (`glossary.md:20`); przeszukano dokumenty.
- Status pozycji miesiąca (`resources/js/lib/month-plan-status.ts:3-12`): poza próbką dokumentów.
- Fundusz celowy arkusza (`app/Support/SheetLoad/FundMovement.php:9`): poza próbką dokumentów.
- `ImportBudgetYearState` z wartością `Missing` (`app/Enums/ImportBudgetYearState.php:7-9`): przeszukano dokumenty, które opisują tylko „year without a Budget in execution” (ADR-0106).
- Denormalizacja `financial_operations.budget_id` obok `budget_line_id`: poza próbką dokumentów.

## Wiele znaczeń i granice kontekstów

| id | słowo | znaczenie A (kontekst, źródło) | znaczenie B (kontekst, źródło) | sugerowane nazwy |
| --- | --- | --- | --- | --- |
| B-01 | „konto” | Account, holding (Płynność; `glossary.md:12`, `lang/pl/ui.php:639`) | konto logowania User (Tożsamość; „Usuń konto”, `lang/pl/ui.php:158`; `glossary.md:9` _Avoid_) | Account / „konto logowania” |
| B-02 | Category | wpis listy wspólnej dla lat (Lista kategorii; `glossary.md:56`, `app/Models/Category.php:45`) | rekord roku (Budżet roczny; `glossary.md:53` _Avoid_ „Category (for this per-year record)”; w kodzie `$category` typu BudgetLine, `app/Actions/ManageFinancialOperation.php:268`) | Category / Budget Line |
| B-03 | „Realizacja” / „Wykonanie” / execution | faza Budżetu (Budżet; `app/Enums/BudgetPhase.php:8`, „Realizacja” `lang/pl/ui.php:250`) | miara Execution (Budżet i Dashboard; „Realizacja” `lang/pl/ui.php:191,220`, „Wykonanie” `:261`) | do ustalenia (Q-03) |
| B-04 | „plan” / „bieżący” | Current Plan roczny („Plan bieżący”, `lang/pl/ui.php:260`) | Current Month Plan („Plan”, `glossary.md:110` _Avoid_ „plan bieżący”); Rhythm Running „Bieżąca” (`lang/pl/ui.php:609`) | Current Plan / Current Month Plan / Running |
| B-05 | „zebrane startowe” | Opening Collected wpisane przy oznaczeniu (Plan miesiąca; `glossary.md:141`) | Collected na 1 stycznia na ekranie Budżetu (`glossary.md:141`: „is not this amount but the Collected on 1 January”) | Opening Collected / Collected at year start |
| B-06 | „Pozostało / zostało / zostaje” | Available Limit roku („Pozostało”, „Pozostały limit”, `lang/pl/ui.php:262-264`) | Month Remaining („Pozostało w miesiącu”, `glossary.md:93`), Year Remainder („zostaje”, `lang/pl/ui.php:622`) | Available Limit / Month Remaining / Year Remainder |
| B-07 | „rachunek” | Fixed Charge (dawne `bill`; `glossary.md:113`, „rachunki wg faktu” `lang/pl/ui.php:557`) | rachunek bankowy (Account, `lang/pl/ui.php:643`); też wydatek nieregularny („Rzadki, większy rachunek”, `lang/pl/ui.php:778`) | Fixed Charge / Account |
| B-08 | „operacja” | Financial Operation (Ewidencja; `lang/pl/ui.php:931`) | parasol nad trzema rodzajami ruchów (strona „Operacje”, `app/Enums/OperationsListSection.php:7-9`) | Financial Operation / operations list |
| B-09 | „Wynik” | Month Result (`glossary.md:165`) | Year Result („Wynik roku”, `glossary.md:169`); rzeczywiste odkładanie „Faktycznie (Wynik)” (`month_plan.summary_set_aside_real`) | Month Result / Year Result |

Konteksty wyznaczone przez te granice: **Budżet roczny**, **Plan miesiąca**, **Płynność**, **Ewidencja i Import**, **Lista kategorii**, **Raporty**, **Tożsamość i administracja**.

## Poddomeny

| poddomena | klasa | pojęcia | dlaczego |
| --- | --- | --- | --- |
| Budżet roczny (plan i wykonanie) | **Core** | T-01…T-16 | „Umożliwić przygotowanie kompletnego budżetu dla roku kalendarzowego. Zachować niezmienny plan początkowy i oddzielić go od planu aktualnego.” (`prd-mvp.md:30-31`) |
| Plan miesiąca i Do wydania | **Core** | T-17…T-39 | „Zapewnić przejrzysty obraz wykonania budżetu, Planned Balance, Month Result, Month Remaining …” (`prd-mvp.md:36`); To Spend, Month Plan i Collected to większość decyzji od ADR-0033 do ADR-0090; następna wersja produktu dotyczy poprawek UX po przeglądzie widoków z 2026-11-21 (`development-directions.md:55-57`) |
| Płynność (holdingi) | **Core** | T-40…T-49 | „Produkt łączy dwie odrębne perspektywy: budżet … płynność” (`prd-mvp.md:7-10`); „rozróżniać wykonanie budżetu od bieżącego stanu środków” (`mvp.md:182`) |
| Ewidencja i Import | Supporting | T-50…T-59 | „Ułatwić wprowadzanie operacji przez kontrolowany Import z pliku CSV lub XLSX.” (`prd-mvp.md:35`); specyficzne dla produktu (formaty banków, pary), ale samo w sobie nie jest wartością produktu |
| Lista kategorii | Supporting | T-05 (lista), T-60…T-62 | jedna lista na lata (ADR-0063), struktura pod Core |
| Historia (Sheet Load) | Supporting | T-49, T-63 | jednorazowe wczytanie lat 2019–2025 (ADR-0085, ADR-0096, ADR-0102) pod porównania raportów |
| Raporty | Supporting | T-64, Share, Ranking… | „porównywać plan początkowy, plan aktualny i wykonanie każdej kategorii” (`prd-mvp.md:48`) |
| Powiadomienia i czas (App Day) | Supporting | T-65, T-66 | polityka czasu domeny (ADR-0103), powiadomienia z serwera |
| Tożsamość, OAuth/MCP, kopie zapasowe, śledzenie błędów | Generic | User, Fortify, Passport, spatie/backup, Sentry/Bugsink | rozwiązane bibliotekami (`composer.json`); MCP to interfejs do Core, nie osobna domena |

## Niezmienniki i polityki

### Sheet Load i rok wczytany (aggregate: Budget wczytany + Sheet Account)

| id | kandydat | niezmiennik (cytat) | źródło | status | pilnowany w | luka |
| --- | --- | --- | --- | --- | --- | --- |
| R-01 | Rok arkusza sumuje się do arkusza | „so the year still sums to its sheet … and the Sheet Account keeps its balance” | `adr/0089-category-change-of-sheet-operations.md:5` | **contradicted** | przy wczytaniu `app/Actions/LoadBudgetSheet.php:225-233`; zmiana kategorii `app/Actions/ChangeSheetOperationCategory.php:85-91` | usunięcie operacji arkusza (`app/Policies/FinancialOperationPolicy.php:41-44`, `app/Actions/ManageFinancialOperation.php:109-115,263-282`) cofa Execution i saldo, ale nie Plan; D-01 |
| R-02 | Rok wczytany zamknięty dla ręcznego wpisu i Importu | „A loaded year is closed for hand-entry and Import.” | `glossary.md:20` | **declared** | Income/Expense: `app/Support/CategoryList/OperationCategoryChoice.php:42-44` | Own Transfer i Capital Movement nie sprawdzają `sheet_year` (rg `sheet` w `app/Concerns/{OwnTransfer,CapitalMovement}ValidationRules.php` i `app/Support/CsvImport/{OwnTransfer,CapitalMovement}ImportValidator.php`: 0 trafień); D-02 |
| R-03 | Operacje arkusza nie są edytowane, poza kategorią | „Its operations cannot be edited, except their Category” | `glossary.md:20` | enforced | `FinancialOperationPolicy.php:25-29`; `app/Http/Requests/UpdateSheetOperationCategoryRequest.php:23-24` | hard (app); baza bez śladu |

### Budget (aggregate: Budget + Budget Lines)

| id | kandydat | niezmiennik (cytat) | źródło | status | pilnowany w | luka |
| --- | --- | --- | --- | --- | --- | --- |
| R-04 | Jeden Budget na rok | „At most one Budget per User per year.” | `glossary.md:32` | enforced | DB `unique(user_id, year)` `database/migrations/2026_09_07_180000_create_budgets_table.php:21` | — |
| R-05 | Faza nieodwracalna, start tylko z draftu, usunięcie tylko draftu | „Rozpoczęcie wykonania jest nieodwracalne.” / „Budżetu w fazie wykonania nie można usunąć.” | `prd-mvp.md:152-153` | enforced | `app/Policies/BudgetPolicy.php:25-33`; `app/Actions/StartBudgetExecution.php:14-16` | hard (app); `budgets.phase` bez CHECK; sprawdzenie przed transakcją, bez blokady |
| R-06 | Initial Plan zamrożony | „Immutable afterwards, except that a Category Merge adds the Initial Plans of two folded Budget Lines” | `glossary.md:40` | enforced | jedyni piszący: `StartBudgetExecution.php:22`, `MergeCategories.php:34`, `ChangeSheetOperationCategory.php:90` (ADR-0089), `LoadBudgetSheet.php:210`, wstawienia 0 przy dołączaniu | hard (app) |

### Financial Operation, Own Transfer, Capital Movement

| id | kandydat | niezmiennik (cytat) | źródło | status | pilnowany w | luka |
| --- | --- | --- | --- | --- | --- | --- |
| R-07 | Operacja tylko w roku z Budżetem w wykonaniu, kategoria pasującego typu | „the Budget of the year of its date must be in execution, and the Category joins it as a Budget Line” | `glossary.md:188` | enforced | `OperationCategoryChoice.php:80-88`; `ManageFinancialOperation.php:221-231`; import `app/Support/CsvImport/FinancialOperationImportValidator.php:107-126`; MCP `app/Actions/RecordCashOperation.php:216` | hard (app); restore i arkusz omijają z założenia |
| R-08 | Data nie w przyszłości i nie przed otwarciem konta | „Data operacji nie może przypadać w przyszłości.” | `prd-mvp.md:186`, `:138` | enforced | `app/Support/ExpenseEntryRules.php:21`, `app/Support/OperationEntryValidation.php:53-60` | hard (app) |
| R-09 | Spójność sald i wykonania | „Wszystkie operacje zmieniające dane zachowują spójność sald kont, sald lokat oraz wykonania kategorii.” | `prd-mvp.md:371` | **declared** | operacje: `ManageFinancialOperation.php:263-297` (lock), `ManageOwnTransfer.php:105` (increment) | edycja salda otwarcia konta i lokaty to odczyt-modyfikacja-zapis bez transakcji (`app/Http/Controllers/AccountController.php:76-80`, `TermDepositController.php:74-82`); D-03 |
| R-10 | Own Transfer i Capital Movement atomowo po obu stronach | „aktualizuje obie strony atomowo” | `mvp.md:145` | enforced | `ManageOwnTransfer.php:34,58,75`; `ManageCapitalMovement.php:32,59,80` | — |
| R-11 | Own Transfer między dwoma różnymi aktywnymi kontami | „dwoma różnymi, niezarchiwizowanymi kontami” | `prd-mvp.md:203`, zawężone przez ADR-0011 | enforced | `app/Concerns/OwnTransferValidationRules.php:17-33,69-75`; para importu dopuszcza konto zarchiwizowane (`app/Actions/ConvertImportPairFinancialOperation.php:107`) zgodnie z „archived only as a pair target” (`adr/0011-import-pair-candidate-preview.md:3`) | — |

### Month Plan (aggregate: Month Plan + items + Set-aside)

| id | kandydat | niezmiennik (cytat) | źródło | status | pilnowany w | luka |
| --- | --- | --- | --- | --- | --- | --- |
| R-12 | Tylko bieżący i przyszły miesiąc, po kolei | „Exists only for the current and future months.” | `glossary.md:101` | enforced | `app/Actions/ApproveMonthPlan.php:55-63`; `ChangeMonthPlan.php:40-44`; `MonthPlanProposal.php:139-142` | hard (app); DB `unique(budget_id, month)` |
| R-13 | Approved Month Plan zamrożony | „immutable afterwards (like Initial Plan), except that a Category Merge adds the amounts of two items” | `glossary.md:105` | enforced | `ChangeMonthPlan.php:21` (inwariant), merge `MergeCategories.php:130` (udokumentowany wyjątek) | stan planu to ciąg znaków, nie typ (T-18) |
| R-14 | Plan miesiąca tylko dla Budżetu w wykonaniu | „The plan of one calendar month of a Budget in execution” | `glossary.md:101` | enforced | `BudgetPolicy.php:41-44`; `ApproveMonthPlan.php:27-29` | hard (app) |

### Lista kategorii

| id | kandydat | niezmiennik (cytat) | źródło | status | pilnowany w | luka |
| --- | --- | --- | --- | --- | --- | --- |
| R-15 | (name key, type) unikalne, archiwalne też | „The pair (name key, type) is unique across the whole list of the User, archived Categories included” | `glossary.md:56` | enforced | DB `unique(user_id, type, name_key)` `database/migrations/2026_11_09_122524_expand_categories_into_category_list_and_budget_lines.php:60` | — |
| R-16 | Usunięcie i zmiana typu tylko bez historii | „can be deleted only when it has no Financial Operation in any year and no Budget Line in a Budget in execution” | `glossary.md:56` | enforced | `app/Actions/DeleteCategory.php:19-29`; `app/Support/CategoryList/CategoryTypeChange.php:17-52` | linia w wykonaniu bez operacji: tylko app (kaskada w DB) |
| R-17 | Merge: ten sam typ, cel aktywny, sumy bez zmian | „The sums of every Budget and Month Plan are the same before and after.” | `glossary.md:64` | enforced | `CategoryMergeGuard.php:17-30`; `MergeCategories.php:246-312` | — |
| R-18 | Rhythm tylko dla wydatków, zmiana od bieżącego miesiąca | „A change works from the current calendar month; past months do not change.” | `glossary.md:73` | enforced | `app/Actions/ChangeCategoryRhythm.php:43-46`; DB unique `…create_category_rhythms_table.php:24` | — |

### Polityki całego produktu

| id | kandydat | niezmiennik (cytat) | źródło | status | pilnowany w | luka |
| --- | --- | --- | --- | --- | --- | --- |
| R-19 | Izolacja danych per User | „Po zalogowaniu użytkownik ma dostęp wyłącznie do własnych danych.” | `prd-mvp.md:128` | enforced | 9 policies (`$user->id === $x->user_id`), `Rule::exists(...)->where('user_id')` (`ExpenseEntryRules.php:35-45`), MCP z tokenu (`app/Mcp/Tools/Concerns/AnswersForUser.php:19-27`); raporty przez Budżety użytkownika (`app/Support/ReportTwelveMonthWindow.php:44`, `ReportController` `authorize('view')`) | brak strażnika w bazie: osobne FK nie wiążą właściciela rekordów powiązanych (`…create_financial_operations_table.php:16-20`) |
| R-20 | Kwoty w groszach, bez float | „Obliczenia pieniężne nie mogą używać arytmetyki zmiennoprzecinkowej.” | `prd-mvp.md:314` | enforced | `bigInteger *_minor_units` we wszystkich tabelach domenowych; `float` w `app` tylko w miarach, które nie są pieniędzmi (`YearElapsed.php:22`, podpowiedzi importu) | DB bez CHECK znaku |
| R-21 | „Dziś” to App Day | „Every „today”, „current month” and „current calendar year” in the domain is the App Day” | `adr/0103-one-app-day-in-europe-warsaw.md:5` | enforced | `app/Support/AppDay.php:15`; `before_or_equal:` AppDay w regułach | `now()` w `app/Actions` tylko dla znaczników czasu (próba, nie pełny przegląd) |
| R-22 | Ostrzeżenia nie blokują (limit, saldo ujemne, To Spend) | „Przekroczenie limitu oraz ujemne saldo konta albo lokaty są dozwolone.” | `prd-mvp.md:324` | declared | `resources/js/lib/hand-entry-warning-preview.ts`, `entry-to-spend-warning.ts` | tylko po stronie klienta, celowo (to ostrzeżenie, nie blokada) |
| R-23 | Sheet Account poza płynnością | „left out of the liquidity at the start of the year, Spendable Liquidity and Total funds” | `glossary.md:16` | enforced | `app/Support/SpendableLiquidity.php:13-16` (`withoutSheetAccounts`) | — |
| R-24 | Zapis MCP idempotentny i za zgodą użytkownika | „always asks the user for approval (`requiresUserInteraction`) and is idempotent by `request_id`” | `.ai/rules/mcp.md:30` | declared | idempotencja: DB `unique(user_id, request_id)` `database/migrations/2026_11_19_180000_create_mcp_operation_requests_table.php:21`; zgoda: tylko meta `anthropic/requiresUserInteraction` (`app/Mcp/Tools/AddCashOperationTool.php:28`) | zgodę egzekwuje klient MCP spoza repozytorium (Q-06) |
| R-25 | Każda wersja snapshotu się odtwarza | „Every snapshot version ever written must still restore” | `.ai/rules/snapshot.md:11` | declared | `app/Actions/RestoreUserData.php` (listy wersji) | restore kopiuje sumy z pliku bez przeliczenia (`RestoreUserData.php:233`) i omija reguły faz i dat; testy, nie strażnik |
| R-26 | Komendy resetujące dane | (brak dokumentu; README opisuje `demo:seed-household --fresh --force` jako narzędzie demo, `README.md:127-130`) | — | **undocumented** | `app/Console/Commands/SeedDemoHouseholdCommand.php:14,35-49`: reset danych dowolnego użytkownika bez warunku środowiska (dla porównania `SeedPreviousYearCommand.php:22-26` tylko local/testing) | D-09 |

**Reguły tylko w kodzie** (bez dokumentu):
- Zarchiwizowanego konta nie edytuje się. CLI odmawia (`app/Actions/UpdateAccount.php:25-29`), web nie: `AccountController.php:72-89` nie sprawdza archiwum, a `AccountPolicy.php:25-28` sprawdza tylko właściciela i Sheet Account. UI ukrywa edycję (`resources/js/pages/Accounts.vue:279`). Q-05.
- Zarchiwizowanej lokaty nie edytuje się: tylko UI (`resources/js/pages/TermDeposits.vue:270`), serwer nie sprawdza (`TermDepositController.php:70-90`). Q-05.
- Zarchiwizowanej kategorii nie edytuje się. Trasa listy odmawia (`app/Http/Requests/UpdateListCategoryRequest.php:21-23`), trasa Budżetu `PATCH budgets/{budget}/categories/{category}` nie (`app/Http/Requests/UpdateCategoryRequest.php:14-20`, UI `BudgetController.php:249`). Q-05.
- Rok budżetu 2000–2100, tylko web (`app/Http/Requests/StoreBudgetRequest.php:25-26`).
- „Initial Plan w drafcie = Current Plan” to odczyt powielony w dwóch kontrolerach (`BudgetController.php:221-223`, `DashboardController.php:247-249`).
- Import duplikatów: zapis wymaga potwierdzenia (`CsvImportController.php:336-339`), w bazie zwykły indeks, nie unikalny.
- Wycofanie arkusza tylko dla roku z samymi rekordami wczytania (`app/Actions/UnloadBudgetSheet.php:53-69`).

## Rozbieżności model–kod

| id | dokumenty mówią (najnowsze) | kod robi | dowody (path:line) | konsekwencja | naprawa |
| --- | --- | --- | --- | --- | --- |
| D-01 | Rok arkusza „still sums to its sheet … and the Sheet Account keeps its balance” (`adr/0089-…:5`); jednocześnie „Deleting a single operation stays as it is.” (`adr/0085-…:22`) | usunięcie operacji arkusza jest dozwolone; cofa saldo Sheet Account i Execution linii, ale nie Current Plan ani Initial Plan | `app/Policies/FinancialOperationPolicy.php:41-44`; `app/Actions/ManageFinancialOperation.php:109-115,263-282`; `tests/Feature/SheetAccountTest.php:215-242`; kontrola po wczytaniu `app/Actions/LoadBudgetSheet.php:225-233` | po jednym usunięciu rok przestaje się zgadzać z arkuszem, saldo Sheet Account nie wynosi 0, a linia ma Plan ≠ Execution, więc w przeszłym roku pojawia się sztuczny Available Limit. Raporty roku i lat pokazują inną sumę niż arkusz | **decision** (Q-01) |
| D-02 | „A loaded year is closed for hand-entry and Import.” (`glossary.md:20`) | blokada obejmuje tylko Income i Expense; Own Transfer i Capital Movement z datą w roku arkusza przechodzą ręcznie i z Importu | `app/Support/CategoryList/OperationCategoryChoice.php:42-44`; brak `sheet` w `app/Concerns/OwnTransferValidationRules.php`, `CapitalMovementValidationRules.php`, `app/Support/CsvImport/OwnTransferImportValidator.php`, `CapitalMovementImportValidator.php` | wpis w zamkniętym roku zmienia historię sald prawdziwych kont i blokuje `budget:unload-sheet` (`UnloadBudgetSheet.php:53-69`); ADR-0106 mówi, że Own Transfer i Capital Movement nie potrzebują roku w wykonaniu, więc intencja jest niejasna | **decision** (Q-02) |
| D-03 | „Wszystkie operacje zmieniające dane zachowują spójność sald kont, sald lokat” (`prd-mvp.md:371`) | zmiana salda otwarcia zapisuje saldo bieżące wyliczone z wcześniej odczytanej wartości, bez transakcji i blokady; pozostałe ścieżki używają `increment` albo `lockForUpdate` | `app/Http/Controllers/AccountController.php:76-80`; `app/Http/Controllers/TermDepositController.php:74-82`; `app/Actions/UpdateAccount.php:75-80` | operacja zapisana w tej samej chwili (Import, MCP) znika z salda bieżącego: saldo ≠ otwarcie + ruchy | **code** |
| D-04 | Budget Line, _Avoid_: „Category (for this per-year record)” (`glossary.md:53`) | zmienne i akcje na rekordzie roku nazywają się `category` | `app/Actions/ManageFinancialOperation.php:268`; `app/Actions/StartBudgetExecution.php:21`; `app/Actions/UpdateCategory.php:20` (`handle(BudgetLine $line…)`); `app/Support/MonthToSpend.php:60` | agent albo człowiek czytający kod myli wpis listy z rekordem roku; to dokładnie ten błąd, który wprowadziło ADR-0063. Granica HTTP jest zgodna z regułą (`category_id` = id listy, `.ai/rules/categories.md:25`) | **code** |
| D-05 | Current Plan to jedno pojęcie (`glossary.md:44`); słownik używa „Plan bieżący” w copy Align (`glossary.md:48`) | cztery etykiety: „Plan bieżący”, „Plan aktualny”, „Planowana kwota”, „Limit”; Available Limit ma pięć: „Pozostało”, „Do zrealizowania”, „Pozostały limit”, „Dostępny limit”, „Roczny limit kategorii” | `lang/pl/ui.php:260,851,337,339`; `lang/pl/ui.php:262-264,1096,915` | użytkownik musi rozszyfrowywać kolumny, co jest powodem wersji UX (`development-directions.md:55-57`) | **decision** (Q-07) |
| D-06 | Own Transfer i Capital Movement mają po jednej nazwie (`glossary.md:204,208`); słownik nie podaje polskiej etykiety | „Transfer własny” i „Przelew własny”; „Ruch kapitału” i „Ruch kapitałowy”; typ income to „Dochód” albo „Przychody” | `lang/pl/ui.php:715,1113`; `lang/pl.json:45,79`; `lang/pl/ui.php:470,1072` | ta sama rzecz ma dwie nazwy na różnych ekranach | **decision** (Q-07) |
| D-07 | Spendable Liquidity, _Avoid_: „Liquidity (unqualified)”, „Łączne środki (for this number)” (`glossary.md:230`) | stopka Kont pokazuje Spendable Liquidity jako „Łączna płynność” | `lang/pl/ui.php:650`; `app/Http/Controllers/AccountController.php:46` | „Łączna płynność” obok „Łączne środki” (Total funds) zachęca do pomylenia sumy bez lokat z sumą z lokatami | **code** |
| D-08 | faza Budżetu: „draft, then execution” (`glossary.md:32`); słownik nie podaje polskiej nazwy fazy | „Realizacja” / „Rozpocznij realizację” obok „Wykonanie budżetu rozpoczęte.”; miara Execution też bywa „Realizacja” | `lang/pl/ui.php:250-251,191,220`; `lang/pl.json:42` | jedno słowo nazywa fazę i miarę (B-03) | **decision** (Q-03) |
| D-09 | brak reguły; `README.md:127-130` opisuje `--fresh` i `--force` jako narzędzie do danych demo | `demo:seed-household <user> --fresh --force` kasuje dane domenowe dowolnego użytkownika w każdym środowisku, bez potwierdzenia | `app/Console/Commands/SeedDemoHouseholdCommand.php:14,35-49`; dla porównania `SeedPreviousYearCommand.php:22-26` | literówka w adresie na produkcji kasuje prawdziwe dane; zostaje tylko restore z kopii | **decision** (Q-04) |

## Nieaktualne dokumenty

Każda pozycja to starszy zapis i nowszy, który go zastąpił. Synteza porównuje kod z nowszym.

- `prd-mvp.md:165` (FR-CAT-02) „Kategoria należy do jednego budżetu rocznego”, a także `:406` i `:494`: zastąpione przez `adr/0063-one-category-list-across-years.md:5`.
- `prd-mvp.md:157-160` (FR-BUD-11…14), wybór źródła i pusty szkic: zastąpione przez `adr/0068-new-budget-from-active-list-categories.md:5`.
- `prd-mvp.md:178`, `prd.md:115,134`, `prd-v2.md:249`, flagi Paced, One-off i Bill: zastąpione przez Rhythm, `adr/0066-category-rhythm-and-irregular-collected.md:7`, usunięte w ADR-0072.
- `prd-mvp.md:85,179`, `adr/0024-…:3`, pula Month Remaining „równomiernych”: zastąpione przez `glossary.md:93` (Fixed Charge i Running).
- `prd-mvp.md:281,481`, `adr/0016-…:3`, filtr po nazwie i typie: zastąpione przez `adr/0063-…:30` (po id).
- `prd-v2.md:238`, stawka „1/12”: zastąpione przez `glossary.md:133` (floor, reszta w grudniu).
- `prd-v2.md:242`, Collected zerowane na koniec roku: zastąpione przez `glossary.md:137` („passes through 31 December”).
- `prd-v2.md:261` (grupy jako non-goal) i `prd.md:225` (procent odkładania jako non-goal): zbudowane, `glossary.md:60,129`.
- `adr/0085-…:22`, kategoria operacji arkusza niezmienna: zmienione przez `adr/0089-…:5`.
- `prd-mvp.md:203` (FR-TRF), Own Transfer tylko między niezarchiwizowanymi kontami: zawężone przez `adr/0011-import-pair-candidate-preview.md:3` („archived only as a pair target”).
- `prd-mvp.md:305`, snapshot w wersjach 1–5: zastąpione przez `.ai/rules/snapshot.md:17` (wersje do 13).
- `prd-mvp.md:12,66` „wielu niezależnych użytkowników”: produkt opisuje się dziś jako „Single-user” (`glossary.md:3`, `AGENTS.md:3`). Model izolacji per User trwa i kod go pilnuje (R-19), więc to zmiana tezy, nie rozbieżność.
- `prd-mvp.md:486`, `prd.md:30`, `prd-v3.md:29,295`, Agenda, Cash Expectation, Reserve, Year Close i Earmark: nigdy nie zbudowane, `adr/0104-glossary-drops-terms-never-built.md:3`.
- `adr/0063-…:13` nadal wymienia „no Cash Expectation” w predykacie usuwania. Pojęcie nie istnieje (ADR-0104), więc zdanie zostało w ADR jako martwa część.

## Ranking

| # | kandydat | rodzaj | poddomena | status | powiązane ID | powód | gotowe, gdy |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | Rok arkusza sumuje się do arkusza | aggregate (Budget wczytany + Sheet Account) | Supporting | contradicted | R-01, D-01, Q-01 | jedyny status contradicted; dwa udokumentowane zdania przeczą sobie, a kod realizuje jedno z nich | dla każdego wczytanego roku suma Income i Expense równa się planowi arkusza, saldo Sheet Account wynosi 0, a każda linia ma Plan = Initial Plan = Execution, także po usunięciu operacji przez UI. Albo, jeśli usuwanie zostaje: słownik i ADR-0089 nie twierdzą już, że rok zawsze sumuje się do arkusza |
| 2 | Komendy resetujące dane bez ograniczenia środowiska | undocumented exposure | Generic (administracja) | undocumented | R-26, D-09, Q-04 | ryzyko utraty prawdziwych danych na produkcji jedną komendą; ranguje jak ignored | `demo:seed-household --fresh` na produkcji kończy się odmową albo jest opisane w dokumencie operacyjnym jako zamierzone |
| 3 | Spójność sald holdingów | policy | Core (Płynność) | declared | R-09, D-03 | Core; jedna ścieżka zapisu pomija wzorzec, którego pilnują wszystkie pozostałe | test: zmiana salda otwarcia równoległa z zapisem operacji zostawia saldo bieżące = otwarcie + suma ruchów |
| 4 | Rok wczytany zamknięty dla ręcznego wpisu i Importu | aggregate (rok arkusza) | Supporting | declared | R-02, D-02, Q-02 | reguła obejmuje jedną z trzech ścieżek ruchu | Own Transfer i Capital Movement z datą w roku arkusza są odrzucane ręcznie i z Importu, albo słownik mówi, że zamknięcie dotyczy tylko Income i Expense |
| 5 | Jedna nazwa na pojęcie (Current Plan, Available Limit, Execution, faza, Own Transfer, Spendable Liquidity) | policy (język) | Core | declared | D-05, D-06, D-07, D-08, B-03, B-04, B-06, Q-03, Q-07 | Core i aktywny kierunek produktu (wersja UX); ranguje się po kandydatach z regułami pieniężnymi, bo nie zmienia liczb | każde pojęcie z T-07, T-08, T-09, T-02, T-42, T-44, T-45 ma w `lang/pl/ui.php` i `lang/pl.json` jedną polską etykietę, zapisaną w słowniku |
| 6 | Zapis MCP za zgodą użytkownika | policy | Supporting | declared | R-24, Q-06 | zgoda zależy od klienta spoza repozytorium | odpowiedź na Q-06 potwierdza, że klient pyta przed każdym wywołaniem `add-cash-operation-tool`, albo serwer wymaga potwierdzenia sam |
| 7 | Każda wersja snapshotu się odtwarza, spójnie | policy | Supporting | declared | R-25 | restore kopiuje sumy bez przeliczenia | po `user:restore` dowolnej wersji suma operacji konta plus otwarcie = saldo bieżące, a suma operacji linii = Execution, dla wszystkich kont i linii |
| 8 | Budget Line nazwany w kodzie „category” | policy (język kodu) | Core (Budżet) | declared | D-04, B-02 | rozjazd w nazewnictwie, bez zmiany zachowania | `rg -n '\$category = BudgetLine' app` i `rg -n 'BudgetLine \$category' app` nie zwracają nic |
| 9 | Granica własności w bazie | policy | Core | enforced | R-19 | enforced w aplikacji na każdej sprawdzonej ścieżce; brak tylko strażnika w bazie | zapytanie łączące `financial_operations`, `accounts` i `budgets` po `user_id` nie zwraca żadnego wiersza z różnymi właścicielami |

**#1:** Wybrany, bo to jedyny niezmiennik ze statusem contradicted. Kod robi dokładnie to, na co pozwala jedno zdanie dokumentów („Deleting a single operation stays as it is.”, `adr/0085-…:22`), i tym samym łamie drugie („still sums to its sheet … keeps its balance”, `adr/0089-…:5`). Test `tests/Feature/SheetAccountTest.php:215-242` utrwala tę połowę.
Skutek: po jednym kliknięciu „Usuń” przeszły rok przestaje się zgadzać z arkuszem, z którego go wczytano. Linia pokazuje Plan ≠ Execution, czyli sztuczny Available Limit w zamkniętym roku, a raporty roczne i Lata liczą inną sumę niż arkusz.
Rozstrzygnięcie należy do właściciela produktu (Q-01). Destylacja nie wskazuje, która reguła ma wygrać.

## Pytania

| id | pytanie | kto może odpowiedzieć | odblokowuje |
| --- | --- | --- | --- |
| Q-01 | Czy usunięcie pojedynczej operacji z roku wczytanego z arkusza ma zostać dozwolone, mimo że rok przestaje się sumować do arkusza, czy ma odpowiadać 403 jak pełna edycja? | właściciel produktu | R-01, D-01, ranking #1 |
| Q-02 | Czy „rok zamknięty dla ręcznego wpisu i Importu” obejmuje też Own Transfer i Capital Movement z datą w tym roku? | właściciel produktu | R-02, D-02, ranking #4 |
| Q-03 | Jak po polsku nazywa się faza execution Budżetu („realizacja” czy „wykonanie”), skoro „Wykonanie” to też miara Execution? | właściciel produktu | D-08, B-03, ranking #5 |
| Q-04 | Czy `demo:seed-household --fresh --force` (i `user:reset-data`) ma działać w produkcji? | operator (właściciel infrastruktury) | R-26, D-09, ranking #2 |
| Q-05 | Czy zarchiwizowane konto, lokata i kategoria (na stronie Budżetu) mogą być edytowane? Web pozwala, CLI i trasa listy odmawiają. | właściciel produktu | reguły tylko w kodzie (archiwum) |
| Q-06 | Czy konektor claude.ai honoruje `anthropic/requiresUserInteraction` i pyta o zgodę przed każdym zapisem operacji gotówkowej? | właściciel integracji MCP | R-24, ranking #6 |
| Q-07 | Która polska etykieta wygrywa dla Current Plan, Available Limit, Own Transfer, Capital Movement i typu income („Dochód” czy „Przychód”)? Czy „Łączna płynność” ma znikać? Tabela spójności z przeglądu UX z 2026-11-21 nie jest już w repozytorium. | właściciel produktu | D-05, D-06, D-07, ranking #5 |

## Niewiadome i ograniczenia

- **Drzewo robocze zmieniło się w trakcie przebiegu.** Na starcie HEAD był `59a5da80` z nieśledzonymi plikami `context/foundation/prd-v4.md`, `context/audits/ux/2026-11-21_app-wide-review/` i `context/changes/counterparty-icons/` oraz zmienionymi `roadmap.md` i `shape-notes.md`. Podczas syntezy HEAD to `dd48576f`, tamtych nieśledzonych plików nie ma, a `roadmap.md` jest w wersji M-5. W kodzie zmienił się tylko komentarz w `app/Support/ControlNumbers.php`. Właściciel usunął te pliki celowo, żeby wyrównać `development` do `main` przed dalszą pracą; prd-v4 i audyt UX nie są więc obecnym modelem. Agent dokumentów czytał prd-v4 i tabelę spójności nazw. Ich cytaty w `evidence/1-docs-language.md` (prd-v4, cross-view-journeys, roadmap M-6) nie dają się teraz otworzyć, więc raport nie opiera na nich żadnego wiersza rozbieżności. Wiersze językowe (D-05, D-06, D-08) mają status decision.
- Próbka narracji: przeczytano w całości 27 z 106 ADR (od najnowszych i te cytowane przez słownik). Pozostałe 79 ADR, 102 zarchiwizowane zmiany i CHANGELOG znane są tylko z tytułów. Reguły zapisane wyłącznie tam (np. ADR-0096, ADR-0097, ADR-0102) nie są pokryte.
- Kod przejrzano próbkowo. Większość `app/Support/**` (poza walidatorami i kalkulatorami), komponenty Vue, `RestoreApplicationBackup` i pełne `RestoreUserData` czytano tylko nagłówkami lub przez grep. Kalkulatory klienta i ich parytet z serwerem nie były analizowane.
- Nie ustalono, czy usunięcie użytkownika z danymi przechodzi na PostgreSQL (kaskada `users` przy `restrictOnDelete` z `financial_operations.account_id`). Rozstrzygnie to test na PostgreSQL, nie pytanie do człowieka.
- Polityka App Day (R-21) była sprawdzona próbką `now()` w `app`, nie pełnym przeglądem ścieżek dat.
- Powiadomienia Dashboardu nie mają hasła w słowniku. Ich rodzaje i ważność opisują tylko `.ai/rules/support.md:11` i ADR-y.
