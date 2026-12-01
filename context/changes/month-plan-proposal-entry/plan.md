# Month Plan Proposal entry and the approval bar (S-50) Implementation Plan

## Overview

In the Month Plan, Enter in an amount field moves to the next field and never submits the form, in a Proposal and in change mode. A Proposal is approved only by clicking „Zatwierdź” in a sticky bar that shows the deadline („zatwierdź do 31.01, 23:59”) and the live To Spend. Every proposed amount gets an ⓘ that names its source, such as last paid, as in the previous month, or annual plan ÷ 12. Roadmap S-50 (#311, FR-013, release 1.7.0) protects the January 2027 approval and every later one: approval cannot be undone.

## Current State Analysis

- **Enter approves the plan today (PRD v4 Open Question 3, answered from the code; no test yet).**
  - The whole view is one Inertia `<Form>` (`resources/js/pages/MonthPlan.vue:610`). The only `type="submit"` in it is „Zatwierdź” in the title row (`MonthPlan.vue:646-659`), which renders when `state === 'proposal' && can_approve`.
  - The plan cells are native `<input class="cell-input">` with no key handler (`resources/js/components/MonthPlanItemRow.vue:237-248`), and so is the set-aside field (`MonthPlanTable.vue:400-410`).
  - Every other button in the form is `type="button"`. Implicit submission therefore clicks „Zatwierdź” whenever all amounts are valid, and `ApproveMonthPlan` freezes the Approved Month Plan (no unapprove route, glossary Month Plan).
  - In change mode the same rule clicks „Zapisz zmiany” in `MonthPlanEditBar` (`resources/js/components/MonthPlanEditBar.vue:59-69`).
- **The sticky bar exists only in change mode.**
  - `MonthPlanEditBar` renders under `v-if="isChanging"` (`MonthPlan.vue:760-767`), `.month-plan-editbar` (`resources/css/app.css:884-886`).
  - It shows no To Spend. The live To Spend is computed in the page (`toSpendReading`, `MonthPlan.vue:293-322`, over `resources/js/lib/to-spend-calculator.ts`) and shown in `MonthPlanStatPanel` at the top.
  - A Proposal bar with the live To Spend existed once (`context/archive/2026-11-03-month-plan-ui-contract`, C4). `2026-11-05-month-plan-atrament-ui` moved „Zatwierdź” to the title row, as recorded in ADR-0042:7.
- **The source of a proposed amount is computed but not sent.**
  - `MonthPlanProposal::proposedAmount` (`app/Support/MonthPlanProposal.php:228-259`) takes one of these branches:
    - annual share for Even Annual and Irregular;
    - last paid amount for a Fixed Charge (`lastPaidAmount` :266-285);
    - copy of the source month (previous month, approved or proposal, `sourceFor` :211-226);
    - January match to December of the previous Budget;
    - annual share fallback.
  - The set-aside is the Default Set-aside Percent (:191-200, already shown as a basis line) or the source's set-aside (:203).
  - `MonthPlanReading` (`app/Support/MonthPlanReading.php`) carries amounts only.
  - The row props (`MonthPlanItemRow::forLine`, `app/Support/MonthPlanItemRow.php`) have no source field.
- **The deadline exists only on the Dashboard.**
  - It is the `approve_by` of the notice `month_plan_not_approved` (`app/Support/DashboardNotices.php:241-247`).
  - Per ADR-0109:5 the server sends the date and the browser never computes a deadline from its clock.
  - The string „zatwierdź do :date, 23:59” is `dashboard.notice_value_approve_by` (`lang/pl/ui.php:287`), formatted by `formatDayMonth` (`resources/js/lib/format.ts:139`).
- **No Popover in `components/ui`.**
  - The ⓘ pattern is `ColumnHeaderHint.vue` (Tooltip). ADR-0088:15 rejected a tooltip as the only carrier because it never opens on touch.
  - `reka-ui` ^2.11 (already a dependency) ships a Popover primitive.
- **E2E.**
  - The gate specs run with `retries: 0` (`playwright.config.ts:50-65`) on the demo household (`DemoHouseholdSeeder`, which has no Month Plans). So the current month of the newest execution Budget is an approvable Proposal.
  - No spec presses Enter or approves a Month Plan.

## Desired End State

- In any plan amount field of the Month Plan (Proposal or change mode), Enter moves the focus to the next visible amount field in screen order and selects its text.
- On the last field Enter does nothing. Enter never submits the form.
- An approvable Proposal shows a sticky bar at the bottom: „Zatwierdź do 31.01, 23:59” · invalid-amount count / server error · „Do wydania 244,13 zł” (live) · [✓ Zatwierdź]. „Zatwierdź” no longer stands in the title row.
- The change-mode bar („Edycja planu”) also shows the live „Do wydania”.
- Every Category row of a Proposal (editable or not; join-candidate rows excluded) has an ⓘ at the Plan amount that opens on tap, click, Enter or Space. It names the source with its month and amount, including „Nie było w planie grudnia 2026” for a 0 proposed because the line is missing from the source month. The set-aside row has one when its amount is a copy (not the Default Set-aside Percent); a set-aside of 0 with neither a source month nor a Default Set-aside Percent has none.
- A Playwright `@gate` spec proves both behaviours:
  - Enter moves the focus and sends no approval;
  - the bar button sends one.

Verify with `composer ci:check`, `npm run e2e:gate`, the `/dev/month-plan` kitchen sink, and screenshots at 1280 and 390 px.

### Key Discoveries:

- Implicit form submission clicks the first submit button. Keeping „Zatwierdź” as a submit button inside the `<Form>` is required (archive plan `2026-11-03-month-plan-ui-contract/plan.md:74`), so the fix is to stop Enter, not to move the button out of the form.
- `isEditable` is true only for `state === 'proposal' && can_approve` or change mode (`MonthPlan.vue:98-103`). The approval bar therefore shows exactly when the Proposal is editable.
- `MonthPlanTool` (MCP) builds its rows with the same `MonthPlanItemRow::forLine` (`app/Mcp/Tools/MonthPlanTool.php:65`). Its answer must not gain the new field.
- The To Spend tone rule lives in `MonthPlanStatPanel.vue:66` (`< 0` → `text-destructive`). The bar sits on `bg-primary`, where `text-destructive` may not meet contrast.

## What We're NOT Doing

- No Shift+Enter to go back (Shift+Tab already does), no arrow-key navigation, no Enter on the last field that focuses „Zatwierdź” (rejected: two quick Enters would approve irreversibly).
- No purchases in the ⓘ: S-63 (release 1.8.0) extends the same popover.
- No change to how proposed amounts are computed, to `ApproveMonthPlan`, or to the approval rules.
- No ⓘ in an approved plan or in change mode (the amount there is the user's own).
- No change to the MCP `month-plan-tool` answer.
- No deadline computed in the browser, and no deadline for a Proposal that cannot be approved yet.
- No change to the Dashboard notice.
- `StatPanel` at the top stays as it is (it keeps „Do wydania · podgląd na żywo”).

## Implementation Approach

The work is split so that the dangerous behaviour stops first.

- **Phase 1** writes ADR-0117 and a red Playwright gate spec, then a single form-level Enter handler. Phase 1 alone can ship as a fix: „Zatwierdź” stays in the title row until Phase 3.
- **Phase 2** makes the server say where each proposed amount comes from and by when to approve. The new props change on both sides with `assertInertia` tests.
- **Phase 3** builds the UI on top: one bar component in two modes, the popover ⓘ, kitchen sink states, the UI guards, and docs.

## Critical Implementation Details

- **The red spec must never approve for real.** Approval is irreversible and the local e2e user is shared across runs.
  - The spec intercepts the approve route (`POST budgets/{budget}/month-plans/{month}/approve`, `routes/web.php:76-78`) with `page.route('**/budgets/*/month-plans/*/approve', …)`, counts the requests and aborts them.
  - The local e2e database is not reset between runs (`scripts/e2e-server.sh` runs only `migrate`). The spec first asserts the badge „Propozycja” and an enabled „Zatwierdź”, and otherwise fails with a clear message („the current month of the e2e user is already approved; reseed the e2e database”), so a leaked approval never looks like a regression. A count above zero fails the test, so the red run before the fix fails without touching the database.
  - In Phase 3 the same interception proves the bar button sends exactly one request.
  - Keep the gate rule „no `pageerror`” (checked by each spec itself, `test-plan.md`; see `month-plan-groups.spec.ts:95-96`): if an aborted Inertia request raises one, answer the request instead, for example `route.fulfill` with a 409 the page reports as an error.
- **Enter handling is one listener on the form, not per input.**
  - `keydown` with `key === 'Enter'` on any text `input` inside the `<Form>` calls `preventDefault()`. This removes implicit submission for all of them, join rows included.
  - Skip when `event.isComposing`.
  - When the target carries the amount-field marker (e.g. `data-plan-amount`), focus the next marked field that is rendered and visible in DOM order and select its text, as Tab does.
  - Fields in a collapsed Category Group or in the closed idle section are skipped.
  - The pure choice of the next index (`nextPlanAmountIndex(visibility: boolean[], from: number): number | null`) lives in `resources/js/lib/` with a Vitest. The DOM query stays in the page.
- **Negative To Spend in the bar sits on `bg-primary`.** Do not put `text-destructive` on ink without checking contrast in both themes in the kitchen sink. If no existing token pairing reads well, show the sign with an existing Badge variant. A new colour token goes to `design-system.md` and ADR-0117 first.

## Phase 1: Enter never submits the Month Plan

### Overview

Record the decision, reproduce „Enter approves” in a gate spec (red), then stop Enter from submitting and make it move to the next amount field in both modes.

### Changes Required:

#### 1. ADR-0117

**File**: `context/foundation/adr/0117-month-plan-enter-and-approval-bar.md`

**Intent**: Record the S-50 decisions and amend ADR-0042:7:
- Enter in a Month Plan amount field moves to the next field and never submits, in both modes.
- A Proposal is approved only by „Zatwierdź” in the sticky bar.
- The bar shows the live To Spend in both modes and the deadline in a Proposal.
- Each proposed amount has a popover ⓘ with its source. A popover, not a tooltip, because of ADR-0088:15.

**Contract**: The next free number, 0117 (0116 went to F-11, which landed on `development` first). Format of the sibling ADRs. ADR-0042 gets an „Amended by ADR-0117” line if siblings do that.

#### 2. Gate spec, red first

**File**: `tests/e2e/month-plan-proposal.spec.ts`

**Intent**: Reproduce the bug in the browser before fixing it.
- Open the current month of `newestExecutionBudgetYear` (`tests/e2e/support/budget-year.ts:31`; an approvable Proposal in the demo household) and assert that precondition first (Critical Implementation Details).
- Type into the first plan field and press Enter.
- Expect the next field to be focused, zero approval requests, and the badge „Propozycja” still shown.
- On the set-aside field (the last one), Enter keeps the focus and sends nothing.

**Contract**: Tag `@gate`, the header comment names the risk (irreversible approval by Enter, S-50), helpers from `tests/e2e/support/*`, approval interception as in Critical Implementation Details. Run it once before the fix and record the failure in the phase commit message.

#### 3. Next-field helper

**File**: `resources/js/lib/month-plan-enter.ts` (+ `month-plan-enter.test.ts`)

**Intent**: A pure function that picks the next visible amount field.

**Contract**: `nextPlanAmountIndex(visibility: readonly boolean[], from: number): number | null`. It returns the first visible index after `from`, and `null` at the end (no wrap). Tests: next visible, skipping hidden ones, last field, `from` hidden.

#### 4. Form-level Enter handler and field marker

**Files**: `resources/js/pages/MonthPlan.vue`, `resources/js/components/MonthPlanItemRow.vue`, `resources/js/components/MonthPlanTable.vue`

**Intent**: Stop implicit submission and move the focus, as described in Critical Implementation Details. The plan input and the set-aside input get the amount-field marker and `enterkeyhint="next"`.

**Contract**: `@keydown` on `<Form>` (Inertia renders a real `<form>`). No `tabindex` (ADR-0056:29). Typed text is not reformatted on Enter (ADR-0092:94).

#### 5. Rule note

**File**: `.ai/rules/js-month-plan.md`

**Intent**: One sentence saying that Enter never submits the Month Plan form and moves to the next amount field (ADR-0117), so later edits do not bring the bug back.

**Contract**: A new sentence in the first section. Run `php artisan boost:index-rules` if the paths change (they do not).

### Success Criteria:

#### Automated Verification:

- The new spec fails before the fix (focus not moved, one approval request intercepted) and passes after it: `npx playwright test tests/e2e/month-plan-proposal.spec.ts`
- The gate passes: `npm run e2e:gate`
- Vitest passes: `npx vp test resources/js/lib/month-plan-enter.test.ts`
- The full gate passes: `composer ci:check` and `vendor/bin/sloppy ci`

#### Manual Verification:

- In change mode of an approved month, Enter in a plan field moves to the next field and does not save. „Zapisz zmiany” saves only on click.
- With a Category Group collapsed, Enter skips its fields.
- On a phone keyboard the action key reads „Dalej” (or the platform's „next”).

**Implementation Note**: After this phase passes, pause for the manual check before Phase 2. Phase 1 can be merged on its own as the protective fix.

---

## Phase 2: Source of each proposed amount and the deadline from the server

### Overview

The server says where each proposed amount comes from and by when an approvable Proposal must be approved. Both new props change on both sides in one commit, with `assertInertia`.

### Changes Required:

#### 1. Proposal source in the reading

**Files**: `app/Support/MonthPlanProposal.php`, `app/Support/MonthPlanReading.php`, a new value class `app/Support/ProposalSource.php`

**Intent**: Return the branch `proposedAmount` took next to the amount, for each line and for the set-aside, without changing any amount.

**Contract**:
- `MonthPlanReading` gets `array<int, ProposalSource> $proposalSources` (line id ⇒ source) and `?ProposalSource $setAsideSource`. Both are empty or null for `approved` and `none`.
- `ProposalSource::toArray()`:
  - `last_paid`: `{kind: 'last_paid', year, month, amount_minor_units}`
  - `previous_month`: `{kind: 'previous_month', year, month, from: 'approved'|'proposal'}`
  - `annual_share`: `{kind: 'annual_share', annual_minor_units, december_remainder: bool}`
  - `not_in_previous_month`: `{kind: 'not_in_previous_month', year, month}`. A source month exists but has no amount for this line, so the proposal is 0 (`?? 0` at `MonthPlanProposal.php:236` for months 2–12, `:245` for a January Category matched to a December line missing from that plan). It must never read as `previous_month`.
  - The set-aside: `previous_month` (a copy of the source's set-aside, clamped by `max(0, …)`). It is `null` when the Default Set-aside Percent applies (its basis line already explains it) and when there is neither a source nor a default (0).
- January: `previous_month` and `last_paid` point at December of the previous Budget.
- `lastPaidAmount` (:254-274) returns only `?int` and keeps its signature. The `year` and `month` of `last_paid` are the month it searches (the previous month, in January December of the previous Budget), set by the caller.
- Amounts stay exactly as today: the existing `MonthPlanProposalTest` cases stay green unchanged.

#### 2. Row and payload props

**Files**: `app/Support/MonthPlanItemRow.php`, `app/Support/MonthPlanJoinCandidates.php`, `app/Http/Controllers/MonthPlanController.php`, `resources/js/types/month-plan.ts`

**Intent**:
- Each row gets `proposal_source` (null outside a Proposal and on join-candidate rows).
- `monthPlan` gets `approve_by` (`'YYYY-MM-DD'`, the last day of the viewed month, only when `can_approve`, else null; ADR-0109) and `set_aside_source`.

**Contract**:
- The `MonthPlanRow` PHPDoc shape, `monthPlanPayload` PHPDoc, and the TS types `MonthPlanItem.proposal_source` and `MonthPlanReading.approve_by` / `set_aside_source` all change in one commit.
- `MonthPlanJoinCandidates::row` (:61-67) builds the same `MonthPlanRow` shape by hand: it gets `proposal_source: null`, or Larastan and the TS type fail.
- The MCP `MonthPlanTool` answer stays unchanged without any edit: the tool copies a fixed list of keys (`MonthPlanTool.php:105-116`), so the new key never reaches its output. `tests/Feature/Mcp/MonthPlanToolTest.php` stays green.
- The date is built from the Budget year and month, never from a clock read (`.ai/rules/app-day.md`).

#### 3. Tests

**Files**: `tests/Feature/MonthPlanProposalTest.php`, `tests/Feature/MonthPlanPageTest.php`

**Intent**: One case per source kind, and the props asserted on the page.

**Contract**:
- Source kinds:
  - Fixed Charge with a December payment → `last_paid`;
  - Fixed Charge without one → `previous_month` from `approved`;
  - Running after an approved month → `previous_month`/`approved`;
  - Running two months after it → `previous_month`/`proposal`;
  - Even Annual and Irregular → `annual_share`, with `december_remainder` true in December;
  - no source month → `annual_share`;
  - January matched → `previous_month` from December of the previous year;
  - January unmatched → `annual_share`;
  - a Running line absent from the approved previous month (amount 0) → `not_in_previous_month`, and the same for a matched January Category absent from the December plan;
  - set-aside with the Default Set-aside Percent (null), copied from the source (`previous_month`), and with neither (null, amount 0).
- `assertInertia`:
  - `proposal_source` on a Proposal row, null in an approved month;
  - `approve_by` equals `2027-01-31` for an approvable January and null for a not-yet-approvable later month.
- The Polish day boundary: `travelTo` 31 January 22:59:59 UTC (still approvable, `approve_by` set) and 23:00:00 UTC (February; January is past and `approve_by` is null for it).
- Run on PostgreSQL (dates).

### Success Criteria:

#### Automated Verification:

- Proposal and page tests pass on PostgreSQL: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/MonthPlanProposalTest.php tests/Feature/MonthPlanPageTest.php tests/Feature/Mcp/MonthPlanToolTest.php`
- Types pass: `npm run build && npm run types:check`
- The full gate passes: `composer ci:check`, `vendor/bin/sloppy ci`, `vendor/bin/pint --dirty --format agent`

---

## Phase 3: The approval bar and the ⓘ source hint

### Overview

One sticky bar in two modes with the live To Spend. In a Proposal it also shows the deadline and carries the only „Zatwierdź”. A popover ⓘ at every proposed amount shows its source. Kitchen sink, UI guards, docs and the gate spec follow.

### Changes Required:

#### 1. The bar in two modes

**Files**: `resources/js/components/MonthPlanEditBar.vue`, `resources/js/pages/MonthPlan.vue`, `lang/pl/ui.php` (and `lang/en` if siblings exist)

**Intent**:
- `MonthPlanEditBar` takes `mode: 'approve' | 'change'`, `toSpendMinorUnits` and, in `approve`, `approveBy`.
- **`approve` mode**: shows „Zatwierdź do DD.MM, 23:59” (`formatDayMonth`), the invalid count, the server error, „Do wydania X zł” and the brand submit „Zatwierdź” (Check icon / Spinner).
- **`change` mode**: keeps its label, effect text, „Anuluj” and „Zapisz zmiany”, and adds „Do wydania X zł”.
- **The page**:
  - renders the bar in `approve` mode when `state === 'proposal' && can_approve`, and in `change` mode when `isChanging`;
  - passes the live `toSpendReading.toSpendMinorUnits`;
  - removes „Zatwierdź” and its invalid count from the title row (the title row keeps the badge, the hint and „Zmień plan”);
  - shows `errors.items` in the bar in both modes, so the `InputError` under the title row stays only for the non-editable states (keep `ui-contract.test.ts:639-648` green or adjust the rule it guards in the same commit).

**Contract**:
- The bar stays the last child of `<Form>`, with the `.month-plan-editbar` class. On a phone it wraps to two lines: deadline on top, amount and button below.
- The form gets bottom room so the bar never covers the last row (set-aside).
- Amounts in the bar use `formatMoney` (with „zł”; the bar is a measure, not a table cell).
- One brand button per view (ADR-0042).
- The whole view is one `<Form>` and `ui/button/Button.vue` sets no `type`, so a bare `<Button>` in it is a submit button and its click approves irreversibly. Every button in the Month Plan form except „Zatwierdź” (approve mode) and „Zapisz zmiany” (change mode) is `type="button"`, the ⓘ trigger included (reka `PopoverTrigger` forwards `type="button"` with `as-child` only while the child sets no `type` of its own). The same sentence goes into `.ai/rules/js-month-plan.md` (§4).

#### 2. Popover primitive

**File**: `resources/js/components/ui/popover/*`

**Intent**: Add the shadcn-vue Popover over reka-ui, generated as the other `ui/*` components are. No new dependency.

**Contract**: Generated files only, never edited for this screen. If the generator is unavailable, the implementer stops and asks rather than hand-writing a `ui/` component.

#### 3. Source hint component

**Files**: `resources/js/components/MonthPlanProposalSource.vue`, `resources/js/lib/month-plan-proposal-source.ts` (+ `.test.ts`), `MonthPlanItemRow.vue`, `MonthPlanTable.vue`, `lang/pl/ui.php`

**Intent**: An ⓘ button next to the Plan amount (in the Plan cell, below `xl` in its caption line). It opens a Popover with one sentence built by a pure function from `proposal_source`:
- „Ostatnio zapłacone w grudniu 2026: 1 559,66 zł”
- „Jak w planie grudnia 2026” / „Jak w propozycji lutego 2027”
- „Plan roczny 4 800,00 zł ÷ 12” (December: „… ÷ 12, grudzień z resztą”)
- „Nie było w planie grudnia 2026”

**Contract**:
- `monthPlanProposalSourceText(source, t): string`, tested per kind.
- The button carries `aria-label` with the same sentence.
- Its hit area is at least 24 px via a named class in `app.css` (WCAG 2.5.8, like `.month-plan-match-actual`).
- The Popover content is ready to take a second line (purchases, S-63).
- It renders only when `proposal_source !== null`. The set-aside row uses `set_aside_source`.

#### 4. Kitchen sink, guards, docs

**Files**: `resources/js/lib/month-plan-fixtures.ts`, `resources/js/pages/dev/MonthPlanSink.vue`, `tests/Unit/MonthPlanHardcodedUiTest.php`, `scripts/check-ui-literals.mjs`, `resources/css/app.css`, `context/foundation/design-system.md`, `.ai/rules/js-month-plan.md`, `context/foundation/glossary.md` (only if its Month Plan / Proposal entry describes how approval happens)

**Intent**:
- New sink states:
  - the approve bar (live positive and negative To Spend, invalid count, server error, processing);
  - the change bar with To Spend;
  - the bar at 390 px;
  - an ⓘ per source kind, open and closed;
  - a read-only future Proposal with ⓘ.
- The fixtures carry `proposal_source` and `approve_by`.
- The new component goes on both guard lists.
- `design-system.md` and the rule describe the bar in two modes and the ⓘ popover (ADR-0117).

**Contract**: The `/dev/month-plan` 7-state matrix gains these states. `npm run check:ui` is green. Screenshots at 1280 and 390 px go to `context/changes/month-plan-proposal-entry/screenshots/`.

#### 5. Gate spec extension

**File**: `tests/e2e/month-plan-proposal.spec.ts`

**Intent**:
- The title row has no „Zatwierdź”.
- The bar (`role="region"`) shows „Zatwierdź do” and „Do wydania”.
- Clicking „Zatwierdź” in the bar sends exactly one intercepted approval request.
- Changing an amount changes „Do wydania” in the bar.
- The form has exactly one `button[type=submit]` (the bar's „Zatwierdź”), counted after an ⓘ popover has been opened and closed.

**Contract**: The same interception, never a real approval. The count runs on the Proposal only: the e2e household has no approved month and the spec must never approve one, so change mode is covered by the rule and manual check 3.9.

### Success Criteria:

#### Automated Verification:

- Vitest passes: `npx vp test resources/js/lib/month-plan-proposal-source.test.ts resources/js/ui-contract.test.ts`
- The gate spec passes: `npm run e2e:gate`
- The UI guards pass: `npm run check:ui` and `tests/Unit/MonthPlanHardcodedUiTest.php` (in `composer ci:check`)
- Kitchen sink test passes: `php artisan test --compact tests/Feature/DevMonthPlanSinkTest.php`
- The full gate passes: `composer ci:check` and `vendor/bin/sloppy ci`

#### Manual Verification:

- At 1280 and 390 px, light and dark, the bar reads in one line (desktop) or two (phone) and never covers the set-aside row. A negative „Do wydania” is readable on the bar.
- On a phone, tapping ⓘ opens the popover and tapping outside closes it. On a keyboard, Tab reaches ⓘ and Enter/Space opens it.
- In the real app, the January 2027 Proposal ⓘ texts match the December plan and payments.
- In change mode the bar shows „Do wydania” changing as an amount is typed, and clicking „Anuluj” or any row button (group toggle, match actual) saves nothing.

**Implementation Note**: After this phase, pause for the manual checks and the screenshots before closing the change.

---

## Testing Strategy

### Unit Tests:

- `nextPlanAmountIndex`: next visible, hidden skipped, end returns null.
- `monthPlanProposalSourceText`: one case per kind (`not_in_previous_month` included), December remainder, January crossing the year.

### Integration Tests:

- `MonthPlanProposalTest`: one case per source kind; every existing amount unchanged.
- `MonthPlanPageTest`: `assertInertia` for `proposal_source`, `approve_by`, `set_aside_source`; the Polish midnight boundary.
- `MonthPlanToolTest`: the MCP answer unchanged.
- Playwright `month-plan-proposal.spec.ts` (`@gate`): Enter moves focus and never approves; the bar button approves (intercepted); „Do wydania” is live in the bar.

### Manual Testing Steps:

1. Open the current Proposal, type an amount, press Enter repeatedly to the end: the focus walks down and the plan stays „Propozycja”.
2. Collapse a Category Group and repeat: its fields are skipped.
3. Open ⓘ on Kredyt, Artykuły spożywcze, Wyposażenie and Prąd and compare the sentences with December.
4. Approve a month only by clicking „Zatwierdź” in the bar (a test Budget, not the real one).
5. In change mode of an approved month, press Enter in a field: nothing is saved.

## Performance Considerations

The source is a by-product of the existing computation: no new query. `lastPaidAmount` and the source months are already read once per Budget (`actualsOf`, memoised).

## Migration Notes

None: no schema change and no data change.

## References

- Roadmap: `context/foundation/roadmap.md` (S-50), GitHub issue #311, PRD v4 FR-013 and Open Question 3
- ADR-0042 (bar and brand button), ADR-0060, ADR-0066 (proposal rules), ADR-0082 (Default Set-aside Percent), ADR-0088 (no tooltip as the only carrier), ADR-0092, ADR-0109 (`approve_by`), ADR-0114
- Earlier Proposal bar: `context/archive/2026-11-03-month-plan-ui-contract/plan.md:31,74,259-275`; moved away in `context/archive/2026-11-05-month-plan-atrament-ui/plan.md:358-387`
- Code: `resources/js/pages/MonthPlan.vue:610-769`, `resources/js/components/MonthPlanEditBar.vue`, `app/Support/MonthPlanProposal.php:150-314`, `app/Http/Controllers/MonthPlanController.php:164-214`, `app/Support/DashboardNotices.php:241-247`, `resources/js/components/ColumnHeaderHint.vue`

## Addendum: after the implementation review (2026-12-01)

Deviations from the plan made during the implementation:

- The kitchen sink shows each source kind closed, with its sentence beside the button; the open popover is seen by clicking it.
- The form got no extra bottom room: the focused controls have a bottom scroll margin instead.
- `lastPaidAmount` moved to the class `LastPaidAmounts`, because `MonthPlanProposal` grew past the Sloppy limit.

Changes decided in the triage of `reviews/impl-review.md`; they replace the matching sentences above:

- The ADR of this change is ADR-0117.
- No set-aside source after a Draw in the source month.
- Every ⓘ sentence begins „Propozycja:”; September reads „we wrześniu”; the button's `aria-label` is the Category name and the sentence.
- Enter is stopped on every input of the form.
- The scroll margin is `scroll-mb-56` below `xl` and `scroll-mb-28` from `xl`, on `.cell-input` and `.month-plan-source`.
- The bar shows „—” while an amount cannot be read, and its submit is disabled while another month loads.

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: Enter never submits the Month Plan

#### Automated

- [x] 1.1 The new spec fails before the fix and passes after it — 00e70d2d
- [x] 1.2 The gate passes: npm run e2e:gate — 00e70d2d
- [x] 1.3 Vitest passes for month-plan-enter — 00e70d2d
- [x] 1.4 The full gate passes: composer ci:check and sloppy ci — 00e70d2d

#### Manual

- [ ] 1.5 Change mode: Enter moves to the next field and does not save
- [ ] 1.6 Collapsed Category Group: Enter skips its fields
- [ ] 1.7 Phone keyboard shows the next action

### Phase 2: Source of each proposed amount and the deadline from the server

#### Automated

- [x] 2.1 Proposal, page and MCP tests pass on PostgreSQL — 557a4c02
- [x] 2.2 Types pass: npm run build && npm run types:check — 557a4c02
- [x] 2.3 The full gate passes: composer ci:check, sloppy ci, pint — 557a4c02

### Phase 3: The approval bar and the ⓘ source hint

#### Automated

- [x] 3.1 Vitest passes for the source text and the UI contract — 91f736dd
- [x] 3.2 The gate spec passes: npm run e2e:gate — 91f736dd
- [x] 3.3 The UI guards pass: check:ui and MonthPlanHardcodedUiTest — 91f736dd
- [x] 3.4 Kitchen sink test passes — 91f736dd
- [x] 3.5 The full gate passes: composer ci:check and sloppy ci — 91f736dd

#### Manual

- [ ] 3.6 Bar at 1280 and 390 px, light and dark, never covers the last row; negative To Spend readable
- [ ] 3.7 ⓘ opens by tap and by keyboard
- [ ] 3.8 January 2027 ⓘ texts match the December plan and payments
- [ ] 3.9 Change mode bar shows the live To Spend and no other button saves
