---
paths:
    - 'app/Http/Controllers/AgendaController.php'
    - 'app/Http/Controllers/Dev/AgendaKitchenSinkController.php'
    - 'resources/js/pages/Agenda.vue'
    - 'resources/js/components/Agenda*.vue'
    - 'resources/js/components/DashboardStatPanel.vue'
    - 'resources/js/types/agenda.ts'
    - 'resources/js/lib/agenda-fixtures.ts'
    - 'resources/js/pages/dev/AgendaKitchenSink.vue'
    - 'tests/Feature/AgendaPageTest.php'
    - 'tests/Feature/AgendaKitchenSinkTest.php'
    - 'tests/Unit/AgendaHardcodedUiTest.php'
    - 'app/Support/AgendaPurchases.php'
    - 'resources/js/components/AgendaPurchaseRow.vue'
    - 'resources/js/components/PlannedPurchaseFormDialog.vue'
    - 'app/Http/Controllers/PlannedPurchaseController.php'
    - 'app/Actions/*PlannedPurchase.php'
    - 'tests/Feature/PlannedPurchaseTest.php'
---

# Agenda

## To Pay is read on the server (ADR-0114)

- To Pay comes only from `MonthToPay`; the client groups and formats what the server sent and never computes it.
- Agenda and the „Do zapłaty” measure of the Dashboard read `CurrentMonthReading` of the App Day, never the session Budget year.
- The Dashboard total and the Agenda total are one reading: `AgendaPageTest` and `DashboardTest` assert the same hand-counted literal.
- The states without a reading act on the App Day year (select it, or create it with `CreateBudgetDialog`), never a plain link to the Budget page, which opens the year selected in the session.
- Every Agenda state is a scenario in `/dev/ui/agenda` (`resources/js/lib/agenda-fixtures.ts`).

## Planned Purchases are read on the server (ADR-0118)

- Y (the purchases total) and the month groups come only from `AgendaPurchases`; the client groups and formats what the server sent and never sums purchases.
- The month of a purchase is compared against the App Day, never the session Budget year or the browser clock.
- A purchase never sits on a Fixed Charge at write time: the write path checks the Rhythm of the Category in the purchase month.
