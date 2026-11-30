# Agenda and To Pay (S-61) Implementation Plan

## Overview

S-61 builds what ADR-0114 decided. One server reading of To Pay, a Fixed Charge's plan minus what was paid when the shortfall is more than 10% of the plan, feeds three surfaces:

- the Month Plan badge of a Fixed Charge;
- a new „Agenda” page for the current month (App Day), with Fixed Charges „do zapłaty” and „Zapłacone” and the month's To Pay total;
- a „Do zapłaty” measure on the Dashboard that leads to Agenda.

To Spend, Deviation, every other amount and the MCP connector stay equal to the grosz (PRD v4 FR-018). The slice ships in release 1.7.0 (hard date 2026-12-31) and closes issue #299.

## Current State Analysis

The decision is settled in `context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md` and in the glossary entries **To Pay** and **Agenda** (`context/foundation/glossary.md:120-126`). Both entries still say „Not in the code until S-61 merges”, and so does `AGENTS.md:10`. The F-12 code map (`context/archive/2026-11-30-agenda-to-pay-decision/plan.md`, „Code places for S-61”) was re-checked against HEAD `1c60a8cd`. No code changed since it was written; the corrected anchors are below.

- **The reading needs no new query.** `MonthToSpend` (`app/Support/MonthToSpend.php:24-28`) already holds the following:
  - the month's `reading` (`MonthPlanReading`, state `proposal` | `approved` | `none`);
  - the Budget Lines with a plan amount or operations in the month, archived included (`categories`, `:42-50`);
  - `rhythmOf()` (`:60`, null for income);
  - `rowAmounts()` (`:112-124`: plan, net actual, `has_positive_amount`).

  `CurrentMonthReading::forUser($user, AppDay::today())` (`app/Support/CurrentMonthReading.php:21-30`) wraps it for the Budget of the App Day year in execution, independent of the session year. It returns null without such a Budget. The Dashboard (`app/Http/Controllers/DashboardController.php:96,120-126,153`) and `app/Mcp/Tools/MonthToSpendTool.php:28-38` use it; the MCP tool reports `budget_phase` when there is no reading.
- **The badge has one source.** `MonthItemDeviation::isSettled` (`app/Support/MonthItemDeviation.php:46-49`) is `hasSettlementRhythm && hasPositiveAmount`. It is called in `MonthPlanItemRow::forLine` (`app/Support/MonthPlanItemRow.php:86`) for every timing, closed months included, and in `MonthPlanJoinCandidates.php:89`, where it is always false. The MCP `MonthPlanTool` builds rows through `forLine` (`app/Mcp/Tools/MonthPlanTool.php:65`) but whitelists its fields without `is_settled` (`:105-115`), so the badge change does not reach MCP output. `isSettled` has no TS copy (`resources/js/lib/month-item-deviation.ts` reads `hasPositiveAmount` only for the deviation).
- **The badge mapping is in TS.** `monthItemStatus(row, { overPlan, planMinorUnits, isClosed })` (`resources/js/lib/month-plan-status.ts:33-66`) checks in this order:
  1. „ponad plan” first;
  2. no badge for plan 0 when not settled;
  3. income („Wpłynęło” / „czeka” / „nie wpłynęło”);
  4. Fixed Charge („Zapłacone” / „do zapłaty” / „niezapłacone”).

  The page calls it in `rowState` (`resources/js/pages/MonthPlan.vue:470-485`).
- **„Typed plan ≠ the plan the server read” already exists.** `yearStale(row)` (`MonthPlan.vue:438-444`) is `isEditable && isEditableRow(row) && parsedAmount(row) !== row.plan_minor_units`, and an unreadable input (`null`) counts as different. The editing paths are:
  - change mode raises rows on entry (`startChanging`, `:159-163`, through `changeModeAmountInputs`, `month-plan-match-actual.ts:25-38`);
  - „Ustaw plan na wydatki” writes the actual amount (`matchActual`, `:166-177`).
- **Menu.** `useAppViews` (`resources/js/composables/useAppViews.ts:25-39`) is the one list of views: the shortcut is the position, there are 8 views today, and digits 1–9 work (`resources/js/lib/global-shortcuts.ts:83`). The sidebar, the palette, the global shortcuts, `LandingAppPreview.vue:21` and `pages/dev/SidebarKitchenSink.vue:59` read it. `tests/e2e/global-shortcuts.spec.ts:23-32` expects `3` → Kategorie and `7` → Operacje.
- **The Dashboard panel.** `DashboardStatPanel.vue:70-101` builds `StatPanel` metrics (2–4, `StatPanel.vue:22`): To Spend (only with a reading), then liquidity and total funds. The To Spend metric marks a Proposal with the outline Badge „Niezatwierdzony” (`:106-114`, `t.month_plan.state_proposal`). Its footer link is a POST year switch (`:115-155`). Types: `resources/js/types/dashboard.ts:125-128`. Dashboard CSS: `.dashboard-stat-panel .stat-panel` at `resources/css/app.css:2666-2671`.
- **Page template.** The Reports page (commit `a7032424`) touched:
  - the route in the `auth`, `verified` group (`routes/web.php:37,68`);
  - the controller, the page, `resources/js/types/*.ts`, `lang/pl/ui.php` with its group in `UiTranslations` (`resources/js/types/shell.ts:22-62`) and `nav.*`;
  - the kitchen sink `Dev\*KitchenSinkController` with `abort_unless(app()->isLocal(), 404)`, route `dev/ui/<x>` (`routes/web.php:39-52`), fixtures in `resources/js/lib/*-fixtures.ts`;
  - `scripts/check-ui-literals.mjs` `FILES` and a `tests/Unit/*HardcodedUiTest.php`;
  - the feature tests with `assertInertia` and a sink test.

  `tests/Unit/UiTranslationKeysTest.php` fails on a `t.<group>.<key>` missing from `ui.php`.
