# Planned Purchase — Implementation Plan

## Overview

A new ADR-0118 and a glossary entry **Planned Purchase** define a one-off purchase planned for a month. It has a month, a description, an expense Category and an amount marked exact or approximate („ok.”). The ADR also defines how a purchase acts on the Month Plan Proposal of its month, on an Irregular Category, on a month whose plan is approved, on „Kupione” and on an overdue purchase. This is foundation F-13 of milestone M-6 (issue #347). `AGENTS.md` requires the glossary entry and the ADR before code, because the area touches the removed Agenda / Cash Expectation designs (ADR-0104) and the _Avoid_ term „a Category with a due month”. S-62…S-65 build the code on it in release 1.8.0.

Only documents change: `context/foundation/`, one sentence in `AGENTS.md`, and this change folder.

## Current State Analysis

- **No purchase anywhere.** The code has no per-Category record for a future month. The only month-dated Category record is the Rhythm history, `category_rhythms`, and it changes only from the current month (`app/Actions/ChangeCategoryRhythm.php:16-22`). The glossary has no entry. PRD v4 leaves the name open (Open Question 5) and the Even Annual year signal open (Open Question 4) (`context/foundation/prd-v4.md:218-219`).
- **The Proposal is live, never stored.** `MonthPlanProposal::proposedAmount` (`app/Support/MonthPlanProposal.php:240-282`) picks the amount by Rhythm:
  - Even Annual and Irregular: `AnnualPlanShare` = floor(Current Plan / 12), remainder in December (`:244-246`, `app/Support/AnnualPlanShare.php:13-22`).
  - Fixed Charge: the previous month's net paid amount (`app/Support/LastPaidAmounts.php:31-49`).
  - Running: a copy of the source month's amount, the Current Month Plan when that month is approved and its Proposal otherwise (`:275-281`).
  - Each amount carries a `ProposalSource` (`app/Support/ProposalSource.php:11-14`), shown as the „where from” hint (ADR-0117, `resources/js/lib/month-plan-proposal-source.ts`).
- **Amounts carry into later months.** Running copies month N into N+1, so an extra amount in June returns in July and every month after. A Fixed Charge proposes the last paid amount, so a purchase paid on its line returns too. Even Annual and Irregular do not carry anything over.
- **Fixed Charge counts one bill.**
  - To Spend counts the plan until the first positive operation, then only the actual amount (`app/Support/ToSpendCalculator.php:84-86`).
  - To Pay = plan − max(0, paid) above a 10% shortfall (`app/Support/FixedChargeToPay.php:14-17`, ADR-0114).
  - A purchase added to a Fixed Charge plan would therefore leave To Spend after the bill is paid. It would also show twice on Agenda: in „stałe opłaty do zapłaty” and in „zakupy”.
- **Irregular.**
  - To Spend = rate + surplus, where the surplus = max(0, actual − (Collected at start + rate)) (`app/Support/ToSpendCalculator.php:88-90`, `app/Support/CollectedCalculator.php:28-31`).
  - The rate of a month comes from `IrregularCollected` (`app/Support/IrregularCollected.php:145-173`). That is the approved current item, or the annual share for a month without approval, so the chain reaches future months.
- **Approved month.**
  - `ApproveMonthPlan` writes approved = current = the submitted amount (`app/Actions/ApproveMonthPlan.php:106-133`).
  - Change mode (`app/Actions/ChangeMonthPlan.php`) writes only `current_amount_minor_units` and never the approved amount.
  - Future approved months can be changed; past months cannot (`:40-44`).
- **No year cap.** Month amounts are validated only `min:0`. „W roku … z …” (Year after the Month, `app/Support/MonthYearComparison.php:32-47`) reads Execution before the month plus the month item by the To Spend rule, for the current month only.
- **Snapshot version 13** (`app/Actions/BackupUserData.php:20`). `scripts/rollback.sh` refuses when the database has migrations the target image does not know (`context/foundation/operations.md:39`).

### Key Discoveries:

- ADR style and amendment convention follow F-12: labelled paragraphs („Rule.”, „Examples.”, „Relation to other ADRs.”, „Consequences.”, „We rejected:”). The older ADR gets a trailing „Amended by ADR-NNNN: …” line (`context/foundation/adr/0066-category-rhythm-and-irregular-collected.md`, last line; `0114-…md`). Next free number: 0118.
- F-12 precedent for a term the code does not have yet: the ADR says so, the glossary entry marks it, and `AGENTS.md` carries one sentence. The slice that builds the term removes the marks (ADR-0114, „Relation to other ADRs”).
- „overdue” is _Avoid_ only for a Fixed Charge (glossary To Pay entry). For a purchase it is the term, Polish „zaległy zakup”.
- No test reads `glossary.md`; the checks are `grep` on documents.

## Desired End State

- `context/foundation/adr/0118-planned-purchase.md` records the seven decisions below, with examples on the user's numbers, the relations to ADR-0033, 0062, 0066, 0073, 0104, 0114 and 0117, the consequences per slice (S-62…S-65, F-10), and the rejected options.
- The glossary has a **Planned Purchase** entry marked as not yet in the code. The To Pay and Agenda entries reference it in their _Avoid_ or in a pointer.
- `AGENTS.md` says Planned Purchase is decided in ADR-0118 and built in S-62…S-65.
- PRD v4 and the roadmap match the ADR:
  - FR-005 and S-63 no longer put a purchase on a Fixed Charge.
  - Open Questions 4 and 5 are resolved.
  - S-63, S-64 and S-65 carry the Running copy, the „edit asks for the difference” rule and the early „Kupione” rule.
- A reader planning S-63 can answer three questions from ADR-0118 alone:
  - „What does the July Proposal of Dom propose after a June Grill of 600?” 400.
  - „What does Agenda show for Opony on Eksploatacja auta in March?” „zebrane ok. 750 · nadwyżka ok. 850”.
  - „Can wpisowe go on Czesne?” No.

The decisions (agreed 2026-12-03):

1. **Name.** Planned Purchase in code and the glossary. Polish UI: „zakup” / „zakupy” in lines and totals, „Planowane zakupy” as the list heading, „zaległy zakup” for overdue, „Kupione” for bought.
2. **Rhythms.** A purchase can sit only on an expense Category whose Rhythm in the purchase month is Running, Even Annual or Irregular. It cannot sit on a Fixed Charge; a one-off extra on a bill is typed into that month's plan, as today. Rule: To Pay (ADR-0114), the To Spend rule of a Fixed Charge and its Proposal stay unchanged.
3. **Running copy.** The Running Proposal copies the source month's amount minus the purchases that amount contains, never below 0:
   - Approved source month: the purchases whose in-plan month is the source month, wherever they sit now (moved, bought early or overdue).
   - Source month not approved: the unbought purchases its Proposal added.
   - The „where from” hint names the subtraction.
   - Example: „Dom” 400 + „Grill, czerwiec, 600” → June 1 000 → July 400, with June approved or not (or 300 if the user had changed an approved June to 900).
4. **Even Annual.** The Proposal of the purchase month adds the purchase on top of floor(Current Plan / 12). Year after the Month, „zostało X na Y mies.” and the Even Annual over-plan rule stay as today, so the overrun shows in the purchase month. The annual plan is the user's to raise in the Budget (PRD Open Question 4: no).
5. **Irregular.** The plan (Irregular Rate) stays, and the purchase shows as an expected bill: „zebrane X · nadwyżka ok. Y”.
   - X = Collected at the start of the purchase month (from the chain, future months counted without operations) + the Irregular Rate of that month − the actual amount of the month so far, never below 0.
   - Y = max(0, unbought purchases of that Category and month − X).
   - To Spend feels the surplus only at payment, as today (PRD FR-005).
6. **Approved month.**
   - Adding a purchase asks „Dodać do planu?”. Yes raises the Current Month Plan by the amount.
   - Moving or deleting a purchase that is in the plan asks „Zdjąć z planu?”. Yes lowers the plan by the amount, never below 0.
   - Changing the amount of a purchase in the plan asks „Zmienić plan o ±D?” for the difference D.
   - Changing its Category asks „Zdjąć z planu?” on the old Category and „Dodać do planu?” on the new one.
   - None of these questions is asked on an Irregular Category.
   - The Approved Month Plan never changes. The Current Month Plan changes only after a „tak”.
7. **„Kupione”.**
   - Marking a purchase bought before its month moves it to the month of buying (the App Day month), with the optional link to one operation of that Category in that month. It then leaves the Proposal of its former month. If that month is approved with the purchase in its plan, Agenda asks „Zdjąć z planu?”.
   - Marking a purchase bought in its month, or later as an overdue purchase, keeps its month. The link offers operations of that Category from the purchase month through the current month.
   - A bought purchase never enters a Proposal.

Decided in this plan without a question (the agent's reading of the decisions above; the user may correct them in review):

- **In the plan.** A purchase records the month whose plan holds its amount (the in-plan month, empty when no plan holds it), not a yes/no mark, because a purchase can leave its month while the amount stays in that month's plan. It is set when the month is approved with the purchase in the Proposal, or after a „tak” to „Dodać do planu?”. It is cleared after a „tak” to „Zdjąć z planu?”. After a „nie” the plan and the in-plan month stay. When the in-plan month is already past, no question is asked and both stay too, because a past plan cannot change (`app/Actions/ChangeMonthPlan.php:40-44`). The Running copy (3) and the questions in (6) read the in-plan month.
- **The Rhythm of the purchase month decides.** The ADR states what happens after a later Rhythm change:
  - To Fixed Charge: the purchase stays on the list, enters no Proposal, and Agenda asks for another Category.
  - To or from Irregular: the purchase follows the new Rhythm.
  - An archived Category or Budget Line: the purchase stays on the list and enters no Proposal (as archived lines leave Proposals, ADR-0063).
  - A Category Merge moves the source's purchases to the target, and the target's Rhythm decides.
- **Totals.** „zakupy ok. Y” on Agenda sums the unbought purchases of the month at their full amounts, Irregular included. „ok.” shows when any amount in the sum is approximate.
- **Months.** A new purchase takes the current month or a later one. A purchase in a year without a Budget in execution (none, or a draft) waits, marked „brak budżetu RRRR” (PRD FR-004), and enters the Proposal once that Budget is in execution.
- **Several purchases** of one Category and month add up in the Proposal, in the Irregular expected bill and in the totals.

## What We're NOT Doing

- No code, migrations, tests, translations, README or CHANGELOG. The record, the Agenda list, backup/restore and the refusing rollback belong to S-62. The Proposal, the „where from” hint and the Month Plan ⓘ belong to S-63. The approved-month questions belong to S-64, „Kupione” and overdue to S-65.
- No change to To Pay, Agenda's Fixed Charge part, To Spend, Deviation, Month Summary, Collected, Year after the Month or the MCP connector. With no purchase, every amount stays equal to the grosz (FR-018).
- No purchase on a Fixed Charge or an income Category. No recurring purchase. No day within the month. No range amounts („ok.” is a label).
- No restoring of ADR 0017–0022: no Cash Expectation, no settlement in Import (FR-019). „Superseded by ADR-0104” stays on them.
- No final Polish naming pass beyond the purchase's own words. F-11 / S-51 own one name per concept.
- No change to how a Month Plan row shows a purchase: F-10 decides that, after this ADR.
- No change to GitHub issue #347 here. S-65 or the last purchase slice closes it.

## Implementation Approach

The decision first (ADR-0118, the glossary, `AGENTS.md`, notes in older ADRs), then the documents that point at it (PRD v4, roadmap, development-directions) and the hand-off to S-62…S-65. Everything is written in English with glossary terms, and UI copy is quoted in Polish. Examples use the user's numbers from the interview: „Dom” and Grill, „Elektronika i AGD” and Pralka, „Eksploatacja auta” and Opony, Czesne and wpisowe. They also use the PRD's US-02 washing machine. Phase 2 waits for the user's reading of Phase 1, because the PRD and the roadmap are rewritten to match the ADR.

## Phase 1: ADR-0118 and the glossary

### Overview

Records the decision: what a Planned Purchase is, how it acts on each reading, the questions in an approved month, „Kupione” and overdue. It also names the term in the glossary.

### Changes Required:

#### 1. New ADR

**File**: `context/foundation/adr/0118-planned-purchase.md`

**Intent**: Defines the Planned Purchase so that S-62…S-65 build it, and F-10 places it in the Month Plan row, without settling any rule in code.

**Contract**: Title „Planned Purchase”. Paragraphs:

- **Context.**
  - The user's words (PRD v4 §Problem Statement, verbatim), issue #347, PRD v4 FR-003…FR-010, ADR-0104 (a return to dated records starts with a new entry and ADR) and the _Avoid_ „a Category with a due month”.
  - The finding that a Running Proposal copies the previous month and that a Fixed Charge counts one bill.
  - „Decided on 2026-12-03.”
- **Record.**
  - Fields: month (year and month, no day), description, expense Category, amount in Minor units (> 0), and an approximate mark shown as „ok.”.
  - The in-plan month (empty, or the month whose plan holds the amount), and the bought state with an optional link to one Financial Operation.
  - Private per User. The month is the current month or later when created.
  - A year without a Budget in execution: „brak budżetu RRRR”, and the purchase waits.
  - Allowed Rhythms in the purchase month: Running, Even Annual, Irregular.
  - What happens after a later Rhythm change, archive or Category Merge (as in Desired End State).
- **Proposal.**
  - Running and Even Annual: the Proposal of the month adds the sum of the month's unbought purchases of that Category.
  - Running copy: decision 3, both branches (approved source: by in-plan month; source not approved: the purchases its Proposal added), including January copying an unapproved December of the previous Budget.
  - Even Annual: decision 4. Fixed Charge: no purchases, Proposal unchanged.
  - The „where from” hint (ADR-0117) names the purchases and the subtraction.
- **Irregular.** Decision 5 with the formulas on Minor units. The Irregular Rate and Collected do not change.
- **Approved month.** Decision 6, with the exact Polish questions, the floor at 0 and the Irregular exception. No question is asked when the in-plan month is past: its plan and the in-plan month stay. A „nie” keeps both too.
- **Bought and overdue.**
  - Decision 7.
  - A purchase not bought after its month ends is overdue („zaległy zakup”) until moved, bought or deleted. The next month's Proposal ignores it until it is moved.
  - Deleting the linked operation drops only the link; a Category change of the operation keeps it (FR-008).
  - Import and the operation dialogs say nothing about purchases (FR-019).
- **Agenda.**
  - The current month's unbought purchases sit beside the Fixed Charges, with two totals: „stałe opłaty do zapłaty X · zakupy ok. Y” (FR-007, ADR-0116 for the first).
  - Below them: the overdue purchases on top, and the purchases of later months with no horizon limit.
  - The total rule is from Desired End State.
- **What does not change.**
  - With no purchase, every amount is equal to the grosz (FR-018).
  - To Pay, To Spend rules per Rhythm, Collected, Year after the Month, the MCP connector, Import.
  - To Spend moves only through the plan amount a purchase adds (Running, Even Annual) or through the surplus at payment (Irregular).
  - Everything that reads the Proposal shows the new amounts without naming purchases: To Spend before approval (`MonthToSpend`), the entry and Import To Spend warnings (`EntryToSpendInputs`), the Dashboard and the MCP `MonthPlanTool` / `MonthToSpendTool`. Their rules and code stay as they are.
- **Examples.**
  - Grill on Dom (Running): 400 + 600 → June 1 000; July 400 whether June is approved or not; with an approved June changed to 900, July 300.
  - Grill overdue from an approved June, moved to August on 3 July: no question (June is past), June keeps 1 000 and the in-plan month June, so the July Proposal stays 400; August 400 + 600.
  - Pralka on Elektronika i AGD (Even Annual, 3 000 a year):
    - June Proposal 2 750.
    - With 250 spent in each of January–May, June reads „W roku 1 250 + 2 750 = 4 000 z 3 000 · ponad rok o 1 000”.
    - July 250.
  - US-02 as written in PRD v4, with the June 2027 Proposal 2 500 higher on its Category.
  - Opony ok. 1 600 on Eksploatacja auta (Irregular, Collected 300 at the end of December 2026; the 2027 Budget in execution with an annual plan of 1 800, so the rate is 150; no bills in January–February): March „zebrane ok. 750 · nadwyżka ok. 850”; the plan stays 150. With the 2027 Budget still a draft, the purchase waits as „brak budżetu 2027”.
  - Wpisowe on Czesne (Fixed Charge): refused; type 500 into the September plan instead.
  - Approved December, Dom 1 000 with Grill in the plan:
    - Grill changed to 750 asks „Zmienić plan o +150?”.
    - Deleted, it asks „Zdjąć z planu?” → 400.
  - Pralka for June bought on 20 May for 2 389: moves to May, links the May operation, and leaves the June Proposal.
  - Agenda totals: Fixed Charges 1 337,87 to pay (US-01) plus Grill ok. 600 → „stałe opłaty do zapłaty 1 337,87 · zakupy ok. 600”.
- **Relation to other ADRs.**
  - ADR-0033 and ADR-0066: the Running copy is amended. Even Annual, Irregular and Fixed Charge Proposals are unchanged.
  - ADR-0062: the change-mode raise is unaffected; a „tak” writes the Current Month Plan like „Zapisz zmiany”.
  - ADR-0073: Collected, unchanged; the expected bill reads it.
  - ADR-0104: not a Cash Expectation (no day, no settlement in Import).
  - ADR-0114: Agenda extended; To Pay unchanged because no purchase sits on a Fixed Charge.
  - ADR-0117: the hint gains purchases.
  - Until S-62 merges, `AGENTS.md` and the glossary entry say that the code does not have the term yet.
- **Consequences** per slice:
  - S-62: record (with a nullable in-plan month), Agenda list and totals, backup/restore with snapshot version 14 (older versions restore with no purchases), and the rollback refusing while any purchase exists (FR-010). S-62 removes the not-in-code marks.
  - S-63: Proposal, Running copy, hint, Irregular expected bill, Month Plan ⓘ, amount invariants on PostgreSQL with and without purchases.
  - S-64: the four questions.
  - S-65: „Kupione”, early move, link, overdue.
  - F-10: the row.
- **We rejected:**
  - Purchases on a Fixed Charge, with or without two changed rules: double count on Agenda, and the purchase leaves To Spend after the bill is paid.
  - A Running copy without the subtraction: a one-off purchase becomes a monthly plan.
  - A separate stored base amount in the Month Plan item: schema and snapshot change for the same result in the common case.
  - Year after the Month expecting future purchases, or Even Annual purchases inside the annual plan: they change a year rule or the Even Annual formula.
  - Today's Collected for the expected bill: it overstates the surplus and disagrees with To Spend at payment.
  - Editing a purchase in the plan without asking, or never adjusting the plan: the first breaks the guardrail, the second leaves the plan out of step with the purchase.
  - „Kupione” only in its own month, or a bought purchase kept in a later month: two steps, or a broken FR-008.
  - „planowany zakup” everywhere, and „wydatek planowany”: too long for totals and the tile, or confused with the month plan.

#### 2. Glossary entry

**File**: `context/foundation/glossary.md`

**Intent**: Gives the purchase its name, so S-62…S-65 and F-10 build on a glossary term.

**Contract**:

- New `**Planned Purchase**:` entry right after **Agenda**.
- It opens with a marker sentence in the style F-12 used: „Not in the code yet: decided in ADR-0118, built in S-62…S-65.”
- Then: the record and its fields; the allowed Rhythms; the Proposal effect per Rhythm with the Running copy; the Irregular expected bill; the four approved-month questions; „Kupione”, the early move and overdue; the two Agenda totals; nothing changes without a purchase.
- Polish UI copy: „zakup”, „zakupy”, „Planowane zakupy”, „ok.”, „Kupione”, „zaległy zakup”, „Dodać do planu?”, „Zdjąć z planu?”, „Zmienić plan o …?”.
- `_Avoid_: Cash Expectation, Forecast, Schedule, due date, a Category with a due month, wishlist, goal, Earmark, „planowany zakup” (as the short name), „wydatek planowany”, Fixed Charge (as a purchase's Category)`.
- **To Pay** _Avoid_ gains `Planned Purchase`.
- **Agenda** gets one sentence: from S-62 it also lists the Planned Purchases (ADR-0118).

#### 3. AGENTS.md sentence

**File**: `AGENTS.md`

**Intent**: An agent meeting the term before S-62 knows it is decided and not yet built.

**Contract**: In the hard rule „The glossary describes only what the code has…”, after the Agenda sentence, add: Planned Purchase is decided in ADR-0118 and built in S-62…S-65; until then its glossary entry is marked as not in the code. The rest of the line stays.

#### 4. Notes on older ADRs

**Files**: `context/foundation/adr/0066-category-rhythm-and-irregular-collected.md`, `context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md`, `context/foundation/adr/0104-glossary-drops-terms-never-built.md`

**Intent**: A reader of the older decisions finds the amendment.

**Contract**: One trailing line each, other text unchanged:

- 0066: „Amended by ADR-0118: the Running Proposal copies the source month minus the Planned Purchases that amount contains; a Planned Purchase never sits on a Fixed Charge.”
- 0114: „Amended by ADR-0118: Agenda also lists Planned Purchases with a second total; To Pay is unchanged.”
- 0104: „Amended by ADR-0118: the Planned Purchase is a new term with a month and no day and no settlement in Import; Cash Expectation stays out.”

### Success Criteria:

#### Automated Verification:

- Exactly one ADR 0118: `ls context/foundation/adr | grep -c '^0118-'` returns `1`
- The glossary has the entry: `grep -c '^\*\*Planned Purchase\*\*:' context/foundation/glossary.md` returns `1`
- To Pay avoids Planned Purchase: `grep -A2 '^\*\*To Pay\*\*:' context/foundation/glossary.md | grep -c '_Avoid_:.*Planned Purchase'` returns `1`
- ADR-0118 names its relations: `for n in 0033 0062 0066 0073 0104 0114 0117; do grep -q "ADR-$n" context/foundation/adr/0118-planned-purchase.md || echo "missing $n"; done` prints nothing
- ADR-0118 carries the worked examples: `grep -c -e '850' -e '2 750' -e '+150' -e '2 389' context/foundation/adr/0118-planned-purchase.md` returns at least `4`
- The older ADRs and AGENTS.md point at 0118: `grep -l 'ADR-0118' AGENTS.md context/foundation/adr/0066-*.md context/foundation/adr/0114-*.md context/foundation/adr/0104-*.md | wc -l` returns `4`
- Only documents changed: `git status --porcelain --untracked-files=all | grep -v -e ' context/' -e ' AGENTS.md$'` prints nothing

#### Manual Verification:

- The user reads ADR-0118 and the Planned Purchase entry, and confirms the seven decisions and the examples (Grill → July 400, Opony „zebrane ok. 750 · nadwyżka ok. 850”, wpisowe refused, Pralka bought in May)
- The user confirms or corrects the rules decided without a question (in-plan month, Rhythm change, totals, months)

**Implementation Note**: After the automated checks pass, pause for the user's confirmation before Phase 2.

---

## Phase 2: PRD v4, the roadmap and the hand-off to S-62…S-65

### Overview

The product documents say what ADR-0118 decided, and the slices start from a code map.

### Changes Required:

#### 1. PRD v4 wording

**File**: `context/foundation/prd-v4.md`

**Intent**: The PRD no longer promises a purchase on a Fixed Charge, and its open questions are answered.

**Contract**:

- FR-005: „on a Fixed Charge, Running or Even Annual Category” becomes „on a Running or Even Annual Category”, and a sentence says a Fixed Charge takes no purchase (ADR-0118).
- FR-006: the edit question („Zmienić plan o …?”) and the Category change.
- FR-004: „enters the Proposal once that Budget exists” becomes „once that Budget is in execution”.
- FR-008: the early „Kupione” moves the purchase to the month of buying.
- Business Logic „Purchase in the Proposal”: the same Rhythms, plus the Running copy.
- Open Question 4: resolved 2026-12-03, no.
- Open Question 5: resolved 2026-12-03, Planned Purchase, „zakup” (ADR-0118).
- Quotes in the „Socrates” lines stay verbatim.

#### 2. Roadmap

**File**: `context/foundation/roadmap.md`

**Intent**: The slices after F-13 start from the decided rules.

**Contract**:

- F-13: Outcome without „Fixed Charge”; both Unknowns marked resolved 2026-12-03 with ADR-0118; Status `planning` (set by this plan's roadmap sync, then `in-progress` / `done` by the later skills).
- S-63: Outcome without Fixed Charge, with the Running copy; its Unknown resolved („no year signal change”).
- S-64: Outcome with the edit and Category-change questions.
- S-65: Outcome with the early move and the link range.
- Open Roadmap Questions 4 and 5 resolved.
- The At a glance table: F-13 status matches its body.
- Frontmatter `updated: 2026-12-03`.

#### 3. development-directions

**File**: `context/foundation/development-directions.md`

**Intent**: Row 38 points at the decision.

**Contract**: Row 38's status column cites ADR-0118 (decided 2026-12-03, built in S-62…S-65). The dated „Planowane zakupy (2026-11-28)” section stays as written.

#### 4. Code map for S-62…S-65

**File**: `context/changes/planned-purchase-decision/plan.md` (section below)

**Intent**: Each slice plan starts from the places it touches.

**Contract**: The „Code places for S-62…S-65” section below is checked against the code at the time of Phase 2, and its anchors are updated if they moved.

### Code places for S-62…S-65

- **S-62 (record, Agenda list, backup):**
  - The new model, migration and Actions sit beside `app/Actions/ChangeMonthPlan.php`.
  - Agenda: `app/Http/Controllers/AgendaController.php`, `app/Support/MonthToPay.php` (the Fixed Charge total stays), `resources/js/pages/Agenda.vue`, its kitchen sink (`.ai/rules/agenda.md`).
  - Snapshot: `app/Actions/BackupUserData.php:20` (`SNAPSHOT_VERSION = 13` → 14), `app/Actions/RestoreUserData.php` (`.ai/rules/snapshot.md`).
  - Rollback refusal: `scripts/rollback.sh`, `context/foundation/operations.md`.
  - Category Merge: `app/Actions/MergeCategories.php`.
- **S-63 (Proposal):**
  - `app/Support/MonthPlanProposal.php:240-282`: add to Running and Even Annual; the Running copy at `:275-281`.
  - `app/Support/ProposalSource.php:11-14` and `resources/js/lib/month-plan-proposal-source.ts`: the hint.
  - The Irregular expected bill from `app/Support/IrregularCollected.php:145-173` and `app/Support/CollectedCalculator.php:28-31`.
  - The amount invariants (`tests/Fixtures/amount-invariants/**`, `.ai/rules/month-calculators.md`) on PostgreSQL.
  - Readers of the Proposal whose numbers change: `app/Support/MonthToSpend.php`, `app/Support/EntryToSpendInputs.php` (Operations, CSV Import), `app/Mcp/Tools/MonthPlanTool.php`, `CurrentMonthReading` (Dashboard, Agenda, MCP), `ApproveMonthPlan`, `app/Actions/RecordCashOperation.php`; the parity tests `tests/Unit/ToSpendCalculatorParityTest.php`, `tests/Feature/EntryToSpendParityTest.php`.
- **S-64 (approved month):** `app/Actions/ChangeMonthPlan.php` (writes `current_amount_minor_units` only, refuses a past month at `:40-44`), and `app/Actions/ApproveMonthPlan.php:106-133`, where approval sets the in-plan month.
- **S-65 (bought, overdue):**
  - The link to a Financial Operation; the operation's deletion drops the link.
  - Import (`app/Support/CsvImport/**`) and the operation dialogs stay untouched (FR-019).

### Addendum from the implementation review (2026-12-03)

ADR-0118 now differs from the text above (`reviews/impl-review.md`, F1–F10): a purchase part on the Month Plan item and an in-plan amount on the purchase replace „Running copy by in-plan month”; „Dodać do planu?” is also asked on a move into an approved month; Agenda's Y leaves out purchases whose Category became a Fixed Charge; a purchase joins its Category and blocks deleting it; a purchase bought in its month stays in that month's Proposal, which replaces „A bought purchase never enters a Proposal” (F6, agreed by the user). The ADR is authoritative.

### Success Criteria:

#### Automated Verification:

- No Fixed Charge left in FR-005: `grep -n 'FR-005' context/foundation/prd-v4.md | grep -c 'Fixed Charge, Running'` returns `0`
- Both open questions resolved in the PRD: `grep -E '^(4|5)\. ' context/foundation/prd-v4.md | grep -c 'Resolved on 2026-12-03'` returns `2`
- The roadmap cites the ADR: `grep -c 'ADR-0118' context/foundation/roadmap.md` returns at least `3`
- development-directions cites the ADR: `grep -c 'ADR-0118' context/foundation/development-directions.md` returns at least `1`
- Only documents changed: `git status --porcelain --untracked-files=all | grep -v -e ' context/' -e ' AGENTS.md$'` prints nothing

#### Manual Verification:

- The user reads FR-005, FR-006, FR-008, Business Logic and the S-63…S-65 Outcomes and confirms that they match ADR-0118

**Implementation Note**: After the automated checks pass, pause for the user's confirmation; the change is then ready for `/10x-archive` and S-62 for `/10x-plan planned-purchase-list`.

---

## Testing Strategy

Documents only: the automated checks are `grep` and `git status`. The worked examples in the ADR are the test cases S-62…S-65 turn into Pest tests: Grill/July 400, the June changed to 900 → 300, Pralka „ponad rok o 1 000”, Opony 750/850, wpisowe refused, the +150 question, Pralka bought early, the two totals, and every amount unchanged with no purchase.

### Manual Testing Steps:

1. Read ADR-0118 against the seven decisions in this plan.
2. Recompute each example on paper (Opony: 300 + 150 + 150 + 150 = 750; 1 600 − 750 = 850).
3. Read FR-005 and the S-63 Outcome: no Fixed Charge.

## References

- Roadmap item: `context/foundation/roadmap.md` F-13; issue #347
- PRD: `context/foundation/prd-v4.md` FR-003…FR-010, Business Logic Changes, Open Questions 4 and 5
- Precedent: `context/archive/2026-11-30-agenda-to-pay-decision/plan.md` (F-12), `context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md`
- Rhythm rules: `context/foundation/adr/0066-category-rhythm-and-irregular-collected.md`
- Code: `app/Support/MonthPlanProposal.php:240-282`, `app/Support/LastPaidAmounts.php:31-49`, `app/Support/ToSpendCalculator.php:84-90`, `app/Support/FixedChargeToPay.php:14-17`, `app/Support/IrregularCollected.php:145-173`, `app/Actions/ChangeMonthPlan.php`

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: ADR-0118 and the glossary

#### Automated

- [x] 1.1 Exactly one ADR 0118 — df38003e
- [x] 1.2 The glossary has the entry — df38003e
- [x] 1.3 To Pay avoids Planned Purchase — df38003e
- [x] 1.4 ADR-0118 names its relations — df38003e
- [x] 1.5 ADR-0118 carries the worked examples — df38003e
- [x] 1.6 The older ADRs and AGENTS.md point at 0118 — df38003e
- [x] 1.7 Only documents changed — df38003e

#### Manual

- [ ] 1.8 The user confirms the seven decisions and the examples in ADR-0118
- [ ] 1.9 The user confirms or corrects the rules decided without a question

### Phase 2: PRD v4, the roadmap and the hand-off to S-62…S-65

#### Automated

- [x] 2.1 No Fixed Charge left in FR-005 — 8572ff4a
- [x] 2.2 Both open questions resolved in the PRD — 8572ff4a
- [x] 2.3 The roadmap cites the ADR — 8572ff4a
- [x] 2.4 development-directions cites the ADR — 8572ff4a
- [x] 2.5 Only documents changed — 8572ff4a

#### Manual

- [ ] 2.6 The user confirms FR-005, FR-006, FR-008, Business Logic and S-63…S-65 match ADR-0118
