# Evidence: rules guarded in the code

- Zakres: całe repo (`.`), HEAD 59a5da80, wg `context/domain/evidence/0-sources.md`. Wyłączenia z 0-sources przestrzegane (nie czytano `context/**` poza 0-sources, `.ai/rules`, AGENTS/CLAUDE/README/CHANGELOG). `docker/8.5/supervisord.prod.conf` przeczytano wyłącznie, by potwierdzić wyzwalacz harmonogramu (sekcja 4).
- Przeszukane warstwy:
  - **database**: wszystkie 38 plików `database/migrations/**` (grep `unique|foreign|constrained|nullable|CHECK|DB::statement|cascade|restrict`, pełne `Schema::create` tabel domenowych);
  - **autoryzacja**: wszystkie 9 `app/Policies/*.php`; middleware w `routes/web.php`, `routes/settings.php`, `routes/ai.php`, `routes/error-tracking.php`;
  - **entry points**: `authorize()`/`rules()`/`after()` wszystkich 38 Form Requests; 11 traitów `app/Concerns/*`; każdy kontroler (grep `authorize|abort|user()|firstOrFail`); 7 narzędzi `app/Mcp/Tools/*` + 2 serwery `app/Mcp/Servers/*`;
  - **actions**: wszystkie 42 `app/Actions/*.php` (grep `DB::transaction|lockForUpdate|throw|catch|isDraft|isExecution|isArchived|isSheetAccount`; pełna lektura akcji zapisu operacji, planu miesiąca, budżetu, kategorii, arkusza, MCP);
  - **support**: walidatory importu `app/Support/CsvImport/*Validator.php`, `OperationEntryValidation`, `*EntryRules`, `CategoryList/OperationCategoryChoice|CategoryTypeChange|CategoryNameGuard|CategoryMergeGuard`, `BudgetLineResolver`, `MonthPlanProposal`, `SpendableLiquidity`, `TotalFunds`, `AppDay`/`RehearsalClock`; grep `throw new` w całym `app/Support`;
  - **CLI**: wszystkie 20 `app/Console/Commands/*.php` (grep guardów + pełna lektura komend kont);
  - **UI**: `resources/js/pages|components|lib` (grep `:disabled`, `v-if` z `archived|phase|sheet|can_*`), flagi `can_*` budowane w kontrolerach;
  - **harmonogram/kolejki**: `bootstrap/app.php` (`withSchedule`), `routes/console.php`, grep `ShouldQueue|dispatch(` w `app/`.
- Nie pokryte (unknown): poszczególne czytniki raportów w `app/Support/Report*` (sprawdzono tylko kontrolery: `authorize('view')`), `app/Support/SheetLoad/**` poza rzutami wyjątków, `RestoreApplicationBackup` (restore całej bazy), pełne `RestoreUserData` (sprawdzono tylko rzucane wyjątki i zapis sald), `resources/js/lib/*` kalkulatory klienta, testy (przeczytano 1 test, `tests/Feature/SheetAccountTest.php:215-242`, by ustalić intencję jednej reguły).
- Ogólne ustalenie (evidence): **w migracjach nie ma ani jednego `CHECK`, triggera ani polityki wierszowej** (grep `check|CONSTRAINT|TRIGGER|EXCLUDE` w `database/migrations` — jedyne trafienia to `RENAME CONSTRAINT`). Baza egzekwuje tylko NOT NULL, UNIQUE i FK. Znak kwot, fazy, typy, zakres miesiąca, właściciel rekordów powiązanych — wszystko w aplikacji.

## Guarded rules

### A. Izolacja danych użytkownika (własność)

| reguła (inference) | strzeżona w | ścieżki objęte | strictness | obsługa błędu |
| --- | --- | --- | --- | --- |
| Użytkownik widzi i zmienia tylko swoje rekordy | policy: `app/Policies/AccountPolicy.php:62`, `BudgetPolicy.php:48`, `BudgetLinePolicy.php:29`, `CategoryPolicy.php:45`, `CategoryGroupPolicy.php:12,17`, `FinancialOperationPolicy.php:48`, `OwnTransferPolicy.php:37`, `CapitalMovementPolicy.php:37`, `TermDepositPolicy.php:49` (`$user->id === $x->user_id`) | każda akcja na modelu z trasy: `authorize()` w kontrolerach (np. `ExpenseController.php:72`, `BudgetController.php:133,168`, `AccountController.php:93,113,127`) lub w Form Request (`UpdateExpenseRequest.php:33`, `ApproveMonthPlanRequest.php:19`, `UpdateCategoryRequest.php:18-19`…) | hard (app) dla HTTP; evidence | generic error (403) |
| Identyfikatory w treści żądania muszą należeć do użytkownika | `Rule::exists(...)->where('user_id', …)`: `app/Support/ExpenseEntryRules.php:35-45`, `IncomeEntryRules.php:35-45`, `app/Concerns/OperationRebuildValidationRules.php:44-53,87-96,126-135,164-173,203-213`, `MergeCategoryRequest.php:37`, `AssignCategoryGroupRequest.php:32`, `IndexOperationsRequest.php:39,44,49`; `whereBelongsTo($user)` w `app/Concerns/OwnTransferValidationRules.php:53-59`, `CapitalMovementValidationRules.php:55-61`; drugi raz w akcjach: `ManageFinancialOperation.php:249-260`, `ManageOwnTransfer.php:90-98`, `ManageCapitalMovement.php:120-140`, `JoinBudgetAtFirstUse.php:36-46`, `AssignCategoryGroup.php:32` | ręczny wpis, edycja, konwersje, import (`FinancialOperationImportValidator.php:184-197`), MCP (`RecordCashOperation.php:211-217`) | hard (app); evidence | named error (walidacja); w akcji `InvariantViolation` (generic 500) |
| Ścieżki odczytu filtrują po użytkowniku | `FinancialOperationRows::query` przez `$user->financialOperations()` (`app/Support/FinancialOperationRows.php:21`), `BudgetForYear::find` (`app/Support/BudgetForYear.php:15`), `CsvImportSession::get` sprawdza `user_id` (`app/Support/CsvImport/CsvImportSession.php:37`), `ReportController.php:31,52`, `MonthPlanController.php:45,56` | lista operacji, MCP read tools, raporty, plan miesiąca, podgląd importu | hard (app) dla sprawdzonych; pozostałe czytniki `Support/Report*` — unknown | brak danych / 403 |
| Brak FK spinającego właściciela rekordów powiązanych (np. `financial_operations.user_id` = `accounts.user_id`) | baza: tylko osobne FK (`2026_09_07_180003_create_financial_operations_table.php:16-20`) | — | hard (app) tylko; baza przyjmie niespójny zapis (inference) | — |
| MCP: tylko token OAuth ze scope `mcp:use`; serwer lokalny tylko w środowisku local | `routes/ai.php:28-29` (`auth:api`, `CheckToken::using('mcp:use')`, `throttle:mcp`); `app/Mcp/Servers/LocalTreasurerServer.php:17-19`; użytkownik z żądania `app/Mcp/Tools/Concerns/AnswersForUser.php:19-27`; narzędzie zapisu tylko przy `services.mcp.write_enabled` `AddCashOperationTool.php:32-34` | wszystkie 7 narzędzi | hard (app); evidence | 401/403 generic; `RuntimeException` |
| Rejestracja nowych użytkowników wyłączona (inference: `Features::registration()` nie ma na liście) | `config/fortify.php:164-171`; użytkownik tworzony przez `user:create` (`app/Console/Commands/CreateUserCommand.php:11`) | — | hard (app); inference | — |

