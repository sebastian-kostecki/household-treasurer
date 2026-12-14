# What a Month Plan Row Shows — Implementation Plan

## Overview

A new ADR-0119 decides what a Month Plan row shows. It changes ADR-0060 and completes ADR-0116 and ADR-0118:
- a „Zostało” column in place of „Odchylenie”, with a reading for each Rhythm and for income;
- the year caption as the Available Limit;
- Year after the Month only in the section total;
- the approved amount as a marker at „Plan”;
- „pozostałość miesiąca” as the Polish name of Month Remaining;
- how a Planned Purchase shows in the row.

This is foundation F-10 of milestone M-6 (issue #308, PRD v4 FR-017, Open Question 2). It comes before S-49 (#310), because `AGENTS.md` requires the glossary entry and an ADR before a recorded reading changes.

Only documents change: `context/foundation/` and this change folder.

## Current State Analysis

- **Columns.** An expense row has these columns today (`resources/js/components/MonthPlanTable.vue:255-277`, labels in `lang/pl/ui.php:578+`):
  - Kategoria
  - Rytm
  - „Zatwierdzony”: the approved amount in a muted tone, with the arrow of ADR-0060, or „—” before approval (`MonthPlanItemRow.vue:202-232`)
  - Plan, with the ⓘ „where from” hint of ADR-0117
  - Faktycznie
  - „Odchylenie”
  - Status

  Income rows drop Rytm (`month-plan-grid-no-kind`).
- **Deviation** (`app/Support/MonthItemDeviation.php:23-40`, TS copy `resources/js/lib/month-item-deviation.ts`):
  - Running and Even Annual: actual − plan.
  - Fixed Charge and income: actual − plan, or null („—”) until the first positive amount.
  - Irregular: the surplus (`CollectedCalculator::surplusMinorUnits`).
- **Tone** (`resources/js/lib/month-plan-deviation-tone.ts:13-36`): an expense under plan is green (`success`), so „Artykuły spożywcze” reads a green −1 388,57. Over plan is `destructive`.
- **Even Annual month overrun.** When the month is over but the year is within plan, the row shows a positive deviation with no tone and no badge. The kitchen sink states this: „roczna +216,67 bez koloru” (`resources/js/pages/dev/MonthPlanSink.vue:348`).
- **Caption under the name** (`CategoryChip` `lg`, `MonthPlanItemRow.vue:134-190`):
  - Year after the Month: „W roku X z Y · zostaje / ponad rok o / ponad plan roczny o Z” (`MonthYearSummary.vue:41-50`, `app/Support/MonthYearComparison.php:32-47`), current month only.
  - Even Annual adds „zostało X na Y mies.”, where X is already the Available Limit (`app/Support/MonthPlanItemRow.php:116-126`).
  - Irregular adds „zebrane X”.
- **„Zostało 0,00” on a Fixed Charge** (#310) does not exist in the code. The only „zostało” string is the Even Annual caption (`lang/pl/ui.php:677`). What the user saw is the year line's „zostaje 0,00”, where Year after the Month counts the whole month plan.
- **Section totals.** There is no monthly sum row. Each type section has a „Razem w roku” row with Year after the Month only (`MonthPlanTable.vue:289-311, 354-376`, `year_totals` from `MonthPlanController.php:218-220`). Group rows sum Plan and Faktycznie (`MonthPlanGroupRow.vue:29-58`, ADR-0079).
- **Month Remaining.**
  - It is not on the Month Plan page.
  - It is read for past months without a plan, in the entry and Import warnings „Operacja przekroczy pozostałość miesiąca tej kategorii (:month_year)” and „…pozostałość puli stałych opłat i kategorii bieżących…” (`lang/pl/ui.php:1171-1172`).
  - The landing page has the title „Pozostało w miesiącu” (`lang/pl/ui.php:1234`).
  - `dashboard.month_remaining` (`lang/pl/ui.php:274`) is not referenced in `resources/js`.
- **Year after the Month** lives only in the Month Plan. MCP does not return it, so FR-018 does not bind it.
- **Planned Purchase** is not in the code. ADR-0118 adds an ⓘ at the Category amount in S-63 (release 1.8.0) and leaves „how a Month Plan row shows a purchase” to F-10 (`context/foundation/adr/0118-planned-purchase.md:84,87`).
- **The design-system page** describes the „Zatwierdzony” column (`context/foundation/design-system.md:19`). The colour table limits `warning` to „w granicach, ale blisko”, not booked overruns (`:59`).

## Desired End State

ADR-0119 records the decisions below with worked examples on the user's December 2026 plan. The glossary, the design-system page, ADRs 0060/0062/0066/0072/0079/0092/0116/0118, PRD v4 and the roadmap agree with it. S-49 can be planned from the ADR without a product question. Every amount the new row shows is a reading the code already computes, or the difference of two of them („z zebranych”), so S-49 keeps them equal to today's to the grosz (FR-018).

### Decisions (the content of ADR-0119)

1. **„Zostało” column** in place of „Odchylenie”, one column header „Zostało” for both sections. A cell carries its own words when it is not a plain amount.
   - **Running and Even Annual:** plan − actual as a plain amount, no tone (green goes). When actual > plan: „ponad o X”.
   - **Running over plan** stays `destructive` with the „ponad plan” badge (today's rule).
2. **Even Annual month overrun, year within plan:** „ponad o X” with no tone and no badge. `destructive` and „ponad plan” stay only when Execution of the year exceeds Current Plan. That is the unchanged glossary rule, the same one the Dashboard notice uses.
   - **Month within plan, year over plan:** the plain amount (plan − actual) is `destructive` with „ponad plan”, as today (ADR-0092).
3. **Caption under the name.**
   - „Pozostały limit” and „Do zrealizowania” are the Available Limit, for current and future months only:
     - Running and Fixed Charge: „Pozostały limit X”.
     - Even Annual: „Pozostały limit X na Y mies.”, replacing „zostało X na Y mies.”.
     - Income: „Do zrealizowania X” (ADR-0116).
     - A negative X is shown as in the Budget's „Pozostały limit”.
   - Irregular: „zebrane X”, unchanged, in every month, past months included (ADR-0073).
   - A row without a Budget Line (a Category from outside the Budget) has no limit caption, so it never reads „Pozostały limit 0,00”.
   - A past month shows the Month Summary card and the rows, as today. Its rows read „Zostało” by the same rules and have no limit caption.
4. **Year after the Month only in the section total row.** It merges into the new section total of S-49 as the line „W roku po tym miesiącu X z Y · zostaje Z / ponad rok o Z / ponad plan roczny o Z”, still current month only. It leaves the row caption and the separate „Razem w roku” row.
   - The section total sums Plan and Faktycznie over all the section's rows: collapsed idle, archived and outside-plan rows included.
   - It is the plain sum of the plans, so it can differ from „Dochody” and „Wydatki” in the stat panel. Those are the To Spend breakdown (`ToSpendCalculator::itemMinorUnits`): a paid Fixed Charge or received income counts the actual amount, Running and Even Annual the greater of plan and actual, Irregular the plan plus the surplus. The ADR says so, and neither number changes.
   - The section total does not sum „Zostało”, because its meaning differs by Rhythm.
5. **The „Zatwierdzony” column goes.** When the Current Month Plan differs from the Approved Month Plan, the Plan cell shows the ADR-0060 arrow and, below the amount, „zatw. X” in `muted-foreground`.
   - When the amounts are equal, before approval and in a Proposal, nothing shows.
   - In change mode the arrow compares the field value, as ADR-0060 says.
   - Arrow colours, tooltip and `aria-label` stay.
6. **Month Remaining Polish UI copy: „pozostałość miesiąca”.**
   - The warnings keep their wording.
   - The landing title becomes „Pozostałość miesiąca”.
   - The dead key `dashboard.month_remaining` goes in S-49.
   - „Pozostało w miesiącu” joins _Avoid_.
   - Because Month Remaining never shows on the Month Plan, „Zostało” in the row cannot be confused with it.
7. **Fixed Charge and Irregular in „Zostało”.**
   - **Fixed Charge:**
     - „ponad o X” in `destructive` when actual > plan (today's over-plan rule).
     - „do zapłaty X” while To Pay > 0 (ADR-0114, the 10% rule), in every month. A closed month keeps the words and the amount, beside „niezapłacone” in Status.
     - While the typed plan differs from the plan the server read, no „do zapłaty”: the cell is empty until the save, as the badge is (ADR-0114). „ponad o X” stays live, as „ponad plan” does.
     - Empty otherwise. Status stays as today („Zapłacone” when paid, nothing for a 0 plan).
   - **Irregular**, first match wins:
     1. Booked surplus > 0: „nadwyżka X”, `destructive`, with „ponad plan” (today's rule).
     2. From S-49, expected surplus Y > 0 from unbought Planned Purchases: „nadwyżka ok. Y”, `warning`. ADR-0118 defines Y = max(0, unbought purchases − X), X = max(0, Collected at the start of the month + Irregular Rate − actual so far). `warning` keeps its existing meaning: within, not booked.
     3. Covered from Collected K = min(Collected at the start of the month, max(0, actual − Irregular Rate)) > 0: „z zebranych K”. K is a new derived reading, equal to max(0, Collected at the start − Collected at the end of the month).
     4. Otherwise empty.
   - **Income:**
     - „—” before the first inflow.
     - After it: „brakuje X” when actual < plan.
     - „ponad o X” in `success` when actual > plan.
     - Empty when they are equal.
   - **Group rows** leave „Zostało” empty, as „Odchylenie” is today.
8. **A Planned Purchase in the row** (Running and Even Annual, from S-49; 1.8.0 stays as ADR-0118 and FR-017 have it):
   - The Plan cell gets a second line „w tym zakupy X” in `muted-foreground`, with „ok.” when any purchase is approximate. X is the purchase part of the item in an approved month, or the purchases the Proposal added. It shows when X > 0.
   - The ⓘ lists the purchases.
   - „Zostało” counts the whole plan, purchases included.
   - On Irregular the purchase shows only through decision 7 („nadwyżka ok. Y”) and the ⓘ.
   - When both „zatw. X” and „w tym zakupy” apply, „zatw.” comes first.
   - S-49 lays out the two-line cell at 390 px.

Left to S-49 by name, with no new rule: the To Spend formula with its amounts, the column meaning by click or tap (`ui/popover`, ADR-0117), the layout below `xl`, and the kitchen-sink states.

### Worked examples (in the ADR)

These use the December 2026 plan: real plans, illustrative spending.

- **Artykuły spożywcze** (Running): plan 2 700, actual 1 311,43, Current Plan 36 000, Execution January–November 33 000.
  - Today: green „−1 388,57” and „W roku 35 700,00 z 36 000,00 · zostaje 300,00”.
  - After: „1 388,57” under „Zostało” and „Pozostały limit 1 688,57”.
- **Paliwo** (Running): approved 200, plan raised to 236,50, actual 236,50.
  - Plan cell „236,50 ↑ / zatw. 200,00”, „Zostało” 0,00.
  - At plan 200 the cell would read „ponad o 36,50” in `destructive`.
- **Wyposażenie** (Even Annual): Current Plan 4 800, Execution January–November 3 900, December plan 400, actual 616,67.
  - „ponad o 216,67” with no tone and „Pozostały limit 283,33 na 1 mies.”.
  - With Execution January–November 4 600 and actual 300 the year is over plan: „100,00” in `destructive` with „ponad plan”, „Pozostały limit −100,00 na 1 mies.”.
- **Czynsz** (Fixed Charge): plan 972,36, unpaid: „do zapłaty 972,36”.
- **Prąd** (Irregular): rate 150, Collected at the start 450, bill 520: „z zebranych 370,00”, caption „zebrane 80,00”.
- **Eksploatacja auta** (Irregular): rate 150, Collected 100, bill 400: „nadwyżka 150,00”, `destructive`.
- **Sebastian** (income): plan 6 205,20.
  - Before the inflow „—”.
  - 6 405,20 → „ponad o 200,00”, `success`.
  - 5 900,00 → „brakuje 305,20”.
- **Pralka ok. 2 500** in December:
  - On Wyposażenie, actual 120: plan „2 900,00 ⓘ / w tym zakupy ok. 2 500,00”, „Zostało” 2 780,00, caption „Pozostały limit 780,00 na 1 mies.”. The month has more left than the year, because the annual plan does not expect the purchase (ADR-0118).
  - On Elektronika i AGD (Irregular, rate 0, Collected 600): „nadwyżka ok. 1 900,00” in `warning`, caption „zebrane 600,00”.

### Key Discoveries:

- No amount needs new input data:
  - „Zostało” = −`MonthItemDeviation` for Running and Even Annual.
  - To Pay = `app/Support/FixedChargeToPay.php:14-25`. The row gets only `is_settled` today, so S-49 adds the amount as a prop.
  - Available Limit = `CategoryExecutionMetrics::remainingMinorUnits`, sent today for Even Annual only; the other rows carry Current Plan and Execution.
  - Surplus and Collected come from `app/Support/CollectedCalculator.php`. „z zebranych” is the one new derived reading (decision 7).
  - Year after the Month = `app/Support/MonthYearComparison.php`.
- „Zostało 0,00” on a Fixed Charge is the year line, so decision 3 removes it. No Fixed Charge rule changes.
- ADR-0116 already names the clash of „Pozostało” with „Pozostało w miesiącu” and „Zostało” (`0116-one-polish-ui-name-per-concept.md:57`). Decision 6 ends it without touching the warnings.

## What We're NOT Doing

- No code, copy or test change. S-49 (#310) builds the row in release 1.9.0.
- No change to the over-plan rules, To Spend, To Pay, Collected, Available Limit or Month Remaining arithmetic, the Dashboard notices or the MCP fields (FR-018).
- No new colour token or new colour meaning. `warning` for an expected surplus is the existing „within, not booked” meaning.
- The ⓘ of S-63 in 1.8.0 stays as ADR-0118 has it. Decision 8 is the 1.9.0 row.
- The To Spend formula, the column hints and the phone layout are not designed here. They are S-49's.
- The GitHub issues #308 and #310 are not edited by this change.

## Implementation Approach

Write the ADR and the glossary first, then the documents that point at them. This follows the F-12 and F-13 decision changes (`context/archive/2026-12-03-planned-purchase-decision/plan.md`). Changed glossary entries mark the new Month Plan wording as „from S-49 (ADR-0119)”, as the Planned Purchase entry did. The glossary then still describes the code until S-49 merges.

## Phase 1: ADR-0119 and the glossary

### Overview

The decision itself, the glossary entries that carry it, and one-line notes on the ADRs it changes.

### Changes Required:

#### 1. New ADR

**File**: `context/foundation/adr/0119-month-plan-row-readings.md`

**Intent**: Records decisions 1–8 so S-49 and later readers have one source.

**Contract**: Follows the shape of `0118-planned-purchase.md`. It contains:
- a context paragraph (today's row, the green −1 388,57, the „zostaje 0,00”);
- the eight decisions;
- the worked examples above;
- a relation paragraph:
  - supersedes the „Zatwierdzony” column and the Month Plan layout part of ADR-0060;
  - amends ADR-0066 and ADR-0072 (the Even Annual caption), ADR-0062 (the arrow no longer stands in a „Zatwierdzony” column) and ADR-0079 (the empty cells of a group row);
  - supersedes in part ADR-0092: the tone table of the row and its four-amount layout. The tone of the past-month summary card stays;
  - amends ADR-0118: from S-49 „nadwyżka ok. Y” stands in „Zostało”, not after „zebrane X”;
  - completes ADR-0116 (the Month Remaining name, which ADR-0116 left to F-10) and ADR-0118 (the purchase in the row);
  - leaves ADR-0114's To Pay rule and ADR-0117's popover unchanged;
- the slice that builds it (S-49);
- the rejected options:
  - the „Zostało” caption under Faktycznie;
  - `warning` or `destructive` for an Even Annual month overrun;
  - keeping Year after the Month in the caption;
  - removing Year after the Month, or showing it in a popover;
  - an arrow without „zatw. X”;
  - „zapas miesiąca” and „limit miesiąca”;
  - an empty „Zostało” on Fixed Charge and Irregular;
  - ⓘ only, or a sub-row per purchase;
  - a signed income column.

#### 2. Glossary entries

**File**: `context/foundation/glossary.md`

**Intent**: The terms say what the row shows from S-49, without claiming that the code has it.

**Contract**: Edit these entries in place, each with an „(from S-49, ADR-0119)” clause:

- **Month Plan**: one paragraph on the row readings: „Zostało” per Rhythm and for income, the caption, the section total, „zatw. X”, „w tym zakupy”. Polish UI copy adds „Zostało”, „ponad o”, „brakuje”, „do zapłaty”, „z zebranych”, „nadwyżka”, „zatw.”. _Avoid_ adds „Odchylenie” (for the row from S-49).
- **Month Remaining**: Polish UI copy becomes „pozostałość miesiąca”. _Avoid_ adds „Pozostało w miesiącu” and „Zostało”.
- **Year after the Month**: shown only in the section total of the Month Plan, Polish UI copy „W roku po tym miesiącu”, „zostaje”, „ponad rok o”, „ponad plan roczny o”. „Razem w roku” and the row caption go.
- **Available Limit**: also the Month Plan row caption „Pozostały limit X” („… na Y mies.” on Even Annual).
- **Rhythm**: the Even Annual bullet says „Pozostały limit X na Y mies.” in place of „zostało X na Y mies.”.
- **To Pay**: also shown in the Month Plan row as „do zapłaty X”.
- **Planned Purchase**: one sentence: the Month Plan row shows „w tym zakupy X” at the plan and, on Irregular, „nadwyżka ok. Y” (ADR-0119).

#### 3. Notes on older ADRs

**Files**: `context/foundation/adr/0060-plan-change-direction-arrow.md`, `0062-month-plan-change-mode-raises-plan-to-actual.md`, `0066-category-rhythm-and-irregular-collected.md`, `0072-rhythm-edited-on-the-list-and-flags-dropped.md`, `0079-category-group-row-in-the-month-plan.md`, `0092-month-plan-deviation-tone-and-amounts-below-sm.md`, `0116-one-polish-ui-name-per-concept.md`, `0118-planned-purchase.md`

**Intent**: A reader of the older decisions finds the change.

**Contract**: One added line each, other text unchanged:
- 0060: an „Amended by ADR-0119: …” line under the title, in the style of the existing ADR-0076 line. It says the „Zatwierdzony” column gives way to the arrow and „zatw. X” in the Plan cell.
- 0062: a trailing line: the arrow stands in the Plan cell.
- 0066 and 0072: a trailing line on the Even Annual caption.
- 0079: a trailing line: the group row leaves „Zostało” empty and has no „Zatwierdzony”.
- 0092: an „Amended by ADR-0119: …” line under the title: the row tone table and the four-amount layout change, the summary card tone stays.
- 0116: a trailing line on the Month Remaining name.
- 0118: a trailing line on the purchase in the row and on where „nadwyżka ok. Y” stands from S-49.

#### 4. Design-system page

**File**: `context/foundation/design-system.md`

**Intent**: The page describes the row S-49 will build. The current description at `:19` would otherwise contradict the ADR.

**Contract**: In the `.month-plan-grid` bullet (`:19`), describe:
- the columns from S-49 (no „Zatwierdzony”, „Zostało” in place of „Odchylenie”);
- „zatw. X” and „w tym zakupy” as muted second lines in the Plan cell;
- the section total row with the year line.

Mark it „from S-49 (ADR-0119)” and keep the current text as the state until then. In the colour table:
- the `success` row (`:57`): „wydatek poniżej planu bez przekroczenia w Planie miesiąca” ends with S-49 (ADR-0119); the summary card use stays, and income over plan stays;
- the `destructive` row (`:58`): „ujemne „Pozostało w miesiącu”” becomes „ujemna pozostałość miesiąca”;
- the `warning` row (`:59`): add the expected Irregular surplus „nadwyżka ok.” as a use.

### Success Criteria:

#### Automated Verification:

- Exactly one ADR 0119: `ls context/foundation/adr | grep -c '^0119-'` returns `1`
- ADR-0119 names its relations: `for n in 0060 0062 0066 0072 0079 0092 0114 0116 0117 0118; do grep -q "ADR-$n" context/foundation/adr/0119-*.md || echo "missing $n"; done` prints nothing
- ADR-0119 carries the worked examples: `grep -c -e '1 388,57' -e '216,67' -e '972,36' -e '370,00' -e '305,20' -e '1 900,00' context/foundation/adr/0119-*.md` returns at least `6`
- The glossary cites the ADR in the changed entries: `grep -c 'ADR-0119' context/foundation/glossary.md` returns at least `6`
- Month Remaining has its new name: `grep -A1 '^\*\*Month Remaining\*\*:' context/foundation/glossary.md | grep -c 'pozostałość miesiąca'` returns `1`
- The older ADRs and the design system point at 0119: `grep -l 'ADR-0119' context/foundation/adr/0060-*.md context/foundation/adr/0062-*.md context/foundation/adr/0066-*.md context/foundation/adr/0072-*.md context/foundation/adr/0079-*.md context/foundation/adr/0092-*.md context/foundation/adr/0116-*.md context/foundation/adr/0118-*.md context/foundation/design-system.md | wc -l` returns `9`
- Only documents changed: `git status --porcelain --untracked-files=all | grep -v -e ' context/'` prints nothing

#### Manual Verification:

- The user reads ADR-0119 and confirms the eight decisions and the examples. The examples include Artykuły spożywcze 1 388,57 with „Pozostały limit 1 688,57”, Wyposażenie „ponad o 216,67” without colour, Prąd „z zebranych 370,00” and the Pralka on Wyposażenie („Zostało” 2 780,00 beside „Pozostały limit 780,00”) and on Elektronika i AGD.
- The user confirms or corrects the details decided without a question:
  - the Irregular cell order;
  - one header „Zostało” for both sections;
  - the caption only for current and future months;
  - the section total summing Plan and Faktycznie only;
  - „zatw.” before „w tym zakupy”;
  - an empty Fixed Charge cell while its plan is typed, and „do zapłaty X” kept in a closed month;
  - „destructive” for a month within plan when the year is over plan;
  - no limit caption on a row without a Budget Line.

**Implementation Note**: After the automated checks pass, pause for the user's confirmation before Phase 2.

---

## Phase 2: PRD v4, the roadmap and the hand-off to S-49

### Overview

The PRD and the roadmap agree with ADR-0119, and S-49 gets the code places it touches.

### Changes Required:

#### 1. PRD v4

**File**: `context/foundation/prd-v4.md`

**Intent**: Open Question 2 is answered, and the F-10 and S-49 lines match the ADR.

**Contract**:
- Open Question 2 gets „Resolved on <date>: …”. The answer: „pozostałość miesiąca”; an Even Annual month overrun reads „ponad o X” without colour; Year after the Month stays only in the section total (ADR-0119).
- The F-10 bullet in Scope of Change (`:141`) cites ADR-0119.
- The S-49 bullet (`:142`):
  - drops „no „zostało 0,00” on a Fixed Charge” in favour of „„do zapłaty X” on a Fixed Charge”;
  - names „z zebranych” for Irregular;
  - names the section total with the year line.
- FR-017 (`:155`) cites ADR-0119.

#### 2. Roadmap

**File**: `context/foundation/roadmap.md`

**Intent**: F-10's Unknowns are closed and S-49's Outcome matches the ADR.

**Contract**:
- In the F-10 body, the Unknowns line becomes resolved with ADR-0119, and the Outcome cites ADR-0119.
- In the S-49 body and its „At a glance” row, the Outcome reads as the ADR does. The Backlog Handoff row of F-10 cites ADR-0119.
- Open Roadmap Question 2 gets „Resolved on <date>: … (ADR-0119).”.
- Status cells are left to `/10x-implement` and `/10x-archive`.

#### 3. Code places for S-49

**File**: `context/changes/month-plan-row-decision/plan.md` (section below)

**Intent**: The S-49 plan starts from the places it touches.

**Contract**: The section below is checked against the code at the time of Phase 2, and moved anchors are updated.

### Code places for S-49

- **Readings, unchanged arithmetic:**
  - `app/Support/MonthItemDeviation.php:23-40` and `resources/js/lib/month-item-deviation.ts`: „Zostało” is the deviation with the sign flipped.
  - `app/Support/FixedChargeToPay.php:14-25`: „do zapłaty”.
  - `app/Support/CollectedCalculator.php:28-31`: surplus. „z zebranych” is a new derived reading, max(0, Collected start − end), with a TS copy for the live preview and parity tests.
  - `CategoryExecutionMetrics::remainingMinorUnits` through `app/Support/MonthPlanItemRow.php:116-126`: the caption.
  - The rules in `.ai/rules/month-calculators.md` and the parity tests apply.
- **Row props:** `app/Support/MonthPlanItemRow.php:13-39, 57-106` and `resources/js/types/month-plan.ts`. Each prop change lands on both sides with an `assertInertia` test (`tests/Feature/MonthPlanPageTest.php`). New: the To Pay amount of a Fixed Charge row, and a way to tell a row without a Budget Line (`app/Support/MonthPlanJoinCandidates.php:81-94` sends zeros).
- **Row and table:**
  - `resources/js/components/MonthPlanItemRow.vue:114-116, 134-302`: the columns, the caption and the Plan cell.
  - `MonthPlanTable.vue:255-311, 354-376`: the header and „Razem w roku”, which becomes the section total.
  - `MonthYearSummary.vue:41-50`: the year line.
  - `MonthPlanGroupRow.vue:37-100`.
  - `resources/js/lib/month-plan-deviation-tone.ts:13-36` and `resources/js/lib/month-plan-status.ts:37-74`.
  - `resources/js/pages/MonthPlan.vue:404-498`: the live values in edit mode.
- **Year after the Month:** `app/Support/MonthYearComparison.php` and `MonthPlanController.php:218-220` (`year_totals`).
- **Copy:** `lang/pl/ui.php`: `month_plan.deviation`, `even_annual_remaining`, `year_total(_hint)` (`:674-685`), `dashboard.month_remaining` (`:274`, dead) and `feature_month_title` (`:1234`).
- **UI guards:**
  - `resources/js/pages/dev/MonthPlanSink.vue` with `resources/js/lib/month-plan-fixtures.ts`: new states for every decision, the `deviation-tone` scenario rewritten.
  - `tests/Unit/MonthPlanHardcodedUiTest.php`.
  - `.ai/rules/js-month-plan.md`.
  - `npm run check:ui`.
- **Planned Purchase (decision 8):** reads the purchase part that S-62 adds to the Month Plan item, and the S-63 ⓘ (`MonthPlanProposalSource.vue`, `resources/js/lib/month-plan-proposal-source.ts`).

### Success Criteria:

#### Automated Verification:

- Open Question 2 resolved in the PRD: `grep -E '^2\. ' context/foundation/prd-v4.md | grep -c 'Resolved on'` returns `1`
- The PRD cites the ADR: `grep -c 'ADR-0119' context/foundation/prd-v4.md` returns at least `2`
- The roadmap cites the ADR: `grep -c 'ADR-0119' context/foundation/roadmap.md` returns at least `3`, and `grep -E '^2\. ' context/foundation/roadmap.md | grep -c 'Resolved on'` returns `1`
- Only documents changed: `git status --porcelain --untracked-files=all | grep -v -e ' context/'` prints nothing

#### Manual Verification:

- The user reads FR-017, the S-49 bullet and the S-49 Outcome, and confirms they match ADR-0119

**Implementation Note**: After the automated checks pass, pause for the user's confirmation. The change is then ready for `/10x-archive`, and S-49 waits for S-63.

---

## Testing Strategy

The change is documents only, so the automated checks are `grep` and `git status`. The worked examples in the ADR are the cases S-49 turns into tests:
- Pest tests on the row props;
- `*.test.ts` on the tone and status;
- kitchen-sink states.

Every example amount must equal today's reading (FR-018): „Zostało” = −deviation, „do zapłaty” = To Pay, the caption = Available Limit, „z zebranych” = max(0, Collected start − end).

### Manual Testing Steps:

1. Read ADR-0119 against the eight decisions and the income rule in this plan.
2. Recompute each example on paper:
   - 2 700 − 1 311,43 = 1 388,57
   - 36 000 − 33 000 − 1 311,43 = 1 688,57
   - 4 800 − 3 900 − 616,67 = 283,33
   - 4 800 − 4 600 − 300 = −100
   - 4 800 − 3 900 − 120 = 780
   - min(450, 520 − 150) = 370
   - 400 − (100 + 150) = 150
   - 2 500 − 600 = 1 900
3. Read the Month Remaining entry and the warnings in `lang/pl/ui.php:1171-1172`: the name and the warnings agree.

## References

- Roadmap item: `context/foundation/roadmap.md` F-10, S-49; issues #308, #310
- PRD: `context/foundation/prd-v4.md` FR-017 (`:155`), Scope of Change F-10/S-49 (`:141-142`), Open Question 2 (`:216`)
- Changed decisions: `context/foundation/adr/0060-plan-change-direction-arrow.md`, `0066-category-rhythm-and-irregular-collected.md`, `0116-one-polish-ui-name-per-concept.md`, `0118-planned-purchase.md`; To Pay `0114-agenda-and-to-pay-of-a-fixed-charge.md`; popover `0117-month-plan-enter-and-approval-bar.md`
- Precedent: `context/archive/2026-12-03-planned-purchase-decision/plan.md` (F-13)
- Code: `app/Support/MonthItemDeviation.php:23-40`, `app/Support/MonthPlanItemRow.php:94-126`, `app/Support/MonthYearComparison.php:32-47`, `resources/js/components/MonthPlanTable.vue:255-311`, `resources/js/components/MonthPlanItemRow.vue:134-302`, `resources/js/lib/month-plan-deviation-tone.ts:13-36`, `lang/pl/ui.php:274, 674-685, 1171-1172, 1234`

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: ADR-0119 and the glossary

#### Automated

- [x] 1.1 Exactly one ADR 0119 — 79af3d6a
- [x] 1.2 ADR-0119 names its relations — 79af3d6a
- [x] 1.3 ADR-0119 carries the worked examples — 79af3d6a
- [x] 1.4 The glossary cites the ADR in the changed entries — 79af3d6a
- [x] 1.5 Month Remaining has its new name — 79af3d6a
- [x] 1.6 The older ADRs and the design system point at 0119 — 79af3d6a
- [x] 1.7 Only documents changed — 79af3d6a

#### Manual

- [ ] 1.8 The user confirms the eight decisions and the examples in ADR-0119
- [ ] 1.9 The user confirms or corrects the details decided without a question

### Phase 2: PRD v4, the roadmap and the hand-off to S-49

#### Automated

- [x] 2.1 Open Question 2 resolved in the PRD — 735ec294
- [x] 2.2 The PRD cites the ADR — 735ec294
- [x] 2.3 The roadmap cites the ADR — 735ec294
- [x] 2.4 Only documents changed — 735ec294

#### Manual

- [ ] 2.5 The user confirms FR-017, the S-49 bullet and the S-49 Outcome match ADR-0119
