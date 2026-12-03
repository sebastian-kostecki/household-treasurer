<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: Planned Purchase — Implementation Plan

- **Plan**: context/changes/planned-purchase-decision/plan.md
- **Scope**: Full plan
- **Reviewed phases**: 1, 2
- **Date**: 2026-12-03
- **Verdict**: REJECTED (the documents match the plan; the rules they record give wrong amounts)
- **Findings**: 2 critical, 7 warnings, 1 observation

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | PASS |
| Scope Discipline | PASS |
| Safety & Quality | FAIL |
| Architecture | PASS |
| Pattern Consistency | WARNING |
| Success Criteria | PASS |

Automated criteria 1.1–1.6 and 2.1–2.4 re-run and passing; only documents changed. Manual rows 1.8, 1.9, 2.6 are pending. Paths: ADR = context/foundation/adr/0118-planned-purchase.md.

## Findings

### F1 — The Running copy subtracts the purchase as it is now, not what the plan holds

- **Severity**: ❌ CRITICAL
- **Impact**: 🔬 HIGH — architectural stakes; think carefully before deciding
- **Dimension**: Safety & Quality
- **Location**: ADR "In-plan month", "Running copy"; glossary Planned Purchase
- **Detail**: June approved at 1 000 (400 + Grill 600). Delete Grill and answer „nie”, or delete it once June is past: July proposes 1 000 and it recurs. Edit it to 900 and answer „nie”: July 100. Edit to 100: July 900. Change its Category and answer „nie”: the old Category subtracts nothing. Move it from approved June to approved May („nie”, then „tak”): the single in-plan month is overwritten and July proposes 1 000. Expected 400 in every case.
- **Fix A ⭐ Recommended**: Store on the Month Plan item the amount of purchases it contains; only approval and a „tak” change it; the Running copy is current minus that amount.
  - Strength: Survives delete, edit, move and Category change with one number per item.
  - Tradeoff: A column and a snapshot field; reverses a rejected option in the ADR.
  - Confidence: HIGH — the failures all come from reading a mutable record.
  - Blind spot: Merging two Categories must add the two amounts; not checked against MergeCategories.
- **Fix B**: Keep a per-month contribution record (plan item, purchase, amount) that outlives the purchase.
  - Strength: Keeps which purchase put what into a plan.
  - Tradeoff: A new table, more backup and merge work.
  - Confidence: MED — more than the readings need.
  - Blind spot: Orphaned records after a purchase is deleted.
- **Decision**: FIXED (Fix A)

### F2 — Approval marks a purchase as contained even when the approved amount leaves it out

- **Severity**: ❌ CRITICAL
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: ADR "In-plan month"; app/Actions/ApproveMonthPlan.php (stores submitted amounts)
- **Detail**: The Proposal is 1 000, the User types 400 and approves. Grill is still „in the plan”, so July = max(0, 400 − 600) = 0. The same after an approved June is lowered to 500: the base of 400 is lost. A purchase added in another tab before approval behaves alike.
- **Fix A ⭐ Recommended**: At approval the contained amount is min(purchases, max(0, approved − (Proposal − purchases))).
  - Strength: July stays 400 when the User removed the purchase by hand.
  - Tradeoff: Needs the base at approval; a partial edit is read as cutting the purchase first.
  - Confidence: MED — the reading of a hand edit is a user decision.
  - Blind spot: Later hand changes in change mode (500 case) need their own rule.
- **Fix B**: Keep the full subtraction and document the 0 as intended.
  - Strength: No new rule.
  - Tradeoff: A Running Category can silently propose 0.
  - Confidence: HIGH — it is what the ADR says today.
  - Blind spot: None significant.
- **Decision**: FIXED (Fix A)

### F3 — Moving a purchase into an approved month asks no stated question

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: ADR "Approved month"; prd-v4.md FR-006
- **Detail**: Only adding and a Category change ask „Dodać do planu?”.
- **Fix**: A move into an approved month asks „Dodać do planu?” (ADR, glossary, FR-006, S-64).
- **Decision**: FIXED

### F4 — The Running copy text is wrong for a past unapproved month and misses the Fixed Charge fallback

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: ADR "Running copy"; app/Support/MonthPlanProposal.php (computePlan, sourceFor, proposedAmount)
- **Detail**: A past unapproved month is no source: the next month takes floor(annual / 12), so „January … approved or not” is false once December is past. A Fixed Charge with no last paid amount copies the source month, so a purchase from the Running time (1 000) returns every month.
- **Fix**: Say a past unapproved month is no source; apply the subtraction to the Fixed Charge fallback copy too.
- **Decision**: FIXED

### F5 — Irregular and the contained amount are undefined across a Rhythm change

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: ADR "In-plan month", "Irregular"
- **Detail**: If approving an Irregular month sets the in-plan month, a later switch to Running proposes max(0, 150 − 1 600) = 0.
- **Fix**: An Irregular item never contains a purchase; state what a switch to Irregular does with a contained amount.
- **Decision**: FIXED

### F6 — „Kupione” in an unapproved month removes the money from the plan being spent

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: ADR "Proposal" („a bought purchase never enters a Proposal”)
- **Detail**: June unapproved, 400 + Grill 600. Bought on 1 June: the Proposal drops to 400, approval freezes 400, and actual 1 000 reads as 600 over plan for a planned purchase.
- **Fix**: A purchase bought in its own month stays in that month's Proposal; only an early buy leaves the former month.
- **Decision**: FIXED (agreed by the user)

### F7 — The Irregular expected bill misreads two cases

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: ADR "Irregular"
- **Detail**: Collected ignores earlier future purchases (Opony 1 600 in March, 600 in April: April shows no surplus). A bill paid but not yet marked: A = S = 1 600 gives X = 0, Y = 1 600, the surplus shown again.
- **Fix**: State both as limits of the reading, or subtract earlier unbought purchases in the chain and define the paid-unmarked reading.
- **Decision**: FIXED (stated as accepted limits; formula unchanged)

### F8 — Agenda: which purchases count, and the entry still says it changes nothing

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: ADR "Agenda"; glossary Agenda
- **Detail**: A purchase whose Category became a Fixed Charge, or is archived, seems to count in Y beside the bill. The Agenda entry says „Stores nothing and changes nothing” and „no reading” without a Budget in execution, against the questions and FR-004.
- **Fix**: Define what Y excludes; rewrite both glossary sentences for S-62.
- **Decision**: FIXED

### F9 — Category states a purchase can be in are undefined

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: ADR "Rhythms"; app/Actions/DeleteCategory.php; app/Support/MonthPlanProposal.php (computePlan)
- **Detail**: A Category with no Budget Line never reaches the Proposal. A Category holding only a purchase can be deleted. A line archived mid-month still gets that month's Proposal.
- **Fix**: Adding a purchase joins the Category; a purchase blocks deletion and a type change; word the archive rule as „archived before the first day of the month”.
- **Decision**: FIXED

### F10 — Leftover wording and links

- **Severity**: 💬 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: roadmap.md Backlog Handoff F-13; prd-v4.md:73, US-02; adr/0033, adr/0117; glossary Rhythm; ADR reader list
- **Detail**: Handoff still says run `/10x-plan` for F-13. PRD:73 names only „Dodać do planu?”. US-02 lacks the Rhythm condition while FR-005's note calls the Category Irregular. 0033 and 0117 have no amendment line. Rhythm still says Running „copies the previous month”. The reader list omits RecordCashOperation. No way to undo „Kupione” is stated.
- **Fix**: Update each in one documents commit.
- **Decision**: FIXED (undo of „Kupione” left to S-65)