### B. Fazy Budżetu (Draft → Execution)

| reguła (inference) | strzeżona w | ścieżki objęte | strictness | obsługa błędu |
| --- | --- | --- | --- | --- |
| Jeden Budżet na rok na użytkownika | DB `unique(['user_id','year'])` `2026_09_07_180000_create_budgets_table.php:21`; request `StoreBudgetRequest.php:27`; arkusz `LoadBudgetSheet.php:87-89` | web, arkusz, restore (DB) | hard (data) | named error (walidacja / `SheetLoadException`) |
| Rok budżetu 2000–2100 | `StoreBudgetRequest.php:25-26`; MCP `MonthPlanTool.php` / `YearPlanTool.php` (`'min:2000','max:2100'`) | web | soft: arkusz i restore nie sprawdzają (inference; `LoadBudgetSheet.php:58-62` zapisuje `$plan->year`) | named error |
| Nowy Budżet zaczyna jako Draft | `CreateBudget.php:24` (`'phase' => BudgetPhase::Draft`) | web | — wyjątek: arkusz tworzy od razu Execution `LoadBudgetSheet.php:61` (świadomie, docblock `:27-31`) | — |
| Faza tylko Draft → Execution; brak powrotu | jedyni piszący `phase`: `StartBudgetExecution.php:29`, `CreateBudget.php:24`, `LoadBudgetSheet.php:61`, `RestoreUserData.php:305` (grep `'phase' =>` w `app/`) | — | hard (app); DB: `string('phase')` bez CHECK `2026_09_07_180000_create_budgets_table.php:18` | — |
| Start wykonania tylko dla Draftu; kopiuje Current Plan do Initial Plan i zeruje Execution | policy `BudgetPolicy.php:30-33`; akcja `StartBudgetExecution.php:14-16,21-26` | web | hard (app) | generic (`AuthorizationException` 403) |
| Usunięcie Budżetu tylko w Draft | `BudgetPolicy.php:25-28`; UI `BudgetController.php:85` (`can_delete`); DB backstop: `financial_operations.budget_id` `restrictOnDelete` `2026_09_07_180003_…:20` | web | hard (app) + częściowo data | 403 |
| Usunięcie Budget Line z Budżetu tylko w Draft | `BudgetLinePolicy.php:15-18`; `CategoryController.php:80-82` | web | hard (app) | 403 |
| Wyrównanie Current Plan do Execution tylko w Execution i dla aktywnej linii; plan ≥ 0 | `BudgetLinePolicy.php:20-25`; `CategoryController.php:127` (`max(0, …)`) | web | hard (app) | 403; *silently corrects* (clamp do 0) |
| Reorder listy w Budżecie: Draft lub Execution | `BudgetPolicy.php:35-39`, `ReorderCategoriesRequest.php:21` | web | hard (app) | 403 |

### C. Operacje finansowe (Income / Expense)

