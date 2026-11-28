---
artifact: domain-glossary
created: 2026-11-28
source: context/domain/domain-distillation.md
---

# Glossary: Household Treasurer (Domowy Skarbnik)

Use these words in code, tests, commits and conversations. When a name in the code differs from the term, the term wins in new code; renaming old code is a separate decision. The full definitions live in `context/foundation/glossary.md`; this file is the short version for naming.

## Annual Budget

| term | means | name in code | don't call it |
| --- | --- | --- | --- |
| Budget | The User's plan and execution for one calendar year; at most one per year. | `Budget` | Year, Period, Wallet |
| Budget phase | A Budget is a draft first, then in execution; the step is one-way. | `BudgetPhase::Draft`, `BudgetPhase::Execution` | „Realizacja” and „Wykonanie” as interchangeable names (one is still to be chosen); closing, year close |
| Budget waiting for its year | A Budget in execution for a year that has not started yet. | *implicit* (`waiting` in `budget-year-menu.ts`) | future budget, planned year |
| Budget Line | One Category's record in one Budget, holding that year's Initial Plan, Current Plan and Execution. | `BudgetLine` | Category, `$category`, Budget Category, budget item |
| Initial Plan | The plan frozen when execution starts. | `initial_plan_minor_units` | original budget, baseline |
| Current Plan | The live annual plan of a Budget Line. | `planned_amount_minor_units` / `current_plan_minor_units` | Plan aktualny, Planowana kwota, Limit (as separate names), revised budget, forecast; „plan bieżący” for the Month Plan |
| Execution | Booked income and expense on a Budget Line in a Budget in execution. | `execution_minor_units` | actuals (in code names), Realizacja (that word is also used for the phase) |
| Available Limit | Current Plan of an expense line minus its booked expenses; not cash. | `CategoryExecutionMetrics::remainingMinorUnits` (`remaining_minor_units`, `available_limit_minor_units`) | balance, available funds, Month Remaining, „Roczny limit kategorii” |
| Align | Set one line's Current Plan to max(0, Execution); Initial Plan stays. | `alignCurrentPlan` | close, Zakończ |
| Join | A Category gets a Budget Line in a Budget at its first use, with plan 0. | `JoinBudgetAtFirstUse` | merge, link |
| Planned Balance | Income Current Plan minus expense Current Plan of one Budget. | `planned_balance_minor_units` | balance, Month Result |
| Budget deficit warning | A non-blocking warning before execution starts when the planned deficit is not covered by Account balances. | `BudgetDeficitWarning` | — |
| Month Result | Execution income minus expense for one month. | `BudgetMonthResult`, `result_minor_units` | balance, To Spend |
| Year Result | Execution income minus expense for one Budget year. | *implicit* (`result_minor_units` of the year report) | bare „Wynik”, Bilans, profit |
| Year Elapsed | The share of the year's days that have passed. | `YearElapsed` | year pace |

## Category list

| term | means | name in code | don't call it |
| --- | --- | --- | --- |
| Category | An income or expense bucket of the User, one for all years. | `Category` | tag, label, envelope, per-Budget Category, Budget Line |
| Name key | The trimmed, case-insensitive name that, with the type, makes a Category unique. | `name_key` | — |
| Category Group | An optional named group of Categories of one type; it has no plan. | `CategoryGroup` | parent Category, subcategory |
| Category Merge | Folding a source Category into an active target of the same type. | `MergeCategories` | join, link, deduplicate |

## Month Plan

