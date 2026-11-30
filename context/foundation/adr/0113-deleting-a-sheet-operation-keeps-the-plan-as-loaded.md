# Deleting a sheet operation keeps the plan as loaded

ADR-0085 left deleting a single operation of a Sheet Account „as it is”, and ADR-0089 says that after a Category change „the year still sums to its sheet … and the Sheet Account keeps its balance”. The two statements disagree once a sheet operation is deleted: the deletion goes through `ManageFinancialOperation::delete`, like every Financial Operation, and reverses the amount only in Execution of the operation's Budget Line and in the current balance of the Sheet Account. The domain distillation of 2026-11-28 records this as drift D-01 (`context/domain/domain-distillation.md`). On 2026-11-28 the User decided that deletion stays. This ADR states what a loaded year guarantees once that is so.

Rule. The User can delete a single operation of a Sheet Account from the Operations list, as any Financial Operation (policy `delete`: the owner). The full edit stays locked and only the Category changes (ADR-0089); the loaded year stays closed for hand-entry and Import (ADR-0085). A loaded year sums to its sheet, its Sheet Account has a current balance of 0, and each of its Budget Lines has Current Plan = Initial Plan = Execution after the load and after any Category change, until a sheet operation is deleted.

Effect of a deletion. The amount leaves Execution of the line and the Sheet Account current balance; Current Plan and Initial Plan of the line stay as loaded. From then on:

- the year no longer sums to its sheet: the income and expense of that year in the Budget, the Reports and the Years view are lower by the deleted amount than `Analiza!B16` and `Analiza!C16`;
- the line shows a difference between Current Plan and Execution (an Available Limit on an expense line, an amount still to collect on an income line) that the sheet never had;
- the Sheet Account current balance is no longer 0. It shows nowhere: a Sheet Account is left out of Spendable Liquidity, Total funds, the Dashboard and the Accounts page (ADR-0085).

Real Accounts, the Budgets of the years not loaded from a sheet, Month Plans, Rhythms and Collected do not change. `budget:unload-sheet` and a new `budget:load-sheet` bring the year back to its sheet; the unload accepts a year with fewer sheet operations, since it refuses only records the load did not write.

Consequences. No code change. `tests/Feature/SheetAccountTest.php` („refuses to edit an operation of a Sheet Account but still allows deleting it”) already pins the behaviour. The glossary entries Sheet Account and Sheet Load change with this ADR.

Amended: ADR-0085 (the sentence „Deleting a single operation stays as it is.” now has the effect above), ADR-0089 (the clause „so the year still sums to its sheet … and the Sheet Account keeps its balance” holds for a Category change, not for a deletion).

We rejected:

- answering 403 to a deletion, like the full edit (the User keeps the deletion);
- lowering Current Plan and Initial Plan together with Execution, as the Category change of ADR-0089 moves them (not chosen: the User kept the current behaviour, and the plan of a loaded year changes only through a reload).