| reguła (inference) | strzeżona w | ścieżki objęte | strictness | obsługa błędu |
| --- | --- | --- | --- | --- |
| Income/Expense tylko w roku, którego Budżet jest w Execution | `OperationCategoryChoice.php:80-88` (komunikat `:123-128` "Income can only be recorded for a budget in execution…"); akcja `ManageFinancialOperation.php:221-231` (`InvariantViolation`); import `FinancialOperationImportValidator.php:107-126` | ręczny wpis i edycja (`OperationEntryValidation.php:62-72`), konwersje z ruchu kapitału (`OperationRebuildValidationRules.php:357-367`), import, MCP (`RecordCashOperation.php:216`) | hard (app); DB bez związku fazy z operacją; restore nie sprawdza (inference: brak takiej kontroli w grepie `RestoreUserData.php`) | named error |
| Rok wczytany z arkusza jest zamknięty dla nowych Income/Expense | `OperationCategoryChoice.php:42-44` ("This year was loaded from a sheet and is closed for new operations.") | jak wyżej | soft — patrz „Soft rules” S4 | named error |
| Kategoria operacji: istniejąca, typu operacji, aktywna na liście i w linii Budżetu; niezmieniona kategoria archiwalna przechodzi | `OperationCategoryChoice.php:29-47,72-102,104-111`; drugi raz `ManageFinancialOperation.php:238-240` | wpis, edycja, import, MCP, konwersje | hard (app) | named error; w akcji `InvariantViolation` |
| Kategoria bez linii w Budżecie dołącza przy pierwszym użyciu (plan 0); archiwalna nigdy nie dołącza | `JoinBudgetAtFirstUse.php:57-105` (`insertOrIgnore` `:84` + ponowny odczyt) | wpis, edycja, plan miesiąca, zmiana kategorii arkusza | hard (app); DB `unique(['budget_id','category_id'])` `2026_11_09_122525_backfill_category_list.php:37` | `InvariantViolation` |
| Konto operacji: aktywne konto użytkownika | `ExpenseEntryRules.php:32-38`, `IncomeEntryRules.php:32-38` (`whereNull('archived_at')`), `ManageFinancialOperation.php:249-260` (lock) | wpis, edycja, import, MCP | hard (app) | named / `InvariantViolation` |
| MCP zapisuje tylko na aktywne konto gotówkowe, nie Sheet Account | `RecordCashOperation.php:231-262` (`withoutSheetAccounts()`, `AccountType::Cash`) | MCP | hard (app) | named error |
| Data operacji nie w przyszłości (App Day) | `before_or_equal:`.AppDay `ExpenseEntryRules.php:21`, `IncomeEntryRules.php:21`, import `FinancialOperationImportValidator.php:181,207`, konwersje `OperationRebuildValidationRules.php:31,70,113,151,189` | wpis, edycja, import, MCP, konwersje | hard (app); arkusz i restore bez kontroli (inference) | named error |
| Data operacji nie wcześniej niż otwarcie konta | `OperationEntryValidation.php:53-60`; `FinancialOperationImportValidator.php:91-101`; `OperationRebuildValidationRules.php:348-355` | jak wyżej | hard (app) | named error |
| Znak kwoty: Income > 0; Expense ≠ 0 (ujemny = zwrot); import: expense > 0, refund < 0 | `IncomeEntryRules.php:22` (`min:1`), `ExpenseEntryRules.php:22` (`Rule::notIn([0])`), `FinancialOperationImportValidator.php:143-156`; MCP `RecordCashOperation.php:188-196` (> 0, ≤ 100 000 000 000) | wpis, import, MCP | hard (app); DB `bigInteger` bez CHECK | named error; import *silently corrects* znak przed walidacją (`ImportFinancialOperations.php:230-234`, `abs()`), więc `checkAmountSign` dla tych typów nie może zawieść (inference) |
| Konwersja Income ↔ zwrot Expense: tylko zwrot (ujemny) może stać się Income | `UpdateExpenseRequest.php:61-77` ("Only an expense refund can be reclassified as Income."); znak ustawia akcja `ManageFinancialOperation.php:78-81,100-103` | web edycja | hard (app) | named error; *silently corrects* znak (`abs`/`-abs`) |
| Edycja operacji Sheet Account zakazana; dozwolona tylko zmiana kategorii | `FinancialOperationPolicy.php:25-39`; `UpdateSheetOperationCategoryRequest.php:23-24,50-60`; akcja `ChangeSheetOperationCategory.php:26-55` (Plan = Execution linii zachowane `:85-91`) | web | hard (app) | 403 / named error |
| Typ trasy = typ operacji (`incomes/*` tylko Income itd.) | `UpdateExpenseRequest.php:29-31`, `UpdateIncomeRequest` (analogicznie), `ExpenseController.php` destroy (`InvariantViolation`) | web | hard (app) | 403 / 500 |
| Saldo konta i Execution linii utrzymywane przyrostowo w transakcji z blokadą | `ManageFinancialOperation.php:263-297` (`lockForUpdate` `:245,255,267,272`) | wpis, edycja, usunięcie, import, MCP, konwersje | hard (app) dla ścieżek przez akcję; restore kopiuje sumy z pliku bez przeliczenia (`RestoreUserData.php:233,388-390`, brak `sum` w pliku — inference) | — |
| MCP idempotencja: jeden `request_id` = jedna operacja | DB `unique(['user_id','request_id'])` `2026_11_19_180000_create_mcp_operation_requests_table.php:21`; replay i odmowa `RecordCashOperation.php:53-61,85-95,107-124` | MCP | hard (data) | named error ("This request_id was already used for a different operation…") |
| Import: co najmniej jeden wiersz | `ImportWriteRefused.php:68-75` | import | hard (app) | named error |

### D. Konta, lokaty, przelewy własne, ruchy kapitału, uzgodnienia

| reguła (inference) | strzeżona w | ścieżki objęte | strictness | obsługa błędu |
| --- | --- | --- | --- | --- |
| Konto z historią nie może być usunięte | `AccountController.php:95-99`; CLI `DeleteAccountCommand.php:41-45`; DB: `restrictOnDelete` na `financial_operations.account_id` (`2026_09_07_180003_…:18`), `own_transfers.source/destination_account_id` (`2026_09_07_163856_…:17-18`), `capital_movements.account_id` (`2026_09_09_143326_…:17`) | web, CLI | hard (data) | named error (web `withErrors`), CLI FAILURE |
| Archiwizacja konta tylko z historią i nie zarchiwizowanego; restore tylko zarchiwizowanego | `AccountPolicy.php:35-50`; CLI `ArchiveAccountCommand.php:35-45`, `RestoreAccountCommand.php:35-39` | web, CLI | hard (app) | 403 / CLI FAILURE |
| Sheet Account nie edytowalne, nieusuwalne, nie archiwizowane/przywracane, nie uzgadniane | `AccountPolicy.php:27,32,38,46,56`; CLI `ArchiveAccountCommand.php:29-33`, `RestoreAccountCommand.php:29-33`, `DeleteAccountCommand.php:29-33`, `UpdateAccountCommand.php:45-49`; Sheet Account zapisywany jako zarchiwizowany `LoadBudgetSheet.php:72` | web, CLI | hard (app) | 403 / CLI FAILURE |
| Jedno Sheet Account na rok na użytkownika | DB `unique(['user_id','sheet_year'])` `2026_11_12_120000_add_sheet_year_to_accounts_table.php:22`; `LoadBudgetSheet.php:91-93`; restore `RestoreUserData.php:195-213` | arkusz, restore | hard (data) | named error |
| Konto bankowe wymaga banku, gotówkowe go zakazuje | `AccountValidationRules.php:42-50`; `CreateAccount.php:28-33`; `UpdateAccount.php:49-54` | web, CLI | hard (app); DB `bank` nullable | named error; CLI update *silently corrects*: `UpdateAccount.php:36-38` zeruje bank przy typie cash przed walidacją (inference: `--type=cash --bank=x` nie zostanie odrzucone) |
| Data otwarcia konta nie później niż najwcześniejsza aktywność | `UpdateAccount.php:59-69` | CLI (web nie zmienia daty: brak `opening_date` w `AccountValidationRules.php:29-37`) | hard (app) | named error |
| Zmiana salda otwarcia przesuwa saldo bieżące o różnicę | `AccountController.php:76-80`, `UpdateAccount.php:75-80`, `TermDepositController.php:74-81` | web, CLI | hard (app); patrz Atomicity (read-modify-write) | — |
| Lokata z ruchami kapitału nie może być usunięta; archiwizacja tylko z ruchami | `TermDepositController.php:96-100`; `TermDepositPolicy.php:35-45`; DB `capital_movements.term_deposit_id` `restrictOnDelete` `2026_09_09_143326_…:18` | web | hard (data) | named error |
| Koniec lokaty ≥ otwarcie; otwarcia nie wolno zmienić | `TermDepositValidationRules.php:22,35,41-64` | web | hard (app) | named error |
| Przelew własny: różne konta, kwota > 0, oba konta użytkownika i aktywne, data ≥ obu otwarć i nie w przyszłości | `OwnTransferValidationRules.php:17-33,39-98`; import `OwnTransferImportValidator.php:43-100` | web, import | hard (app) — wyjątek W3 | named error |
| Ruch kapitału: kwota > 0, aktywne konto i lokata użytkownika, data ≥ obu otwarć | `CapitalMovementValidationRules.php:18-101`; import `CapitalMovementImportValidator.php` (reguły `:43-44`, daty `:83-98`) | web, import | hard (app) | named error |
| Konwersja ruchu kapitału: z lokaty → Income, do lokaty → Expense; konto przelewu musi być jednym z kont przelewu | `OperationRebuildValidationRules.php:262-279,284-305,307-328` | web | hard (app) | named error |
| Uzgodnienie salda: jedno na konto i dzień (kolejny zapis zastępuje); data między otwarciem a dziś | DB `unique(['account_id','reconciled_on'])` `2026_11_13_113216_…:29`; `ReconcileAccountBalance.php:16-25` (`updateOrCreate`); `PreviewBalanceReconciliationRequest.php:35-55`; restore `BalanceReconciliationRows.php:72` | web, restore | hard (data) | named error |

