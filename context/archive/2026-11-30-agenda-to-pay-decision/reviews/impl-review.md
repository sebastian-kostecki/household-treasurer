<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: Agenda and To Pay of a Fixed Charge

- **Plan**: context/changes/agenda-to-pay-decision/plan.md
- **Scope**: Full plan
- **Reviewed phases**: 1, 2
- **Date**: 2026-11-30
- **Verdict**: NEEDS ATTENTION
- **Findings**: 0 critical, 5 warnings, 4 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | WARNING |
| Scope Discipline | PASS |
| Safety & Quality | WARNING |
| Architecture | WARNING |
| Pattern Consistency | WARNING |
| Success Criteria | PASS |

Success Criteria: all twelve Automated checks (1.1–1.7, 2.1–2.5) pass when re-run on b586163c. Manual 1.8 and 2.6 are pending (unchecked), as expected.

Scope Discipline: the additions beyond the plan's line list are harmless and keep its intent:
- the PRD issue summary and „Glossary first”;
- the roadmap Vision recap and the S-62 and S-53 Outcomes;
- „Ponad plan” still wins, which is true in `month-plan-status.ts:37`.

F-12 moving to `in-progress` comes from the `/10x-goal-implement` roadmap sync, not from Phase 2's content.

## Findings

### F1 — The paid badge is „Zapłacone” today, not „opłacony”

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md:3,5,7,9,16-18; context/foundation/glossary.md:121; context/changes/agenda-to-pay-decision/plan-brief.md:24
- **Detail**: `monthItemStatus` returns `settled_bill` (`resources/js/lib/month-plan-status.ts:57`), and `lang/pl/ui.php:616` maps it to „Zapłacone”. The string „opłacon” appears nowhere in `app/`, `resources/js` or `lang/`. The plan got this wrong ("today's Month Plan word"), and ADR-0114 and the glossary followed it. As a result:
  - the Context sentence and the net-refund example ("before this ADR: „opłacony””) describe a label that does not exist;
  - the Polish UI copy brings in a third word for one state, next to „Zapłacone” and „zapłacone A”;
  - the code map leaves out `ui.php:616-617`.

  S-61 would either rename the badge without a decision, or end up with two names, against F-11.
- **Fix A ⭐ Recommended**: Replace „opłacony” with „Zapłacone” (the badge) and „zapłacone” (the Agenda line) in ADR-0114, the glossary To Pay entry and plan-brief, and add `lang/pl/ui.php:616-617` to the code map.
  - Strength: keeps today's label, so S-61 changes no copy and F-11 has one word less to reconcile.
  - Tradeoff: the Agenda state word becomes „Zapłacone”, which is close to the amount label „zapłacone A”.
  - Confidence: HIGH — verified in `lang/pl/ui.php:616` and by grep.
  - Blind spot: none significant.
- **Fix B**: Keep „opłacony” as a deliberate rename, say so in ADR-0114 ("renames the badge „Zapłacone” to „opłacony”"), and add `ui.php:616` to the code map.
  - Strength: separates the state („opłacony”) from the amount label („zapłacone 56,95”).
  - Tradeoff: a UI rename before F-11, which owns one name per concept.
  - Confidence: MED — depends on the user's naming preference.
  - Blind spot: other places that show „Zapłacone” (income uses „Wpłynęło”).
- **Decision**: FIXED via Fix A („Zapłacone” in ADR-0114, glossary, plan-brief; `ui.php:616-617` in the code map; renaming to „opłacony” added to „We rejected”)

### F2 — A partial payment lowers the next month's Proposal, so To Pay then reads paid

- **Severity**: ⚠️ WARNING
- **Impact**: 🔬 HIGH — architectural stakes; think carefully before deciding
- **Dimension**: Architecture
- **Location**: context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md:5 (inputs), app/Support/MonthPlanProposal.php:236-240,266-285
- **Detail**: The Proposal of a Fixed Charge is the previous month's paid amount (ADR-0066, `lastPaidAmount`), and P before approval is that Proposal. Take November's Ubezpieczenia with 56,95 of 135,14 paid. December's Proposal is then P = 56,95. Once one person pays 56,95 in December, To Pay is 0 and Agenda says paid, which hides exactly the pain FR-001 targets. The same happens in January from December's actuals of the previous Budget. US-01 avoids this by assuming an approved plan of 135,14. ADR-0114 does not mention it.
- **Fix A ⭐ Recommended**: Record it in ADR-0114 as a known limit. To Pay reads the plan as approved or proposed, and a Proposal lowered by a partial payment must be corrected before approval. Pass it to S-61 as a test case, and to F-13 or a later ADR as a candidate rule change.
  - Strength: no change to Proposal amounts, so To Spend and FR-018 stay intact. S-61 keeps its date.
  - Tradeoff: the gap stays in the product until someone decides the Proposal rule.
  - Confidence: HIGH — the code path is verified.
  - Blind spot: how often the user approves a Proposal without checking Fixed Charges.
- **Fix B**: Decide now (a new ADR amending ADR-0066) that the Proposal of a Fixed Charge takes the previous month's plan when that month ended „do zapłaty”.
  - Strength: fixes the cause, so Agenda is right without user correction.
  - Tradeoff: changes Proposal amounts and therefore To Spend (FR-018), widens F-12's scope, and needs code and tests in S-61 or a separate slice before 2026-12-31.
  - Confidence: MED — the rule interacts with the Even Annual and year-turn paths.
  - Blind spot: the effect on existing Proposals and on the MCP connector's month plan.
- **Decision**: FIXED via Fix A (ADR-0114 „Lowered Proposal” paragraph and example, glossary sentence, S-61 test case; no change to the Proposal rule)

### F3 — The glossary states unbuilt behaviour as present fact, against the AGENTS.md rule

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Architecture
- **Location**: context/foundation/glossary.md:121,125; AGENTS.md:10
- **Detail**: `AGENTS.md:10` still says "The glossary describes only what the code has … Confirm a term exists in code before building on it." The To Pay entry says "The Month Plan badge of a Fixed Charge reads it", but today `isSettled` still uses the first positive operation. Agenda describes a page and a tile that do not exist yet. The plan accepted the glossary running ahead until S-61 (plan-brief, Open Risks), but nothing tells an agent so. An agent touching the Month Plan, F-11 or F-13 before S-61 merges will treat the badge rule as built. ADR-0104 rejected "marks in place", so the change also needs a sentence on why this case differs.
- **Fix**: Extend the AGENTS.md sentence with "until S-61 merges, the code does not have To Pay or Agenda yet". Add "(built in S-61)" to both glossary entries. Add one sentence to ADR-0114's Relation paragraph explaining the deviation from ADR-0104's "no marks in place", and remove the markers in S-61.
  - Strength: the agent-facing rule and the glossary agree again; S-61 has a concrete cleanup step.
  - Tradeoff: a temporary marker that S-61 must remember to remove.
  - Confidence: HIGH — the contradiction is literal.
  - Blind spot: none significant.
- **Decision**: FIXED (AGENTS.md sentence, „Not in the code until S-61 merges” in both entries, ADR-0114 relation to ADR-0104 and S-61 cleanup)

### F4 — The badge-while-editing rule does not fit a Proposal, nor the automatic raise of ADR-0062

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Architecture
- **Location**: context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md:9
- **Detail**: Four gaps:
  - "until „Zapisz zmiany”": a Proposal has no saved plan and no „Zapisz zmiany". It is approved with „Zatwierdź” (`lang/pl/ui.php:590`, `.ai/rules/month-calculators.md:40`).
  - ADR-0062 raises every overpaid row automatically on entering change mode, so all those rows lose their badge at once, not only after the button.
  - "no paid badge" does not say whether „do zapłaty” is hidden too.
  - It does not say whether the live „ponad plan” still shows.
- **Fix**: Say the baseline is the plan the server read (`plan_minor_units`) until it is saved or approved; that the row shows neither „Zapłacone” nor „do zapłaty” while „ponad plan” from the live reading still shows; and that this includes rows raised on entering change mode.
- **Decision**: FIXED (baseline is the plan the server read, until saved or approved; neither „Zapłacone” nor „do zapłaty”; live „ponad plan” stays; raise on entering change mode included)

### F5 — "No reading without a plan" misnames when Agenda has no reading

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: context/foundation/glossary.md:125; context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md:5,7
- **Detail**: For the current month of a Budget in execution, `computePlan` never returns `none`: the month is not past, so it is `proposal` or `approved` (`MonthPlanProposal.php:158,176`). The real "no reading" cases are those where `CurrentMonthReading::forUser` returns null (`:23-27`): no Budget for the App Day year, or a Budget that is still a draft. Read as "without an approved plan", the wording would hide Agenda during a Proposal. That matters on 1 January 2027, right after the 1.7.0 hard date.
- **Fix**: In both places write "no Budget of the App Day year in execution (none, or still a draft)" instead of "without a plan".
- **Decision**: FIXED (no reading when the App Day year has no Budget in execution, none or a draft)

### F6 — The Agenda line and tile have two undefined cases

- **Severity**: ℹ️ OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Architecture
- **Location**: context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md:5,7
- **Detail**: The item set includes Fixed Charges with P = 0 and A ≤ 0 (Proposal lines with amount 0, `MonthPlanProposal.php:183-188`). They have no state, and no line format covers them. Separately, the To Spend tile marks a Proposal with „Niezatwierdzony” (`DashboardStatPanel.vue:100-106`), and ADR-0114 does not say whether the To Pay tile and Agenda do the same.
- **Fix**: Say that Agenda lists only Fixed Charges with a state, and that marking an unapproved Proposal on the tile and on Agenda is S-61's choice.
- **Decision**: FIXED (Agenda lists Fixed Charges with a state; marking an unapproved Proposal is S-61's choice)

### F7 — Short formula in the PRD, and "bill" in the new _Avoid_ line

- **Severity**: ℹ️ OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: context/foundation/prd-v4.md:192; context/foundation/glossary.md:122
- **Detail**: The PRD Business Logic says "Y = plan − paid" (it defers edge cases to ADR-0114), while ADR-0114 and the glossary say plan − max(0, paid). The two differ for a net refund. The new To Pay _Avoid_ says "czeka (for a bill)", but "Bill (for Fixed Charge)" is itself _Avoid_ (`glossary.md:74`).
- **Fix**: Write "plan − max(0, paid)" in the PRD, and "czeka (for a Fixed Charge)" in the glossary.
- **Decision**: FIXED (PRD „plan − max(0, paid)”, plan-brief too; „czeka (for a Fixed Charge)”)

### F8 — The Internet example uses a plan that production does not have

- **Severity**: ℹ️ OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md:16,19
- **Detail**: The example has Internet at P 61,00, A 60,97. The same ADR sums 60,97 as Internet's December plan, and production November has plan 60,97 (`prd-v4.md:32`). The example is hypothetical (it comes from a Socratic quote) but sits under "the user's figures".
- **Fix**: Label it: "Internet, if its plan were 61,00: …".
- **Decision**: FIXED (Internet example labelled hypothetical)

### F9 — Stale line references in the plan's Current State Analysis

- **Severity**: ℹ️ OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: context/changes/agenda-to-pay-decision/plan.md:12,14
- **Detail**: The plan cites `MonthCategoryActuals.php:177,229-232` and `:152-196`, but the file has 115 lines. "Code places for S-61" was corrected in Phase 2 (`:16-60,88-96`, `positive_count` at `:41,56`); Current State Analysis was not.
- **Fix**: Correct the two references to `:16-60`, `:41,56` and `:93-96`.
- **Decision**: FIXED (plan.md Current State Analysis references corrected)