- **Link to Operations.** `reportCategoryOperationsQuery(category, year, month)` (`resources/js/lib/report-category-operations.ts:18-43`) builds the Operations filter for a list Category over one month, and returns null when `has_operations === false`.

### Key Discoveries:

- `MonthToSpend` gives plan, actual and Rhythm per line, so `MonthToPay` is a loop over `categories` with `rhythmOf() === Rhythm::FixedCharge`, with no extra query and no lazy `category` relation needed for the filter (`MonthToSpend.php:60,112-124`).
- `rhythmIn` returns `Running` for an expense without a Rhythm entry (`app/Support/CategoryRhythms.php:110-112`), so only lines with an explicit Fixed Charge Rhythm are Agenda items.
- `.ai/rules/month-calculators.md` requires every new month reading to be computed on the server, with no TS copy unless a preview must react before submit. ADR-0114 says there is none, because the edited row simply shows no badge.
- Pure calculators in `app/Support` are classes with static methods over `int` minor units, tested with Pest `dataset()` tables (`tests/Unit/MonthItemDeviationTest.php`, `tests/Unit/CollectedCalculatorTest.php`).
- No Playwright spec asserts „Zapłacone” or „do zapłaty” (only „ponad plan”). The `is_settled` assertions are `tests/Feature/MonthPlanPageTest.php:1045-1129,1566` and `tests/Unit/MonthItemDeviationTest.php:33-55`.

## Desired End State

- `/agenda` („Agenda”, position 5 in the menu after „Plan miesiąca”, shortcut `5`) shows for the current month of the Budget of the App Day year in execution:
  - the To Pay total;
  - the group „Do zapłaty” (lines „do zapłaty P” or „zapłacone A · do zapłaty T”), then the group „Zapłacone”, each in Month Plan order;
  - each name links to Operations of that Category in that month when it has operations;
  - „Niezatwierdzony” next to the total while the month reads an unapproved Proposal;
  - without a Budget in execution for the App Day year (none, or a draft), the reason instead of the list.
- The Dashboard shows „Do zapłaty · <miesiąc>” as the second measure of the panel, with the same total to the grosz, „Niezatwierdzony” for a Proposal and „Agenda →”. It is absent when To Spend is absent.
- The Month Plan badge of a Fixed Charge follows To Pay in every month: Ubezpieczenia na życie with 56,95 of 135,14 reads „do zapłaty” (or „niezapłacone” in a closed month), while To Spend still counts 56,95. While the plan is edited, a Fixed Charge row whose typed plan differs from the server's plan shows neither „Zapłacone” nor „do zapłaty”; „ponad plan” still shows. A row that change mode raised to its actual amount and that still holds that start value is not edited, so it keeps „Zapłacone”.
- `AGENTS.md` and the glossary no longer say that To Pay and Agenda are not in the code.

Verification: the phase tests below, `composer ci:check`, `vendor/bin/sloppy ci`, the Agenda, Dashboard and Month Plan kitchen sinks, and a manual pass on the December figures of US-01 (To Pay 1 337,87).

## What We're NOT Doing

- No change to To Spend, Deviation, Month Summary, Collected, Execution, the Proposal rule (ADR-0066) or any amount (FR-018). `ToSpendCalculator`, `to-spend-calculator.ts` and the amount-invariant fixtures stay untouched.
- No Agenda in the MCP connector, and no new MCP field (PRD v4 Non-Goals).
- No planned purchases, overdue, two totals or the purchase half of the tile: that is F-13 / S-62.
- No new Fixed Charge field (payment day, Account), no stored record, no dates or settlement (ADR 0017–0022 stay superseded).
- No TS copy of the To Pay rule. The client only formats and groups what the server sent.
- No label change: „Zapłacone”, „do zapłaty” and „niezapłacone” stay (F-11 / S-51 own renames). No third „częściowo” state.
- No Dashboard redesign: S-53 replaces the measure with one month tile in 1.8.0.
- No change to the income badge („Wpłynęło” / „czeka” / „nie wpłynęło”) or to `MonthPlanJoinCandidates` behaviour (always no badge).
- No deploy-date decision (roadmap Open Question 7 stays with the user).

## Implementation Approach

Server first, then the surfaces that read it.

- Phase 1 adds the arithmetic and the month reading and switches `is_settled`, so the Month Plan badge is correct from the server.
- Phase 2 hides the badge on an edited Fixed Charge row.
- Phases 3 and 4 add the two read-only surfaces. Both read the same `MonthToPay` from the same `CurrentMonthReading`, so the totals cannot differ.
- Phase 5 removes the „not in the code yet” markers, records the path rules and runs the full gate.

Tests that touch dates and the month reading run on PostgreSQL (`AGENTS.md`, Commands).

## Critical Implementation Details