### E. Plan miesiąca

| reguła (inference) | strzeżona w | ścieżki objęte | strictness | obsługa błędu |
| --- | --- | --- | --- | --- |
| Plan miesiąca tylko dla Budżetu w Execution | `BudgetPolicy.php:41-44` (`manageMonthPlan`); `ApproveMonthPlan.php:27-29`; `ChangeMonthPlan.php:32-34` | web | hard (app); DB brak (inference) | 403 |
| Jeden zatwierdzony plan na (budżet, miesiąc); podwójne zatwierdzenie odrzucane | DB `unique(['budget_id','month'])` `2026_11_02_091919_create_month_plans_table.php:21`; `ApproveMonthPlan.php:51-53,143-152` | web, restore (`RestoreUserData.php:795`) | hard (data) | named error ("This month plan is already approved.") |
| Miesiąc 1–12 | `ApproveMonthPlan.php:31-33`; `ChangeMonthPlan.php:36-38`; `routes/web.php` `whereNumber('month')`; restore `RestoreUserData.php:785` | web, restore | hard (app); DB `unsignedTinyInteger` bez CHECK | named error |
| Przeszłego miesiąca nie zatwierdza się ani nie zmienia | `ApproveMonthPlan.php:55-59` (stan `'none'` z `MonthPlanProposal.php:175-176`); `ChangeMonthPlan.php:40-44`; UI `MonthPlanController.php:170-174` | web | hard (app) | named error + `report()` |
| Zatwierdzenie wymaga zatwierdzonego poprzedniego miesiąca | `MonthPlanProposal.php:139-142`; `ApproveMonthPlan.php:61-63` | web | hard (app) | named error ("Approve the previous month plan first.") |
| Zatwierdzane pozycje = dokładnie pozycje propozycji + dołączające kategorie | `ApproveMonthPlan.php:72-102`; `BudgetLineResolver.php:77-110` | web | hard (app) | named error + `report(MonthPlanItemsRefused)` |
| Zmiana tylko zatwierdzonego planu; `approved_amount` istniejącej pozycji nigdy nie jest pisany; nowa pozycja ma approved = 0 | docblock `ChangeMonthPlan.php:18-23`; `:54-56,109-137` (blokada planu `:48-52`) | web | soft — W2 (merge) | named error |
| Kwoty pozycji ≥ 0; odłożenie w ±10^12 | `ApproveMonthPlanRequest.php:28-31`; `UpdateMonthPlanRequest.php:28-31` | web | hard (app) | named error; pozycja dołączająca z kwotą 0 pomijana bez komunikatu `ChangeMonthPlan.php:123`, `JoinBudgetAtFirstUse.php:30` (*silently corrects*) |
| Pozycja planu wskazuje linię tego samego budżetu | `ChangeMonthPlan.php:74-88`; `BudgetLineResolver.php:79-82`; restore `RestoreUserData.php:828`; jednorazowo migracja `2026_11_09_122525_backfill_category_list.php:193-197` | web, restore | hard (app); DB tylko osobne FK | named error |
| Domyślny procent odłożenia 0–100 lub null | `MonthPlanSettingsUpdateRequest.php:18`; restore `RestoreUserData.php:166-171`; DB `unsignedTinyInteger` (PostgreSQL nie egzekwuje unsigned — inference) | web, restore | hard (app) | named error |

### F. Lista kategorii, linie budżetu, grupy, rytm

