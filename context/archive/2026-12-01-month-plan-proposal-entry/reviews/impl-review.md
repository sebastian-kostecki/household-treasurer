<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: Month Plan Proposal entry and the approval bar (S-50)

- **Plan**: context/changes/month-plan-proposal-entry/plan.md
- **Scope**: Full plan (`ffd1209b..c18984cb`)
- **Reviewed phases**: 1, 2, 3
- **Date**: 2026-12-01
- **Verdict**: NEEDS ATTENTION
- **Findings**: 0 critical, 4 warnings, 6 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | WARNING |
| Scope Discipline | PASS |
| Safety & Quality | WARNING |
| Architecture | PASS |
| Pattern Consistency | WARNING |
| Success Criteria | PASS |

## Success criteria, run again on the final code

- Vitest (`month-plan-enter`, `month-plan-proposal-source`, `ui-contract`): 131 passed.
- `npm run build && npm run types:check`, `npm run check:ui`: pass.
- PostgreSQL (`MonthPlanProposalTest`, `MonthPlanPageTest`, `Mcp/MonthPlanToolTest`, `MonthPlanHardcodedUiTest`, `DevMonthPlanSinkTest`): 138 passed.
- `npm run e2e:gate`: 9 passed.
- `composer ci:check`: 2279 passed, 4 skipped. `vendor/bin/sloppy ci`: nothing at high or above. Pint: pass.
- Step 1.1 „fails before the fix” was not repeated; the evidence is the message of commit `c1f722a0`.
- Manual rows 1.5–1.7 and 3.6–3.9 are all pending (none ticked, so none ticked without evidence). The plan asked for a pause after Phase 1; the unattended run did not make it.

No path was found that approves or saves a Month Plan without activating the bar button. This comes from reading every control rendered inside the form and the Enter handler, plus the gate spec.

## Findings

### F1 — ADR number 0116 is already taken on `development`

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: context/foundation/adr/0116-month-plan-enter-and-approval-bar.md
- **Detail**: F-11 landed on `development` during the implementation with `0116-one-polish-ui-name-per-concept.md`. The file names differ, so git reports no conflict and a merge would leave two ADR-0116. `roadmap.md` also changed on both sides.
- **Fix**: Rename the branch ADR to 0117 and replace its `ADR-0116` references **before** bringing `development` into the branch, while every such reference on the branch is still this change's own (`.ai/rules/js-month-plan.md`, ADR-0042, `design-system.md`, code comments, the spec, plan docs).
- **Decision**: FIXED — renamed to ADR-0117 on the branch; `development` is not merged in yet.

### F2 — A set-aside of 0 after a Draw reads „Jak w planie …”

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: app/Support/MonthPlanProposal.php:206-208
- **Detail**: The amount is `max(0, source set-aside)`, but `setAsideSource` is sent whenever a source month exists. With October approved with a draw of 500 zł and no Default Set-aside Percent, November shows „Odkładam 0,00” with „Jak w planie października 2026”. October did not set aside 0; the glossary says a Draw gives 0. The text can be read just before an irreversible approval. The plan specified this (`previous_month`, clamped), so the plan was wrong here. No test has a negative source.
- **Fix A ⭐ Recommended**: Send no source when the source set-aside is negative, with a test.
  - Strength: A few lines; matches „no source → no ⓘ” already used for a 0 without a source.
  - Tradeoff: The 0 is left without an explanation.
  - Confidence: HIGH — one branch, covered by `MonthPlanProposalTest`.
  - Blind spot: None significant.
- **Fix B**: A new source kind with its own sentence, such as „W planie października 2026 było dobieranie”.
  - Strength: The 0 is explained.
  - Tradeoff: PHP kind, TS type, text, tests, sink and ADR line.
  - Confidence: MEDIUM — the wording needs the user's choice.
  - Blind spot: How a proposed (not approved) source month should read.
- **Decision**: FIXED via Fix A — no source after a Draw; test red before the fix.

### F3 — „Ostatnio zapłacone w wrześniu” is wrong Polish

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: lang/pl/ui.php:643, resources/js/lib/month-plan-proposal-source.ts:19-27
- **Detail**: The template is „w :month” and `month_name_locative_9` is „wrześniu”. Polish needs „we wrześniu”. It shows in every October Proposal for a Fixed Charge paid in September. `preview_to_spend` (ui.php:986) has the same older pattern.
- **Fix**: Use „we” for month 9 (own translation key) and add a Vitest case.
- **Decision**: FIXED — own key `source_last_paid_september`; Vitest case red before the fix.

### F4 — On a phone the sticky bar can hide the focused control

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: resources/css/app.css:880 (`scroll-mb-28`), resources/js/pages/MonthPlan.vue:608
- **Detail**: Measured at 390 × 844. Enter in approve mode is fine: none of the 18 fields is overlapped, with the bar at 80 px and at 112 px (one invalid field). The change-mode bar is 148 px in the kitchen sink and the approve bar with count and negative To Spend 140 px, both above the 112 px scroll margin; from these heights a field reached with Enter would be fully behind the bar (not measured in the running app: the e2e user has no approved month). Tab does not pass through the handler: 8 of 40 Tab presses focused an element overlapped by the approve bar.
- **Fix A ⭐ Recommended**: Raise the scroll margin of `.cell-input` above the tallest bar (such as `scroll-mb-44`) and check change mode at 390 px by hand.
  - Strength: One class; fixes the Enter path.
  - Tradeoff: A server error of several lines can still be taller; Tab is not covered.
  - Confidence: MEDIUM — the heights come from the sink, not from the real change mode.
  - Blind spot: The on-screen keyboard of a real phone was not tried.