- **Badge state vs To Pay.** `is_settled` of a Fixed Charge is `toPay === 0 && actual > 0`, not just `toPay === 0`. With plan 0 and nothing paid there is no state, and the existing „plan 0 and not settled has no badge” branch in `monthItemStatus` then hides the badge. A net refund (actual ≤ 0) with a plan is „do zapłaty P”.
- **App Day, not the session.** Agenda and the Dashboard measure use `CurrentMonthReading::forUser($user, AppDay::today())`, never `SelectedBudgetYear`. Tests switch the session year (`withSession(['budget_year' => …])`) and travel to the Polish midnight boundary (`travelTo` 2026-12-31 22:59:59 / 23:00:00 UTC; `.ai/rules/app-day.md`).

## Phase 1: To Pay reading and the server badge

### Overview

Adds the To Pay arithmetic and the month reading over `MonthToSpend`, and makes `is_settled` of a Fixed Charge follow it in every month. Income and every amount are unchanged.

### Changes Required:

#### 1. To Pay arithmetic

**File**: `app/Support/FixedChargeToPay.php` (new), `tests/Unit/FixedChargeToPayTest.php` (new)

**Intent**: The rule of ADR-0114 in one place, on minor units, so the badge, Agenda and the tile cannot disagree.

**Contract**: A final class with static methods:
- `toPayMinorUnits(int $plan, int $paid): int` returns `$plan - max(0, $paid)` when `10 * ($plan - $paid) > $plan`, otherwise 0.
- `isPaid(int $plan, int $paid): bool` returns `toPay === 0 && $paid > 0`.

The docblock cites ADR-0114 and states „server-only, no TS copy”. The Pest dataset covers these ADR cases:
- exactly 10% (P 100,00, A 90,00 → 0, paid);
- 10% + 1 grosz (A 89,99 → 10,01);
- the Ubezpieczenia case (13 514 / 5 695 → 7 819);
- Internet (6 100 / 6 097 → 0);
- a net refund (A 0 or negative → P, not paid);
- plan 0 (A 0 → 0, not paid; A > 0 → 0, paid);
- an overpayment (A > P → 0, paid).

#### 2. Month reading

**File**: `app/Support/MonthToPay.php` (new), `tests/Feature/MonthToPayTest.php` (new)

**Intent**: The Fixed Charges of one month with their To Pay and the month's total, read from an existing `MonthToSpend` without new queries.

**Contract**:
- `MonthToPay::of(MonthToSpend $toSpend): ?self` returns null when `reading->state === 'none'`.
- It exposes `state` (`'proposal'|'approved'`), `totalMinorUnits(): int` and `items(): list<array{line: BudgetLine, plan_minor_units: int, paid_minor_units: int, to_pay_minor_units: int, is_paid: bool}>`.
- Items are the `categories` with `rhythmOf() === Rhythm::FixedCharge` that have a state, so plan 0 with paid ≤ 0 is left out. They keep the order of `categories`.
- Each item also carries `has_operations` from `$toSpend->actuals->hasOperations($line->id)`, as `MonthPlanItemRow.php:87` does. It is not derived from the paid amount, because a net refund gives 0 with operations.
- `of()` calls `loadMissing('category')` once on the listed lines (an Eloquent Collection). Nothing eager-loads `category` today (`MonthToSpend::forMonth` runs a plain `->get()`, and `BudgetLine` has no `$with`), so the callers never lazy-load per line.

The December fixture (US-01, ADR-0114, PRD v4) is shared by `MonthToPayTest`, `AgendaPageTest` and `DashboardTest`, in grosz:

| Fixed Charge | Plan | Paid | To Pay |
| --- | --- | --- | --- |
| Kredyt | 155 966 | 155 966 | 0 |
| Czesne | 36 720 | 36 720 | 0 |
| Czynsz | 92 307 | 0 | 92 307 |
| Ubezpieczenia na życie | 13 514 | 0 | 13 514 |
| Zajęcia pozalekcyjne | 13 370 | 0 | 13 370 |
| Telefony | 7 000 | 0 | 7 000 |
| Internet | 6 097 | 0 | 6 097 |
| Streaming | 1 499 | 0 | 1 499 |
| **Total** | | | **133 787** |

The partly paid scenario adds one payment of 5 695 to Ubezpieczenia na życie (to pay 7 819, total 128 092).

The feature test (PostgreSQL) covers:
- the hand-counted December total of 1 337,87 on the fixture above (Kredyt and Czesne paid);
- the lowered Proposal (P 56,95, one payment of 56,95 → paid);
- an archived Fixed Charge line with operations is listed;
- income and Running lines are not listed;
- a past month without an approved plan gives null.

#### 3. The badge follows To Pay

**File**: `app/Support/MonthItemDeviation.php`, `app/Support/MonthPlanItemRow.php:86`, `app/Support/MonthPlanJoinCandidates.php:89`, `tests/Unit/MonthItemDeviationTest.php`, `tests/Feature/MonthPlanPageTest.php`

**Intent**: The Fixed Charge badge reads To Pay instead of the first positive operation. Income keeps the first positive amount.

**Contract**:
- The signature becomes `isSettled(CategoryType $type, ?Rhythm $rhythm, int $plan, int $actual, bool $hasPositiveAmount): bool`:
  - a Fixed Charge returns `FixedChargeToPay::isPaid($plan, $actual)`;
  - income returns `$hasPositiveAmount`;
  - other Rhythms return false.
