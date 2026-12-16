# Planned Purchase List (S-62) Implementation Plan

## Overview

S-62 builds the Planned Purchase record of ADR-0118 and its first surface. The User adds, edits and deletes a purchase (month, description, expense Category, amount exact or „ok.”). Agenda lists the purchases: overdue ones on top, the current month's beside the Fixed Charges with two totals („stałe opłaty do zapłaty X · zakupy ok. Y”), and later months grouped by month with „brak budżetu RRRR” where the year has no Budget in execution. The slice also carries the Category rules of the ADR (join, no delete, no type change, merge), `user:backup` / `user:restore` with snapshot version 14, and a rollback that refuses while any purchase exists (PRD v4 FR-003, FR-004, FR-007, FR-010, FR-020; roadmap S-62; issue #347).

The Proposal, the „where from” hint and the Irregular expected bill come in S-63. The approved-month questions come in S-64, and „Kupione” with the operation link in S-65. The Dashboard tile comes in S-53. All of them ship together in release 1.8.0.

## Current State Analysis

- **Agenda** reads the App Day month through `CurrentMonthReading::forUser` (`app/Http/Controllers/AgendaController.php:25-35`). Without a Budget in execution for the App Day year it sends `agenda = null`, and `resources/js/pages/Agenda.vue:82-120` shows only an empty state with a Budget action. ADR-0118 wants the purchase list also without a Budget, so the page needs a second, independent section.
- **No month input exists in any form.** `BudgetMonthPicker.vue` only navigates. The closest dialog pattern is `TermDepositFormDialog.vue` (Inertia `<Form>`, `FormField`, hidden `*_minor_units` input filled by `parseMoneyInputToMinorUnits`, busy guard). The closest CRUD set is Term Deposits: `TermDepositController` with flash toasts, `app/Concerns/TermDepositValidationRules.php`, Store/Update FormRequests, `TermDepositPolicy`, `ConfirmActionDialog` for delete, and `Route::resource(...)->only(...)` at `routes/web.php:103`.
- **Category choice.** `CategoryChoiceOptions::forType` (`app/Support/CategoryList/CategoryChoiceOptions.php:27`) offers Categories per Budget in execution only, so it cannot serve a month in a year with a draft Budget or none. The Rhythm is a history on the list Category (`CategoryRhythms::rhythmIn`, `app/Support/CategoryRhythms.php:104-128`), independent of Budgets. `ChangeCategoryRhythm` writes only from the current month, so every month from the current one on reads the latest entry.
- **Join at first use.** `JoinBudgetAtFirstUse::handle(Budget, Category)` (`app/Actions/JoinBudgetAtFirstUse.php:57-105`) adds a line with plan 0 and throws `InvariantViolation` on an archived line or Category. `StartBudgetExecution` (`app/Actions/StartBudgetExecution.php:163-179`) has no hook. A draft line can be deleted by hand, and `ArchiveCategory` deletes draft lines, so a waiting purchase's Category may lack a line when the Budget starts.
- **Delete and type change** share one lock, `CategoryTypeChange::lockedIds` (`app/Support/CategoryList/CategoryTypeChange.php:59-83`). It is used by `DeleteCategory` (`:22-26`), `UpdateListCategory` (`:40-44`) and the list reading (`CategoryListReading.php:76-77`, `can_delete` / `can_change_type`). The hint `type_locked_hint` lives at `lang/pl/ui.php:838`. `UnloadBudgetSheet::isOnlyWhatTheLoadWrote` (`app/Actions/UnloadBudgetSheet.php:102-125`) deletes archived Categories with no lines and would hit a purchase's foreign key.
- **Category Merge** (`app/Actions/MergeCategories.php:41-71`) re-points operations, folds Month Plan items (`:119-135`, `addTo` of approved and current), folds and re-points lines, then deletes the source and checks control sums (`:246-315`). Item rows come from `CategoryMergeLoader::loadSourceItems` (`app/Support/CategoryList/CategoryMergeLoader.php:83-136`) and `CategoryMergeReading::itemsToFold` (`:237-252`).
- **Month Plan item** (`app/Models/MonthPlanItem.php`): `approved_amount_minor_units`, `current_amount_minor_units`, no purchase part. The template for a 0-default bigint column is `2026_11_02_112841_add_set_aside_to_month_plans_table.php:48-49`.
- **Snapshot version 13** (`app/Actions/BackupUserData.php:20`). The last bump, `6c3f4649` (balance reconciliations), is the template: a `*Rows` class with `forUser` + `assertValid`, the version lists in `RestoreUserData` (`:38`, `:46`, `:132`, `:142-184`), and a `?? []` default for older versions (`:76`). Items are written as `{budget_line_id, approved, current}` (`BackupUserData.php:273-277`) and restored at `RestoreUserData.php:831-835`. `restoreBudgetLines` keeps the list-Category map local (`:356`), and `restoreFinancialOperations` (`:846-903`) returns nothing, so neither map is available to a new record today.
- **Rollback** is an image tag swap with a two-way migration lock (`scripts/rollback.sh:110-133`). `migrate:rollback --force` runs by hand with the new code first. The precedent for a refusing `down()` is `2026_11_12_120000_add_sheet_year_to_accounts_table.php:26-36` with `tests/Feature/Migrations/SheetYearMigrationTest.php:80-101`. `.ai/rules/migrations.md:21` allows it. The CHANGELOG counts „a migration whose `down()` loses nothing” as Minor, and PRD v4 FR-010 settles that the refusal keeps 1.8.0 a minor version.
- **Per-User data.** User deletion cascades through `user_id` foreign keys (`ProfileController.php:49-61`; guard test `tests/Feature/Settings/ProfileUpdateTest.php:89-108`). `ResetUserData` (`app/Actions/ResetUserData.php:13-38`) deletes in an explicit order.

## Desired End State