| reguła (inference) | strzeżona w | ścieżki objęte | strictness | obsługa błędu |
| --- | --- | --- | --- | --- |
| Nazwa kategorii unikalna w (użytkownik, typ) po `name_key`; archiwalna też trzyma nazwę | DB `unique(['user_id','type','name_key'])` `2026_11_09_122524_…:60`; `CategoryNameGuard.php:20-41`; `name_key` liczony w `Category.php:52-56` | list, budżet (`CreateCategory.php:45-54,84-86`), update, arkusz (`LoadBudgetSheet.php:130`), restore (`RestoreUserData.php:471`) | hard (data) | named error (`UniqueConstraintViolation` → `constraintRefusal`, `report()`) |
| Kategoria ma jedną linię w Budżecie | DB `unique(['budget_id','category_id'])` `2026_11_09_122525_…:37`; `CreateCategory.php:88-92` ("This category is already in the budget.") | jak wyżej | hard (data) | named error |
| Typ kategorii zablokowany, gdy ma operację w jakimkolwiek roku lub linię w Budżecie w Execution | `CategoryTypeChange.php:17-52`; `UpdateListCategory.php:40-44` (używane też przez stronę Budżetu `UpdateCategory.php:23`) | list, budżet | hard (app) | named error ("The type of this category cannot be changed.") |
| Usunięcie kategorii tylko bez historii (j.w.); inaczej archiwum | `DeleteCategory.php:19-29` (lock `:20`); DB backstop: `financial_operations.budget_line_id` `restrictOnDelete` (`2026_09_07_180003_…:19`, przemianowany w `2026_11_09_122524_…:37`) | list | hard (app); część „linia w Execution bez operacji” tylko app — DB kaskadowo usunęłaby linię (`2026_11_09_122525_…:36` `cascadeOnDelete`) | named error |
| Archiwizacja: kategoria znika z wyboru; linia w Execution bieżącego roku archiwizowana, linie w Draftach usuwane | `ArchiveCategory.php:19-42`; `CategoryPolicy.php:15-18` | web | hard (app) | 403 |
| Przywrócenie: linia w Execution bieżącego roku aktywna, Drafty dostają linię z planem 0 | `RestoreCategory.php:20-35`; `CategoryPolicy.php:29-32` | web | hard (app) | 403 |
| Nowa kategoria listy dołącza do wszystkich Draftów (plan 0), nie do Execution | `CreateListCategory.php:56`, `JoinDraftBudgets.php:17-42` | list, budżet (`CreateCategory.php:70`) | hard (app) | — |
| Edycja kategorii listy tylko dla aktywnej | `UpdateListCategoryRequest.php:21-23` | list | soft — S3 (strona Budżetu) | 403 |
| Scalanie: różne kategorie, ten sam użytkownik i typ, cel aktywny; sumy kontrolne niezmienione; kopia bezpieczeństwa przed | `CategoryMergeGuard.php:17-30` (w requeście `MergeCategoryRequest.php:45-62` i ponownie pod blokadą `MergeCategories.php:80-93`); `MergeCategories.php:95-106,246-312` | web | hard (app) | named error; naruszenie sum → `LogicException` (generic) |
| Grupa kategorii: nazwa unikalna w typie; kategoria tylko w grupie swojego typu; archiwalna nie trafia do grupy | DB `unique(['user_id','type','name_key'])` `2026_11_10_090000_create_category_groups_table.php:25`; `CreateCategoryGroup.php:28-36`, `RenameCategoryGroup.php:21-31`; `AssignCategoryGroup.php:26-36`; zmiana typu zdejmuje z grupy `UpdateListCategory.php:58-61`; restore `RestoreUserData.php:486` | web, restore | nazwa: hard (data); typ grupy = typ kategorii: hard (app), DB nie spina (docblock `AssignCategoryGroup.php:15-16`) | named error |
| Kolejność listy: przesłane drzewo = dokładnie widoczny zbiór | `CategoryListOrder.php:142,348`; `ReorderCategoryList.php:32-41` | web | hard (app) | named error + `report()` |
| Rytm: tylko kategorie wydatków; jeden wpis na miesiąc startu; zapis = „od teraz tak” | `ChangeCategoryRhythm.php:43-46,97-120`; DB `unique(['category_id','start_year','start_month'])` `2026_11_10_120000_create_category_rhythms_table.php:24`; restore `RestoreUserData.php:532-561`; request `CategoryValidationRules.php:44-45` | list, budżet, arkusz, merge, restore | hard (data) dla unikalności; reszta hard (app) | named error |

### G. Wczytanie / wycofanie arkusza (CLI)

| reguła (inference) | strzeżona w | ścieżki objęte | strictness | obsługa błędu |
| --- | --- | --- | --- | --- |
| Rok musi być wolny (bez Budżetu i Sheet Account) | `LoadBudgetSheet.php:85-94` pod `lockForUpdate` użytkownika `:47` | `budget:load-sheet` | hard (app) + DB unique | named error (`SheetLoadException`) |
| Kategorie z mapowania zgodne z bazą | `LoadBudgetSheet.php:51-55` (`SheetMappingCategoryCheck`) | j.w. | hard (app) | named error |
| Po zapisie: sumy przychodów/wydatków = plan, saldo Sheet Account = 0, Initial Plan = Current Plan = Execution każdej linii | `LoadBudgetSheet.php:217-242` | j.w. | hard (app); rollback całości | named error |
| Wycofanie tylko, gdy rok ma wyłącznie rekordy wczytania (brak planów miesiąca, operacji na innym koncie, przelewów, ruchów kapitału) | `UnloadBudgetSheet.php:53-69` | `budget:unload-sheet` | hard (app) | named error |
| Migracja `sheet_year` nie cofa się, gdy istnieje Sheet Account | `2026_11_12_120000_add_sheet_year_to_accounts_table.php:28-35` | `migrate:rollback` | hard (app) | named error (`RuntimeException`) |

## Soft and client-only rules