- `deviationMinorUnits` and `isOverPlan` are unchanged. Update the docblock (ADR-0114).
- `MonthPlanItemRow` passes `$plan`, `$actual` and `$hasPositiveAmount`; join candidates pass `0, 0, false`.
- `MonthPlanPageTest` adds:
  - a partly paid Fixed Charge (`is_settled` false, `deviation_minor_units` and To Spend unchanged);
  - the same charge in a closed past month (`is_settled` false);
  - a net refund (false).

  Existing assertions keep their values unless they encode „the first positive operation” on a partly paid charge; such a change is named in the commit.

### Success Criteria:

#### Automated Verification:

- To Pay arithmetic tests pass: `docker compose exec -u sail laravel.test php artisan test --compact tests/Unit/FixedChargeToPayTest.php tests/Unit/MonthItemDeviationTest.php`
- Month reading and Month Plan tests pass on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/MonthToPayTest.php tests/Feature/MonthPlanPageTest.php`
- To Spend and MCP are unchanged: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Unit/ToSpendCalculatorTest.php tests/Unit/ToSpendCalculatorParityTest.php tests/Feature/Mcp`
- Pint is clean: `vendor/bin/sail bin pint --dirty --format agent`

#### Manual Verification:

- On the local Month Plan, a Fixed Charge with a partial payment over 10% short reads „do zapłaty”, while its To Spend contribution and Deviation are the same as before the change

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 2: No paid badge on an edited Fixed Charge row

### Overview

While the plan is edited (an editable Proposal or change mode), a Fixed Charge row whose typed plan differs from the plan the server read shows neither „Zapłacone” nor „do zapłaty”. „Ponad plan” from the live reading still wins.

### Changes Required:

#### 1. Badge mapping

**File**: `resources/js/lib/month-plan-status.ts`, `resources/js/lib/month-plan-status.test.ts`, `resources/js/lib/month-plan-match-actual.ts`, `resources/js/lib/month-plan-match-actual.test.ts`

**Intent**: The mapping hides the server's paid reading when it no longer matches the shown plan, with no TS copy of the rule.

**Contract**:
- `MonthItemStatusContext` gains `planEdited: boolean`.
- For a `fixed_charge` row with `planEdited`, `monthItemStatus` returns `null` after the over-plan check and before the Fixed Charge branch.
- Income ignores the flag.
- A pure helper `isPlanEditedSinceRead(row, typedPlan, { editable, changing })` in `resources/js/lib/month-plan-match-actual.ts` (next to `raisesToActualOnChange`) gives the flag for the page and the sink:
  - false when the table is not editable or the row has no field;
  - false when `typedPlan === row.plan_minor_units`;
  - false in change mode for a row with `raisesToActualOnChange(row)` whose `typedPlan === row.actual_minor_units`. Change mode starts that row at its actual amount (`changeModeAmountInputs`), and a plan equal to a positive paid amount is paid under ADR-0114, so the server's „Zapłacone” still holds. Without this exception, entering change mode would hide „Zapłacone” on every overpaid Fixed Charge although the user typed nothing, and the live over-plan check (A > A) would show nothing either;
  - true otherwise, an unreadable value (`null`) included.
- Vitest covers:
  - `monthItemStatus`: an edited Fixed Charge (null), an edited Fixed Charge over plan („ponad plan”), an unedited one (server reading), edited income (unchanged);
  - `isPlanEditedSinceRead`: unedited, typed ≠ plan, unreadable, a raised row at its start value in change mode (false), the same row typed to another amount (true), and a partly paid row set to its actual by „Ustaw plan na wydatki” (true).

#### 2. Page and kitchen sink

**File**: `resources/js/pages/MonthPlan.vue` (`rowState`, `:470-485`), `resources/js/pages/dev/MonthPlanSink.vue` (`stateOf`, `:371-399`), `resources/js/lib/month-plan-fixtures.ts`

**Intent**: The page passes `planEdited` from `isPlanEditedSinceRead`, and the sink shows a partly paid Fixed Charge and an edited row without a badge.

**Contract**:
- `rowState` passes `planEdited: isPlanEditedSinceRead(row, parsedAmount(row), { editable: isEditable.value && isEditableRow(row), changing: isChanging.value })`. `yearStale` stays as it is: the year line still marks a raised row stale.
- The sink's `stateOf` calls the same helper per row, with the fixture's `amountInputs` value and `hasField`, and a `changing` flag on `TableConfig`. Its `yearStale` stays the per-config flag (`MonthPlanSink.vue:393`).
- New fixtures:
  - Ubezpieczenia na życie, P 13 514, A 5 695, `is_settled: false`, in the read and past tables;
  - a change-mode table with an overpaid Fixed Charge raised by `changeModeAmountInputs` that keeps „Zapłacone”, a Fixed Charge typed to another amount that shows no paid badge, and one that still shows „ponad plan”.
- The sink's `where` captions name both states.

### Success Criteria:

#### Automated Verification:

- Badge mapping tests pass: `vendor/bin/sail npx vitest run resources/js/lib/month-plan-status.test.ts resources/js/lib/month-plan-match-actual.test.ts`
- Types and UI literals pass: `vendor/bin/sail npm run types:check && vendor/bin/sail npm run check:ui`
- The Month Plan UI guard passes: `vendor/bin/sail artisan test --compact tests/Unit/MonthPlanHardcodedUiTest.php`