- **Fix B**: Measure the bar and scroll the focused control above it on `focusin`.
  - Strength: Covers Enter, Tab, the ⓘ and any bar height.
  - Tradeoff: More code and a test; scrolling on focus can surprise on click.
  - Confidence: MEDIUM — not prototyped.
  - Blind spot: Interaction with `preserveScroll` and the on-screen keyboard.
- **Decision**: FIXED via Fix A, extended — `scroll-mb-44` was too small: in change mode in the running app with one invalid field the bar is 180 px and 7 of 18 fields were overlapped. Now `scroll-mb-56` below `xl`, `scroll-mb-28` from `xl`: 0 of 18. The same margin is on `.month-plan-source`, which also covers Tab (measured: 0 of 28 ⓘ and 0 of 31 fields mostly hidden in a Proposal; one other control of 20 is).

### F5 — The Enter guard covers only `type="text"` inputs

- **Severity**: 👁 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: resources/js/pages/MonthPlan.vue:578-583
- **Detail**: Every focusable input in the form is a text input today, so there is no hole now. A later `number`, `date`, `search` or native checkbox input would submit on Enter again and approve irreversibly.
- **Fix**: `preventDefault` for every `HTMLInputElement`; keep the focus move for amount fields only.
- **Decision**: FIXED — every input; the spec injects a number input and was red before the fix.

### F6 — Documents say more than the code does

- **Severity**: 👁 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: ADR (month plan Enter and bar):10, design-system.md:21, resources/css/app.css:888, plan.md:45
- **Detail**: The ADR says every proposed amount has an ⓘ (not true for a set-aside from the Default Set-aside Percent, a 0 without a source, or join rows). `design-system.md` says the set-aside ⓘ stands in the caption line below `xl`; that cell has no caption line. The CSS comment cites the ADR for the negative To Spend style, which the ADR does not mention. The plan says the ⓘ opens on focus; it opens on click, Enter or Space.
- **Fix**: One-line corrections in the four places (together with F1).
- **Decision**: FIXED — ADR, `design-system.md`, `plan.md`; the CSS citation now has its sentence in the ADR.

### F7 — Small drift from the plan not written into it

- **Severity**: 👁 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: resources/js/pages/dev/MonthPlanSink.vue:794-815, app/Support/LastPaidAmounts.php, resources/js/pages/MonthPlan.vue
- **Detail**: Phase 3 §4 asked for an ⓘ per source kind „open and closed”; the sink shows closed buttons with the sentence beside them. „The form gets bottom room” was replaced by a scroll margin on the field. `lastPaidAmount` moved to the new class `LastPaidAmounts` (behaviour equivalent, needed for Sloppy). Plan Adherence is a warning, not a fail, because the missing part is one sink variant that a click shows.
- **Fix**: Record the three deviations as an addendum in `plan.md`.
- **Decision**: FIXED — addendum in `plan.md`.

### F8 — The ⓘ stays unchanged after the amount is edited

- **Severity**: 👁 OBSERVATION
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: resources/js/components/MonthPlanItemRow.vue:242, resources/js/components/MonthPlanTable.vue:410
- **Detail**: Type 900 over a copied 500 and the popover still says „Jak w planie października 2026”. The same holds after switching the set-aside to „dobieram”. The plan did not decide this.
- **Fix A ⭐ Recommended**: Begin the sentence with „Propozycja:” so it reads as the origin of the proposed amount.
  - Strength: Copy only; no new state.
  - Tradeoff: Longer sentences.
  - Confidence: MEDIUM — wording is the user's choice.
  - Blind spot: None significant.
- **Fix B**: Hide the ⓘ while the field differs from the proposed amount.
  - Strength: Never describes a typed amount.
  - Tradeoff: The control disappears while typing and the layout shifts.
  - Confidence: MEDIUM — not prototyped.
  - Blind spot: Behaviour of an open popover.
- **Decision**: FIXED via Fix A — every sentence begins „Propozycja:”.

### F9 — The ⓘ buttons are alike to a screen reader and add Tab stops

- **Severity**: 👁 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: resources/js/components/MonthPlanProposalSource.vue:30
- **Detail**: `aria-label` is only the sentence, so many buttons sound identical; sibling controls name their Category. Each ⓘ stands before its field, so Shift+Tab from a field lands on the ⓘ first, which the ADR's „Shift+Tab already does” does not mention. The plan asked for this `aria-label`.
- **Fix**: Put the Category name into `aria-label` and adjust the spec's popover assertion.
- **Decision**: FIXED — `aria-label` is the Category name and the sentence.

### F10 — Two moments where the bar can mislead

- **Severity**: 👁 OBSERVATION
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: resources/js/components/BudgetMonthPicker.vue:18, resources/js/pages/MonthPlan.vue:315-320
- **Detail**: (a) Older than this change: the month strip highlights the clicked month before its data arrives, so a quick „Zatwierdź” approves the month still loaded; the bar names a deadline, not the month. (b) Empty or unreadable fields count as 0 in „Do wydania”, so the bar shows a normal number; submit is disabled and the invalid count shows, so nothing wrong can be saved.
- **Fix**: (a) Disable the submit while a month is loading; (b) show „—” while a field is unreadable. Either can wait for a later change.
- **Decision**: FIXED — (a) submit disabled while a month loads, (b) „—” while an amount cannot be read; both red in the spec before the fix.