- **S1 — archiwalne konto nie jest edytowane** (inference). CLI: `UpdateAccount.php:25-29` odmawia ("This account is archived. Restore it before updating."). Web: `AccountController.php:72-89` nie używa `UpdateAccount`, a `UpdateAccountRequest.php:15` sprawdza tylko `AccountPolicy::update` (`AccountPolicy.php:25-28`: właściciel i nie Sheet Account). UI ukrywa edycję: `resources/js/pages/Accounts.vue:279` (`v-if="!account.is_archived"`). **Bypass**: `PATCH /accounts/{id}` na zarchiwizowanym koncie zmieni nazwę, typ i saldo otwarcia (evidence z kodu; nie uruchamiano). Strictness: soft (CLI) / client-only (web).
- **S2 — archiwalna lokata nie jest edytowana** (inference). Jedynie UI: `resources/js/pages/TermDeposits.vue:270`. Serwer: `UpdateTermDepositRequest.php:15` → `TermDepositPolicy::update` (`TermDepositPolicy.php:25-28`, tylko właściciel), `TermDepositController.php:70-90` bez sprawdzenia `isArchived`. Client-only.
- **S3 — archiwalna linia/kategoria nie jest edytowana na stronie Budżetu**. UI: `BudgetController.php:249` (`'can_edit' => … && ! $line->isArchived()`), `resources/js/components/BudgetCategoryRowActions.vue:85`. Serwer: `UpdateCategoryRequest.php:18-19` (policy `update` linii i kategorii — tylko właściciel, `BudgetLinePolicy.php:10-13`, `CategoryPolicy.php:10-13`). Dla porównania trasa listy odmawia: `UpdateListCategoryRequest.php:22`. **Bypass**: `PATCH budgets/{budget}/categories/{category}` dla archiwalnej kategorii zmieni nazwę, ikonę, typ (gdy niezablokowany) i plan linii. Client-only na tej trasie.
- **S4 — rok z arkusza zamknięty dla nowych operacji** obejmuje tylko Income/Expense (`OperationCategoryChoice.php:42-44`). W `OwnTransferValidationRules.php:39-98` i `CapitalMovementValidationRules.php:41-101` nie ma sprawdzenia `sheet_year` (inference — przelew własny lub ruch kapitału z datą w roku arkusza na zwykłych kontach przejdzie). Czy to zamierzone: unknown.
- **S5 — import duplikatów**: wykryty duplikat (`ImportDuplicateDetector.php:31-72`, cyfrowy odcisk `import_identity_digest`) blokuje zapis tylko bez potwierdzenia: `CsvImportController.php:336-339` (`duplicate_warning_acknowledged`). DB ma zwykły indeks, nie unikalny (`2026_09_07_180003_…:36`). Soft z założenia (evidence).
- **S6 — rok Budżetu 2000–2100** tylko w `StoreBudgetRequest.php:25-26`; arkusz/restore bez tej kontroli (inference).
- **S7 — data w przyszłości / przed otwarciem konta**: egzekwowane we wszystkich ścieżkach HTTP/import/MCP, nie w restore ani w arkuszu (inference; `LoadBudgetSheet.php:181-201` wstawia surowo).
- Client-only, gdzie stan i tak żyje na serwerze: flagi `can_*` (`AccountController.php:186-189`, `TermDepositController.php:175-177`, `BudgetController.php:85-87,249-257`, `CategoryListReading.php:72-73`, `MonthPlanController.php:191-192`) — dla każdej oprócz S1–S3 znaleziono odpowiadający guard serwera (policy lub akcja).

## Writers that work against a guard

- **W1 — usunięcie operacji Sheet Account** (evidence + inference). Policy pozwala (`FinancialOperationPolicy.php:41-44`, test `tests/Feature/SheetAccountTest.php:215-242` "…but still allows deleting it" — intencja: zamierzone). `ManageFinancialOperation::delete` (`:109-115`) robi `revertEffect` (`:263-282`): zmienia saldo Sheet Account (które wczytanie ustawia na 0, `LoadBudgetSheet.php:231-233`) i obniża tylko `execution_minor_units` linii, nie `planned`/`initial` — w przeciwieństwie do `ChangeSheetOperationCategory.php:85-91`, który utrzymuje Plan = Execution. Po usunięciu niezmiennik „linia arkusza: Plan = Execution” i „saldo arkusza = 0” przestaje obowiązywać (inference). Usunięcie nie sprawdza też zamknięcia roku (`OperationCategoryChoice` nie jest wołane).
- **W2 — scalanie kategorii pisze `approved_amount_minor_units`** pozycji planu (`MergeCategories.php:130`, usuwa scalane pozycje `:133`) wbrew docblockowi `ChangeMonthPlan.php:21` ("`approved_amount_minor_units` of an existing item is never written"); sumy planu są zachowane (`MergeCategories.php:278-293,300-312`). Merge przenosi też operacje każdego roku, łącznie z latami arkusza (`MergeCategories.php:116`), bez sprawdzenia zamknięcia roku (inference).
- **W3 — import pary dopuszcza zarchiwizowane drugie konto** przelewu własnego: `ConvertImportPairFinancialOperation.php:107` (`validate($user, $validated, [$otherAccountId])`), parametr `$allowedArchivedAccountIds` w `OwnTransferImportValidator.php:72-84`; ręczny wpis odmawia archiwalnych kont (`OwnTransferValidationRules.php:69-75`).
- **W4 — `LoadBudgetSheet` omija wszystkie akcje domenowe** z założenia (docblock `LoadBudgetSheet.php:27-31`): tworzy Budżet od razu w Execution, zarchiwizowane kategorie (`:132-141`), operacje `insert` bez walidatorów (`:181-201`), Execution/Plan surowym SQL (`:207-215`). Własne kontrole zastępcze: `:85-94,217-242`.
- **W5 — `RestoreUserData` / `ResetUserData`**: restore czyści dane (`ResetUserData.php:13-38`) i wstawia rekordy z pliku z sumami (`current_balance_minor_units`, `execution_minor_units`) bez przeliczenia (`RestoreUserData.php:233,282,388-391`), fazę z pliku (`:305`), plany miesięcy bez kontroli kolejności zatwierdzeń ani fazy Budżetu (inference: grep nie znalazł takich kontroli). Kontroluje strukturę i powiązania (`:111-213,366-376,426-486,528-609,779-828,864-868,916,986`).
- **W6 — `demo:seed-household --fresh --force`** resetuje dane dowolnego użytkownika i wsiewa dane demo bez ograniczenia środowiska (`SeedDemoHouseholdCommand.php:14,35-49`; brak `isLocal`/`environment` w pliku). Dla porównania `demo:seed-previous-year` działa tylko w local/testing (`SeedPreviousYearCommand.php:22-26`), `app:rehearsal-clock` tylko local (`RehearsalClockCommand.php:24-27`, `RehearsalClock.php:26`).
- **W7 — CLI `user:reset-data`, `user:restore`, `backup:restore`, `budget:unload-sheet`** — tylne drzwi z potwierdzeniem lub `--force` (`ResetUserDataCommand.php:12,28`, `RestoreUserDataCommand.php:13,42`, `RestoreApplicationBackupCommand.php:11,30`, `UnloadBudgetSheetCommand.php:14,32`). Brak warunku środowiska (evidence).
- **W8 — `account:update` zmienia datę otwarcia**, której web nie pozwala zmienić (`UpdateAccountCommand.php:71-73` vs `AccountValidationRules.php:29-37`); chroni ją `UpdateAccount.php:59-69`.