#### Manual Verification:

- In `/dev/month-plan`, the partly paid Fixed Charge reads „do zapłaty” (open month) and „niezapłacone” (closed month). The edited Fixed Charge row has no paid badge, while the over-plan one shows „ponad plan”
- On the local Month Plan, entering change mode keeps „Zapłacone” on an overpaid Fixed Charge; typing a different plan on a paid Fixed Charge removes it, and „Anuluj” brings it back

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 3: The Agenda page

### Overview

Adds the read-only page „Agenda” for the current month, its menu entry at position 5, its kitchen sink and tests.

### Changes Required:

#### 1. Route and controller

**File**: `routes/web.php`, `app/Http/Controllers/AgendaController.php` (new)

**Intent**: Serves the current month's To Pay reading for the App Day year, independent of the session Budget year.

**Contract**:
- `GET /agenda` is named `agenda`, in the `auth`, `verified` group.
- `show()` reads `CurrentMonthReading::forUser($user, AppDay::today())` and `MonthToPay::of(...)`.
- Props (the PHP array and the TS type change in one commit):
  - `year: int` and `month: int` (App Day);
  - `budget_phase: 'draft' | 'execution' | null` (`BudgetForYear::find`);
  - `agenda: { state: 'proposal' | 'approved'; to_pay_minor_units: int; to_pay: AgendaItem[]; paid: AgendaItem[] } | null`.
- `AgendaItem`:
  - `category_id` (the list Category, `.ai/rules/categories.md`), `name`, `CategoryAppearance::fields`, `is_archived`;
  - `plan_minor_units`, `paid_minor_units`, `to_pay_minor_units`, and `has_operations` (from the `MonthToPay` item, that is `actuals->hasOperations`).
- The `to_pay` group holds `to_pay_minor_units > 0`, and `paid` holds the rest that have a state, in the Month Plan order (the order of `MonthToSpend::categories`). The `category` relation is already loaded by `MonthToPay::of()`, so the controller adds no query per line (Sloppy).

#### 2. Page, types and copy

**File**: `resources/js/pages/Agenda.vue` (new), `resources/js/components/Agenda*.vue` (new, if a row component is warranted), `resources/js/types/agenda.ts` (new), `resources/js/types/shell.ts`, `lang/pl/ui.php`

**Intent**: Shows the reading as decided: title row, total, two groups, links, the Proposal mark and the reasons without a reading.

**Contract**:
- Title row: `h1` „Agenda” and the month name with year.
- The total „Do zapłaty X zł” (`formatMoney`, `tabular-nums`), with the outline Badge `t.month_plan.state_proposal` („Niezatwierdzony”) when `state === 'proposal'`.
- The group „Do zapłaty”: a line reads „zapłacone A · do zapłaty T” when `paid_minor_units > 0`, otherwise „do zapłaty P”.
- The group „Zapłacone”: lines with the `ok` Badge „Zapłacone”.
- An empty group is not rendered. With nothing to pay, the page states that every Fixed Charge of the month is paid. With no Fixed Charge in the month, it gives an empty state.
- The name is a `<Link>` to `operations({ query: reportCategoryOperationsQuery(item, year, month) })` when that returns non-null, otherwise plain text. Archived lines use the existing `zarchiwizowana` Badge.
- Without a reading: `budget_phase === 'draft'` says the Budget of the year is still a draft, and `null` says the year has no Budget. Each points to „Budżet”.
- Copy goes into a new `agenda` group in `ui.php` and its `UiTranslations` type, and `nav.agenda` „Agenda”.
- Tokens and shared components only (`ListSurface`, `Badge`, `IndexEmptyState`, the existing `ui.php` labels `settled_bill` and `status_due` where they fit).

#### 3. Menu entry

**File**: `resources/js/composables/useAppViews.ts`, `tests/e2e/global-shortcuts.spec.ts`, `tests/e2e/reports.spec.ts`, `resources/js/lib/global-shortcuts.test.ts`, `resources/js/lib/command-palette-items.test.ts`, `resources/js/ui-contract.test.ts`

**Intent**: Agenda sits after „Plan miesiąca” with shortcut `5`, as decided. The later views move by one.

**Contract**:
- Insert `{ title: t.nav.agenda, href: agenda(), icon: <a lucide icon not used by another view> }` after `monthPlan`. Konta becomes 6, Lokaty 7, Operacje 8 and Raporty 9.
- Update `global-shortcuts.spec.ts`: `3` → `/categories`, `8` → `/operations`, add `5` → `/agenda`. Rewrite its comment, which is already stale today („Operations is the last view, 7”; Reports is 8).
- Update `reports.spec.ts:130`: Reports moves from `8` to `9`.
- Check the view-count and position assumptions in `global-shortcuts.test.ts:28-39`, `command-palette-items.test.ts:19-50` and `ui-contract.test.ts:445`, and update the ones that encode eight views or a position.
- `LandingAppPreview.vue:31-34` builds the „1–:last” hint from the list length, so it reads „1–9” without an edit. Check that the sidebar sink, the palette and `LandingAppPreview` render nine items without overflow.

#### 4. Kitchen sink and UI guards

