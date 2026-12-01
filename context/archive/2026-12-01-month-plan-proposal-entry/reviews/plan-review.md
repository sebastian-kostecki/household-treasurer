<!-- PLAN-REVIEW-REPORT -->
# Plan Review: Month Plan Proposal entry and the approval bar (S-50)

- **Plan**: context/changes/month-plan-proposal-entry/plan.md
- **Mode**: Deep
- **Date**: 2026-12-01
- **Verdict**: REVISE → SOUND after triage
- **Findings**: 0 critical, 4 warnings, 1 observation

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | WARNING |
| Lean Execution | PASS |
| Architectural Fitness | PASS |
| Blind Spots | WARNING |
| Plan Completeness | WARNING |

## Grounding

22/22 paths ✓, 6/6 symbols ✓ (`<Form>` passes `...attrs` to the native form in @inertiajs/vue3 3.11; `can_approve` never covers a past month; live To Spend in change mode; `newestExecutionBudgetYear`; `e2e:gate`; `formatMoney`), brief↔plan ✓

## Findings

### F1 — Rows with no source kind and a false "as in the previous month"

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: End-State Alignment
- **Location**: Phase 2 §1 (ProposalSource kinds), Phase 3 §3, Desired End State
- **Detail**: When a source month exists but has no amount for the line, `proposedAmount` returns 0 (`?? 0`, `MonthPlanProposal.php:236` and `:245`); with three kinds it would be labelled `previous_month` ("Jak w planie grudnia 2026"), which is false. The set-aside is copied with `max(0, …)` and is 0 without a source and a default. The Desired End State promised an ⓘ on every row while the component renders only for a non-null source.
- **Fix A ⭐ Recommended**: Add the kind `not_in_previous_month` ("Nie było w planie grudnia 2026"), tests for both `?? 0` branches and the three set-aside cases, and narrow the Desired End State.
- **Fix B**: Send null for the `?? 0` branch and only correct the "every row" wording.
- **Decision**: FIXED (Fix A)

### F2 — A new button inside the form is a submit button by default

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 3 §1, §3, §5
- **Detail**: The view is one `<Form>`; `ui/button/Button.vue` sets no `type`, so a bare `<Button>` submits and approves irreversibly. reka `PopoverTrigger` forwards `type="button"` with `as-child` only while the child sets none. No test guards it (`ui-contract.test.ts:637-649` checks only `<InputError>`).
- **Fix**: A Phase 3 contract rule (every button except „Zatwierdź”/„Zapisz zmiany” is `type="button"`, also in `.ai/rules/js-month-plan.md`) and a gate-spec assertion of exactly one `button[type=submit]` in the Proposal. Change mode is covered by the rule and manual check 3.9, because the e2e household has no approved month and the spec must never approve one.
- **Decision**: FIXED

### F3 — MonthPlanJoinCandidates missing; MCP step unnecessary

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 2 §2
- **Detail**: `MonthPlanJoinCandidates::row` (:61-67) builds the `MonthPlanRow` shape by hand and needs `proposal_source: null`. `MonthPlanTool` copies a fixed key list (:105-116), so "strip or ignore" is not needed.
- **Fix**: Add the file to Phase 2 §2; state that the MCP tool needs no edit.
- **Decision**: FIXED

### F4 — `last_paid` assumes a payment month the code does not return

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 2 §1
- **Detail**: `lastPaidAmount` (:254-274) returns only `?int`; the month is implied by the search (previous month, or the previous Budget's December).
- **Fix**: The contract says year/month come from the searched month and `lastPaidAmount` keeps its signature.
- **Decision**: FIXED

### F5 — Local e2e database persists; approve route named loosely

- **Severity**: 💬 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Critical Implementation Details, Phase 1 §2
- **Detail**: `scripts/e2e-server.sh` runs only `migrate`; one leaked approval breaks the spec's precondition on that database for good. The route is `POST budgets/{budget}/month-plans/{month}/approve` (`routes/web.php:76-78`). The `pageerror` check is per spec.
- **Fix**: Assert the „Propozycja” badge and an enabled „Zatwierdź” first, failing with a reseed message; intercept `**/budgets/*/month-plans/*/approve`.
- **Decision**: FIXED