On 3 December 2026 the User opens „Agenda” and clicks „Dodaj zakup”. The dialog asks for „Co kupujesz”, a month (month select and year field, defaulting to December 2026), a Category (active expense Categories without Fixed Charges), the amount and „ok.”. „Prezenty, grudzień 2026, Prezenty, ok. 800” then stands under „Zakupy w grudniu”, and the summary reads „stałe opłaty do zapłaty 1 337,87 · zakupy ok. 800”. „Pralka, czerwiec 2027, Elektronika i AGD, ok. 2 500” stands under „Planowane zakupy → czerwiec 2027 · brak budżetu 2027” while 2027 is a draft. On 2 January 2027 the unbought December purchase stands on top as „zaległy zakup”, and editing moves it to January or later. A purchase whose Category became a Fixed Charge reads „wybierz inną kategorię” and stays out of Y. Without a Budget in execution for the App Day year, the Fixed Charges empty state stays and the purchase list still shows.

A Category with a purchase cannot be deleted, change type or be removed by `budget:unload-sheet`. A merge moves its purchases to the target and adds up the purchase parts. Starting a Budget's execution joins the Categories of that year's purchases. `user:backup` writes version 14 with the purchases and the purchase parts, and `user:restore` restores 14 and every older version, the older ones with no purchases. `migrate:rollback` refuses while any purchase exists. With no purchase, every amount the app shows is equal to the grosz to today (FR-018), and the MCP connector is unchanged.

Verify with the Success Criteria of each phase and the full gate in Phase 6.

### Key Discoveries:

- `CategoryTypeChange::lockedIds` is the one place for „cannot be deleted or change type” (`app/Support/CategoryList/CategoryTypeChange.php:59-83`).
- Future months read the latest Rhythm entry, because `ChangeCategoryRhythm` writes from the current month (`app/Actions/ChangeCategoryRhythm.php:34`, `:56-63`). The dialog can filter on the current Rhythm, while the server checks `rhythmIn` for the chosen month.
- `JoinDraftBudgets` (`app/Actions/JoinDraftBudgets.php:123-147`) is the bulk-insert pattern for joining many Categories at once without a query in a loop (Sloppy).
- `AgendaRow.vue` is on `UNITLESS_TABLE_ROW_FILES` (`resources/js/ui-contract.test.ts:474-486`), and `tests/Unit/AgendaHardcodedUiTest.php:7-12` lists the Agenda files it scans. New Agenda components join both lists.

## What We're NOT Doing

- No purchase in the Proposal, the Running copy, the „where from” hint, the Irregular expected bill or the Month Plan ⓘ (S-63). Every amount stays as today.
- No „Dodać do planu?” / „Zdjąć z planu?” / „Zmienić plan o ±D?” (S-64). The in-plan fields and the purchase part exist but are never written by S-62 code (only by restore and merge).
- No „Kupione”, no operation link UI, no early move by buying (S-65). The `bought_on` and `financial_operation_id` columns exist and stay empty. Y and the list already read „not bought”.
- No Dashboard change: the „Do zapłaty” measure stays as in S-61, and S-53 builds the month tile with both totals (FR-016).
- No MCP tool or field, no Import or operation dialog change (FR-018, FR-019).
- No horizon limit and no year range beyond the validation bounds.
- No change to Fixed Charge To Pay (`MonthToPay`) or to the S-61 groups.

## Implementation Approach

Data first, surface last. Phase 1 lays the schema and every rule that protects the record: the one migration with a refusing `down()`, the Category locks, merge, the join at the start of execution, reset and account deletion. Phase 2 makes backups carry it before any UI can create production data, which is the roadmap's stated risk. Phases 3 and 4 add the write path and the server reading behind tests. Phase 5 builds the page in the approved layout A (one column), and Phase 6 updates documents and runs the gate on PostgreSQL.

Decisions from the interview (2026-12-03): layout A (one column); month as a month select (native) plus a year field; the full ADR record now (bought and link columns empty until S-65); overdue purchases shown in S-62 with edit and delete; the Dashboard left to S-53.

## Critical Implementation Details

- **Restore order.** Purchases reference list Categories and, optionally, Financial Operations. `RestoreUserData::handle` must restore them after both, and `restoreBudgetLines` / `restoreFinancialOperations` must return the snapshot-id → new-id maps they keep today as locals or not at all.
- **Join and archive.** `JoinBudgetAtFirstUse` throws on an archived line or Category. A purchase on such a Category is allowed to exist (ADR-0118: it stays on the list and enters no Proposal), so every join path skips archived lines and Categories instead of calling the Action.
- **Months are year and month integers**, compared as `year * 12 + month` against the App Day (`AppDay::today()`), never against `now()`.

## Phase 1: Record and data rules

### Overview

The schema, the model and every rule that keeps a purchase consistent with Categories, Budgets and per-User data. No HTTP and no UI yet.

### Changes Required:

#### 1. Planned purchases table and purchase part (one migration)

**File**: `database/migrations/<timestamp>_add_planned_purchases.php`

**Intent**: The record of ADR-0118, private per User, with the S-63…S-65 fields present and nullable so that 1.8.0 has one schema and one snapshot format, plus the purchase part of the Month Plan item. Both live in **one** migration: Laravel runs each `down()` in its own transaction, so with two migrations a rollback would drop the part column and then refuse on the table, leaving the new code without a column it reads. `down()` refuses while any purchase exists, so a rollback never loses purchases (FR-010).

**Contract**: Table `planned_purchases`, columns:
- `id`
- `user_id` (FK, `cascadeOnDelete`)
- `category_id` (FK to `categories`, restrict)
- `year` and `month` (small integers)
- `description` (string 255)
- `amount_minor_units` (bigint)
- `is_approximate` (bool, default false)
- `in_plan_year`, `in_plan_month`, `in_plan_amount_minor_units` (nullable)
- `bought_on` (nullable date)
- `financial_operation_id` (nullable FK, `nullOnDelete`)
- timestamps