**File**: `app/Http/Controllers/Dev/AgendaKitchenSinkController.php` (new), `routes/web.php` (`dev/ui/agenda`, `dev.ui.agenda`), `resources/js/pages/dev/AgendaKitchenSink.vue` (new), `resources/js/lib/agenda-fixtures.ts` (new), `scripts/check-ui-literals.mjs`, `tests/Unit/AgendaHardcodedUiTest.php` (new), `tests/Feature/AgendaKitchenSinkTest.php` (new)

**Intent**: Every Agenda state is visible in `/dev/ui/agenda`, rendering the real `Agenda.vue` from fixtures, and guarded against hard-coded values.

**Contract**: The controller follows `ReportsKitchenSinkController` (`abort_unless(app()->isLocal(), 404)`). Scenarios:
- December US-01 (approved, 1 337,87);
- a partly paid line („zapłacone 56,95 · do zapłaty 78,19”);
- all paid (total 0);
- Proposal („Niezatwierdzony”, the lowered Proposal);
- an archived line;
- no Fixed Charge;
- a draft Budget;
- no Budget.

Add the new files to `FILES` and to `AgendaHardcodedUiTest`. The sink test covers guest → login, production → 404 and local → 200. If `context/foundation/design-system.md` lists the kitchen sinks, add `/dev/ui/agenda`.

#### 5. Page tests

**File**: `tests/Feature/AgendaPageTest.php` (new)

**Intent**: Proves the prop on both sides and the states the controller handles.

**Contract**: `assertInertia` with `component('Agenda')` covering:
- guest → login;
- December approved (hand-counted 1 337,87, groups and order);
- a partly paid line;
- a Proposal (`state: 'proposal'`, lowered Proposal);
- the session year set to another year still reads the App Day year;
- `travelTo` 2026-12-31 23:00:00 UTC reads January 2027 („no Budget” when 2027 has none);
- a draft Budget (`agenda: null`, `budget_phase: 'draft'`);
- no Budget;
- another user's data never listed.

Run on PostgreSQL.

### Success Criteria:

#### Automated Verification:

- Build regenerates Wayfinder routes: `vendor/bin/sail npm run build`
- Agenda page and sink tests pass on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/AgendaPageTest.php tests/Feature/AgendaKitchenSinkTest.php`
- UI guards and translation keys pass: `vendor/bin/sail artisan test --compact tests/Unit/AgendaHardcodedUiTest.php tests/Unit/UiTranslationKeysTest.php tests/Unit/AppDayClockGuardTest.php`
- Types, literals and the view-list tests pass: `vendor/bin/sail npm run types:check && vendor/bin/sail npm run check:ui && vendor/bin/sail npx vitest run resources/js/lib/global-shortcuts.test.ts resources/js/lib/command-palette-items.test.ts resources/js/ui-contract.test.ts`
- Shortcut E2E passes: `npx playwright test tests/e2e/global-shortcuts.spec.ts tests/e2e/reports.spec.ts`

#### Manual Verification:

- `/dev/ui/agenda` shows every scenario at phone width (375 px) and desktop, light and dark, with no horizontal scroll
- The local app opens Agenda from the sidebar, the ⌘K palette and the key `5`; a name opens Operations filtered to that Category and month

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 4: „Do zapłaty” on the Dashboard

### Overview

Adds the To Pay total as the second measure of the Dashboard panel, linked to Agenda, equal to the Agenda total.

### Changes Required:

#### 1. Dashboard prop

**File**: `app/Http/Controllers/DashboardController.php`, `resources/js/types/dashboard.ts`, `tests/Feature/DashboardTest.php`

**Intent**: The Dashboard gets the same reading Agenda reads, from the same `CurrentMonthReading` it already builds.

**Contract**:
- The new prop `month_to_pay: { state: 'proposal' | 'approved'; to_pay_minor_units: number } | null` comes from `MonthToPay::of($reading->monthToSpend)`. It is null exactly when `month_to_spend` is null.
- Tests (PostgreSQL, `assertInertia`) cover:
  - the December figures give `to_pay_minor_units` 133 787 (hand-counted), the same literal as in `AgendaPageTest`;
  - a Proposal gives `state: 'proposal'`;
  - no Budget or a draft gives null;
  - the session year does not change it;
  - `month_to_spend` is unchanged in each case.

#### 2. The measure

**File**: `resources/js/components/DashboardStatPanel.vue`, `resources/js/pages/Dashboard.vue`, `resources/css/app.css` (`.dashboard-stat-panel`, only if four columns need it), `lang/pl/ui.php` (`dashboard.month_to_pay` „Do zapłaty · :month”)

**Intent**: A second metric `id: 'to-pay'` after To Spend, with the Proposal Badge and the link to Agenda.

**Contract**:
- The metric shows `formatMoney(to_pay_minor_units)` with no tone for a positive amount.
- Its `#label-extra-to-pay` slot carries the outline „Niezatwierdzony” Badge for `state === 'proposal'`.
- Its `#footer-to-pay` slot carries a plain `<Link :href="agenda()">` „Agenda →” in the style of the „Plan miesiąca →” link (GET, no year switch).
- The panel keeps at most four metrics. If the md grid squeezes the To Spend label, adjust only `.dashboard-stat-panel` in `app.css` (tokens only).

#### 3. Dashboard kitchen sink