## Failure handling

- **named error** (dominujące): `ValidationException` z kluczem pola (Form Requests, akcje kategorii/planu, `RecordCashOperation`); `SheetLoadException` (`LoadBudgetSheet`, `UnloadBudgetSheet`); `UserSnapshotException` (restore); `ApplicationBackupException`.
- **generic error**: 403 z policy i `AuthorizationException` w akcjach (`ApproveMonthPlan.php:28`, `ChangeMonthPlan.php:33`, `StartBudgetExecution.php:15`), `abort(403)` `DashboardController.php:172`; 404 z `firstOrFail`/`abort(404)` (`CategoryValidationRules.php:66-70`, `CsvImportController.php:57-61`); `InvariantViolation` (`app/Support/InvariantViolation.php:17`, `LogicException`) jako druga linia obrony w akcjach — gdy walidacja przepuściła (`ManageFinancialOperation.php:222,230,234,239,257`, `JoinBudgetAtFirstUse.php:42,63,74,98`, `ManageOwnTransfer.php:95`, `ManageCapitalMovement.php:125,136`, `ChangeSheetOperationCategory.php:67,75`); `LogicException` sum w `MergeCategories.php:305`.
- **named error + report** (stop, ale z wpisem do trackera): `ApproveMonthPlan.php:56,77,88,149`, `ChangeMonthPlan.php:41,61,85,99`, `ImportWriteRefused::refuseFailed` (`ImportWriteRefused.php:85-91`), `ReorderCategoryList.php:34-41`, `CreateCategory.php:75-78`, `MergeCategories.php:99-104`.
- **logs and continues**: nie znaleziono w akcjach biznesowych (każdy `catch` w `app/Actions` rzuca dalej — lista z grepa `catch (` w sekcji poleceń).
- **swallowed silently**: `JoinBudgetAtFirstUse.php:84` (`insertOrIgnore` — duplikat pary ignorowany, potem ponowny odczyt i `InvariantViolation`, gdy brak; świadome rozstrzygnięcie wyścigu, nie gubi błędu). Innych nie znaleziono w zakresie.
- **silently corrects**: znak kwoty w imporcie (`ImportFinancialOperations.php:230-234`) i w konwersji Income↔zwrot (`ManageFinancialOperation.php:79,101`); `max(0, …)` przy wyrównaniu planu (`CategoryController.php:127`); pominięcie dołączających pozycji planu z kwotą 0 (`ChangeMonthPlan.php:123`, `JoinBudgetAtFirstUse.php:30`); zerowanie banku dla konta gotówkowego (`UpdateAccount.php:36-38` przed walidacją; `CreateAccount.php:38-40`, `AccountController.php:150-152` po walidacji — tam redundantne, bo `prohibitedIf` odrzuca wcześniej).

## Atomicity

| operacja | transakcja / blokady | ocena |
| --- | --- | --- |
| Income/Expense create/update/delete | `ManageFinancialOperation.php:111,137,179`; `lockForUpdate` konta i linii `:245,255,267,272` | atomowe (evidence) |
| Przelew własny create/update/delete | `ManageOwnTransfer.php:34,58,75`; atomowy `increment` `:105`, bez blokady wiersza | atomowe; `increment` chroni przed utratą zapisu (komentarz `:103-104`) |
| Ruch kapitału create/update/delete | `ManageCapitalMovement.php:32,59,80`; `increment` `:146,151` | atomowe |
| Konwersje (usuń + utwórz) | `RebuildOperation.php:33,57,80,103,126` (zewnętrzna transakcja) | atomowe |
| Import całego pliku | `ImportFinancialOperations.php:75` — jedna transakcja dla wszystkich wierszy; pary `ConvertImportPairFinancialOperation.php:44,49`, `AttachImportPairOwnTransfer.php:37,41` (lock) | wszystko albo nic (evidence) |
| MCP zapis operacji + paragon | `RecordCashOperation.php:72-84`; wyścig rozstrzyga unique `:85-95`; saldo „przed” czytane poza transakcją `:69` (tylko do odpowiedzi) | atomowe |
| Zatwierdzenie planu | `ApproveMonthPlan.php:36-43`, bez blokady; wyścig łapie unique `(budget_id, month)` | atomowe |
| Zmiana planu | `ChangeMonthPlan.php:47-95`, `lockForUpdate` planu `:51` | atomowe |
| Start wykonania Budżetu | `StartBudgetExecution.php:18-31`; sprawdzenie fazy **przed** transakcją `:14`, bez blokady | atomowe zapisy; check-then-act bez locka (inference: równoległy start powtórzy kopię planu, efekt idempotentny) |
| Utworzenie Budżetu z liniami | `CreateBudget.php:16-30` | atomowe |
| Kategorie: create/update/delete/archive/restore/merge, grupy, reorder, rytm | `CreateCategory.php:44`, `CreateListCategory.php:40`, `UpdateListCategory.php:34-35` (lock), `UpdateCategory.php:22`, `DeleteCategory.php:19-20` (lock), `ArchiveCategory.php:21`, `RestoreCategory.php:22`, `MergeCategories.php:47` (lock listy `:82-90`), `AssignCategoryGroup.php:22`, `CreateCategoryGroup.php:25`, `DeleteCategoryGroup.php:20`, `RenameCategoryGroup.php:20`, `ReorderCategoryList.php:29`, `ChangeCategoryRhythm.php:40-41` | atomowe; merge zapisuje plik kopii bezpieczeństwa wewnątrz transakcji (`:49`) — przy wycofaniu plik zostaje (inference, nieszkodliwe) |
| Wczytanie / wycofanie arkusza | `LoadBudgetSheet.php:46-47`, `UnloadBudgetSheet.php:31-32` (lock użytkownika) | atomowe |
| Restore / reset użytkownika | `RestoreUserData.php:72` (reset + odtworzenie w jednej transakcji), `ResetUserData.php:13` | atomowe |
| **Edycja konta / lokaty (saldo otwarcia)** | `AccountController.php:76-81`, `UpdateAccount.php:75-80`, `TermDepositController.php:74-82`: nowe `current_balance` = wartość wczytana z modelu + delta, zapis absolutny, bez transakcji i blokady | **finding (inference)**: read-modify-write — równoległa operacja zmieniająca saldo przez `increment` między odczytem a zapisem zostanie nadpisana; dokładnie ten wzorzec odrzucają komentarze `ManageOwnTransfer.php:103-104`, `ManageCapitalMovement.php:144-145` |
| Usunięcie konta / lokaty | `AccountController.php:95-101`, `TermDepositController.php:96-102`: check-then-delete bez transakcji | backstop DB (`restrictOnDelete`) — wyścig skończy się wyjątkiem FK (generic), nie utratą danych (inference) |
| Wyrównanie Current Plan | `CategoryController.php:126-128`: zapis z wczytanego `execution_minor_units` bez blokady | inference: przestarzała wartość przy równoległym zapisie operacji |
| Uzgodnienie salda | `ReconcileAccountBalance.php:16` (`updateOrCreate` bez transakcji) | wyścig → `UniqueConstraintViolation` (generic) (inference) |
| Usunięcie użytkownika | `ProfileController.php:49-61` (`$user->delete()` → kaskady FK `users`) | unknown: czy kaskada `users→accounts` przy `restrictOnDelete` z `financial_operations.account_id` przejdzie w PostgreSQL dla użytkownika z danymi — nie sprawdzano |

