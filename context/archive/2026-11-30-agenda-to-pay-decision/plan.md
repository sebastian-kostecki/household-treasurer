# Agenda and To Pay of a Fixed Charge — Implementation Plan

## Overview

A new ADR-0114 and two glossary entries, **Agenda** and **To Pay**, define the page that shows what is still to pay in the current month and the reading behind it. A Fixed Charge has To Pay = plan − paid while the operations of the month have paid less than its plan by more than 10% of the plan, and 0 otherwise. The Month Plan's paid badge for a Fixed Charge follows the same reading, while To Spend and Deviation keep their rule. This is foundation F-12 of milestone M-6. `AGENTS.md` requires the glossary entry and the ADR before code because ADR-0104 removed the old Agenda. S-61 (`agenda-to-pay`, release 1.7.0, hard date 2026-12-31) builds the code on it.

The change touches documents only: `context/foundation/` and one sentence in `AGENTS.md`.

## Current State Analysis

- **No Agenda anywhere.** The glossary has no Agenda entry and no _Avoid_ mention of it. ADR-0104 removed Agenda, Cash Expectation and Settlement candidate and says a return starts with a new glossary entry and a new ADR (`context/foundation/adr/0104-glossary-drops-terms-never-built.md:9`). `AGENTS.md:10` names Agenda among the never-built designs and states „The glossary describes only what the code has”. The old ADR-0019 (Agenda as a nav home for Cash Expectations) carries „Superseded by ADR-0104” (`context/foundation/adr/0019-agenda-first-class-nav-dashboard-notice.md:7`).
- **„Paid” already exists on the Month Plan, with another rule.** `MonthItemDeviation::isSettled` marks a Fixed Charge paid as soon as the month has one operation with a positive amount (`app/Support/MonthItemDeviation.php:42-49`, `hasPositiveAmount` = any single operation > 0, `app/Support/MonthCategoryActuals.php:41,56,93-96`). It reaches the page as `is_settled` (`app/Support/MonthPlanItemRow.php:86`; join candidates hard-code false, `app/Support/MonthPlanJoinCandidates.php:89`). `monthItemStatus` maps it to „Zapłacone” or „do zapłaty”, and to „niezapłacone” in a closed month (`resources/js/lib/month-plan-status.ts:55-62`, labels `lang/pl/ui.php:560-564,616`). With plan 135,14 and 56,95 paid, Ubezpieczenia na życie shows „Zapłacone” today.
- **To Spend and Deviation use the same flag for amounts.** To Spend counts a Fixed Charge at plan and switches to the actual amount after the first positive operation (`app/Support/ToSpendCalculator.php:84-86`). Deviation is null until then (`MonthItemDeviation.php:35-37`). Both are amounts that FR-018 keeps equal to the grosz.
- **Inputs exist.** The plan comes from `MonthPlanProposal::computePlan`: the Current Month Plan of an approved month, otherwise the Proposal (`app/Support/MonthPlanProposal.php:151-204`). The actual amount is the net Execution of the month, refunds netted (`MonthCategoryActuals::forMonth`, `:16-60`). The items are Budget Lines with a plan amount plus lines with operations in the month (`app/Support/MonthToSpend.php:42-50`). The Rhythm of the month comes from `CategoryRhythms::rhythmIn` (`app/Support/CategoryRhythms.php:104-128`). No month reading (state `none`) without a Budget in execution or for a past month without an approved plan; the To Spend tile is then left out (`app/Http/Controllers/DashboardController.php:98-127`, `resources/js/components/DashboardStatPanel.vue:73`).
- **Words in use.** On the Month Plan, „czeka” is the income badge („czeka” / „nie wpłynęło”). „Do zapłaty” is the unpaid Fixed Charge badge. PRD v4 writes „zapłacone X · czeka Y” and „waiting”.
- **The MCP connector** does not expose `is_settled` (no match under `app/Mcp`), so the badge change does not touch it.

### Key Discoveries:

- Amendment convention: a trailing line in the older ADR, „Amended by ADR-NNNN: …” (`context/foundation/adr/0066-category-rhythm-and-irregular-collected.md`, last line; `0033-…md:16`). In the new ADR the relation is prose: „Amends …” / „Supersedes in part …” (`0045-…md:13`, `0050-…md:32`, `0109-year-turn-notices.md`, last paragraph).
- ADR style: short labelled paragraphs („Rule.”, „Examples.”, „Relation to other ADRs.”, „Consequences.”, „We rejected:”), as in ADR-0109 and ADR-0113. Next free number: 0114. No ADR index file exists.
- Month readings are computed on the server. A TS copy is added only for a preview that must react before submit (`.ai/rules/month-calculators.md`). Live plan editing exists in an editable Proposal and in change mode (`resources/js/pages/MonthPlan.vue:97-102`), and the row passes the server's `is_settled` beside the typed plan (`MonthPlan.vue:470-484`). Since To Pay depends on the plan, a Fixed Charge row whose typed plan differs from the saved plan shows no paid badge until „Zapisz zmiany”, so no TS copy is needed.
- No test or script reads `glossary.md`, so the checks of this change are `grep` on documents.
- The 10% threshold is recorded in `shape-notes.md:50` and PRD v4 Business Logic (`context/foundation/prd-v4.md:190-192`).

## Desired End State