**File**: `resources/js/pages/dev/dashboard-fixtures.ts`, `resources/js/pages/dev/dashboard-fixtures.test.ts`, `resources/js/pages/dev/DashboardKitchenSink.vue`

**Intent**: The Dashboard sink shows the new measure in its states.

**Contract**:
- `month_to_pay` is added to every scenario, null exactly where `month_to_spend` is null (`no-budget`, `draft`, `empty-new-user`, `no-month-plan`, the year-turn scenarios and any other), as the controller does. `dashboard-fixtures.test.ts` asserts that rule over all scenarios.
- Values:
  - approved 1 337,87 in `default`;
  - Proposal with „Niezatwierdzony” in `zero-amounts`;
  - 0 (all paid) in `month-end`.
- The state-matrix text in the sink names it.

### Success Criteria:

#### Automated Verification:

- Dashboard and Agenda tests pass on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/DashboardTest.php tests/Feature/AgendaPageTest.php`
- Dashboard UI guard and fixtures pass: `vendor/bin/sail artisan test --compact tests/Unit/DashboardHardcodedUiTest.php && vendor/bin/sail npx vitest run resources/js/pages/dev/dashboard-fixtures.test.ts`
- Types and literals pass: `vendor/bin/sail npm run types:check && vendor/bin/sail npm run check:ui`

#### Manual Verification:

- `/dev/ui/dashboard` shows „Do zapłaty · grudzień” beside „Do wydania” at desktop and phone width, with „Niezatwierdzony” in the Proposal scenario, and „Agenda →” opens Agenda
- On the local app the Dashboard total equals the Agenda total to the grosz

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 5: Documents, path rules and the gate

### Overview

The glossary and `AGENTS.md` describe what the code now has, the path rules guide the next change, and the full gate passes.

### Changes Required:

#### 1. Remove the „not in the code yet” markers

**File**: `AGENTS.md:10`, `context/foundation/glossary.md` (To Pay, Agenda)

**Intent**: S-61 merges, so the temporary markers go, as ADR-0114 and the F-12 review required.

**Contract**:
- `AGENTS.md`: drop the sentence „Until S-61 merges, the code does not have To Pay or Agenda yet, and their glossary entries say so.” Keep the ADR-0114 sentence.
- The glossary: drop „Not in the code until S-61 merges…” from both entries. In To Pay, the clause „today the badge still reads the first operation with a positive amount” goes too.
- Agenda's entry may add its menu place („after the Month Plan”) only if the entry style names places elsewhere; otherwise leave it.

#### 2. Path rules

**File**: `.ai/rules/month-calculators.md`, `.ai/rules/agenda.md` (new), `.ai/rules/index.md` (regenerated)

**Intent**: The next agent touching To Pay or Agenda finds the rule without reading this plan.

**Contract**:
- `month-calculators.md` adds `app/Support/FixedChargeToPay.php`, `app/Support/MonthToPay.php` and `tests/Unit/FixedChargeToPayTest.php` to `paths`, with one sentence: To Pay is server-only with no TS copy (ADR-0114), and an edited row hides the badge instead.
- `agenda.md` (paths: the Agenda controller, page, components, fixtures, sink and tests, plus `DashboardStatPanel.vue`) says, one line each:
  - To Pay comes only from `MonthToPay`, and the client groups and formats;
  - Agenda and the Dashboard measure read `CurrentMonthReading` of the App Day, never the session year;
  - the tile total and the Agenda total are one reading, with one hand-counted literal in both tests;
  - every state is a scenario in `/dev/ui/agenda`.
- Run `php artisan boost:index-rules`.

#### 3. Roadmap and change notes

**File**: `context/foundation/roadmap.md`

**Intent**: Nothing beyond the lifecycle sync. `/10x-implement` moves S-61 to `in-progress`, and `/10x-archive` closes it.

**Contract**: No content edit in this phase.

### Success Criteria:

#### Automated Verification:

- No marker left: `grep -in "until S-61 merges\|not in the code until S-61" AGENTS.md context/foundation/glossary.md` prints nothing (case-insensitive: `AGENTS.md:10` says „Until S-61 merges”)
- Rules index lists the new rule: `grep -c "agenda.md" .ai/rules/index.md` returns at least `1`
- Full gate passes in Sail: `vendor/bin/sail composer ci:check`
- Sloppy passes on the host: `vendor/bin/sloppy ci`
- Feature suite passes on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact`

#### Manual Verification:

- The user walks US-01 on the local app with December figures: Agenda shows Kredyt and Czesne in „Zapłacone”, the six others in „Do zapłaty”, total 1 337,87; the Dashboard shows the same total; the Month Plan badges agree with Agenda

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Testing Strategy

### Unit Tests:

- `FixedChargeToPayTest`: every ADR-0114 boundary (exactly 10%, 10% + 1 grosz, net refund, negative paid, plan 0 with and without a payment, overpayment, the Ubezpieczenia and Internet figures).
- `MonthItemDeviationTest`: Fixed Charge via To Pay, income via the first positive amount, Running never settled.
- Vitest `month-plan-status.test.ts`: `planEdited` hides the Fixed Charge badge, never „ponad plan”, never income.
- Vitest `month-plan-match-actual.test.ts`: `isPlanEditedSinceRead`, including the raised row at its start value in change mode.

### Integration Tests:

- `MonthToPayTest`: the month reading on the December figures, the lowered Proposal, archived lines, item set, no reading.
- `MonthPlanPageTest`: `is_settled` for partly paid, closed month, net refund; To Spend and Deviation unchanged.
- `AgendaPageTest` and `DashboardTest`: props with `assertInertia`, the same hand-counted 1 337,87, Proposal, draft, no Budget, the session year ignored, the Polish midnight boundary.
- Existing MCP and To Spend tests unchanged (FR-018).
- E2E `global-shortcuts.spec.ts` with the new positions.

### Manual Testing Steps:

1. Open `/dev/ui/agenda`, `/dev/ui/dashboard` and `/dev/month-plan` and check each scenario at 375 px and desktop, light and dark.
2. On local data: enter one of two insurance payments and see „zapłacone 56,95 · do zapłaty 78,19” on Agenda, „do zapłaty” on the Month Plan, and an unchanged „Do wydania”.
3. Press `5`, use ⌘K „Agenda”, and click „Agenda →” on the Dashboard.

## Performance Considerations

One eager load and no query per line: `MonthToPay` reads the `MonthToSpend` that `CurrentMonthReading` already loads, plus one `loadMissing('category')` on the listed lines. `has_operations` comes from the loaded `MonthCategoryActuals`. Never load in the loop (Sloppy SL1xx/SL2xx).

## Migration Notes

None: no schema change and no stored data. Snapshots restore unchanged (FR-020).

## References

- Decision: `context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md`; glossary To Pay and Agenda (`context/foundation/glossary.md:120-126`)
- F-12 plan and code map: `context/archive/2026-11-30-agenda-to-pay-decision/plan.md`; reviews in the same folder
- PRD: `context/foundation/prd-v4.md` (US-01, FR-001, FR-002, FR-018, NFR, Business Logic „Paid / To Pay”)
- Roadmap: S-61 in `context/foundation/roadmap.md`
- Patterns: Reports page (commit `a7032424`), `app/Http/Controllers/Dev/ReportsKitchenSinkController.php`, `DashboardStatPanel.vue:70-155`, `MonthToSpendTool.php:28-38`
- Rules: `.ai/rules/month-calculators.md`, `app-day.md`, `inertia-props.md`, `js.md`, `js-sidebar.md`, `js-month-plan.md`, `categories.md`, `sloppy.md`
- Issue: #299

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: To Pay reading and the server badge

#### Automated

- [x] 1.1 To Pay arithmetic tests pass — 6a04b5d2
- [x] 1.2 Month reading and Month Plan tests pass on PostgreSQL — 6a04b5d2
- [x] 1.3 To Spend and MCP are unchanged — 6a04b5d2
- [x] 1.4 Pint is clean — 6a04b5d2

#### Manual

- [x] 1.5 A partly paid Fixed Charge reads „do zapłaty” on the local Month Plan with To Spend and Deviation unchanged — 6a04b5d2

### Phase 2: No paid badge on an edited Fixed Charge row

#### Automated

- [x] 2.1 Badge mapping tests pass — 25e7112c
- [x] 2.2 Types and UI literals pass — 25e7112c
- [x] 2.3 The Month Plan UI guard passes — 25e7112c

#### Manual

- [x] 2.4 The Month Plan sink shows the partly paid and the edited Fixed Charge states — 25e7112c
- [x] 2.5 Change mode keeps „Zapłacone” on a raised row, a typed plan removes it and „Anuluj” brings it back — 25e7112c

### Phase 3: The Agenda page

#### Automated

- [x] 3.1 Build regenerates Wayfinder routes — ca196d1e
- [x] 3.2 Agenda page and sink tests pass on PostgreSQL — ca196d1e
- [x] 3.3 UI guards and translation keys pass — ca196d1e
- [x] 3.4 Types, literals and the view-list tests pass — ca196d1e
- [x] 3.5 Shortcut E2E passes — ca196d1e

#### Manual

- [x] 3.6 `/dev/ui/agenda` shows every scenario at phone and desktop width, light and dark — ca196d1e
- [x] 3.7 Agenda opens from the sidebar, ⌘K and key 5; a name opens filtered Operations — ca196d1e

### Phase 4: „Do zapłaty” on the Dashboard

#### Automated

- [x] 4.1 Dashboard and Agenda tests pass on PostgreSQL — c2eb8f2f
- [x] 4.2 Dashboard UI guard and fixtures pass — c2eb8f2f
- [x] 4.3 Types and literals pass — c2eb8f2f

#### Manual

- [x] 4.4 The Dashboard sink shows „Do zapłaty” with „Niezatwierdzony” and „Agenda →” — c2eb8f2f
- [x] 4.5 The Dashboard total equals the Agenda total on the local app — c2eb8f2f

### Phase 5: Documents, path rules and the gate

#### Automated

- [x] 5.1 No marker left — bc8f11ef
- [x] 5.2 Rules index lists the new rule — bc8f11ef
- [x] 5.3 Full gate passes in Sail — bc8f11ef
- [x] 5.4 Sloppy passes on the host — bc8f11ef
- [x] 5.5 Feature suite passes on PostgreSQL — bc8f11ef

#### Manual

- [x] 5.6 The user walks US-01 on the local app: Agenda, Dashboard and Month Plan agree on 1 337,87 — bc8f11ef