| term | means | name in code | don't call it |
| --- | --- | --- | --- |
| Month Plan | The plan of one month of a Budget in execution, beside the annual plan. | `MonthPlan` | monthly Budget, second Budget, envelope |
| Proposal | A Month Plan that has not been approved yet; it is not stored. | *implicit* (`'proposal'` state string) | draft plan |
| Approved Month Plan | The month amounts frozen at approval. | `approved_amount_minor_units` | Initial Plan, baseline |
| Current Month Plan | The month amounts after approval, editable during the month. | `current_amount_minor_units` | „plan bieżący”, Current Plan |
| Rhythm | How an expense Category counts in a month: Fixed Charge, Running, Even Annual or Irregular; a history from a start month. | `Rhythm`, `CategoryRhythm` | Paced, One-off, Bill, Month Item Kind, frequency |
| Fixed Charge | A Rhythm: the plan, then the actual amount after the first payment. | `Rhythm::FixedCharge` | bill, rachunek |
| Running | A Rhythm: the greater of plan and actual; the pool of Month Pace. | `Rhythm::Running` | bieżący plan |
| Irregular period | The stretch from one Irregular Rhythm entry to the next, over which Collected runs. | *implicit* (rows of `category_rhythms`) | fund period |
| Irregular Rate | The month amount of an Irregular item. | *implicit* (`AnnualPlanShare`) | Set-aside, odkładam, savings |
| Collected | The running total of an Irregular Category; computed, never stored. | `CollectedCalculator` | fund, sinking fund, savings, balance |
| Opening Collected | Collected at the start of the month the Category was marked Irregular. | `opening_collected_minor_units` | Collected on 1 January (the Budget screen's „zebrane startowe”) |
| Surplus | The part of an Irregular month's actual amount above Collected plus the rate. | `surplusMinorUnits` | overrun |
| Collected Coverage | Whether the money Irregular Categories have collected lies on the Accounts. | `CollectedCoverage` | funded, backed |
| Set-aside / Draw | One signed amount per Month Plan: positive sets aside, negative draws. | `*_set_aside_minor_units` | savings, transfer, Irregular Rate |
| Default Set-aside Percent | The User's whole-number percent (or none) that seeds the Proposal's Set-aside. | `default_set_aside_percent` | savings rate |
| To Spend | What is left to spend in the month: income − items by Rhythm − Set-aside. | `ToSpendCalculator`, `MonthToSpend` | Spendable Liquidity, Month Remaining, Available Limit, Pozostało |
| Month Pace | The share of the Running pool's plan already spent. | `MonthPaceCalculator` | Year Elapsed, year pace |
| Month Elapsed | The share of the month's days that have passed. | `MonthElapsed` | — |
| Month Remaining | Leftover Current Plan for a past month without a Month Plan. | `MonthRemainingCalculator` | Available Limit, monthly limit, To Spend |
| Year after the Month | Execution before the month plus what the month item counts with; Year Remainder is Current Plan minus it. | `MonthYearComparison`, `year_comparison` | forecast, year pace |
| Month Summary | A live reading of a past month with an Approved Month Plan; no carry-over. | `MonthSummary` | month close, carry-over |
| Deviation | Execution minus the Current Month Plan. | `MonthItemDeviation` | „ile zostało” |
| Item over plan | An expense item whose actual amount exceeds its month plan. | `month_item_over_plan` (Even Annual: `even_annual_over_limit`) | exceeded limit (that is the Available Limit) |
| Match actual | Raise an expense row's month plan to the actual amount when the actual is higher. | `raisesToActualOnChange` | — |
| Actual amount | The month's Execution of a Category, refunds netted. | `actual_minor_units` | Execution (that is the year) |

## Liquidity

| term | means | name in code | don't call it |
| --- | --- | --- | --- |
| Account | A bank or cash holding of the User. | `Account` | wallet, BankAccount, „konto” for the login, Term Deposit |
| Term Deposit | A holding in a bank term-deposit product; not an Account. | `TermDeposit` | deposit, savings, investment, Lokata (in code) |
| Sheet Account | The archived Account of one past year written by a Sheet Load. | `Account::isSheetAccount` (`sheet_year`) | technical account, import account |
| Spendable Liquidity | The sum of Account balances, without Term Deposits and Sheet Accounts. | `SpendableLiquidity` | Łączna płynność, Łączne środki, Total funds, Available Limit |
| Total funds | Spendable Liquidity plus Term Deposit balances. | `TotalFunds` | liquidity (unqualified), net worth |
| Own Transfer | Money moved between two of the User's Accounts; no Category. | `OwnTransfer` | Przelew własny (as a second name), internal transfer, Capital Movement |
| Capital Movement | Capital moved between an Account and a Term Deposit. | `CapitalMovement` | Ruch kapitałowy (as a second name), transfer, allocation |
| Negative Balance Warning | A non-blocking notice before a save that would make a balance negative. | `negative_balance_warning` (client) | overdraft, insufficient funds |
| Balance on a Date | What an Account held at the end of a day; computed, never stored. | `AccountBalanceOnDate` | historical balance, snapshot |
| Balance Reconciliation | A record that the User compared an Account with the bank on a day. | `BalanceReconciliation` | correction, adjustment, lock |

## Ledger and Import

| term | means | name in code | don't call it |
| --- | --- | --- | --- |
| Financial Operation | An income, expense or expense refund on one Account and one Category. | `FinancialOperation` | transaction, payment, transfer |
| Expense refund | A negative amount on an expense Category, not a separate type. | *implicit* (negative `Expense`) | income |
| Counterparty | The other party of a Financial Operation; optional. | `counterparty` | payee, payer, subject |
| Raw Statement Description | The immutable text of the Import row that created a record. | `raw_statement_description` | raw_description, subject |
| Interest | Interest on an Account is Income, not a Capital Movement. | `import_interest_amount` | — |
| Import | Creating operations from a CSV or XLSX file after a preview. | `ImportFinancialOperations` | CSV Import, bank import, integration |
| Import format | A named layout of a bank export file. | `ImportFormat` | connector, preset |
| Import duplicate | A preview row identical to an already committed Import row. | `ImportDuplicateDetector` | transaction duplicate |
| Import pair candidate | A later Import row that is the other Account's side of an existing record. | `ImportPairCandidateDetector` | match, link, pair (as a record type) |
| Import category suggestion | A Category preselected on a preview row; never stored. | `ImportCategorySuggester` | auto-categorisation |
| Sheet Load | The administrative command that writes a past year from a sheet; not an Import. | `LoadBudgetSheet` | Import, migration |

## Cross-cutting

| term | means | name in code | don't call it |
| --- | --- | --- | --- |
| App Day | Today's date in Europe/Warsaw; the only "today" of the domain. | `AppDay` | today in UTC, server date |
| Dashboard notice | A server-built notice with severity exceeded or warning. | `DashboardNotices`, `DashboardNoticeSeverity` | alert kinds grouped by kind |
| Period Report | A reading of one Budget for a month or a year, or of the last twelve closed months. | `PeriodReport` | multi-year report, period (for a Budget) |
| User | The person who signs in and owns an isolated data space. | `User` | account, „konto” (without „logowania”), customer |
