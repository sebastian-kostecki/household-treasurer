# Evidence: language in the documents

Agent: docs-language. Źródło: wyłącznie dokumenty (bez `app/`, `resources/`, `database/`, `routes/`, `tests/`). Data odczytu: 2026-11-28, HEAD 59a5da80 (drzewo robocze brudne tylko w dokumentach, `0-sources.md:5`).

## Przeczytane

**Wymagania (w całości):**
- `context/foundation/glossary.md` (262 linie, całość; 61 haseł z listą _Avoid_).
- `context/foundation/prd-mvp.md` (553 linie; całość, §1–§14).
- `context/foundation/mvp.md` (§1–§6 w całości; §7–§8 tylko tytuły, cele zacytowane w `0-documents.md`).
- `context/foundation/prd-v4.md` (237 linii, całość; najnowszy, 2026-11-22, `status: draft`, nieśledzony w git).
- `context/foundation/prd.md` (v1, 2026-11-01), `prd-v2.md` (2026-11-04), `prd-v3.md` (2026-11-08): sekcje Current System Overview, Problem, Scope of Change, Business Logic Changes, Non-Goals, Open Questions.

**Referencja (części z regułami):** `AGENTS.md` (w kontekście sesji), `.ai/rules/app-day.md`, `categories.md`, `month-calculators.md`, `support.md`, `snapshot.md`, `reports.md`, `js-month-plan.md`, `js-operations.md`, `js-import.md`, `mcp.md`, `.ai/rules/index.md`; `context/foundation/agents/domain.md`.

**Narracja — próbka czytana w całości (31):**
- ADR (27), od najnowszych + cytowane przez słownik: 0111, 0110, 0109, 0108, 0106, 0105, 0104, 0103, 0091, 0090, 0089, 0085, 0082, 0078, 0073, 0068, 0067, 0066, 0065, 0063, 0062, 0060, 0033, 0031, 0024, 0016, 0014.
- `context/foundation/roadmap.md` (M-6: linie 15–40, 82–113, 270–300), `context/foundation/development-directions.md` (191–256), `context/audits/ux/2026-11-21_app-wide-review/cross-view-journeys.md` (tabela spójności nazw, 133–161), `context/changes/counterparty-icons/change.md` (otwarta zmiana).

**Tylko tytuły:** pozostałe 79 ADR (lista plików `context/foundation/adr/`; 0001–0013, 0015, 0017–0023, 0029, 0030, 0032, 0034–0059, 0061, 0064, 0069–0072, 0074–0077, 0079–0081, 0083, 0084, 0086–0088, 0092–0102, 0107, 0112); 102 zmiany w `context/archive/` (tylko nazwy folderów); `CHANGELOG.md` (tylko nagłówki wersji 1.0.0–1.6.0); `context/foundation/shape-notes.md` (tylko frontmatter; źródło prd-v4).

**Pominięte i dlaczego:** dokumenty inżynierskie (`tech-stack.md`, `test-plan.md`, `test-stack.md`, `health-check.md`, `stack-assessment.md`, `infrastructure.md`, `error-tracking.md`, `design-system.md`) — brief każe czytać je pod kątem reguł, a reguły biznesowe są już w słowniku i `.ai/rules`; audyt observability; pozostałe pliki audytu UX; archiwum shape-notes.

ADR-0017–0022, 0029, 0030 (Agenda, Cash Expectation, Settlement candidate, Year Close, Reserve, Earmark) traktuję jako **nieaktualne**: „They were never on `main`: the glossary described a model that the code does not have” (`context/foundation/adr/0104-glossary-drops-terms-never-built.md:3`). Ich terminów nie ma w tabeli Terms.

## Terms

Rodzaje: entity, value, role, state, operation, event, measure, policy, thesis. Wszystkie definicje cytowane; „evidence” = zdanie stoi w dokumencie pod wskazaną linią.

### Tożsamość, holdingi, płynność

| Term | Warianty | Rodzaj | Definicja (cytat) | Źródła |
| --- | --- | --- | --- | --- |
| User | „użytkownik”; _Avoid_: Account (for the login identity), Customer, Member | role/entity | „The person who signs in. Owns an isolated data space. Not shared with household members in MVP.” | `glossary.md:7-9`; `prd-mvp.md:64-69`; `prd-v4.md:26` |
| Administrator | „administrator” | role | „Konto logowania tworzy administrator (`user:create`). Samodzielna rejestracja w interfejsie webowym jest wyłączona.” | `prd-mvp.md:67`; `prd-mvp.md:125` |
| Account | „konto”, „rachunek bankowy”, „konto gotówkowe”; _Avoid_: Wallet, Portfel, BankAccount, „account” for the User, Term Deposit | entity | „A liquid holding the User owns: a bank account or a cash account. Has an opening date, opening balance, and current balance. Independent of any Budget year.” | `glossary.md:11-13`; `prd-mvp.md:134-143` (FR-ACC-01…10) |
| Sheet Account | „Arkusz RRRR”, „Arkusz 2025”; _Avoid_: technical account, Import account, historical account | entity | „The archived Account of one past year written by a Sheet Load, named „Arkusz RRRR” and marked by `sheet_year`” | `glossary.md:15-17`; `adr/0085-sheet-load-of-past-years.md:5,10` |
| Term Deposit | „lokata”; _Avoid_: Deposit (unqualified), Savings, Investment, Lokata in code, Account | entity | „A holding of the User’s money in a bank term-deposit product. Not an Account and not a Category. Each Term Deposit is its own holding, not a pooled balance.” | `glossary.md:23-25`; `prd-mvp.md:215-228` (FR-TD-01…12) |
| Term Deposit end date | „data zakończenia” | value | „Data zakończenia jest opcjonalna i wyłącznie informacyjna. Nie wpływa na salda, Capital Movements ani Total funds.” | `prd-mvp.md:228` (FR-TD-12); `prd-mvp.md:338` (BR-26) |
| Bank | Alior … „Inny” (Other); _Avoid_: Import format, Connector, Integration | value | „The named institution of a bank Account or Term Deposit … Required on bank Accounts and Term Deposits, absent on cash Accounts. Distinct from Import format” | `glossary.md:27-29`; `prd-mvp.md:335` (BR-23) |
| Opening balance / opening date | „saldo otwarcia”, „data otwarcia” | value | Term Deposit: „the first day this holding is in the ledger, not the bank product start … that snapshot is not Income, not a capital movement” | `glossary.md:24`; `prd-mvp.md:218` (FR-TD-02), `:137` (FR-ACC-04) |
| Liquidity | „płynność”; _Avoid_: Net worth, Wealth, Portfolio | thesis/measure plane | „The plane of the User’s holdings as money, distinct from Budget Execution. Not a single unqualified total” | `glossary.md:223-225`; `mvp.md:30` |
| Spendable Liquidity | „Płynność dysponowalna”; wariant „Łączna płynność” (audyt); _Avoid_: Available Limit, Total funds, Łączne środki, To Spend | measure | „The sum of Account current balances (bank and cash). Money not in Term Deposits.” | `glossary.md:227-230`; `prd-mvp.md:293` (FR-REP-09: „w tym zarchiwizowanych”); `audits/ux/…/cross-view-journeys.md:146` |
| Total funds | „Łączne środki”; _Avoid_: Liquidity (unqualified), Net worth, Wealth | measure | „Spendable Liquidity plus the current balances of Term Deposits.” | `glossary.md:232-234`; `prd-mvp.md:294` (FR-REP-10) |
| Balance on a Date | „saldo na dzień”; _Avoid_: Historical balance, Snapshot, Current balance (for a past day) | measure | „A reading, never stored, of what an Account held at the end of a day D” | `glossary.md:215-217`; `adr/0091-balance-reconciliation.md:7` |
| Balance Reconciliation | „uzgodnienie salda”, „Uzgodnij saldo…”, „zgadza się / nie zgadza się”, „różnica” (Difference); _Avoid_: Correction, Adjustment, Lock, Closing | entity (+ state agrees, reading) | „A record that the User compared an Account with its bank on a day: the Account, the day D, and the balance the bank showed” | `glossary.md:219-221`; `adr/0091-balance-reconciliation.md:5,9-15` |
| Negative Balance Warning | _Avoid_: Overdraft, insufficient funds | policy/event | „A non-blocking notice before saving … that would make an Account’s or a Term Deposit’s current balance negative.” | `glossary.md:211-213`; `prd-mvp.md:225,237` |
| Minor unit | `*_minor_units`; _Avoid_: grosze (as column name), cents, float amounts | value/policy | „An integer count of a currency’s ISO 4217 subunit. Every stored amount is a signed bigint of Minor units” | `glossary.md:236-238`; `prd-mvp.md:313-314` (BR-01, BR-02); `AGENTS.md` „Hard rules” |
| App Day | „today”, „the current month”; _Avoid_: today in UTC, server date, browser date | value/policy | „The calendar date of the current instant in Europe/Warsaw (ADR-0103).” | `glossary.md:35-37`; `adr/0103-one-app-day-in-europe-warsaw.md:5`; `.ai/rules/app-day.md:11` |
| First Run | „Pierwsze kroki” (UI); _Avoid_: Onboarding, wizard | state | „Whether the User has the four start conditions: at least one Account, one Budget, one Category, and one Budget in Execution.” | `glossary.md:240-242`; `prd-mvp.md:227` (FR-TD-11) |