Index `(user_id, year, month)`. On PostgreSQL, add CHECK constraints for `amount_minor_units > 0`, `month BETWEEN 1 AND 12`, and the three in-plan fields all null or all set.

Column `month_plan_items.purchase_part_minor_units bigint not null default 0` (ADR-0118 „In-plan”: how much of the item's amount comes from purchases). It is 0 for every existing row, so control numbers before and after `migrate` are identical. `MonthPlanItem` gets the fillable entry, the integer cast and the `@property`.

`down()` first counts purchases; with any row it throws `RuntimeException` naming the count, `user:backup` and the runbook section „Wycofanie planned-purchase-list po wdrożeniu” (following `add_sheet_year_to_accounts_table.php:26-36`), and changes nothing. With none it drops the column and the table. A non-zero part does not block it: ADR-0118 keeps a part after its purchase is deleted, so the User could never clear it. What a rollback then loses is the parts; plan amounts stay and the older code does not read them (`.ai/rules/migrations.md`: a lossy `down()` names what is lost).

#### 2. Model, relations, factory

**File**: `app/Models/PlannedPurchase.php`, `database/factories/PlannedPurchaseFactory.php`, `app/Models/User.php`, `app/Models/Category.php`

**Intent**: An Eloquent model in the style of `TermDeposit` (`#[Fillable]`, `casts()`, `@property` docblock), with `User::plannedPurchases()` and `Category::plannedPurchases()`.

**Contract**: The factory defaults to an unbought, exact purchase on an expense Running Category of the same User in the App Day month. States: `approximate()`, `inMonth(int $year, int $month)`.

#### 3. Category locks

**File**: `app/Support/CategoryList/CategoryTypeChange.php`, `app/Actions/UnloadBudgetSheet.php`, `lang/pl/ui.php` (+ `lang/en` equivalent if present)

**Intent**: „A Category with a Planned Purchase cannot be deleted or change its type” (ADR-0118). `budget:unload-sheet` must not delete such a Category.

**Contract**: `lockedIds` adds one query for Categories with any purchase (still a constant number of queries). `isOnlyWhatTheLoadWrote` returns false when the Category has a purchase. `type_locked_hint` names purchases („…bez operacji, zakupów i pozycji w budżetach”). The `DeleteCategory` message stays as it is („This category has a history…”).

#### 4. Category Merge

**File**: `app/Actions/MergeCategories.php`, `app/Support/CategoryList/CategoryMergeLoader.php`, `app/Support/CategoryList/CategoryMergeReading.php`, `lang/pl/ui.php`

**Intent**: „A Category Merge: the purchases of the source pass to the target… the purchase parts of merged Month Plan items add up” (ADR-0118).

**Contract**:
- The `Item` shape, the select and `itemsToFold` carry `purchase_part_minor_units`. The `addTo` column list includes it, and a moved item keeps its part.
- A bulk update sets `planned_purchases.category_id` from source to target.
- `controlSums` adds the per-User sum of purchase parts and the count and sum of purchases, and `assertSumsUnchanged` compares them.
- `categories.merge_description` names purchases: „…Jej operacje, plany, zakupy i zebrane przejdą na kategorię docelową.” The preview shows no purchase count.

#### 5. Join at the start of execution and on Category restore

**File**: `app/Actions/StartBudgetExecution.php`, `app/Actions/RestoreCategory.php`

**Intent**: „A waiting purchase joins [its Category to the Budget] when that Budget goes into execution” (ADR-0118).

**Contract**: Inside the existing transaction, before the phase is set, one bulk insert adds a 0-plan Budget Line for every distinct Category of the User's purchases in `budget->year` that has no line in this Budget and is not archived. The insert follows `JoinDraftBudgets.php:123-147`, with no per-Category query.

A Category archived at that moment gets no line, and `RestoreCategory` today only un-archives a line of the current year and joins drafts (`RestoreCategory.php:25-33`). So `RestoreCategory` also adds a 0-plan line to every Budget in execution whose year holds a purchase of the Category and that has no line of it (one bulk insert; an existing line is left as it is).

#### 6. Reset and account deletion

**File**: `app/Actions/ResetUserData.php`

**Intent**: `user:reset-data` and every restore remove purchases before the Categories they point at.

**Contract**: Purchases are deleted after `financialOperations` and before `categories()`. Account deletion relies on the `user_id` cascade.

#### 7. Tests

**Files**:
- `tests/Feature/Migrations/PlannedPurchaseMigrationTest.php` (PostgreSQL only, `--path` rollback)
- `tests/Feature/CategoryListWriteTest.php`
- `tests/Feature/MergeCategoriesTest.php`
- `tests/Feature/BudgetTest.php`
- `tests/Feature/LoadBudgetSheetTest.php` (the unload tests live there)
- `tests/Feature/Migrations/CategoryListMigrationTest.php`, `tests/Feature/ControlNumbersCommandTest.php` (rollback file lists)
- `tests/Feature/ResetUserDataCommandTest.php`
- `tests/Feature/Settings/ProfileUpdateTest.php`

**Intent**: Cover each rule and its failure path.

**Contract**: The migrations:
- `down()` refuses with a purchase, and the table, the row and the part column all stay;
- `down()` with no purchase and a non-zero part drops the column and the table, and the item amounts stay;
- `up` runs again after that rollback;
- CHECK constraints reject amount 0, month 13 and half-set in-plan fields.

Rollback lists: the new migration joins `categoryListMigrationFiles()` and `controlNumbersMigrationFiles()`, because both roll S-18 back, which drops `categories`, and the new foreign key would block the drop (`.ai/rules/migrations.md`).

Categories:
- delete refused and type change refused for a Category with a purchase;
- `can_delete` and `can_change_type` are false in the list reading;
- unload keeps an archived Category with a purchase.

Merge:
- the source's purchases end on the target;
- parts of 600 and 0 fold to 600;
- control sums equal before and after.

Start of execution:
- a draft 2027 with a deleted line and a purchase in June 2027 gets the line at plan 0;
- an archived Category is skipped;
- a second purchase of the same Category adds no second line;
- a Category archived at the start and restored afterwards gets the line at plan 0.

Reset and account deletion: reset removes purchases, and account deletion removes them (own purchase in the test).

### Success Criteria:

#### Automated Verification:

- Migration and constraint tests pass on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/Migrations/PlannedPurchaseMigrationTest.php`
- Category, merge, budget, unload, reset and profile tests pass on PostgreSQL: the same command with `tests/Feature/CategoryListWriteTest.php tests/Feature/MergeCategoriesTest.php tests/Feature/BudgetTest.php tests/Feature/LoadBudgetSheetTest.php tests/Feature/ResetUserDataCommandTest.php tests/Feature/Settings/ProfileUpdateTest.php`
- Existing migration tests still pass on PostgreSQL: `… php artisan test --compact tests/Feature/Migrations tests/Feature/ControlNumbersCommandTest.php`
- Pint clean: `vendor/bin/sail bin pint --dirty --format agent`

#### Manual Verification:

- `vendor/bin/sail artisan app:control-numbers` before and after `migrate` on a copy of local data shows no difference

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 2: Snapshot version 14 and the runbook

### Overview

`user:backup` and `user:restore` carry purchases and purchase parts before any UI can create them. The runbook says how to roll back 1.8.0.

### Changes Required:

#### 1. Purchase rows

**File**: `app/Support/UserSnapshot/PlannedPurchaseRows.php`

**Intent**: The snapshot shape and its validation, like `BalanceReconciliationRows`.

**Contract**: `forUser(User): list<array>` writes `id`, `category_id`, `year`, `month`, `description`, `amount_minor_units`, `is_approximate`, the three in-plan fields, `bought_on` (`Y-m-d` or null), `financial_operation_id` and timestamps. `assertValid(array $snapshot)` refuses:
- a Category outside the snapshot or not an expense Category;
- an operation outside the snapshot;
- an amount not an integer above 0;
- a month outside 1–12 or a year outside 1–9999;
- half-set in-plan fields;
- a `bought_on` that is not a real day.

#### 2. Backup

**File**: `app/Actions/BackupUserData.php`

**Intent**: Version 14 adds the top-level `planned_purchases` list and `purchase_part_minor_units` on every Month Plan item.

**Contract**: `SNAPSHOT_VERSION = 14`, the item shape `{budget_line_id, approved_amount_minor_units, current_amount_minor_units, purchase_part_minor_units}`.

#### 3. Restore

**File**: `app/Actions/RestoreUserData.php`

**Intent**: Every version ever written still restores (`.ai/rules/snapshot.md`). Older versions restore with no purchases and parts of 0.

**Contract**:
- `13` is added next to the constant in every version list.
- The `balance_reconciliations` check is not a list: `RestoreUserData.php:178` is `$version === BackupUserData::SNAPSHOT_VERSION`. It becomes `in_array($version, [13, BackupUserData::SNAPSHOT_VERSION], true)`, or a v13 file would restore its reconciliations unvalidated.
- `restoreMonthPlans` receives the version, which the version-dependent part needs.
- `planned_purchases` and the item part are required only when `version === SNAPSHOT_VERSION`. Older versions default to `[]` and `0`.
- The part must be an integer ≥ 0. It is not compared with the item's current amount, because a hand change of the plan may leave the part above it (ADR-0118 „In-plan”).
- `restoreBudgetLines` returns the list-Category map and `restoreFinancialOperations` returns the operation map.
- Purchases are restored after operations, with `category_id` and `financial_operation_id` mapped.

#### 4. Documents

**Files**:
- `.ai/rules/snapshot.md`: the „Version 14” paragraph and the list of list-format versions.
- `README.md` and `README.pl.md`: „version 14” in the command table.
- `context/foundation/operations.md`: a new section „Wycofanie planned-purchase-list po wdrożeniu” in the style of the `legacy-budget-import` one.

**Intent**: Say exactly what refuses and what the way back is.

**Contract**: The runbook section says:
- the migration only adds a table and a 0-default column, so control numbers before and after `migrate` are identical;
- `down()` refuses while any purchase exists, and changes nothing;
- the way out is `user:backup`, then deleting the purchases in the app, then `scripts/artisan.sh migrate:rollback --force` with the new code, then `git revert` and `deploy.sh`;
- the rollback drops the purchase parts of Month Plan items; plan amounts stay, and after a later upgrade the Running copy no longer subtracts those purchases;
- S-65 extends this section, because a bought purchase may not be listed on Agenda for deletion;
- a v14 snapshot does not load in older code (PRD v4 FR-020).

#### 5. Tests

**File**: `tests/Feature/UserSnapshotCommandTest.php`

**Intent**: Round trip and compatibility, as for version 13.

**Contract**:
- The hardcoded `13` literals become `14`.
- A v14 round trip keeps purchases, including in-plan fields, `bought_on` and the operation link remapped, and item parts.
- A restore onto the same User with data keeps the foreign keys valid.
- A v13 snapshot (built by `unset` + `version = 13`) restores with no purchases and parts of 0.
- A v13 snapshot with an invalid balance reconciliation is still refused.
- The data-provider refusals cover each `assertValid` case.

### Success Criteria:

#### Automated Verification:

- Snapshot tests pass on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/UserSnapshotCommandTest.php`
- No stale version text: `grep -rnE "version 13|wersja 13" README.md README.pl.md` prints nothing
- Pint clean: `vendor/bin/sail bin pint --dirty --format agent`

#### Manual Verification:

- `vendor/bin/sail artisan user:backup <user>` then `user:restore` of that file on a local User with a factory purchase restores the purchase, and a v13 file from before the change still restores

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 3: Writing a purchase over HTTP

### Overview

Store, update and delete with validation, authorization and the join to the Budget in execution.

### Changes Required:

#### 1. Validation rules

**File**: `app/Concerns/PlannedPurchaseValidationRules.php`

**Intent**: The rules of ADR-0118 „Record” and „Rhythms” in one trait for both FormRequests.

**Contract**: Base rules:
- `description`: required string, max 255, trimmed.
- `year`: integer 1–9999.
- `month`: integer 1–12.
- `category_id`: required integer.
- `amount_minor_units`: required integer ≥ 1.
- `is_approximate`: boolean.

`withValidator` after-hooks:
- (year, month) is not before the App Day month. On update, an unchanged month of an overdue purchase is accepted.
- The Category belongs to the User and is an expense Category.
- The Category is not archived. On update, an unchanged archived Category is accepted.
- `CategoryRhythms::rhythmIn` for that month is not `FixedCharge`. This also refuses an unchanged Category that became a Fixed Charge, which is how „Agenda asks for another Category” works.

Error keys are the field names, and the English messages are translated in `lang/pl.json`. Fixed Charge example: „Stała opłata nie przyjmuje zakupu — dopisz kwotę do planu miesiąca.”

#### 2. FormRequests and Policy

**File**: `app/Http/Requests/StorePlannedPurchaseRequest.php`, `app/Http/Requests/UpdatePlannedPurchaseRequest.php`, `app/Policies/PlannedPurchasePolicy.php`

**Intent**: The Term Deposit pattern: store requires a User, while update and delete require ownership.

**Contract**: `PlannedPurchasePolicy::update` and `::delete` compare `user_id`.

#### 3. Actions

**File**: `app/Actions/CreatePlannedPurchase.php`, `app/Actions/UpdatePlannedPurchase.php`, `app/Actions/DeletePlannedPurchase.php`

**Intent**: Writes live in `app/Actions` (`AGENTS.md`). Create and update join the Category to the Budget in execution of the purchase year, as a first use does (ADR-0118 „Category”).

**Contract**:
- `handle(User, array $validated)` (and `PlannedPurchase` for update and delete), each in a transaction.
- The join calls `JoinBudgetAtFirstUse::handle` only when `BudgetForYear::find($user, $year)` is in execution and neither the Category nor its line in that Budget is archived. A draft or missing Budget is left to `StartBudgetExecution` (Phase 1).
- S-62 never writes the in-plan fields, the part, `bought_on` or the link.

#### 4. Controller and routes

**File**: `app/Http/Controllers/PlannedPurchaseController.php`, `routes/web.php`

**Intent**: The Term Deposit pattern, redirecting back to Agenda with a toast.

**Contract**: `Route::resource('planned-purchases', PlannedPurchaseController::class)->only(['store', 'update', 'destroy'])` inside the auth group. Each action flashes `toast` („Dodano zakup.”, „Zapisano zakup.”, „Usunięto zakup.” through `lang/pl.json`) and returns `to_route('agenda')`.

#### 5. Tests

**File**: `tests/Feature/PlannedPurchaseTest.php`

**Intent**: Each rule and failure path, with the App Day frozen (`travelTo('2026-12-03')`).

**Contract**:
- store creates „Pralka, 2027-06, ok. 2 500”;
- December 2026 is accepted and November 2026 is refused;
- an income Category, another User's Category, an archived Category and a Fixed Charge Category are each refused;
- amount 0 is refused;
- store in a year with a Budget in execution adds the missing Budget Line at plan 0, while a draft year adds none;
- update moves an overdue purchase (travel to 2027-01-02) to January and refuses December;
- update keeps an unchanged archived Category;
- update refuses an unchanged Category that became a Fixed Charge;
- delete works;
- another User's purchase gives 403 on update and delete.

### Success Criteria:

#### Automated Verification:

- Purchase tests pass on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/PlannedPurchaseTest.php`
- Routes exist: `vendor/bin/sail artisan route:list --name=planned-purchases` lists store, update and destroy
- Pint clean: `vendor/bin/sail bin pint --dirty --format agent`

**Implementation Note**: After completing this phase and all automated verification passes, proceed to Phase 4 (no manual step).

---

## Phase 4: The Agenda reading of purchases

### Overview

A server reading that groups the User's unbought purchases for Agenda and computes Y. It ships as a new Inertia prop with its TypeScript type in the same commit.

### Changes Required:

#### 1. Purchase reading

**File**: `app/Support/AgendaPurchases.php`

**Intent**: ADR-0118 „Agenda”, read on the server like To Pay (`.ai/rules/agenda.md`). The client only formats.

**Contract**: `AgendaPurchases::forUser(User, CarbonImmutable $today)` returns:
- **`overdue`:** unbought purchases with a month before the App Day month, oldest first.
- **`current`:** unbought purchases of the App Day month.
- **`later`:** a list of `{year, month, budget_missing, items}` for later months in ascending order. `budget_missing` is true when the year has no Budget in execution.
- **`total_minor_units`:** Y, the sum of `current` at full amounts, Irregular and archived-Category purchases included, purchases whose Rhythm in the month is a Fixed Charge left out.
- **`total_is_approximate`:** true when any summed purchase is „ok.”.
- **`current_budget_missing`.**

Within a month, items are ordered by `created_at` then id. Each item has:
- `id`, `description`, `year`, `month`, `category_id`;
- `name`, `icon`, `color` (from `CategoryAppearance::fields`), `is_archived`;
- `amount_minor_units`, `is_approximate`;
- `needs_other_category` (Rhythm in its month is `FixedCharge`).

A constant number of queries: purchases with their Categories, `CategoryRhythms::forCategoryIds` once, and the User's Budgets once.

#### 2. Category options for the dialog

**File**: `app/Support/AgendaPurchases.php` (or a small sibling `app/Support/PlannedPurchaseCategoryOptions.php`)

**Intent**: The dialog offers the active expense list Categories whose current Rhythm is not a Fixed Charge. Every month from the App Day month on reads the latest Rhythm entry.

**Contract**: `list<{id, name, icon, color, group}>` in list order, the `CategoryPickerOption` shape (`resources/js/lib/category-appearance.ts:299-305`).

#### 3. Controller prop and type

**File**: `app/Http/Controllers/AgendaController.php`, `resources/js/types/agenda.ts`

**Intent**: Purchases are independent of the Fixed Charge reading and are sent also when `agenda` is null.

**Contract**:
- New prop `purchases` with the shape above.
- New prop `purchase_categories`.
- `AgendaPageProps` gains `purchases: AgendaPurchases` and `purchase_categories: CategoryPickerOption[]`.
- The existing `agenda` prop is unchanged.

#### 4. Tests

**File**: `tests/Feature/AgendaPageTest.php`

**Intent**: `assertInertia` for the new props on hand-counted literals.

**Contract**:
- With `DecemberFixedCharges` and „Grill, ok. 600” in December: `agenda.to_pay_minor_units = 133787`, `purchases.total_minor_units = 60000`, `total_is_approximate = true` (the ADR-0118 example).
- An exact purchase alone gives `total_is_approximate = false`.
- „Pralka, 2027-06” sits in `later` with `budget_missing = true` while 2027 is a draft, and `false` once it is in execution.
- With the App Day 2027-01-02, an unbought December purchase sits in `overdue`.
- A purchase on a Category whose Rhythm became a Fixed Charge has `needs_other_category = true` and is left out of the total.
- A purchase on an archived Category is listed and summed.
- With no Budget for 2026, `agenda` is null and `purchases` still lists.
- Another User's purchases never appear.
- `purchase_categories` leaves out Fixed Charges, income and archived Categories.

### Success Criteria:

#### Automated Verification:

- Agenda tests pass on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/AgendaPageTest.php`
- Types build: `vendor/bin/sail npm run build && vendor/bin/sail npm run types:check`
- Pint clean: `vendor/bin/sail bin pint --dirty --format agent`

**Implementation Note**: After completing this phase and all automated verification passes, proceed to Phase 5 (no manual step).

---

## Phase 5: The Agenda page

### Overview

Layout A, the purchase row, the add/edit dialog with a month select and a year field, delete confirmation, and every state in the kitchen sinks.

### Changes Required:

#### 1. Page layout A

**File**: `resources/js/pages/Agenda.vue`

**Intent**: One column, in order:
1. the header with „Dodaj zakup”;
2. the summary card;
3. „Zaległe zakupy” (only when any);
4. „Do zapłaty”;
5. „Zakupy w <miesiąc>”;
6. „Zapłacone”;
7. „Planowane zakupy”, with one sub-heading per month, „<miesiąc RRRR>” and „· brak budżetu RRRR” where missing.

Without a reading, the existing empty state for the Fixed Charges stays above the purchase sections.

**Contract**:
- The summary card shows „Stałe opłaty do zapłaty” (its own key; `t.agenda.to_pay` stays the group heading) with X and the „Niezatwierdzony” badge as today, plus a second measure „Zakupy” with Y, prefixed „ok.” when `total_is_approximate`.
- Without a reading, the card shows only the purchases measure, and only when `current` is not empty.
- The S-61 empty state „nothing to pay” no longer hides the purchase sections.
- When no purchase exists at all, „Planowane zakupy” shows a short empty line with the „Dodaj zakup” action.
- Copy comes from `t.agenda.*` in `lang/pl/ui.php`. „Zakupy w <miesiąc>” takes the locative from `monthNamesLocativeFrom` (`resources/js/lib/operation-dialog-preview.ts`), never the nominative.
- The panel footer of the purchase rows reads „Kwoty w zł” (`.ai/rules/js.md`: unitless table rows).

#### 2. Purchase row

**File**: `resources/js/components/AgendaPurchaseRow.vue`

**Intent**: One purchase: description, Category (icon, name, archived suffix), amount without the unit („ok.” before an approximate amount), and a row menu with „Edytuj” and „Usuń”.

**Contract**:
- Props: `purchase`, plus `overdue` for the „zaległy zakup” badge.
- `needs_other_category` shows the hint „Stała opłata — wybierz inną kategorię” as a link that opens the edit dialog.
- No `formatMoney` (unitless rows).

#### 3. Add / edit dialog

**File**: `resources/js/components/PlannedPurchaseFormDialog.vue`

**Intent**: The `TermDepositFormDialog` pattern, usable by keyboard alone with visible focus (PRD v4 NFR).

**Contract**:
- Props `open`, `mode: 'create' | 'edit'`, `purchase?`, `categories`, and an optional `form` override for the dialogs kitchen sink.
- Fields:
  - „Co kupujesz” (text);
  - „Miesiąc” (native `.native-select` with the twelve month names, `.ai/rules/js.md`: a simple list without icons) and „Rok” (number input);
  - „Kategoria” (`CategorySelect`; its trigger renders only a Category present in `categories`, so edit mode appends the purchase's own Category, from the purchase fields, when it is archived or a Fixed Charge and therefore missing from the options, and the error shows);
  - „Kwota” (money input with a hidden `amount_minor_units`);
  - „ok.” (checkbox bound with `v-model`, submitted by a hidden `is_approximate` input of `1` / `0`; a bare checkbox would send `on`, which the `boolean` rule refuses, and nothing when unchecked).
- Defaults on create: the App Day month and year (`useShell().today`), an empty amount, „ok.” off.
- Wayfinder: `PlannedPurchaseController.store.form()` / `.update.form(purchase)`.
- Server errors show per field through `FormField`.

#### 4. Delete

**File**: `resources/js/pages/Agenda.vue`

**Intent**: `ConfirmActionDialog` with `PlannedPurchaseController.destroy.form(purchase)`, destructive.

**Contract**: The title is „Usunąć zakup?”, and the description names the purchase and its month.

#### 5. Kitchen sinks and guards

**Files**:
- `resources/js/lib/agenda-fixtures.ts`
- `resources/js/pages/dev/AgendaKitchenSink.vue`
- `resources/js/pages/dev/DialogsKitchenSink.vue`
- `tests/Unit/AgendaHardcodedUiTest.php`
- `resources/js/ui-contract.test.ts`
- `scripts/check-ui-literals.mjs`

**Intent**: Every view state in its `/dev/...` kitchen sink (`AGENTS.md`, `.ai/rules/agenda.md`).

**Contract**: New Agenda scenarios:
- December with purchases (two totals „1 337,87 · zakupy ok. 800”);
- exact-only purchases (no „ok.”);
- later months with „brak budżetu 2027”;
- overdue on 2 January;
- a Fixed Charge Category needing another Category;
- an archived Category;
- no Budget but purchases;
- no purchases at all.

The existing scenarios get `purchases` empty and `purchase_categories`. The 7-state matrix entry „disabled” now applies (busy submit). `DialogsKitchenSink` gets create, edit and server-error states of the dialog. The new components join the hardcoded-UI scan, the `check:ui` list and the unitless-row list.

#### 6. Browser test

**File**: `tests/e2e/agenda-planned-purchase.spec.ts`

**Intent**: The keyboard-only NFR and the full add → list → edit → delete path in a running app.

**Contract**: The flow, by keyboard only:
1. Open Agenda and tab to „Dodaj zakup”.
2. Fill the fields and submit with Enter.
3. See the row under „Planowane zakupy” or under the current month.
4. Edit the amount.
5. Delete with confirmation.

Focus stays visible on every step. With reduced motion, nothing animates on close; that holds for every dialog and is covered once by `tests/e2e/reduced-motion.spec.ts` (ADR-0115), so this spec does not repeat it.

### Success Criteria:

#### Automated Verification:

- Front-end unit and contract tests pass: `vendor/bin/sail npm run test`
- Types and build pass: `vendor/bin/sail npm run build && vendor/bin/sail npm run types:check`
- UI guard passes: `vendor/bin/sail npm run check:ui`
- PHP UI guards pass: `vendor/bin/sail artisan test --compact tests/Unit/AgendaHardcodedUiTest.php tests/Feature/AgendaKitchenSinkTest.php`
- Browser test passes: `npx playwright test tests/e2e/agenda-planned-purchase.spec.ts`
- Format and lint pass: `npx vp check`

#### Manual Verification:

- `/dev/ui/agenda` shows every new scenario correctly in light and dark at phone and desktop width
- `/dev/ui/dialogs` shows the purchase dialog states; the month select, year field and „ok.” work by keyboard with a visible focus
- On a local User, adding „Pralka, czerwiec 2027, Elektronika i AGD, ok. 2 500” lists it under czerwiec 2027 with „brak budżetu 2027” while 2027 is a draft

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 6: Documents, rules and the gate

### Overview

The documents describe what the code now has, the path rules cover the new files, and the full gate passes on PostgreSQL.

### Changes Required:

#### 1. Glossary and AGENTS.md

**File**: `context/foundation/glossary.md`, `AGENTS.md`

**Intent**: The glossary describes only what the code has. S-62 builds the record, the Category rules and the Agenda list; the Proposal, the questions and „Kupione” are still to come.

**Contract**:
- The marker „Not in the code yet: decided in ADR-0118, built in S-62…S-65.” becomes a narrower one: „Built in S-62: the record, the Category rules and the Agenda list. The Proposal, the Irregular expected bill (S-63), the approved-month questions (S-64) and „Kupione” with overdue actions (S-65) are not in the code yet.”
- The **Agenda** entry states that it lists Planned Purchases with the second total.
- `AGENTS.md` changes the Planned Purchase sentence the same way.

#### 2. Path rules

**File**: `.ai/rules/agenda.md`, `.ai/rules/categories.md`, `.ai/rules/index.md`

**Intent**: The next agent finds the purchase rules when touching these files.

**Contract**:
- `agenda.md` paths add `app/Support/AgendaPurchases.php`, `resources/js/components/AgendaPurchaseRow.vue`, `resources/js/components/PlannedPurchaseFormDialog.vue`, `app/Http/Controllers/PlannedPurchaseController.php`, `app/Actions/*PlannedPurchase.php` and `tests/Feature/PlannedPurchaseTest.php`.
- `agenda.md` adds a section saying that Y and the groups come only from `AgendaPurchases`, the month is compared against the App Day, and a purchase never sits on a Fixed Charge at write time.
- `categories.md` gains one line: a purchase locks delete and type change, and a merge moves purchases and adds up purchase parts.
- Run `vendor/bin/sail artisan boost:index-rules`.

#### 3. Roadmap and CHANGELOG

**File**: `context/foundation/roadmap.md`, `CHANGELOG.md`

**Intent**: Track the slice and record it for 1.8.0.

**Contract**:
- The S-62 status follows the 10x chain (`in-progress` from `/10x-implement`).
- The `## [Unreleased]` „Added” section of `CHANGELOG.md` gets the planned purchase list on Agenda and snapshot version 14, with a note that a rollback refuses while purchases exist (minor per FR-010).

#### 4. Full gate

**Intent**: Prove nothing else moved (FR-018) on the database production uses.

**Contract**: `composer ci:check` on PostgreSQL, Sloppy on the host, and the existing amount invariant tests unchanged.

### Success Criteria:

#### Automated Verification:

- Full gate passes on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test composer ci:check`
- Sloppy passes: `vendor/bin/sloppy ci`
- Amount invariants unchanged: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/ReportAmountInvariantTest.php tests/Unit/ToSpendCalculatorParityTest.php tests/Feature/EntryToSpendParityTest.php`
- The old marker is gone: `grep -c "Not in the code yet: decided in ADR-0118" context/foundation/glossary.md` prints `0`
- Rules indexed: `grep -c "AgendaPurchases" .ai/rules/index.md` prints at least `1`

#### Manual Verification:

- The user reads the glossary marker and the runbook section and confirms that they match ADR-0118 and FR-010

**Implementation Note**: After completing this phase and all automated verification passes, pause for the user's confirmation; the change is then ready for review and `/10x-archive`.

---

## Testing Strategy

### Unit Tests:

- `ui-contract.test.ts` and the hardcoded-UI scan cover the new Agenda components.
- No TypeScript copy of Y or of the month rule exists to test. The client only formats.

### Integration Tests:

- The migration, CHECK constraints and refusing `down()` on PostgreSQL (Phase 1).
- Category lock, merge, start of execution, unload, reset and account deletion (Phase 1).
- Snapshot v14 round trip, v13 compatibility and refusals (Phase 2).
- Store, update and delete with every validation and policy path (Phase 3).
- Agenda props on hand-counted literals, including the ADR-0118 example „1 337,87 · zakupy ok. 600” (Phase 4).
- FR-018: the existing amount invariant and parity tests stay green unchanged (Phase 6).

### Manual Testing Steps:

1. On 3 December add „Prezenty, grudzień 2026, ok. 800”: the summary reads „Stałe opłaty do zapłaty 1 337,87 · Zakupy ok. 800”.
2. Add „Pralka, czerwiec 2027, Elektronika i AGD, ok. 2 500” with 2027 a draft: it sits under czerwiec 2027 with „brak budżetu 2027”.
3. Start execution of 2027 after deleting the „Elektronika i AGD” draft line: the line is back with plan 0, and the mark is gone.
4. Try to delete the „Elektronika i AGD” Category: refused. The type field is locked with the new hint.

## Performance Considerations

`AgendaPurchases` uses a constant number of queries (purchases with Categories, Rhythms, Budgets). The list has no horizon limit, but a household holds tens of purchases, so there is no pagination.

## Migration Notes

- One migration only adds a table and a 0-default column, so control numbers before and after `migrate` are identical.
- Rollback refuses while any purchase exists (FR-010). The runbook section in `context/foundation/operations.md` gives the way out.
- Release 1.8.0 stays minor: no purchase is ever dropped (PRD v4 FR-010). The purchase parts that go with the column serve only the code being rolled back.
- A v14 snapshot is refused by 1.7.0 with the existing „Unsupported snapshot version.” (PRD v4 FR-020).

## References

- Decision: `context/foundation/adr/0118-planned-purchase.md`; glossary **Planned Purchase**, **Agenda**
- PRD: `context/foundation/prd-v4.md` (US-02, FR-003, FR-004, FR-007, FR-010, FR-018–FR-020)
- Roadmap: `context/foundation/roadmap.md` → S-62
- Previous slices: `context/archive/2026-11-30-agenda-to-pay/plan.md` (Agenda, To Pay), `context/archive/2026-12-03-planned-purchase-decision/plan.md` („Code places for S-62…S-65”)
- Patterns: `app/Http/Controllers/TermDepositController.php`, `resources/js/components/TermDepositFormDialog.vue`, `database/migrations/2026_11_12_120000_add_sheet_year_to_accounts_table.php:26-36`, `app/Support/UserSnapshot/BalanceReconciliationRows.php`, commit `6c3f4649` (snapshot 13), `app/Actions/JoinDraftBudgets.php:123-147`

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: Record and data rules

#### Automated

- [x] 1.1 Migration and constraint tests pass on PostgreSQL — 286a3aea
- [x] 1.2 Category, merge, budget, unload, reset and profile tests pass on PostgreSQL — 286a3aea
- [x] 1.3 Existing migration tests still pass on PostgreSQL — 286a3aea
- [x] 1.4 Pint clean — 286a3aea

#### Manual

- [ ] 1.5 Control numbers before and after migrate show no difference

### Phase 2: Snapshot version 14 and the runbook

#### Automated

- [x] 2.1 Snapshot tests pass on PostgreSQL — ee89de73
- [x] 2.2 No stale version text in the READMEs — ee89de73
- [x] 2.3 Pint clean — ee89de73

#### Manual

- [ ] 2.4 Local backup and restore keep a purchase, and a v13 file still restores

### Phase 3: Writing a purchase over HTTP

#### Automated

- [x] 3.1 Purchase tests pass on PostgreSQL — eb888407
- [x] 3.2 Routes exist — eb888407
- [x] 3.3 Pint clean — eb888407

### Phase 4: The Agenda reading of purchases

#### Automated

- [x] 4.1 Agenda tests pass on PostgreSQL — 2e2f06c6
- [x] 4.2 Types build — 2e2f06c6
- [x] 4.3 Pint clean — 2e2f06c6

### Phase 5: The Agenda page

#### Automated

- [x] 5.1 Front-end unit and contract tests pass — 1c004686
- [x] 5.2 Types and build pass — 1c004686
- [x] 5.3 UI guard passes — 1c004686
- [x] 5.4 PHP UI guards pass — 1c004686
- [x] 5.5 Browser test passes — 1c004686
- [x] 5.6 Format and lint pass — 1c004686

#### Manual

- [x] 5.7 Agenda kitchen sink shows every new scenario in both themes and widths
- [x] 5.8 Dialogs kitchen sink shows the purchase dialog states, usable by keyboard
- [x] 5.9 Pralka in June 2027 lists with „brak budżetu 2027” on a local User

### Phase 6: Documents, rules and the gate

#### Automated

- [x] 6.1 Full gate passes on PostgreSQL — 17589e93
- [x] 6.2 Sloppy passes — 17589e93
- [x] 6.3 Amount invariants unchanged — 17589e93
- [x] 6.4 The old glossary marker is gone — 17589e93
- [x] 6.5 Rules indexed — 17589e93

#### Manual

- [ ] 6.6 The user confirms the glossary marker and runbook section match ADR-0118 and FR-010