- `context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md` defines To Pay (formula on minor units, boundary, inputs, which items, which month, no reading), Agenda (current month, Fixed Charges with To Pay, the month's To Pay total, the Dashboard tile), the Month Plan badge on the same reading, what does not change (To Spend, Deviation, MCP, every amount), and its relation to ADR-0104, ADR-0019 and ADR-0066.
- The glossary has the entries **Agenda** and **To Pay**, and To Spend lists To Pay in its _Avoid_.
- `AGENTS.md` says Agenda returns with a new meaning in ADR-0114 and that the rules of ADR 0017–0022 do not.
- PRD v4 and the roadmap call the bills' amount „do zapłaty” / To Pay instead of „czeka” / „waiting”. They record that the Month Plan badge follows To Pay, and Open Question 5 is resolved for bills.
- A reader planning S-61 answers „what does Agenda show for Ubezpieczenia na życie with 56,95 of 135,14 paid, and what does the Month Plan badge say” from ADR-0114 alone. The answer: „zapłacone 56,95 · do zapłaty 78,19” on Agenda, „do zapłaty” on the Month Plan, To Spend still counting 56,95.

## What We're NOT Doing

- No code, tests, translations or README changes. `MonthItemDeviation::isSettled`, `month-plan-status.ts`, the Agenda page, the nav and palette entry and the Dashboard tile all belong to S-61.
- No change to To Spend, Deviation, Month Summary, Collected, the MCP connector or any amount (FR-018).
- No planned purchase, no „overdue”, no two totals: that is F-13 (`planned-purchase-decision`). ADR-0114 does not pre-decide the purchase half of FR-007 / FR-016.
- No restoring of ADR 0017–0022: no stored record, no dates, no settlement, no Cash Expectation. „Superseded by ADR-0104” stays on them.
- No final Polish naming pass: F-11 / S-51 own one name per concept. ADR-0114 picks today's „do zapłaty” / „opłacony”, which F-11 may later rename everywhere at once.
- No edit to `development-directions.md`: its „Stan wyjściowy (2026-11-17)” is a dated snapshot.
- No change to GitHub issue #299. S-61 closes it.

## Implementation Approach

First the decision (ADR-0114 and the glossary), then the documents that point at it (PRD v4, roadmap) and the hand-off to S-61. Everything is in English with glossary terms; UI copy is quoted in Polish. Examples use the user's production November figures and the US-01 December case.

The rule, as decided on 2026-11-30:

- Inputs: plan P of the Fixed Charge in the month (Current Month Plan, or the Proposal before approval) and paid A = Execution of its Budget Line (one per Category in a Budget) from operations dated in the month, refunds netted.
- To Pay = P − max(0, A) when 10 × (P − A) > P, otherwise 0. So To Pay is never above P. A shortfall of exactly 10% counts as paid, and plan 0 never has To Pay.
- State: „do zapłaty” when To Pay > 0. „Opłacony” when To Pay = 0 and A > 0. No state when P = 0 and A ≤ 0, which matches today's „nothing planned and nothing settled has no badge”.
- Agenda line: „zapłacone A · do zapłaty T” when 0 < A and T > 0, „do zapłaty P” when nothing is paid, „opłacony” when paid.
- The month's To Pay total = the sum of To Pay over the Fixed Charges of the current month.

Review correction (2026-11-30, `reviews/impl-review.md` F1): today's paid badge label is „Zapłacone” (`lang/pl/ui.php:616`), not „opłacony”. ADR-0114 and the glossary keep „Zapłacone”; where the text below says „opłacony”, read „Zapłacone”.

## Phase 1: ADR-0114 and the glossary

### Overview

Records the decision: the To Pay reading, Agenda, the Month Plan badge on the same reading, and the terms in the glossary.

### Changes Required:

#### 1. New ADR

**File**: `context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md`

**Intent**: Defines To Pay and Agenda so that S-61 builds them, and F-13 extends them, without settling the rule in code.

**Contract**: Title „Agenda and To Pay of a Fixed Charge”. Paragraphs:

- Context: the user's words („nie widzę co mam jeszcze do zapłacenia w jednym miejscu”), issue #299, PRD v4 FR-001/FR-002, ADR-0104 (a return of Agenda starts with a new entry and ADR). Today's „opłacony after the first positive operation” on the Month Plan, and the Ubezpieczenia case (plan 135,14, 56,95 paid for one of two people) that it shows as paid.
- **Rule.** To Pay as in Implementation Approach: inputs, formula on minor units, the boundary (shortfall ≤ 10% of P is paid), max(0, A) for a net refund, plan 0, overpayment (A ≥ P is paid). It is a reading, never stored. Items are the Fixed Charges of the month by the Rhythm of that month. The set of items is the one To Spend reads (Budget Lines with a plan amount or with operations in the month, archived included as To Spend includes them). No reading when the month has no plan (state `none`), as for To Spend.
- **Agenda.** A page for the current month (App Day, ADR-0103) of the Budget of the current year in execution, independent of the session Budget year. It lists the Fixed Charges of the month with their state and the line format above, plus the month's To Pay total. It stores nothing and changes nothing. When the current month has no reading, it shows why instead of the list. It is reached from the sidebar and the ⌘K palette through `useAppViews` (ADR-0055). Its place in the order is S-61's choice. A simple Dashboard tile shows the same total and leads to Agenda, and it is absent when the current month has no reading, like the To Spend tile. The tile and Agenda total are equal to the grosz (PRD v4 NFR). Polish UI copy: „Agenda”, „do zapłaty”, „zapłacone”, „opłacony”.
- **Month Plan badge.** The Fixed Charge badge („opłacony” / „do zapłaty”, „niezapłacone” in a closed month) follows To Pay in every month, not the first positive operation. The income badge („czeka” / „nie wpłynęło”) does not change. It is computed on the server. While the plan is edited (an editable Proposal or change mode), a Fixed Charge row whose typed plan differs from the saved plan shows no paid badge until „Zapisz zmiany”, also after „Ustaw plan na wydatki” (ADR-0062); a row with the saved plan keeps the server's reading. No TS copy (`.ai/rules/month-calculators.md`).
- **What does not change.** To Spend still counts a Fixed Charge at plan until the first positive operation, then at the actual amount. Deviation, Month Summary, Collected, Execution and every amount stay equal to the grosz (FR-018). The MCP connector keeps its tools and fields. So To Spend and To Pay differ on purpose for a partly paid Fixed Charge: To Spend reads what was spent, To Pay what is still to pay.
- **Examples.**
  - November 2026, Ubezpieczenia na życie: P 135,14, A 56,95, shortfall 78,19 > 13,51, so „zapłacone 56,95 · do zapłaty 78,19”, while To Spend counts 56,95.
  - Internet: P 61,00, A 60,97, shortfall 0,03 ≤ 6,10, so „opłacony”.
  - Boundary: P 100,00 with A 90,00 is „opłacony”; with A 89,99 it is „do zapłaty 10,01”.
  - Net refund: P 100,00 with +100,00 and −100,00 in the month gives A 0, so „do zapłaty 100,00” (today: „opłacony”).
  - US-01 December: Kredyt and Czesne paid, the month's To Pay = 923,07 + 135,14 + 133,70 + 70,00 + 60,97 + 14,99 = 1 337,87.
- **Relation to other ADRs.** ADR-0062: „Ustaw plan na wydatki” stays; the edited row has no paid badge until saved. ADR-0104: Agenda returns as a new term with a different meaning. Cash Expectation, Settlement candidate and the rules of ADR 0017–0022 stay out (no stored record, no dates, no settlement). ADR-0019 stays superseded. ADR-0066: the To Spend column of the Rhythm table is unchanged; this ADR adds a reading beside it. ADR-0103: the current month is the App Day month.
- **Consequences.** S-61 builds one server reading of To Pay in `app/Support` that feeds Agenda, the tile and `is_settled` of a Fixed Charge (`MonthItemDeviation::isSettled` or its successor; income unchanged). It adds an Inertia prop on both sides with an `assertInertia` test, an Agenda kitchen sink under `/dev/...` with `npm run check:ui`, the Month Plan kitchen sink showing a partly paid Fixed Charge and an edited row without a badge, and tests at the boundary (exactly 10%, 10% + 1 grosz, net refund, plan 0, overpayment, a month without a reading). F-13 extends Agenda with planned purchases. F-11 / S-51 may rename „do zapłaty” / „opłacony” everywhere at once.
- **We rejected:**
  - two rules (the Month Plan badge stays on the first positive operation while Agenda uses 10%): two screens would say opposite things about the same charge;
  - a third badge state „częściowo”: a new label before F-11 and more states;
  - „czeka” / Waiting: „czeka” already means income not received;
  - „Unpaid Remainder” / „zostało”: Remainder and „Zostało” are taken (Year Remainder, Month Remaining, F-10);
  - changing To Spend to the 10% rule: changes amounts (FR-018);
  - no tolerance: Internet 60,97 against 61,00 would show „do zapłaty 0,03”;
  - an ADR-only F-12 with the glossary entry landing in S-61: F-13 extends the term before S-61 merges, and the content would sit in two places.

#### 2. Glossary entries

**File**: `context/foundation/glossary.md`

**Intent**: Gives the reading and the page their names, so S-61 and F-13 build on glossary terms.

**Contract**:

- New `**To Pay**:` entry right after **To Spend**. It covers the reading of a Fixed Charge in a month with the formula and threshold (ADR-0114), inputs (plan = Current Month Plan or Proposal before approval, paid = Execution from operations dated in the month, refunds netted), states („do zapłaty” when > 0, „opłacony” when 0 with a positive paid amount), the month's To Pay total, and the clause that it is not stored and differs from To Spend on purpose. Plus: the Month Plan badge of a Fixed Charge reads it, and To Spend, Deviation and the MCP connector do not. Polish UI copy: „do zapłaty”, „zapłacone”, „opłacony”. `_Avoid_: Waiting, czeka (for a bill), Unpaid Remainder, due date, overdue (for a Fixed Charge), Schedule, Forecast, To Spend`.
- New `**Agenda**:` entry right after **To Pay**. It covers the page of the current month (App Day) of the Budget of the current year in execution: the Fixed Charges of the month with To Pay and the month's To Pay total, stores nothing, independent of the session Budget year, no reading without a plan of the month, and the Dashboard tile with the same total. Polish UI copy: „Agenda”. `_Avoid_: Cash Expectation, calendar, Schedule, reminder, Forecast, due date`.
- **To Spend** _Avoid_ gains `To Pay`.

#### 3. AGENTS.md sentence

**File**: `AGENTS.md`

**Intent**: The hard rule stops presenting Agenda as a never-built design, without opening the old ADRs again.

**Contract**: In the hard rule „The glossary describes only what the code has…”, add one sentence after the list of superseded ADRs: Agenda returns in ADR-0114 with a new meaning (the current month's Fixed Charges and To Pay); the rules of ADR 0017–0022 still do not hold. The rest of the line stays.

#### 4. Notes on older ADRs

**File**: `context/foundation/adr/0104-glossary-drops-terms-never-built.md`, `context/foundation/adr/0019-agenda-first-class-nav-dashboard-notice.md`

**Intent**: A reader of the old decisions sees that the name Agenda is in use again, with what meaning.

**Contract**: One trailing line each. 0104: „Amended by ADR-0114: Agenda returns as a new term with a different meaning (the current month's Fixed Charges and their To Pay); Cash Expectation, Settlement candidate and the rules of ADR 0017–0022 stay out.” 0019: „The name Agenda returns in ADR-0114 with a different meaning; this design stays superseded.” The other text stays unchanged.

### Success Criteria:

#### Automated Verification:

- Exactly one ADR 0114: `ls context/foundation/adr | grep -c '^0114-'` returns `1`
- The glossary has both entries: `grep -cE '^\*\*(To Pay|Agenda)\*\*:' context/foundation/glossary.md` returns `2`
- To Spend avoids To Pay: `grep -A2 '^\*\*To Spend\*\*:' context/foundation/glossary.md | grep -c '_Avoid_:.*To Pay'` returns `1`
- ADR-0114 names its relations: `for n in 0104 0019 0066 0103 0055 0062; do grep -q "ADR-$n" context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md || echo "missing $n"; done` prints nothing
- ADR-0114 carries the worked examples: `grep -c -e '78,19' -e '1 337,87' -e '10,01' context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md` returns at least `3`
- The older ADRs and AGENTS.md point at 0114: `grep -l 'ADR-0114' AGENTS.md context/foundation/adr/0104-*.md context/foundation/adr/0019-*.md | wc -l` returns `3`
- Only documents changed: `git status --porcelain --untracked-files=all | grep -v -e ' context/' -e ' AGENTS.md$'` prints nothing

#### Manual Verification:

- The user reads ADR-0114 and the To Pay entry: the rule matches the three decisions (one rule for Agenda and the Month Plan badge, glossary now, To Pay / „do zapłaty”), and the Ubezpieczenia example reads „zapłacone 56,95 · do zapłaty 78,19” with To Spend at 56,95

**Implementation Note**: After the automated checks pass, pause for the user's confirmation before Phase 2.

---

## Phase 2: PRD v4 and the roadmap say „do zapłaty”, hand-off to S-61

### Overview

The product documents use the decided name for the bills' amount and record that the Month Plan badge follows To Pay. S-61 starts from a checked list of code places.

### Changes Required:

#### 1. PRD v4 wording

**File**: `context/foundation/prd-v4.md`

**Intent**: The PRD that S-61 and F-13 read speaks the glossary term, so no plan reintroduces „czeka” / „waiting” for bills.

**Contract**:

- Replace „waiting” / „czeka” for Fixed Charges with To Pay / „do zapłaty” in the Current System Overview (:28), the Problem Statement (:37), Primary Step 1 (:60), Step 2.3 (:64, „rachunki do zapłaty X · zakupy ok. Y”), US-01 (:82-86), FR-001 (:109, „zapłacone X · do zapłaty Y”), FR-002 (:111), FR-007 (:121), FR-016 (:153, the bills half only), the NFR (:183), Business Logic (:190-194) and Non-Goals (:205).
- Add to FR-001 and to Business Logic „Paid / waiting” (:192, which today says „a reading on Agenda and its tile”) that the Month Plan badge of a Fixed Charge follows the same reading (ADR-0114), with To Spend unchanged.
- Mark Open Question 5 (:219): resolved for bills on 2026-11-30 (To Pay, „do zapłaty”, ADR-0114); the purchase name stays open for F-13.
- The purchase wording (FR-003…FR-009) and the Socratic quotes stay as written.

#### 2. Roadmap wording and status

**File**: `context/foundation/roadmap.md`

**Intent**: The roadmap items S-61 and S-53 carry the decided name, and F-12's unknown is closed.

**Contract**:

- Replace „waiting” for bills with To Pay / „do zapłaty” in the north star (:38), the At a glance rows F-12, S-61 and S-53 (:47, :50, :58), F-12 (:102-112), S-61 (:149, :156), S-53 Risk (:254), the next-step table (:286, :289), Open Question 5 (:309) and the parked item (:318).
- S-61 Outcome adds „the Month Plan badge of a Fixed Charge follows To Pay”.
- F-12 Unknowns: resolved 2026-11-30 (To Pay, ADR-0114).
- The `planning` status of F-12 is set by the `/10x-plan` roadmap sync (already applied when this plan was written), not by this phase.

#### 3. Code map for S-61

**File**: `context/changes/agenda-to-pay-decision/plan.md` (this section, „Code places for S-61” below)

**Intent**: S-61 plans on a list that matches the code when this change closes.

**Contract**: The list below is re-checked with the grep in Success Criteria. If `development` moved, the list is corrected. ADR-0114 itself carries no line numbers.

### Code places for S-61

State of 2026-11-30 (`development`, f88d99f2). S-61 checks it again before its plan.

- Reading inputs: `app/Support/MonthPlanProposal.php:151-204` (plan), `app/Support/MonthCategoryActuals.php:16-60,88-96` (actual and `hasPositiveAmount`, `positive_count` at `:41,56`), `app/Support/MonthToSpend.php:36-55,112-124` (items and per-row amounts), `app/Support/CategoryRhythms.php:104-128` (Rhythm of the month), `app/Support/CurrentMonthReading.php:21-30` (current month of the current Budget).
- Badge: `app/Support/MonthItemDeviation.php:42-49` (`isSettled`; `deviationMinorUnits` at `:30-37` stays on `hasPositiveAmount`), `app/Support/MonthPlanItemRow.php:86`, `app/Support/MonthPlanJoinCandidates.php:89`, `resources/js/lib/month-plan-status.ts:33-66`, `resources/js/types/month-plan.ts:39`, fixtures `resources/js/lib/month-plan-fixtures.ts:26,68,89`, labels `lang/pl/ui.php:560-564,616-617`.
- Badge while editing: `resources/js/pages/MonthPlan.vue:97-102,470-484` (live edit, `rowState` passes `is_settled`), `resources/js/components/MonthPlanItemRow.vue:286-288`, `resources/js/lib/month-plan-match-actual.ts:47-71` („Ustaw plan na wydatki”, ADR-0062), kitchen sink `resources/js/pages/dev/MonthPlanSink.vue:385-390`.
- Badge tests: `tests/Feature/MonthPlanPageTest.php:1045-1129,1566` (the only `is_settled` assertions), `tests/Unit/MonthItemDeviationTest.php:7-55`, `resources/js/lib/month-plan-status.test.ts`, `resources/js/lib/month-plan-match-actual.test.ts:26`.
- Page and tile: `resources/js/composables/useAppViews.ts:22-40` (sidebar, palette and shortcuts read it), `app/Http/Controllers/DashboardController.php:98-127` (pattern of `month_to_spend`), `resources/js/components/DashboardStatPanel.vue:70-114`, `resources/js/types/dashboard.ts:125-128`.
- Unchanged: `app/Support/ToSpendCalculator.php:84-86`, `resources/js/lib/to-spend-calculator.ts`, `app/Mcp/**`.

### Success Criteria:

#### Automated Verification:

- No „czeka” / „waiting” left for bills in the PRD outside quotes: `grep -n -i -e 'czeka' -e 'waiting' context/foundation/prd-v4.md` lists only Socratic quotes (`> Socrates:` lines) and purchase wording
- The roadmap uses the new name: `grep -n -i "waiting" context/foundation/roadmap.md` lists no line about Fixed Charges or bills (the remaining hits are S-60's „stop waiting for animations” and S-41's history)
- Both product documents cite ADR-0114: `grep -l 'ADR-0114' context/foundation/prd-v4.md context/foundation/roadmap.md | wc -l` returns `2`
- The code map is current: `grep -n 'function isSettled' app/Support/MonthItemDeviation.php` and `grep -n "is_settled" app/Support/MonthPlanItemRow.php app/Support/MonthPlanJoinCandidates.php` return the lines listed above (or the list is corrected)
- Only documents changed: `git status --porcelain --untracked-files=all | grep -v -e ' context/' -e ' AGENTS.md$'` prints nothing

#### Manual Verification:

- The user reads FR-001, Business Logic and S-61 Outcome: each says „do zapłaty” for bills and that the Month Plan badge follows To Pay, with To Spend unchanged

---

## Testing Strategy

The change has no code, so it has no tests. The phase checks are `grep` on documents (the formatter `vp fmt` skips `context/**`). The tests of the rule belong to S-61: exactly 10%, 10% + 1 grosz, a net refund, plan 0, an overpayment, a month without a reading, the tile total equal to the Agenda total, the Month Plan badge for a partly paid charge in an open and a closed month, no badge on a row whose plan is being edited, with `assertInertia` on the new prop.

### Manual Testing Steps:

1. Read ADR-0114 and answer from it: what do Agenda, the Month Plan badge and To Spend say for Ubezpieczenia with 56,95 of 135,14 paid? („zapłacone 56,95 · do zapłaty 78,19”, „do zapłaty”, 56,95)
2. Read the To Pay and Agenda entries in the glossary: neither says „czeka”, „waiting” or „due date”.
3. Open `AGENTS.md`, ADR-0104 and ADR-0019: each says Agenda returns in ADR-0114 and the old rules do not.

## References

- PRD: `context/foundation/prd-v4.md` (FR-001, FR-002, FR-018, Business Logic, Open Question 5)
- Roadmap: F-12 and S-61 in `context/foundation/roadmap.md`
- Shape notes: `context/foundation/shape-notes.md:50` (10% threshold)
- Old design, not restored: `context/archive/2026-09-10-agenda-cash-expectations/spec.md`, ADR 0017–0022, ADR-0104
- ADR style: `context/foundation/adr/0109-year-turn-notices.md`, `0113-deleting-a-sheet-operation-keeps-the-plan-as-loaded.md`; amendment notes `0066-category-rhythm-and-irregular-collected.md` (last line)
- Code: `app/Support/MonthItemDeviation.php:42-49`, `app/Support/ToSpendCalculator.php:84-86`, `resources/js/lib/month-plan-status.ts:33-66`
- Issue: #299

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: ADR-0114 and the glossary

#### Automated

- [x] 1.1 Exactly one ADR 0114 — c823c0e3
- [x] 1.2 The glossary has both entries — c823c0e3
- [x] 1.3 To Spend avoids To Pay — c823c0e3
- [x] 1.4 ADR-0114 names its relations — c823c0e3
- [x] 1.5 ADR-0114 carries the worked examples — c823c0e3
- [x] 1.6 The older ADRs and AGENTS.md point at 0114 — c823c0e3
- [x] 1.7 Only documents changed — c823c0e3

#### Manual

- [ ] 1.8 The user reads ADR-0114 and the To Pay entry and confirms the rule and the Ubezpieczenia example

### Phase 2: PRD v4 and the roadmap say „do zapłaty”, hand-off to S-61

#### Automated

- [x] 2.1 No „czeka” / „waiting” left for bills in the PRD outside quotes — 24f9e0b0
- [x] 2.2 The roadmap uses the new name — 24f9e0b0
- [x] 2.3 Both product documents cite ADR-0114 — 24f9e0b0
- [x] 2.4 The code map is current — 24f9e0b0
- [x] 2.5 Only documents changed — 24f9e0b0

#### Manual

- [ ] 2.6 The user reads FR-001, Business Logic and S-61 Outcome and confirms „do zapłaty” and the badge rule