### Budżet roczny i kategorie

| Term | Warianty | Rodzaj | Definicja (cytat) | Źródła |
| --- | --- | --- | --- | --- |
| Budget | „budżet”, „rok budżetowy” (`mvp.md:117`), „Budżet w szkicu”, „Brak budżetu”; _Avoid_: Year, Period, Wallet | entity | „The User’s plan and execution for one calendar year. At most one Budget per User per year.” „Lives in draft, then execution.” | `glossary.md:31-33`; `prd-mvp.md:147-160` (FR-BUD); `prd-mvp.md:315` (BR-03) |
| Budget phase: draft / execution | „szkic”; „w realizacji”, „Rozpocznij realizację”; „faza wykonania” | state | „Lives in draft, then execution.”; „Rozpoczęcie wykonania jest nieodwracalne.” | `glossary.md:32`; `prd-mvp.md:150-153`; `audits/ux/…/cross-view-journeys.md:143` |
| Budget waiting for its year | „od 1.01”, „budżet :year od 1 stycznia” | state | „A Budget in execution of a year later than the current calendar year waits for its year” | `glossary.md:32`; `adr/0109-year-turn-notices.md:9` |
| Selected Budget year (session year) | „rok w sesji”, `budget_year` | value | „A year chosen in the session is opened while the User has a Budget for it, except the year that was the current calendar year when it was chosen, once the App Day year is later (ADR-0111).” | `glossary.md:32`; `adr/0111-session-year-follows-the-year-turn.md:5` |
| Budget Line | _Avoid_: Budget Category, Category (for this per-year record), Budget item, Month Plan item | entity | „One Category in one Budget (ADR-0063). Holds that year's Initial Plan, Current Plan and Execution.” | `glossary.md:51-53`; `adr/0063-one-category-list-across-years.md:5`; `.ai/rules/categories.md:23` |
| Join (Budget Line joins a Budget) | „joins with plan 0”, „first use”; _Avoid_ w Category Merge: „join (that is a Category joining a Budget)” | operation | „It joins a Budget in execution … at its first use in that year, again with plan 0 … a Financial Operation (by hand or from Import), an amount in a Month Plan, or a plan typed in the Budget.” | `glossary.md:52`; `adr/0063-one-category-list-across-years.md:7`; `adr/0067-category-choice-and-archive-on-the-list.md:5,9` |
| Category | „kategoria”; _Avoid_: Tag, Label, Envelope, Category template, Budget Line, a per-Budget Category | entity | „An income or expense bucket that belongs to the User, one for all years (ADR-0063).” | `glossary.md:55-57`; `adr/0063-one-category-list-across-years.md:5`; `prd-v3.md:137-155` |
| Category type | income / expense („przychód / wydatek”) | value | „Its type cannot change under the same predicate” (no Financial Operation in any year, no Budget Line in a Budget in execution) | `glossary.md:56`; `.ai/rules/categories.md:30` |
| Name key | `name_key` | value/policy | „The name key is the name trimmed and case-insensitive (Unicode); diacritics count … The pair (name key, type) is unique across the whole list of the User, archived Categories included” | `glossary.md:56`; `adr/0063-one-category-list-across-years.md:9` |
| Category description | „opis” | value | „The description is plain text, optional, up to 500 characters, shown on „Kategorie” and, read-only, in the Budget row (ADR-0088); never in a selector (ADR-0067).” | `glossary.md:56`; `.ai/rules/categories.md:27` |
| Archive (Category, Budget Line, Account, Term Deposit) | „zarchiwizuj”, „przywróć”; _Avoid_: Archive (for booked history) przy Financial Operation | state/operation | „Archive is global with restore: an archived Category disappears from the choice in operations, Month Plan and a new Budget, and stays in the history” | `glossary.md:56`; `adr/0063-one-category-list-across-years.md:11`; `prd-mvp.md:140-141,221-222,327` (BR-15) |
| Category Group | „grupa”; _Avoid_: parent Category, subcategory, Envelope, a plan on a group | entity | „An optional named group of Categories of one type, across all years (ADR-0063). Has no plan and no settings; sums the plan and Execution of its Categories” | `glossary.md:59-61`; `prd-v3.md:137,165` |
| Category Merge | „scalanie kategorii”, „Scal z inną…”, „Scal”; _Avoid_: join, link, combine, deduplicate, undo | operation | „Folding one Category (the source) into another of the same type (the target) … the source disappears and its Budget Lines, Financial Operations, Month Plan items and Collected pass to the target” | `glossary.md:63-65`; `adr/0078-category-merge.md:5-19` |
| Initial Plan | „plan początkowy”; _Avoid_: Original budget, Baseline | value | „The planned income amounts and expense limits frozen when execution starts, held per Budget Line (ADR-0063). Immutable afterwards, except that a Category Merge adds…” | `glossary.md:39-41`; `prd-mvp.md:316` (BR-04) |
| Current Plan | „plan aktualny” (PRD MVP), „plan bieżący” (UI); _Avoid_: Revised budget, Forecast | value | „The live planned income amounts and expense limits. May change during execution without touching the Initial Plan.” | `glossary.md:43-45`; `prd-mvp.md:317` (BR-05); `cross-view-journeys.md:141` |
| Align | „Wyrównaj”, „Wyrównać plan do wykonania?”; _Avoid_: Zakończ, Close | operation | „Sets the Current Plan of one Budget Line in a Budget in execution to max(0, Execution); Initial Plan unchanged … Not a month close.” | `glossary.md:47-49`; `prd-mvp.md:180` (FR-CAT-17), `:337` (BR-25) |
| Execution | „wykonanie”, „Realizacja” (Dashboard, audyt), „Faktycznie” (miesiąc); _Avoid_: Actuals (in code names) | measure | „Booked income and expense amounts against a Budget Line in a Budget that has started execution.” | `glossary.md:84-86`; `cross-view-journeys.md:137-139` |
| Available Limit | „dostępny limit”, „Pozostały limit” (audyt); _Avoid_: Balance, Available funds, Month Remaining | measure | „Current Plan of an expense Category minus booked expenses. Not cash on Accounts. Not Month Remaining.” | `glossary.md:88-90`; `prd-mvp.md:322-323` (BR-10, BR-11) |
| Planned Balance | „Bilans”; _Avoid_: Balance (unqualified), Liquidity, Month Result | measure | „Income Current Plan minus expense Current Plan for one Budget. A plan-plane summary, not cash on Accounts.” | `glossary.md:160-162`; `prd-mvp.md:296` (FR-REP-12) |
| Budget deficit warning | „ostrzeżenie o planowanym deficycie”; `BudgetDeficitWarning` | policy/event | „Przed rozpoczęciem wykonania system pokazuje ostrzeżenie, jeżeli planowany deficyt nie ma pokrycia w saldach kont obliczonych na początek roku budżetowego.” | `prd-mvp.md:155-156` (FR-BUD-09, -10); `adr/0085-sheet-load-of-past-years.md:10` |
| Year Elapsed | „Postęp roku”; _Avoid_: Year Pace, tempo roku | measure | „The fraction of calendar days of a Budget year that have passed as of an as-of date … A mark on a Category meter, not a money reading.” | `glossary.md:96-98` |
| Year Result | „Wynik roku”; „zysk” / „ostateczny zysk” (słowa użytkownika); _Avoid_: bare Wynik, Bilans, profit | measure | „Execution income minus Execution expense for one Budget year.” | `glossary.md:168-170` |

### Rytm, plan miesiąca, „do wydania”