## Scheduled and asynchronous work

- Harmonogram (evidence): `bootstrap/app.php:55-90` — `backup:run` 03:00, `backup:clean` 03:30, `backup:monitor` 04:00 (Europe/Warsaw, `withoutOverlapping`, `evenInMaintenanceMode`, tylko `production`, mail przy błędzie); `passport:purge` co godzinę; `app:prune-oauth-clients` codziennie (handler `app/Console/Commands/PruneOAuthClientsCommand.php:11,19`). Wyzwalacz: `docker/8.5/supervisord.prod.conf:35-36` (`php artisan schedule:work`). `routes/console.php` zawiera tylko `inspire`. Handlery backupu i `passport:purge` są w vendor (nie czytano).
- Kolejki: grep `ShouldQueue|dispatch(` w `app/` — brak trafień (evidence). Brak jobów domenowych.
- **Żadna reguła biznesowa nie zależy od zadania w tle** (inference): „przeszły miesiąc”, propozycja planu, rok archiwizacji kategorii liczone są przy odczycie z `AppDay::today()` (`MonthPlanProposal.php:175-176,206-209`; `ChangeMonthPlan.php:40`; `ArchiveCategory.php:31`; `RestoreCategory.php:29`). Brak handlera bez wyzwalacza i wyzwalacza bez handlera w zakresie.
- Zegar próby przesuwa App Day tylko lokalnie (`RehearsalClock.php:21-27`).

## Unknowns

- Czytniki raportów i dashboardu w `app/Support/Report*`, `DashboardController` poza `authorize` — zakres użytkownika nie zweryfikowany linia po linii.
- `RestoreUserData` poza rzucanymi wyjątkami: czy jakakolwiek kontrola faz, sum, dat lub zamknięcia roku istnieje (grep nie znalazł `sum`/`control`).
- `RestoreApplicationBackup` (pełne odtworzenie bazy) — bez analizy reguł.
- Kaskadowe usunięcie użytkownika z danymi na PostgreSQL (konflikt `cascadeOnDelete` vs `restrictOnDelete`).
- Czy S4 (przelewy/ruchy kapitału w roku arkusza) jest zamierzone.
- `SheetLoadPlanner`/`SheetMappingCategoryCheck` — reguły mapowania arkusza tylko z komunikatów wyjątków.
- Kalkulatory klienta (`resources/js/lib/*calculator*`) — nie są guardami, nie analizowano parzystości.
- Trasy `dev/ui/*` (`routes/web.php:39-50`) nie są ograniczone do local (poza `:57,68`); kontrolery Dev nie piszą danych (grep `create|update|delete|insert` w `app/Http/Controllers/Dev` — brak), a `validate` sam robi `abort_unless(app()->isLocal(), 404)` (`DialogsKitchenSinkController.php:29`).

## Commands run

- `cat` brief i `0-sources.md`; `ls` katalogów `database/migrations`, `app/{Actions,Policies,Http/*,Concerns,Console/Commands,Mcp,Models,Enums}`
- `grep -nE "unique|foreign|constrained|nullable|CHECK|DB::statement|cascade|restrict|default\("` po migracjach; `grep -rniE "check ?\(|CONSTRAINT|TRIGGER|EXCLUDE"`; `sed -n '/Schema::create/,/});/p'`
- `grep -vE` (pełny tekst bez komentarzy) dla wszystkich policies, Concerns, Form Requests (`authorize`, `rules`, `after`), wybranych akcji i komend
- `grep -nE "authorize|Gate::|abort|user\(\)|firstOrFail"` po kontrolerach; `grep -nE "DB::transaction|lockForUpdate|throw|catch|isDraft|isExecution|isArchived|isSheetAccount"` po akcjach
- `grep -rn -e "'phase' =>" -e "BudgetPhase::Draft" -e "BudgetPhase::Execution"` w `app/`
- `grep -rnE "catch \("`, `grep -rnE "throw new"` w `app/Support`, `grep -rn "class InvariantViolation"`
- `grep -rnE "'can_[a-z_]+' =>"` w `app/`; `grep -rnE ":disabled=|v-if=…(archived|phase|sheet|can_)"` w `resources/js`
- `grep -rn -i "schedule|ShouldQueue|dispatch("`; `sed -n 50,95p bootstrap/app.php`; `grep schedule:work docker/`
- `sed -n 210,250p tests/Feature/SheetAccountTest.php`