| Term | Warianty | Rodzaj | Definicja (cytat) | Źródła |
| --- | --- | --- | --- | --- |
| Rhythm | „rytm”; _Avoid_: Paced, One-off, Month Item Kind, Bill, frequency, schedule, cadence | value (historia wpisów) | „An attribute of an expense Category, held as a history of entries (Rhythm, start month)” | `glossary.md:67-74`; `adr/0066-category-rhythm-and-irregular-collected.md:7-22` |
| Fixed Charge | „stała opłata”, „Stała”, „stałe opłaty”; _Avoid_: Bill | value (rytm) | „plan, then the actual amount after the first operation with a positive amount; the Proposal writes the last paid amount.” | `glossary.md:69`; `cross-view-journeys.md:149` |
| Running | „bieżąca” | value (rytm) | „the greater of plan and actual; the Proposal copies the previous month; the only pool of Month Pace.” | `glossary.md:70` |
| Even Annual | „równomierna roczna” | value (rytm) | „the greater of plan and actual; the Proposal writes floor(Current Plan / 12), the remainder in December; shows „zostało X na Y mies.”” | `glossary.md:71` |
| Irregular | „nieregularna”, „nieregularna ze stawką” (prd-v3) | value (rytm) | „Irregular Rate plus surplus; the Proposal writes the Irregular Rate, as Even Annual; has a Collected reading.” | `glossary.md:72`; `prd-v3.md:146` |
| Irregular period | „okres” | state | „Every Irregular entry starts a Collected period … the period ends at the next entry.” | `glossary.md:73`; `adr/0073-irregular-collected-storage-edge-cases-and-warnings.md:7` |
| Paced Category / One-off Category / Month Item Kind (Bill, Running) | „równomierna”, „jednorazowa”, „rachunek / bieżąca” | historyczne (flagi) | „Historical: a flag on the Budget Line, replaced by Rhythm (ADR-0066) and removed in S-24 (ADR-0072).” | `glossary.md:76-82,112-114` |
| Month Plan | „plan miesiąca”, „propozycja” / „niezatwierdzony”, „zatwierdzony”; _Avoid_: monthly Budget, second Budget, Envelope | entity | „The plan of one calendar month of a Budget in execution, beside the annual Current Plan (ADR-0033). Items are the Categories with a Budget Line on that Budget plus one Set-aside. Exists only for the current and future months.” | `glossary.md:100-102`; `adr/0033-month-plan-beside-annual-budget.md:3` |
| Proposal | „propozycja”, „niezatwierdzony” | state | „Is either a Proposal (not approved; amounts by Rhythm …) or Approved. “The month has a plan” includes a Proposal.” | `glossary.md:101`; `adr/0033-month-plan-beside-annual-budget.md:5` |
| Approved Month Plan | „plan zatwierdzony”, kolumna „Zatwierdzony”; _Avoid_: Initial Plan, Baseline | value/state | „The amounts of a Month Plan frozen at approval, immutable afterwards (like Initial Plan)” | `glossary.md:104-106` |
| Current Month Plan | „plan miesiąca”, „plan końcowy” (Month Summary), „Plan”; _Avoid_: „plan bieżący”, Current Plan | value | „The live amounts of a Month Plan after approval, editable during the month (like Current Plan). At the end of the month it is the final plan.” | `glossary.md:108-110`; `adr/0062-month-plan-change-mode-raises-plan-to-actual.md:5-11` |
| Match actual / raise | „Ustaw plan na wydatki”, „Plan podniesiony do wydatków”, change mode „Zmień plan” | operation | „The „match actual” action sets the plan of an expense row … to the actual amount, only when that is greater than the entered amount.” | `glossary.md:109`; `adr/0062-month-plan-change-mode-raises-plan-to-actual.md:5-7` |
| Actual amount | „Faktycznie” (propozycja: „Wydane”, otwarte) | measure | „Actual amount means Execution of that Category from operations dated in that month (refunds netted).” | `glossary.md:117`; `prd-v4.md:232` |
| To Spend | „do wydania”; _Avoid_: Spendable Liquidity, Month Remaining, Available Limit, Month Result, Pozostało | measure | „A signed reading, in Minor units, not stored: income (plan, then the actual amount after the first inflow in the month) − items by Rhythm − Set-aside.” | `glossary.md:116-118`; `prd.md:191`; `adr/0066-category-rhythm-and-irregular-collected.md:11,20` |
| Item over plan | „ponad plan”, `month_item_over_plan` | state/event | „an expense Category whose actual amount in the month exceeds its plan amount, any size, including plan 0, for Fixed Charge and Running; for Even Annual when Execution of the year exceeds Current Plan; for Irregular when the surplus is > 0” | `glossary.md:117`; `adr/0066-category-rhythm-and-irregular-collected.md:13` |
| Set-aside / Draw | „odkładam / dobieram”, „Odkładam”, „odkładanie”; _Avoid_: Savings, transfer, Irregular Rate, Collected | value | „One signed amount per Month Plan: positive („odkładam”) lowers To Spend, negative is a Draw („dobieram”) and raises it. Not a Category, not a transfer, does not change Liquidity.” | `glossary.md:124-126`; `prd.md:202`; `cross-view-journeys.md:148` |
| Default Set-aside Percent | „domyślne odkładam”, „% planowanych przychodów”; _Avoid_: Savings rate | value (ustawienie User) | „A setting of the User: a whole number from 0 to 100, or none (ADR-0082).” | `glossary.md:128-130`; `adr/0082-proposal-set-aside-from-default-percent.md:5` |
| Irregular Rate | „stawka”; _Avoid_: Set-aside, „odkładam”, Fund, Savings, Accrual | value | „The amount of an Irregular item in the Month Plan of a month (ADR-0066).” | `glossary.md:132-134`; `adr/0073-…:15` |
| Collected | „zebrane”; _Avoid_: Fund, Sinking fund, Savings, Set-aside, balance, Account | measure | „A reading, never stored, of the running total of an Irregular Category (ADR-0066).” | `glossary.md:136-138`; `adr/0066-…:26` |
| Surplus | „nadwyżka”, „przekroczenie” (prd-v3) | measure | „The surplus of m is max(0, actual amount − (Collected at the start of the month + Irregular Rate)); it lowers To Spend of its own month.” | `glossary.md:137`; `prd-v3.md:270` |
| Opening Collected | „zebrane startowe”; _Avoid_: Fund balance | value | „The amount typed when a Category is marked Irregular (≥ 0, default 0): Collected at the start of the month of marking.” | `glossary.md:140-142`; `adr/0073-…:7` |
| Collected Coverage | „pokrycie zebranych”, „Zebrane bez pokrycia”, „w tym zebrane”; _Avoid_: Fund, funded, backed | measure | „A reading, never stored, of whether the money that Irregular Categories have collected lies on the Accounts (ADR-0090).” | `glossary.md:144-146`; `adr/0090-collected-coverage.md:5` |
| Month Remaining | „Pozostało w miesiącu” (nazwa UI do zmiany wg prd-v4); _Avoid_: Available Limit, monthly limit, Spendable Liquidity, To Spend | measure | „A signed reading, in Minor units, of leftover Current Plan for one calendar month of a Budget year … It is read only for past months without a Month Plan” | `glossary.md:92-94`; `adr/0024-month-remaining-is-not-available-limit.md:3` |
| Year after the Month / Year Remainder | „W roku … z …”, „zostaje”, „Razem w roku”; _Avoid_: forecast, Year Pace | measure | „Execution of a Category before the current month plus the amount its month item counts with by the To Spend rule of its Rhythm … Year Remainder = Current Plan − Year after the Month” | `glossary.md:120-122`; `prd-v4.md:118,126` (usuwane z wiersza) |
| Left in the month (proponowane) | kolumna „Zostało”, „ponad o X” | measure (planowany odczyt) | „A Running or Even Annual row of the Month Plan shows a column „Zostało” = month plan − actual amount of the month (today's deviation with the sign flipped and a label)” | `prd-v4.md:214`; `roadmap.md:86` (F-10, status ready) |
| Month Pace | „tempo”; _Avoid_: Year Elapsed, Year Pace | measure | „A percentage: the sum of actual amounts … over the sum of plan amounts of the pool of items with Rhythm Running.” | `glossary.md:148-150` |
| Month Elapsed | „upływ dni” | measure | „The day of the month of the as-of date over the number of days in that month.” | `glossary.md:152-154` |
| Month Summary | „podsumowanie miesiąca”, „dobrane od początku roku”; _Avoid_: Month close, carry-over | measure (odczyt) | „A reading of a month from its Month Plan … Settling is only a summary: no carry-over and no closing. Read live, only for past months with an Approved Month Plan.” | `glossary.md:156-158`; `prd.md:203` |
| Deviation | „Odchylenie”, „deviation of totals” | measure | „Deviation of totals = Execution − Current Month Plan … The deviation of an Irregular row is its surplus” | `glossary.md:157`; `adr/0066-…:18` |
| Month Result | „Wynik”; _Avoid_: Balance, Planned Balance, To Spend, bare | measure | „Execution income minus Execution expense for one calendar month of a Budget year.” | `glossary.md:164-166`; `prd-mvp.md:298` (FR-REP-14) |
| Dashboard notice | severity `exceeded` / `warning`; kinds `month_plan_not_approved`, `month_pace_ahead`, `collected_not_covered`, `budget_not_in_execution`, `month_item_over_plan`, To Spend below 0 | event/policy | „severity is exceeded or warning … `month_plan_not_approved`, `month_pace_ahead`, `collected_not_covered` and `budget_not_in_execution` are warning …; every other kind is exceeded.” | `.ai/rules/support.md:11`; `adr/0033-…:9`; `adr/0109-year-turn-notices.md:5-7` |
| Approval deadline | „zatwierdź do 30.11, 23:59” | value | „The notice names its deadline: the last day of the month at 23:59 Polish time (App Day, ADR-0103).” | `glossary.md:101`; `adr/0109-…:5` |

### Operacje, Import, raporty, administracja

| Term | Warianty | Rodzaj | Definicja (cytat) | Źródła |
| --- | --- | --- | --- | --- |
| Financial Operation | „operacja finansowa”, „dochód / wydatek / zwrot”; _Avoid_: Transaction, Payment, Transfer | entity | „An income, expense, or expense refund: dated …, non-zero amount, description, optional Counterparty, one Account, one Category of matching type; the Budget of the year of its date must be in execution” | `glossary.md:187-189`; `prd-mvp.md:184-199` (FR-TRX) |
| Expense refund | „zwrot wydatku”; _Avoid_: Income (for money returned from a purchase) | value/typ | „A negative amount on an expense Category, as a Financial Operation, not Income and not a fourth persisted type.” | `glossary.md:191-193`; `prd-mvp.md:320` (BR-08) |
| Interest | „odsetki” | value | „Interest credited to an Account is Income on that Account and an income Category; it does not name a Term Deposit and is not a Capital Movement.” | `glossary.md:188`; `prd-mvp.md:333` (BR-21) |
| Counterparty | „Nadawca / odbiorca”, „kontrahent” (wyszukiwanie); _Avoid_: Subject, Payee, Payer, Party | value | „The other party of a Financial Operation: the payer on income, the payee on expense or expense refund. Optional. Absent on Own Transfer.” | `glossary.md:195-197`; `cross-view-journeys.md:150`; `changes/counterparty-icons/change.md:3` |
| Raw Statement Description | „oryginalny opis z wyciągu”; _Avoid_: raw_description, Subject | value | „Immutable text from the Import file row that created a Financial Operation, a Capital Movement, or an Import-born Account on an Own Transfer.” | `glossary.md:199-201`; `prd-mvp.md:358` |
| Own Transfer | „transfer własny”, „Przelew własny” (audyt); _Avoid_: Internal transfer, Move, pair, Capital Movement | entity | „A move of money between two of the User’s Accounts. No Category. Does not affect Execution. ATM withdrawal is an Own Transfer from bank to cash.” | `glossary.md:203-205`; `prd-mvp.md:203-211` (FR-TRF); `adr/0105-cross-import-own-transfer-pair.md:3` |
| Capital Movement | „ruch kapitału”, „Ruch kapitałowy” (toast); _Avoid_: Own Transfer, Transfer, Allocation | entity | „A move of capital between one of the User’s liquid Accounts and one Term Deposit. Not a Financial Operation and not an Own Transfer. No Category. Does not affect Execution.” | `glossary.md:207-209`; `prd-mvp.md:232-240` (FR-CM) |
| Rebuild (operation type change) | „przebudowa”, „Zmień w zwrot” | operation | „Przy edycji użytkownik może przebudować operację finansową albo transfer własny w Capital Movement i odwrotnie. Przebudowa odwraca poprzedni wpływ i księguje nowy typ” | `prd-mvp.md:238` (FR-CM-07), `:196-198` (FR-TRX-13…15) |
| Import | _Avoid_: CSV Import, Statement Import, Bank Import, Integration | operation/process | „The controlled creation of Financial Operations, Own Transfers, and Capital Movements from rows in a CSV or XLSX file, after the User chooses an Import format, maps or confirms columns, and reviews a preview. Not a live connection to a bank.” | `glossary.md:244-246`; `prd-mvp.md:242-275` (FR-IMP) |
| Import format | mBank (CSV), BNP Paribas (XLSX), Other / „Inny”; _Avoid_: Integration, Connector, Preset | value | „A named layout of a bank export file” | `glossary.md:248-250`; `prd-mvp.md:249` |
| Import duplicate | _Avoid_: Transaction duplicate, bank transaction id | state (wiersza podglądu) | „A preview row that is the same Import row as an already-committed Import-born Financial Operation, Own Transfer, or Capital Movement: same User, Account, date, signed file amount, and Raw Statement Description, frozen at that commit.” | `glossary.md:252-254`; `prd-mvp.md:265` (FR-IMP-18) |
| Import pair candidate | _Avoid_: Transaction match, transfer duplicate, link, pair | state (wiersza podglądu) | „A later Import row that is the other Account’s view of an existing Import-born Financial Operation or Own Transfer.” | `glossary.md:256-258`; `prd-mvp.md:268` (FR-IMP-21: „oknie trzech dni”) |
| Import category suggestion | „✦ podpowiedź”; _Avoid_: auto-categorisation, AI categorisation | value (odczyt) | „A Category preselected on an Import preview row, read when the preview is built and never stored” | `glossary.md:260-262`; `.ai/rules/js-import.md:49` |
| Sheet Load | „wczytanie arkusza”, `budget:load-sheet`, `budget:unload-sheet`; _Avoid_: Import, migration, archival data | operation (admin) | „A one-off administrative command that writes a past year from an `xlsx` sheet as a Budget in execution with ordinary Financial Operations on a Sheet Account (ADR-0085). Not an Import” | `glossary.md:19-21`; `adr/0085-…:5`; `adr/0089-category-change-of-sheet-operations.md:5` |
| Period Report | „Raport”, „Różnica”; tryby „Rok | Miesiąc | 12 miesięcy | Trend | Lata”; _Avoid_: Period (for a Budget), Multi-year Report | measure (odczyt) | „A reading of one Budget for one calendar month or for the whole year, or of the last twelve closed months across Budgets” | `glossary.md:172-185` |
| Ranking / Category Panel / Trend / Years / Last twelve months | „Kategorie | Grupy”, „Udział”, „Wynik 12 miesięcy”, „Do 14 listopada” (Same-day Cut), „Pełne lata” (Full Years), „Zmiana od 2020”, „Średnio rocznie”, „Najszybciej rośnie” | measure (odczyty) | np. „Last twelve months (ADR-0081): a Period Report of the 12 closed calendar months ending with the month before today (App Day)” | `glossary.md:175,177,179,182,184`; `adr/0108-years-open-in-full-years-in-january.md:5` |
| Share | „Udział” | measure | „Expense rows … carry a share: tenths of a percent of the period's expense total, rounded half away from zero … income rows have no share.” | `glossary.md:173` |
| Year over year | „Różnica”, „N − 1” | measure | „when the User has a Budget of year N − 1 in execution, the report of year N shows beside every amount the same Category’s amount in the equivalent period of N − 1, joined by the list Category id” | `glossary.md:173` |
| User snapshot | `user:backup`, `user:restore`, `user:reset-data`; „snapshot of the User” | operation (admin) | „Administrator może wyeksportować snapshot danych domenowych użytkownika (`user:backup {user}`).” | `prd-mvp.md:305-309` (FR-ADM-01…05); `glossary.md:64`; `.ai/rules/snapshot.md:13` |
| Cash operation (MCP write) | „cash expense, refund or income” | operation | „One tool records a cash expense, refund or income. It is idempotent by a `request_id` … always asks the user for approval” | `adr/0110-mcp-server-with-oauth-through-passport.md:11`; `.ai/rules/mcp.md:30` |

### Tezy (bez znaczenia w runtime)

| Term | Cytat | Źródło |
| --- | --- | --- |
| Dwie perspektywy: budżet vs płynność | „Produkt łączy dwie odrębne perspektywy: **budżet** … **płynność**” | `prd-mvp.md:7-10` |
| Założenia budżetowe (Roczność, Uprzedniość, Kompletność, Szczegółowość, Realność i ostrożność, Równowaga, Celowość, Kontrola uprzednia, Przejrzystość, Rozdzielenie budżetu od płynności) | „**Rozdzielenie budżetu od płynności** — limit kategorii nie oznacza dostępności środków na kontach.” | `mvp.md:21-30` |
| „nie wydawać więcej, niż zarobiono” (z odstępstwami) | „odstępstwo od zasady „nie więcej, niż zarobiono” jest jawną decyzją, a nie błędem.” | `prd.md:187` |
| Single-user household tool | „A single-user household budget and liquidity tracker” | `glossary.md:3`; `AGENTS.md` (nagłówek) |

## Lifecycles

### Budget (entity) — evidence
- **(brak) → draft**: „Użytkownik może utworzyć szkic budżetu dla roku, dla którego nie ma jeszcze budżetu.” (`prd-mvp.md:147`). Nowy Budget: „gets a Budget Line for every active Category of the list, with the plan from the newest earlier Budget (a draft counts)” (`glossary.md:32`; `adr/0068-new-budget-from-active-list-categories.md:5-12`).
- **draft → (usunięty)**: „Szkic budżetu może zostać usunięty.” (`prd-mvp.md:149`).
- **draft → execution** (User, na stronie Budżetu): „Rozpoczęcie wykonania zapisuje plan początkowy jako kopię bieżącego planu.” / „jest nieodwracalne.” (`prd-mvp.md:151-152`); warunek ostrzegawczy (nie blokuje): deficit warning (`prd-mvp.md:155-156`). Import nigdy nie startuje wykonania: „The Import never starts an execution: starting it is irreversible and stays on the Budget page.” (`adr/0106-import-row-in-a-year-without-budget-in-execution.md:11`).
- **execution, waiting for its year** → **execution, current**: „The mark and the line disappear at 00:00 Polish time on 1 January, when the year becomes current.” (`adr/0109-year-turn-notices.md:9`).
- **execution → ?**: brak przejścia końcowego. „Budżetu w fazie wykonania nie można usunąć.” (`prd-mvp.md:153`); „Brak formalnego zamknięcia roku oznacza, że starszy budżet pozostaje w fazie wykonania i może przyjmować operacje historyczne.” (`prd-mvp.md:154`). Year Close usunięty (`adr/0104-…:7`).
- **Sheet Load**: tworzy Budget od razu „already in execution” (`adr/0085-…:5`); `budget:unload-sheet` „undoes one year” (`glossary.md:20`). Rok wczytany: „closed for hand-entry and Import” (`glossary.md:20`).
- Brak: przejście execution → draft (nieodwracalność, evidence), zamknięcie roku (świadomie brak).

### Month Plan (entity) — evidence
- **(nie istnieje) → Proposal**: istnieje tylko dla bieżącego i przyszłych miesięcy Budget in execution (`glossary.md:101`); „a Proposal always exists for the current month” (`adr/0033-…:9`). Proposal nie jest zapisywana: „a Proposal is not stored (`month_plans.approved_at` is NOT NULL)” (`adr/0066-…:22`).
- **Proposal → Approved** (User, „Zatwierdź”): „Approving freezes it in the Approved Month Plan” (`glossary.md:133`); prd-v4: „Only a click on „Zatwierdź” approves the plan.” (`prd-v4.md:92`). Termin: ostatni dzień miesiąca 23:59 czasu polskiego (`glossary.md:101`).
- **Approved → Approved (Current Month Plan edytowany)**: „editable during the month” (`glossary.md:109`); „nothing is saved before „Zapisz zmiany”” (`glossary.md:109`).
- **Proposal → past (bez planu)**: „After it the month is past, has no Proposal and cannot be approved (ADR-0109).” (`glossary.md:101`).
- **Approved → past z planem**: wtedy Month Summary: „Read live, only for past months with an Approved Month Plan.” (`glossary.md:157`); brak zamknięcia: „no carry-over and no closing” (`glossary.md:157`).
- Wyjątek mutacji: Category Merge sumuje kwoty (`glossary.md:105`).

### Category (entity) — evidence
- **create** (aktywna; nowa wydatkowa „is Running”, `glossary.md:73`) → dołącza do drafts z planem 0 (`glossary.md:52`).
- **active → archived → active (restore)**: „Archive is global with restore” (`glossary.md:56`); archiwizacja ustawia archiwum Budget Line bieżącego roku w wykonaniu i usuwa linie z drafts (`glossary.md:52`).
- **→ deleted**: tylko gdy „no Financial Operation in any year and no Budget Line in a Budget in execution” (`glossary.md:56`; `adr/0067-…:24`).
- **→ merged (source disappears)**: target musi być aktywny, source może być archiwalny (`glossary.md:64`; `adr/0078-…:5`). Nieodwracalne w aplikacji, powrót przez `user:restore` (`adr/0078-…:19`).
- **Rhythm history**: zmiana „works from the current calendar month; past months do not change” (`glossary.md:73`).

### Irregular period / Collected (stan wyliczany) — evidence
- **start**: „Every Irregular entry starts a Collected period and carries the Opening Collected” (`glossary.md:73`).
- **trwa przez 31 grudnia**: „It passes through 31 December without a step” (`glossary.md:137`).
- **koniec**: „Removing „nieregularna” ends it; marking again starts anew.” (`glossary.md:137`).
- **merge**: nowy okres od bieżącego miesiąca z sumą Collected (`glossary.md:137`; `adr/0078-…:15`).

### Account / Term Deposit (entity) — evidence
- Account: create (data i saldo otwarcia) → active ⇄ archived; delete tylko bez operacji: „Konto bez operacji może zostać usunięte.” / „Konto użyte w operacji nie może zostać usunięte, ale może zostać zarchiwizowane.” (`prd-mvp.md:139-141`).
- Term Deposit: „Lokatę bez ruchów kapitału można usunąć. Lokaty użytej w Capital Movement nie można usunąć, ale można ją zarchiwizować i przywrócić.” (`prd-mvp.md:221`); „Po utworzeniu data otwarcia jest niezmienna.” (`prd-mvp.md:220`). Data zakończenia nie jest przejściem stanu („nie jest kalendarzem zapadalności”, `prd-mvp.md:228`).
- Sheet Account: „cannot be edited, restored or deleted” (`glossary.md:16`).

### Financial Operation / Own Transfer / Capital Movement — evidence
- create (ręcznie, Import, MCP) → edit → delete; edycja „odwraca jej poprzedni wpływ przed zastosowaniem nowego” (`prd-mvp.md:421`).
- przejścia typu: income ⇄ expense refund (`prd-mvp.md:196-197`), FO/OT ⇄ CM (`prd-mvp.md:238`); zabronione: zwykły wydatek ⇄ dochód (`prd-mvp.md:198`).
- Import pair: FO (pierwsza noga) → Own Transfer: „Execution reverts, then the other Account moves” (`adr/0105-…:3`); brak „unpair” (`adr/0105-…:3`).
- Operacja Sheet Account: tylko zmiana Category (`adr/0089-…:5`).

### Import row (proces) — evidence
- plik → podgląd (valid / invalid / Import duplicate / Import pair candidate; „Oba startują odznaczone”, `prd-mvp.md:246`) → wybór przez User → zatwierdzenie „atomowo albo żadna” (`prd-mvp.md:267`). Wiersz w roku bez Budget in execution blokuje cały zestaw (`adr/0106-…:10`).

### Balance Reconciliation — evidence
- zapis (Account, D, saldo banku); ponowny zapis tego samego dnia zastępuje (`glossary.md:220`); stan „agrees” wyliczany i może się zmienić po późnej operacji (`glossary.md:220`). Usuwanie: „deleting a reconciliation in this change” odrzucone (`adr/0091-…:27`) — przejście brakujące świadomie.

## Rules

Kandydaci na niezmienniki; egzekwowania nie oceniam (kod nieczytany).

### Polityki (cały produkt)

| # | Reguła (cytat) | Wiąże | Źródło |
| --- | --- | --- | --- |
| P1 | „Każdy użytkownik ma własną, odizolowaną przestrzeń danych.”; „Po zalogowaniu użytkownik ma dostęp wyłącznie do własnych danych.” | User, wszystkie byty | `prd-mvp.md:68,128`; `mvp.md:146`; MCP: „A tool reaches data only through `$request->user()` relations” (`.ai/rules/mcp.md:14`) |
| P2 | „Wszystkie kwoty są wyrażone w PLN i mają dokładność do jednego grosza.” / „Obliczenia pieniężne nie mogą używać arytmetyki zmiennoprzecinkowej.” | Minor unit | `prd-mvp.md:313-314`; `glossary.md:237` |
| P3 | „Every „today”, „current month” and „current calendar year” in the domain is the App Day” | App Day | `adr/0103-…:5`; `.ai/rules/app-day.md:11` |
| P4 | „Rozdzielenie budżetu od płynności — limit kategorii nie oznacza dostępności środków na kontach.” / „Dostępny limit nie jest informacją o dostępności środków na kontach.” | Available Limit, Spendable Liquidity | `mvp.md:30`; `prd-mvp.md:323` (BR-11) |
| P5 | „Przekroczenie limitu oraz ujemne saldo konta albo lokaty są dozwolone.” (ostrzeżenia nie blokują) | Available Limit, Account, Term Deposit | `prd-mvp.md:324` (BR-12), `:346`; `glossary.md:211` |
| P6 | „Historia elementu użytego w operacjach albo ruchach kapitału jest zachowywana przez archiwizację zamiast usunięcia.” | Account, Category, Term Deposit | `prd-mvp.md:327` (BR-15) |
| P7 | Atomowość: „Utworzenie, edycja albo usunięcie transferu albo Capital Movement aktualizuje obie strony atomowo.”; Import „zapisywane atomowo albo żadna nie zostaje zapisana” | Own Transfer, Capital Movement, Import | `mvp.md:145`; `prd-mvp.md:267` (FR-IMP-20); `prd-mvp.md:369` (NFR-DAT-01) |
| P8 | „Wszystkie operacje zmieniające dane zachowują spójność sald kont, sald lokat oraz wykonania kategorii.” | Account, Term Deposit, Execution | `prd-mvp.md:371` (NFR-DAT-03) |
| P9 | „Every snapshot version ever written must still restore” | User snapshot | `.ai/rules/snapshot.md:11` |
| P10 | „An amount shown in two places is equal to the grosz” (raport = Month Result, suma roku = Execution) | Period Report, Month Result, Execution | `prd-v4.md:203`; `.ai/rules/reports.md:25-27`; `prd-v2.md:233` |
| P11 | „Calculations do not change” (wersja v4) | To Spend, Collected, Execution | `prd-v4.md:64,210` |
| P12 | „A Month Plan is approved only by an explicit approval action.” | Month Plan | `prd-v4.md:111,194` |
| P13 | Dashboard: „its Budget area always reads the User’s Budget for today’s calendar year” | Dashboard, Budget | `adr/0031-…:3`; `prd-v4.md:169` (FR-024) |
| P14 | Zmiana reguły słownika zaczyna się od wpisu w słowniku i ADR | glossary | `AGENTS.md` „Hard rules”; `prd-v4.md:197`; `context/foundation/agents/domain.md:12` |
| P15 | „Years are linked by the Category id, never by name and type” | Category | `.ai/rules/categories.md:26` |
| P16 | Severity powiadomień ustala serwer; UI grupuje „by severity only, never by kind” | Dashboard notice | `.ai/rules/support.md:11` |

### Reguły jednego bytu

| # | Reguła (cytat) | Wiąże | Źródło |
| --- | --- | --- | --- |
| R1 | „At most one Budget per User per year.” | Budget | `glossary.md:32`; `prd-mvp.md:315` (BR-03) |
| R2 | „Initial Plan … Immutable afterwards, except that a Category Merge adds the Initial Plans of two folded Budget Lines” | Initial Plan | `glossary.md:40`; `prd-mvp.md:316` |
| R3 | „Rozpoczęcie wykonania jest nieodwracalne.”; „Budżetu w fazie wykonania nie można usunąć.” | Budget | `prd-mvp.md:152-153` |
| R4 | „the Budget of the year of its date must be in execution, and the Category joins it as a Budget Line” | Financial Operation, Budget | `glossary.md:188`; `prd-mvp.md:188` (FR-TRX-05), `:325` (BR-13) |
| R5 | Own Transfer i Capital Movement bez interesu w fazie Budżetu: „an own transfer and a capital movement without interest do not” (need the year in execution) | Own Transfer, Capital Movement | `adr/0106-…:5` |
| R6 | „Data operacji nie może przypadać w przyszłości.”; nie wcześniej niż data otwarcia konta | Financial Operation, Account | `prd-mvp.md:186,138`; `glossary.md:12` |
| R7 | „Opening date cannot be later than the earliest Financial Operation, Own Transfer, or Capital Movement on that Account.” | Account | `glossary.md:12`; `prd-mvp.md:137` |
| R8 | Category: „The pair (name key, type) is unique across the whole list of the User, archived Categories included” | Category | `glossary.md:56`; `adr/0063-…:9` |
| R9 | Category delete: „only when it has no Financial Operation in any year and no Budget Line in a Budget in execution”; type change pod tym samym predykatem | Category | `glossary.md:56`; `adr/0067-…:24`; `.ai/rules/categories.md:30` |
| R10 | Category Merge: „same type”, „The target must be active”, „The sums of every Budget and Month Plan are the same before and after”; snapshot przed zapisem | Category Merge | `glossary.md:64`; `adr/0078-…:5,19` |
| R11 | Category Group: „Its name is unique within the type … Its type is fixed when it is created.”; grupa bez planu | Category Group | `glossary.md:60`; `prd-v3.md:286` |
| R12 | Archived Category „joins no Budget”; „disappears from the choice in operations, Month Plan and a new Budget” | Category, Budget Line | `glossary.md:56` |
| R13 | Approved Month Plan „frozen at approval, immutable afterwards … They do not change when the annual Current Plan changes.” | Approved Month Plan | `glossary.md:105`; `adr/0033-…:3` |
| R14 | Month Plan „Exists only for the current and future months.”; po terminie „cannot be approved” | Month Plan | `glossary.md:101` |
| R15 | To Spend „May be negative and blocks nothing”; ostrzeżenie tylko gdy „negative and lower than before”; Own Transfer i Capital Movement „do not change it” | To Spend | `glossary.md:117`; `prd.md:193` |
| R16 | Set-aside „Not a Category, not a transfer, does not change Liquidity.”; „|Draw| > Spendable Liquidity gives a warning without a block” | Set-aside | `glossary.md:125` |
| R17 | Collected „never stored”; „max(0, …)” w każdym miesiącu; „Does not change Account balances, Liquidity, Execution or Month Result” | Collected | `glossary.md:137`; `adr/0066-…:26` |
| R18 | Rhythm: „A change works from the current calendar month; past months do not change.”; „An income Category has no Rhythm.” | Rhythm | `glossary.md:73` |
| R19 | Irregular: „match actual” „do not apply to an Irregular item” | Current Month Plan, Irregular | `glossary.md:109`; `adr/0066-…:49` |
| R20 | Term Deposit: „Not an Own Transfer endpoint and not the Account of a Financial Operation.”; „interest does not change the Term Deposit” | Term Deposit | `glossary.md:24`; `prd-mvp.md:330` (BR-18) |
| R21 | Capital Movement: „positive, non-zero amount”; „Both endpoints must already exist”; brak ruchu lokata → lokata | Capital Movement | `glossary.md:208`; `prd-mvp.md:240` (FR-CM-09) |
| R22 | Own Transfer: „dwoma różnymi, niezarchiwizowanymi kontami”; „May make the source Account’s current balance negative.” | Own Transfer | `prd-mvp.md:203`; `glossary.md:204` |
| R23 | Cross-Import pair „leaves this single record … does not move balances twice” | Own Transfer, Import pair candidate | `glossary.md:204`; `adr/0105-…:3` |
| R24 | „Dwa wiersze tego samego pliku nie są parowane jako strony jednego transferu własnego.” | Import | `prd-mvp.md:264` (FR-IMP-17) |
| R25 | Import duplicate / pair candidate startują odznaczone; „Niepoprawny wiersz wygrywa z obiema nakładkami.” | Import | `prd-mvp.md:246`; `prd-v4.md:167` (FR-023, ADR-0011) |
| R26 | „Import does not create a Term Deposit.”; „Import nie zgaduje zwrotu.” | Import | `glossary.md:245`; `prd-mvp.md:199` (FR-TRX-16) |
| R27 | Import strip: „Every Import format omits payment-instrument numbers from the live description and Counterparty”; Raw Statement Description „Immutable” | Import, Raw Statement Description | `glossary.md:200,245` |
| R28 | Edycja „nie zamienia zwykłego (dodatniego) wydatku w dochód ani dochodu w zwykły wydatek” | Financial Operation | `prd-mvp.md:198` (FR-TRX-15), `:329` (BR-17) |
| R29 | Interest split: „Kwota odsetek musi być dodatnia i mniejsza od kwoty z pliku”; „Ręczne dodanie nigdy nie tworzy obu rekordów w jednym zapisie.” | Import, Capital Movement | `prd-mvp.md:273` (FR-IMP-26) |
| R30 | Balance Reconciliation: „D is not in the future and not before the Account opening date … One Account has at most one per day”; „blocks nothing” | Balance Reconciliation | `glossary.md:220`; `adr/0091-…:11-14` |
| R31 | Balance on a Date: „For a D on or after the last dated record of the Account it equals the current balance” | Balance on a Date, Account | `glossary.md:216` |
| R32 | Sheet Load: „changes no balance of a real Account and no value of the Budgets 2026 and 2027”; operacje: tylko zmiana Category | Sheet Load, Sheet Account | `glossary.md:20`; `adr/0089-…:5` |
| R33 | Sheet Account „left out of the liquidity at the start of the year, Spendable Liquidity and Total funds” | Sheet Account | `glossary.md:16` |
| R34 | Capital Movement into a Term Deposit „does not change Total funds” | Total funds | `glossary.md:233`; `prd-mvp.md:332` (BR-20) |
| R35 | First Run nie wymaga lokaty | First Run | `glossary.md:241`; `prd-mvp.md:227` |
| R36 | MCP write: „idempotent by a `request_id`”, „always asks the user for approval”, rejestrowane tylko z `MCP_WRITE_ENABLED` | Cash operation | `adr/0110-…:11`; `.ai/rules/mcp.md:30` |
| R37 | Selected Budget year: stary rok sesji ustępuje po przełomie (`S === C && AppDay::today()->year > C`) | Budget (session year) | `adr/0111-…:5` |

## Multiple meanings

| Słowo | Znaczenie A | Znaczenie B (i dalsze) | Uwagi |
| --- | --- | --- | --- |
| „rachunek” | Month Item Kind Bill (historyczne) | bank Account („rachunek bankowy”) | „„Rachunek” here is a kind of item, not an Account („rachunek bankowy” in the UI).” (`glossary.md:113`); też „rachunek” = płatność nieregularna (`prd-v3.md:152`) |
| „konto” / Account | holding (Account) | login identity („konto logowania”, `prd-mvp.md:67`; „Usuń konto” w Settings) | „„Usuń konto” deletes the login account and all its data, not a bank Account” (`prd-v4.md:130`); `glossary.md:9,13` _Avoid_ |
| „zebrane startowe” | Opening Collected (kwota wpisana przy oznaczeniu): „Polish UI copy: „zebrane startowe”” | Collected na 1 stycznia na ekranie Budżetu: „„Zebrane startowe” on the Budget screen is not this amount but the Collected on 1 January of the Budget year” | Oba w jednym haśle `glossary.md:141`; też `adr/0066-…:7` vs `:28`; `adr/0073-…:3` |
| „bieżąca / bieżący” | Rhythm Running („bieżąca”, `glossary.md:70`) | Current Plan („plan bieżący”, `glossary.md:110`); oznaczenie bieżącego roku w menu („bieżący”, `adr/0109-…:9`) | inference: trzy pojęcia o tym samym rdzeniu w jednym widoku |
| „Pozostało / zostało / zostaje” | Month Remaining („Pozostało w miesiącu”, `glossary.md:93`) | Available Limit („Pozostały limit”), Year Remainder („zostaje”), Even Annual „zostało X na Y mies.”, proponowane „Zostało” w wierszu (`prd-v4.md:214`) | audyt: `cross-view-journeys.md:140`; prd-v4 odbiera „Pozostało w miesiącu” Month Remaining (`prd-v4.md:214,233`) |
| „left in the year” | Available Limit w Budżecie | Year Remainder w Plan miesiąca | „one Category shows two different "left in the year" numbers in the Budget and in the Month Plan without saying why” (`prd-v4.md:38`); rozstrzygnięcie: Available Limit w obu (`prd-v4.md:126`) |
| „Realizacja” | faza Budżetu („w realizacji”) | kolumna kwoty na Dashboardzie | `cross-view-journeys.md:138` |
| „Wykonanie” | kwota (Budżet) | % z paskiem (Dashboard) | `cross-view-journeys.md:139`; glossary: Execution „UI may say “wykonanie”” (`glossary.md:86`) |
| „Plan” | Current Plan („Plan bieżący”, „Plan aktualny” w Category Merge) | Current Month Plan („Plan”), Approved („Zatwierdzony”), „Końcowy” | `cross-view-journeys.md:141`; `glossary.md:110` |
| „odkładam” | Set-aside | stawka Irregular w szkicach („odkładam 150 · zebrane 450”) | `prd-v3.md:294`; rozstrzygnięte: „„Odkładam” stays only for Set-aside” (`adr/0066-…:7`) |
| „Wynik” | Month Result („Wynik”) | Year Result („Wynik roku”), „Wynik 12 miesięcy” (nigdy Year Result) | `glossary.md:166,169,179`; „bare Wynik” _Avoid_ dla Year Result (`glossary.md:170`) |
| „Dochody” / „Przychody” | ten sam typ income, dwie nazwy | — | `cross-view-journeys.md:142` (rekomendacja: „Dochody”) |
| „Transfer własny” / „Przelew własny” | Own Transfer | to samo w toastach i Balance Reconciliation | `cross-view-journeys.md:144` |
| join | Budget Line dołącza do Budżetu | (zakazane) merge Kategorii | „_Avoid_: join (that is a Category joining a Budget)” (`glossary.md:65`) |
| Period | okres raportu | (zakazane) Budget | `glossary.md:33,185` |
| „over plan” / „exceeded” | item over plan (Month Plan) | przekroczenie Available Limit (rok); Negative Balance Warning „Distinct from exceeding an Available Limit” | `glossary.md:117,212`; Even Annual: przekroczenie wobec roku vs miesiąc „Zostało” (`prd-v4.md:234`, otwarte) |
| „równomierna” | Paced (historyczne, „równomierna”) | Even Annual („równomierna roczna”) | `glossary.md:77,71`; inference: kolizja z danymi/archiwum sprzed S-24 |
| Deviation „Odchylenie” | odchylenie (actual − plan) | czytane przez User jako „ile zostało” (zielone −1 388,57) | `prd-v4.md:38,76` |
| Archive (dwa poziomy) | archiwum listy Category (tylko wybór) | archiwum Budget Line (sumy, liczniki, Proposal) | „Archive has two levels” (`adr/0063-…:11`; `.ai/rules/categories.md:42`) |

## Conflicting statements

Starsze → nowsze. Daty z frontmatter PRD lub z kolejności/notek ADR. Synteza porównuje kod z kolumną „nowsze”.

| # | Temat | Starsze (cytat, źródło) | Nowsze (cytat, źródło) |
| --- | --- | --- | --- |
| C1 | Tożsamość Category | „Kategoria należy do jednego budżetu rocznego.” (`prd-mvp.md:165` FR-CAT-02); „Skopiowane kategorie są osobnymi rekordami; ta sama nazwa w dwóch latach nie oznacza tej samej kategorii.” (`prd-mvp.md:406`); „tożsamość Category ponad latami” poza zakresem (`prd-mvp.md:494`); `adr/0014-…:3` | „A Category belongs to the User, once for all years” (`adr/0063-…:5`); „ADR-0014 is superseded entirely” (`adr/0063-…:28`); `glossary.md:56` |
| C2 | Tworzenie Budżetu | kopiowanie kategorii ze źródła, wybór źródła, pusty szkic (`prd-mvp.md:157-160` FR-BUD-11…14; `prd-mvp.md:175-176`) | „A new Budget gets one Budget Line for every active … Category … There is no choice of source and no option to create a Budget without Categories.” (`adr/0068-…:5`) |
| C3 | Flagi vs Rhythm | „Kategoria wydatkowa jest Paced Category (domyślnie) albo One-off Category.” (`prd-mvp.md:178`); „rachunek” / „bieżąca” (`prd.md:115,134`); nieregularny jako „trzeci rodzaj pozycji planu miesiąca” (`prd-v2.md:249`) | „Rytm zastępuje flagi” (`prd-v3.md:138`); `adr/0066-…:7`; flagi „removed in S-24 (ADR-0072)” (`glossary.md:77`) |
| C4 | Pula Month Remaining | „Month Remaining dotyczy wyłącznie puli równomiernych” (`prd-mvp.md:85`); „One-off Category nie ma Month Remaining” (`prd-mvp.md:179`); `adr/0024-…:3` | „the pool (all expense Categories of that Budget with Rhythm Fixed Charge or Running …). Even Annual and Irregular have none.” (`glossary.md:93`); `adr/0066-…:44` |
| C5 | Gdzie Month Remaining | FR-TRX-08, FR-REP-13 dla miesięcy bez planu (`prd-mvp.md:191,297`) | „Month Remaining stays only for past months without a Month Plan” (`adr/0033-…:7`); `glossary.md:93` |
| C6 | Filtr Operacji po kategorii | „Filtr kategorii jest zapytaniem po nazwie i typie, nie po tożsamości rekordu.” (`prd-mvp.md:281` FR-OPS-03; `:481`); `adr/0016-…:3` | „the Operations filter is by list Category (id) across all years, and a rename no longer splits the history” (`adr/0063-…:30`); `.ai/rules/categories.md:26` |
| C7 | Propozycja stycznia | „styczeń bierze kwoty z grudnia dla kategorii o tej samej nazwie i typie” (`prd.md:102`); `adr/0033-…:5` | „January reads December of the same list Category … (an id, not a lookup by name and type)” (`adr/0063-…:31`) |
| C8 | One-off w Propozycji | „A One-off Category always starts at 0” (`adr/0033-…:5`); „Kategorie jednorazowe nie kopiują kwoty” (`prd.md:204`) | „becomes the Even Annual and Irregular average” (`adr/0066-…:45`) |
| C9 | Stawka Irregular | „1/12 swojego planu rocznego” (`prd-v2.md:238`) | „floor(Current Plan / 12) …, December takes the remainder (Current Plan − 11 × floor)” (`glossary.md:133`; `adr/0066-…:24`) |
| C10 | Collected na koniec roku | „Na koniec roku niewydane „zebrane” obniża plan roczny tej kategorii i przechodzi do wyniku roku.” (`prd-v2.md:242`; też `:206`) | „31 grudnia: niewydane zebrane przechodzi na styczeń” (`prd-v3.md:154`); „It passes through 31 December without a step” (`glossary.md:137`; `adr/0066-…:28`) |
| C11 | Podłoga Collected | „nie mniej niż 0” jako jedna suma (`prd-v3.md:272`) | „The floor at 0 applies in every month … this refines the single „not less than 0” sum of PRD v3” (`adr/0066-…:26`) |
| C12 | Collected przy saldach | „Bez osobnego odczytu „w tym zebrane” przy saldzie” (`prd-v3.md:151`); „A Collected reading beside the balances is not added” (`adr/0066-…:26`) | Collected Coverage: „konta, bez lokat · w tym zebrane 600,00 zł” (`adr/0090-…:5`); `glossary.md:145` |
| C13 | Fundusz wydatków nieregularnych | „Fundusz wydatków nieregularnych … poza” (`prd.md:223`); „We rejected … an irregular-expense fund” (`adr/0033-…:11`) | Collected istnieje, ale „The rejected „irregular-expense fund” stays rejected: Collected is a reading in the plan, not a fund with transfers” (`adr/0066-…:45`) — inference: nie sprzeczność, tylko zawężenie |
| C14 | Grupy kategorii | „Grupy kategorii i domyślna lista kategorii” jako Non-Goal (`prd-v2.md:261`) | „Struktura: dwa poziomy. Grupa (opcjonalna …)” (`prd-v3.md:137`); `glossary.md:60` |
| C15 | Procent „odkładam” | „Procent od zarobków w „odkładam”” jako Non-Goal (`prd.md:225`) | Default Set-aside Percent (`adr/0082-…:5`; `glossary.md:129`) |
| C16 | Opis kategorii w Budżecie | „shown and edited only on „Kategorie”. The selectors, the Month Plan, Import and the reports do not show it.” (`adr/0067-…:13`) | „shown on „Kategorie” and, read-only, in the Budget row (ADR-0088)” (`glossary.md:56`; `.ai/rules/categories.md:27`) |
| C17 | Dane historyczne | „dane 2025 tylko jako mock na devie … produkcja porównuje lata od 2027” (`prd-v3.md:199,256,287`, z adnotacją) | Sheet Load 2022–2025 (`adr/0085-…:3`), 2020–2021 (`adr/0085-…:9`, ADR-0096), 2019 (ADR-0102, tylko tytuł); „Budgets 2019–2027” (`prd-v4.md:26`) |
| C18 | Operacje Sheet Account | „their Category cannot be changed in the UI” (`adr/0085-…:22`) | „An operation of a Sheet Account can change its Category, and only its Category.” (`adr/0089-…:5`) |
| C19 | „Dziś” | zdania „in UTC” w ADR-0074…0098 (wg `adr/0103-…:21`) | App Day Europe/Warsaw (`adr/0103-…:5`); `glossary.md:36` |
| C20 | Typ kategorii | „Po rozpoczęciu wykonania nie można zmienić typu istniejącej kategorii.” (`prd-mvp.md:169`) | blokada typu przy jakiejkolwiek operacji w dowolnym roku albo Budget Line w Budget in execution (`prd-v3.md:162`; `glossary.md:56`) |
| C21 | Zmiana daty na inny rok | „Zmiana daty na inny rok wymaga wskazania kategorii z docelowego budżetu” (`prd-mvp.md:194`, `:349`) | inference: przy jednej liście ta sama Category dołącza do docelowego Budżetu („joins it as a Budget Line”, `glossary.md:188`); odrzucona tylko zmiana daty dla archiwalnej bez linii (`adr/0067-…:7`) |
| C22 | Wersja snapshotu | „JSON wersji 5 … Restore przyjmuje wersje 1–5” (`prd-mvp.md:305`) | wersje do 13 (`.ai/rules/snapshot.md:17`; `adr/0091-…:19`) |
| C23 | Pojęcia nigdy niezbudowane | Agenda, Cash Expectation (`prd-mvp.md:486`; `prd.md:30`); Reserve, Year Close, Earmark (`prd-v3.md:29,295`) | „leave the glossary” (`adr/0104-…:3`); notki „Amended by ADR-0104” w `adr/0031-…:7`, `0063-…:50`, `0066-…:67`, `0067-…:24`, `0078-…:41`, `0091-…:29` |
| C24 | Kolumna „Zatwierdzony” | „The table gets a column "Zatwierdzony" before "Plan"” (`adr/0060-…:11`; `.ai/rules/js-month-plan.md:15`) | „[removed] The separate „Zatwierdzony” column” (`prd-v4.md:117`) — **draft**, ADR jeszcze nie napisany (F-10 `status: ready`, `roadmap.md:98`) |
| C25 | Year after the Month w wierszu | odczyt „W roku … z …”, „zostaje” (`glossary.md:121`; `adr/0066-…:17`) | „[removed] The Year after the Month reading … from the Month Plan row” (`prd-v4.md:118`) — **draft** |
| C26 | Nazwa UI Month Remaining | „Polish UI copy: „Pozostało w miesiącu”” (`glossary.md:93`) | „Month Remaining gets another Polish UI name” (`prd-v4.md:214`) — **draft**, nazwa otwarta (`prd-v4.md:233`) |
| C27 | Model użytkowników | „MVP obsługuje wielu niezależnych użytkowników.” (`prd-mvp.md:12`; `:66`) | „Single-user household budget” (`glossary.md:3`; `AGENTS.md`); „data is isolated per user; one person actually uses it” (`prd-v4.md:26`) — inference: nie sprzeczność modelu (izolacja per User trwa), tylko teza produktu |
| C28 | „Funkcje AI” | „funkcje AI” poza zakresem MVP (`prd-mvp.md:517`) | serwer MCP z narzędziami odczytu i jednym zapisu (`adr/0110-…:3,11`) — inference: MCP to interfejs, nie funkcja AI w aplikacji |
| C29 | Miesięczny plan | „miesięczne harmonogramy oraz prognozy płynności” poza zakresem (`prd-mvp.md:489`); ADR-0024 odrzucał „a second monthly Budget” (`adr/0024-…:5`) | Month Plan beside annual Budget (`adr/0033-…:3`; „Superseded in part by ADR-0033”, `adr/0024-…:7`) |

## Unknowns

- **Year after the Month nie ma własnego ADR.** `grep -rln "Year after the Month|Year Remainder" context/foundation/adr` nic nie zwraca; jedyna wzmianka w ADR to wiersz tabeli „„W roku … z …”” (`adr/0066-…:17`). prd-v4 i roadmapa mówią „a new ADR changing ADR-0060” (`prd-v4.md:127`; `roadmap.md:86`), a ADR-0060 dotyczy strzałki i kolumny „Zatwierdzony” (`adr/0060-…:1-15`), nie tego odczytu. Unknown: który zapis jest źródłem reguły poza słownikiem.
- **Decyzje prd-v4 są otwarte** (draft, nieśledzony plik): nowa nazwa Month Remaining, „Faktycznie” vs „Wydane”, Even Annual w kolumnie „Zostało”, los Year after the Month (`prd-v4.md:232-237`; `roadmap.md:272-275`). Synteza nie powinna traktować ich jako obowiązującego modelu.
- **Proposal vs przechowywanie:** „a Proposal is not stored” (`adr/0066-…:22`), a glossary mówi o Month Plan w stanie Proposal jako o bycie (`glossary.md:101`). Inference: Month Plan jako zapisany byt istnieje dopiero po zatwierdzeniu; do sprawdzenia w kodzie przez inne agenty.
- **Lifecycle Balance Reconciliation:** brak usuwania (odrzucone „in this change”, `adr/0091-…:27`); czy dodano później — nie sprawdzone (przeszukane: glossary, ADR-0091; inne ADR tylko po tytułach).
- **Dashboard notice** nie ma hasła w słowniku (przeszukane: `glossary.md` całość); kinds i severity tylko w `.ai/rules/support.md:11`, ADR-0033, ADR-0090, ADR-0109.
- **Słownictwo fazy Budżetu:** glossary mówi „draft, then execution” (`glossary.md:32`), UI „realizacja” / „wykonanie budżetu” (`cross-view-journeys.md:143`); słownik nie podaje polskiej nazwy fazy. F-11 ma to ustalić (`roadmap.md:102`).
- **ADR-0096, ADR-0102 (Sheet Load 2020–2021, 2019)** i ADR-0069–0072, 0074–0077, 0079–0081, 0086–0088, 0097–0101 znane tylko z tytułów i cytatów słownika; ich szczegółowe reguły mogą zawierać dodatkowe niezmienniki (np. reguła raportu Years, ADR-0097).
- **Archiwum zmian** (102 foldery) przeczytane tylko jako nazwy; specyfikacje sprzed 10x (`<date>-<name>/spec.md`) mogą definiować terminy niewidoczne w słowniku (np. `2026-09-10-agenda-cash-expectations` — nieaktualne wg ADR-0104).

## Commands

- `cat -n` / `awk '{printf "%d\t%s\n", NR, $0}'` + `sed -n` na: `context/domain/evidence/0-sources.md`, `0-documents.md`, `context/foundation/glossary.md`, `prd-mvp.md`, `mvp.md`, `prd.md`, `prd-v2.md`, `prd-v3.md`, `prd-v4.md`, `roadmap.md`, `development-directions.md`, `agents/domain.md`, 26 plików ADR, 11 plików `.ai/rules/`, `context/changes/counterparty-icons/change.md`.
- `grep -n '^#'` na PRD, roadmapie, `development-directions.md`, `CHANGELOG.md`; `grep -n "^#\|^|"` na `cross-view-journeys.md`.
- `ls context/foundation/adr`, `ls context/archive`, `ls .ai/rules`, `wc -l`.
- `grep -rln "Year after the Month\|Year Remainder" context/foundation/adr context/foundation/*.md .ai/rules`; `grep -rn "W roku\|zostaje”\|Razem w roku" context/foundation/adr`.
