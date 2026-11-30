---
project: "Household Treasurer"
context_type: brownfield
created: 2026-11-30
updated: 2026-11-30
product_type: web-app
target_scale:
  users: small
timeline_budget:
  delivery_weeks: 9
  hard_deadline: 2026-12-31
  after_hours_only: true
checkpoint:
  current_phase: 8
  phases_completed: [1, 2, 3, 4, 5, 6, 7]
  gray_areas_resolved:
    - topic: "context"
      decision: "brownfield (git history, composer.lock, package-lock.json); the previous session (categories, rhythms, reports; complete) archived as context/foundation/archive/shape-notes-2026-11-30-0923.md"
    - topic: "next version"
      decision: "the user asked for one bigger action and named Agenda, replacing the 2026-11-22 decision that the next version is UX fixes"
    - topic: "pain"
      decision: "(1) no single place that shows what is still to pay; (2) a purchase list with an approximate date (e.g. a month), what to buy, Category and an exact or approximate amount, used by other views"
    - topic: "purchase effect on other views"
      decision: "a planned purchase enters the Month Plan Proposal of its month on its Category and shows on that month's „to pay” list next to Fixed Charges; the user approves the amount with the plan; a rule for Irregular Categories (purchase paid from Collected) is still open"
    - topic: "where"
      decision: "a new nav page „Agenda”: the current month on top (to pay / paid: Fixed Charges and the month's purchases), below it the purchase list for later months where purchases are added; a Dashboard tile with the „waiting” total"
    - topic: "settling a purchase"
      decision: "manual „Kupione” on Agenda, optionally linking one operation of that Category and month (the picker suggests close amounts); Import and the operation dialogs do not change"
    - topic: "unbought purchase"
      decision: "stays on its month marked overdue at the top of Agenda until the user moves it to another month, marks it bought or deletes it; the next month's Proposal does not include it until it is moved"
    - topic: "must preserve"
      decision: "amounts without purchases unchanged to the grosz; Import, category suggestions and the operation dialogs unchanged; user:backup / user:restore cover purchases and older snapshots still restore. The user did NOT tick „an approved Month Plan stays untouched by purchases” — open, see Open Questions"
    - topic: "persona"
      decision: "one person runs the household budget, unchanged"
    - topic: "purchase in a month with an approved plan"
      decision: "Agenda asks „Dodać do planu?”; on yes the Current Month Plan of the Category rises like a manual change (the Approved Month Plan stays for comparison) and To Spend falls; on no the purchase only sits on the list (resolves the open must-preserve item: the approved plan changes only with the user's consent)"
    - topic: "access control"
      decision: "unchanged; purchases are private per User like the rest of the data"
    - topic: "scope vs time"
      decision: "scope down into two releases under one PRD: 1.7.0 before 2026-12-31 = Agenda page with „to pay” for Fixed Charges + Dashboard tile + glossary/ADR (closes #299); 1.8.0 in January 2027 = purchase list, Proposal, „Dodać do planu?”, „Kupione”, overdue, backup/restore (covers #347)"
    - topic: "secondary"
      decision: "Irregular Categories on Agenda with Collected in a month a bill is expected; not picked: payment day of a Fixed Charge, purchases in the annual Budget, Agenda in the MCP connector"
    - topic: "UX fixes in the milestone"
      decision: "the user asked to add the UX fixes recorded earlier (GitHub milestone „M-6: Views read at a glance”, #308–#320, plus #277); on the agent's recommendation 8 of them join: F-11 #309, S-50 #311, S-59 #320, #277 (step 1), S-53 #314 (step 2), F-10 #308, S-49 #310, S-51 #312 (step 3); S-52 #313, S-54 #315, S-55 #316, S-56 #317, S-57 #318, S-58 #319 stay outside, for later"
    - topic: "releases"
      decision: "three releases: 1.7.0 December 2026 (F-11 names, Agenda „to pay” + tile, S-50, S-59, #277), 1.8.0 January 2027 (purchases, S-53), 1.9.0 February 2027 (F-10 + S-49, S-51); each release at or under three weeks"
    - topic: "releases (after Socratic round)"
      decision: "1.6.1 patch at the start of December (S-59, #277); 1.7.0 December (F-11, Agenda „to pay” + simple tile, S-50); 1.8.0 January (purchases, S-53 one month tile, purchases as ⓘ on the Month Plan); 1.9.0 February (F-10 + S-49, S-51 renaming everything incl. Agenda)"
    - topic: "domain rule"
      decision: "accepted as drafted from the user's answers (see Business Logic); threshold 10% of the plan"
    - topic: "NFR"
      decision: "„waiting” totals equal to the grosz everywhere; adding a purchase and „Kupione” by keyboard with visible focus and reduced motion respected; no new speed or phone targets beyond the app's existing ones"
    - topic: "secondary"
      decision: "none (FR-011 removed; no other nice-to-have picked)"
    - topic: "framing"
      decision: "product type and user base unchanged; hard deadline 2026-12-31 applies to release 1.7.0 only; after hours"
    - topic: "non-goals"
      decision: "ticked: no receivables or expected income, no recurring purchases, no change to Fixed Charges (no new Category fields, To Spend rule for a Fixed Charge unchanged). Not ticked, so not ruled out as non-goals, though outside the FRs: dates and balance forecast, settlement in Import, Agenda in MCP, Irregular Categories without a purchase, the rest of M-6"
  frs_drafted: 19
  quality_check_status: accepted
---

# Shape notes: Household Treasurer — Agenda

Previous sessions: Month Plan (`archive/shape-notes-2026-11-04-1211.md`), categories and period reports (`archive/shape-notes-2026-11-07-2230.md`), one category list, rhythms and reports (`archive/shape-notes-2026-11-30-0923.md`, source of `prd-v3.md`).

## Seed idea (verbatim)

> co robimy na następną wersję? Jakie masz propozycje?
> moze jedna wieksza akcja? co proponujesz? Myslalem zeby jednak wdrozyc agendę
> nie widzę co mam jeszcze do zapłacenia w jednym miejscu, potrzbuje czegos w rodzaju tez listy zakupowej - czyli określam przyblizoną datę (np. miesiac) - tresc zakupu, kategorie oraz dokladną lub przybliżoną kwotę - chce aby inne widoki to wykorzystywały;

## Starting facts (checked 2026-11-30)

- Production runs 1.6.0 (M-5 closed 2026-11-20). `context/changes/` is empty.
- Agenda, Cash Expectation and Settlement candidate were designed (ADR 0017–0022, `context/archive/2026-09-10-agenda-cash-expectations/spec.md`) and never built; ADR-0104 removed them from the glossary. A return starts with a new glossary entry and a new ADR, not with the old rules. `development-directions.md` lists „Jawne rekordy z datą (dawna Agenda)” as rejected with „shape anew”.
- The glossary lists „Forecast”, „Schedule”, „due date”, „frequency”, „cadence” and „a Category with a due month” as _Avoid_ in existing entries.
- Open issues touching this area: #299 (Fixed Charges paid and waiting on the Month Plan, due before the year turn), #347 (planned purchases), #342 (liquidity over time), #343 (receivables), #307 (Term Deposit maturity calendar).
- Production November 2026 (MCP read on 2026-11-30): Fixed Charges Kredyt 1 559,66, Czynsz 923,07, Czesne 367,20, Ubezpieczenia na życie 135,14 (paid 56,95), Zajęcia pozalekcyjne 133,70, Telefony 70,00, Internet 60,97, Streaming 14,99; To Spend −1 695,57 zł (Eksploatacja auta 2 212 zł against a 150 zł Irregular Rate, Apteka 2 058 zł); Spendable Liquidity 11 879,24 zł, three Term Deposits 16 332,37 zł.

## Current System

Household Treasurer is a responsive web app for one household budget (glossary: `context/foundation/glossary.md`; earlier PRDs: `prd-mvp.md`, `prd.md` Month Plan, `prd-v3.md` one Category list, Rhythms and reports).

- **Architecture:** a Laravel monolith with an Inertia + Vue front end on PostgreSQL; production at `budget.kostecki.dev`, version 1.6.0.
- **Users:** accounts are created by the administrator, each User sees only their own data; one person uses it.
- **What exists that Agenda touches:**
  - Category: one list across years, with a Rhythm for expenses (Fixed Charge, Running, Even Annual, Irregular) and an optional description.
  - Month Plan: a Proposal per month written by the Rhythm rules, approved by the User; To Spend read from it. A Fixed Charge counts its plan until the first operation with a positive amount in the month, then the actual amount, so „paid / waiting” is readable from existing data (issue #299) but no view shows it as a list.
  - Irregular Categories: a monthly Irregular Rate builds Collected, and a bill is paid from Collected.
  - Dashboard notices, Month report, Budget (year plan vs Execution), Operations, Import, MCP connector, `user:backup` / `user:restore`.
- **What does not exist:** no record of a future purchase or of any dated, not-yet-booked spending; the old Agenda / Cash Expectation design (ADR 0017–0022) was never built and was removed from the glossary (ADR-0104).

## Vision & Problem Statement

Change: a new „Agenda” page that shows in one place what is still to pay in the current month (Fixed Charges paid and waiting, and the month's planned purchases) and keeps a purchase list for later months; a planned purchase (approximate month, what to buy, Category, exact or approximate amount) enters the Month Plan Proposal of its month on its Category.

Pain / gap (user's words, condensed):
1. „nie widzę co mam jeszcze do zapłacenia w jednym miejscu”,
2. no place for a purchase list with an approximate date (e.g. a month), what to buy, Category and an exact or approximate amount, which other views would use.

Insight (why not earlier): the September Agenda design predated Rhythms and the Month Plan and was a calendar of unbooked cash events with settlement in Import; it was never built. The Month Plan now carries most bills, so what is missing is the „when” and the purchases the plan does not know about.

Change category: new module (Agenda page and purchase list) + modified rule (the Month Plan Proposal reads planned purchases).

## User & Persona

One person runs the household budget: logs in, enters everything including the other person's income and spending, plans the months and keeps the purchase list. Unchanged.

## Access Control

Current model: accounts are created by the administrator (`user:create`), self-registration is off, each User sees only their own data; 2FA and passkeys available; the MCP connector reads the signed-in User's data only. Planned purchases are private per User like every other record.

No changes planned — current model preserved.

## Success Criteria

### Primary
- Step 1 (release 1.7.0, before 2026-12-31): the user opens „Agenda” and sees for the current month which Fixed Charges are paid and which are waiting (a payment short of the plan by more than 10% leaves the rest waiting), with the „waiting” total; the same total is on a Dashboard tile. No new data entry is needed.
- Step 2 (release 1.8.0, January 2027), in order:
  1. the user adds a planned purchase: approximate month, what to buy, Category, exact or approximate amount;
  2. a purchase in a future month enters the Month Plan Proposal of that month on its Category; a purchase in a month whose plan is approved asks „Dodać do planu?” and on yes raises the Current Month Plan of the Category;
  3. the month's purchases appear on its „to pay” list next to the Fixed Charges, with two totals („rachunki czekają X · zakupy ok. Y”); on an Irregular Category the purchase shows against Collected instead of raising the plan;
  4. after buying, „Kupione” takes the purchase off the list, optionally linked to one operation of that Category and month;
  5. a purchase not bought in its month stays as overdue at the top of Agenda until moved, marked bought or deleted.

### Secondary
- None. The one candidate (Irregular Categories on Agenda with Collected) was removed in the Socratic round (FR-011); the user picked no other.

### Guardrails
- With no planned purchase, To Spend, balances, Execution, the year plan and the Month report are equal to the grosz to what they are today.
- An Approved Month Plan never changes; the Current Month Plan changes only after the user's „Dodać do planu?”.
- Import, category suggestions and the operation dialogs behave as today.
- The MCP connector returns the same fields and amounts as today.
- `user:backup` / `user:restore` carry purchases; snapshots from before the change still restore.

## Timeline

Three releases under one PRD, about 9 weeks after hours from 2026-12-01 to the end of February 2027:

- 1.6.1, start of December 2026 (patch): S-59, #277.
- 1.7.0, December 2026, hard date 2026-12-31 (the year turn): F-11 names, Agenda „to pay” for Fixed Charges + simple Dashboard tile, S-50.
- 1.8.0, January 2027: planned purchases (Proposal, „Dodać do planu?” / „Zdjąć z planu?”, „Kupione”, overdue, backup/restore), S-53 Dashboard with one month tile, purchases as ⓘ on the Month Plan.
- 1.9.0, February 2027: F-10 + S-49 Month Plan row, S-51 one name everywhere.

## Timeline acknowledgment

Acknowledged on 2026-11-30: a 9-week milestone in three releases of at most three weeks each requires sustained dedication; the user chose the three-step split with the UX fixes added and accepted it.

## UX fixes carried in (restated from GitHub issues, 2026-11-30)

Their source, the UX review of 2026-11-21 and the draft `prd-v4.md`, was removed on 2026-11-28; the issues are the only record. Restated here so the PRD does not point at a missing file.

- **F-11 #309** (documents): the glossary records one Polish UI name per concept: executed amount, remainder, plan, income, budget phase, Own Transfer, Capital Movement, Spendable Liquidity, Total funds caption, Set-aside, Fixed Charge, Counterparty, going to the Budget; including „Faktycznie” or „Wydane” for the actual amount of the month. Open: which one — owner: user.
- **S-50 #311**: in a Month Plan Proposal Enter moves to the next field; the user sees where proposed amounts come from (an ⓘ or once per Rhythm group) and the deadline „zatwierdź do 31.12, 23:59”; approval only by clicking „Zatwierdź” in a sticky bar showing the live To Spend. Open: whether Enter in an amount field approves the plan today (to reproduce with a test first).
- **S-59 #320**: two-factor and passkey sections in Polish; no keyboard hints in the phone menu; Budget table headers that do not run into each other; „Usuń konto” in Settings says it deletes the login account and all its data, not a bank Account.
- **#277**: dialogs (and likely sheets and notifications) respect the reduced-motion setting per Atrament; browser tests run with reduced motion and no longer wait extra for animations.
- **S-53 #314**: Dashboard shows the month first: planned income / expenses / balance as one line, Accounts and Term Deposits above the budget block on a phone, notice cards with full labels, a captioned number in the narrow table, a To Spend tile that explains itself, opens the Month Plan and says why it is absent without a plan, „as of” stated once; the Dashboard still shows the current calendar year. Must not lose a notice's link to its filtered place (ADR-0050).
- **F-10 #308** (documents, a new ADR changing ADR-0060): what a Month Plan row shows: „Zostało” for Running and Even Annual (today's deviation with the sign flipped, „ponad o X” over plan), how an Even Annual month overrun shows when the year is not over plan, the year caption as the Budget's Available Limit instead of Year after the Month, whether Year after the Month stays anywhere, the approved amount as a marker at „Plan” instead of its own column, a new Polish name for Month Remaining instead of „Pozostało w miesiącu”. Open questions owned by the user.
- **S-49 #310**: the Month Plan row as decided in F-10 („Artykuły spożywcze” reads „Zostało 1 388,57” instead of a green −1 388,57), no „zostało 0,00” on a Fixed Charge, how much of a bill Collected covered on an Irregular row, no separate „Zatwierdzony” column, section totals for plan and actual, the To Spend formula with its amounts, column meaning by click or tap. Every amount equals today's reading to the grosz.
- **S-51 #312**: one name per concept (from F-11) in every view and confirmation message, the Import preview included, while Import behaves as today; the MCP connector keeps returning the same fields.

Left out of this milestone, for later: S-52 #313 (explanations by one rule on Budget, Dashboard, Reports), S-54 #315 and S-55 #316 (amounts, Accounts and Term Deposits link to operations), S-56 #317 (report links), S-57 #318 (year change stays on the Month Plan; changes ADR-0087), S-58 #319 (the month travels between views).

## Functional Requirements

### Agenda: to pay (release 1.7.0)
- FR-001: User can open „Agenda” from the menu and the ⌘K palette and see, for the current month, which Fixed Charges are paid and which are waiting, with the „waiting” total; a Fixed Charge paid below its plan by more than a threshold percentage shows „zapłacone X · czeka Y” and Y counts in the total, a smaller shortfall counts as paid. Priority: must-have. Change: new
  > Socrates: Counter-argument considered: „Ubezpieczenia na życie (plan 135,14, paid 56,95 for one of two people) would show paid under the To Spend rule while the second payment waits.” Resolution: partial payment shows the rest as waiting; To Spend is unchanged. Follow-up: „Internet 60,97 against 61,00 would show czeka 0,03.” Resolution: a percentage threshold; its value is open (Business Logic).
- FR-002: User can see the „waiting” total on a simple Dashboard tile that leads to Agenda. Priority: must-have. Change: new
  > Socrates: Counter-argument considered: „S-53 rebuilds the Dashboard in January, so a December tile is reworked a month later.” Resolution: kept as a minimal tile in today's layout; S-53 absorbs it (FR-016).
- FR-003: User can add, edit and delete a planned purchase with a month, a description, an expense Category and one amount marked exact or approximate („ok.”). Priority: must-have. Change: new
  > Socrates: Counter-argument considered: „the Proposal takes one number anyway, so »ok.« computes nothing.” Resolution: kept as a label shown on Agenda and at „Kupione” (plan vs actual); no ranges.
- FR-004: User can see on Agenda the purchase list for later months, any month ahead; a purchase in a year without a Budget is marked „brak budżetu RRRR” and enters the Proposal once that Budget exists. Priority: must-have. Change: new
  > Socrates: Counter-argument considered: „March 2028 has no Budget and no Proposal to enter.” Resolution: no horizon limit; the purchase waits for the Budget.
- FR-005: User can see the purchases of a month in that month's Month Plan Proposal: on a Fixed Charge, Running or Even Annual Category the Proposal adds the purchase amount to the Category; on an Irregular Category the plan (Irregular Rate) stays and the purchase shows as an expected bill against Collected („zebrane 1 200 · nadwyżka ok. 1 300”), with To Spend feeling the surplus only at payment, as today. Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: „Elektronika i AGD is Irregular; adding 2 500 to its plan would count the purchase twice with Collected.” Resolution: on Irregular the purchase is an expected bill against Collected, the plan does not change.
- FR-006: User can, when adding a purchase to a month with an approved plan, answer „Dodać do planu?”; yes raises the Current Month Plan of the Category (the Approved Month Plan stays); when that purchase is later moved or deleted, Agenda asks „Zdjąć z planu?”. Not asked for an Irregular Category (FR-005). Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: „after adding 600 to the plan and deleting or moving the purchase, the plan stays 600 higher.” Resolution: Agenda asks „Zdjąć z planu?”.
- FR-007: User can see the month's purchases on its „to pay” list next to the Fixed Charges, with two totals: „rachunki czekają X · zakupy ok. Y”. Priority: must-have. Change: new
  > Socrates: Counter-argument considered: „one total mixing exact bills and approximate purchases fakes precision.” Resolution: two totals, on Agenda and on the tile.
- FR-008: User can mark a purchase „Kupione”, optionally linking one operation of that Category and month, chosen from a list that suggests close amounts; if the operation is later deleted the purchase stays bought and only loses the link, and a Category change keeps the link. Priority: must-have. Change: new
  > Socrates: Counter-argument considered: „the linked operation is later deleted or recategorised after Import.” Resolution: the purchase stays bought; the link drops only on deletion.
- FR-009: User can see a purchase not bought in its month as overdue at the top of Agenda and move it to another month, mark it bought or delete it; overdue covers purchases only. Priority: must-have. Change: new
  > Socrates: Counter-argument considered: „an unpaid Fixed Charge from last month is overdue too.” Resolution: overdue is purchases only; a past month's bills belong to the Month report.
- FR-010: Administrator can back up and restore planned purchases with `user:backup` / `user:restore` (a new snapshot version, older versions restore with no purchases); rolling back release 1.8.0 never deletes purchases: it refuses with a message while any purchase exists, so 1.8.0 stays a minor version. Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: „by the CHANGELOG rules a rollback that loses data is a major version; rolling back 1.8.0 would drop the purchases.” Resolution: the rollback refuses while any purchase exists.
- FR-011: removed. Irregular Categories on Agenda with Collected in an expected month — the app has no dates for Irregular bills; a purchase in the Irregular Category (e.g. „Prąd, marzec, ok. 600”) does the same through FR-005. Moved to Non-Goals.
  > Socrates: Counter-argument considered: „the app does not know in which month a Prąd bill is expected; a purchase does exactly this.” Resolution: removed.

### UX fixes
- FR-012: User meets one Polish name per concept in every view and message (F-11 in 1.7.0 decides the names; S-51 in 1.9.0 renames every view, Agenda included). Agenda is built on today's names. Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: „between F-11 in December and S-51 in February Agenda would speak new names and the rest old ones.” Resolution: Agenda uses today's names; S-51 renames everything at once.
- FR-013: User can fill a Month Plan Proposal with Enter moving between fields, see where each proposed amount comes from, and approve only through a sticky „Zatwierdź” bar with the live To Spend (S-50, release 1.7.0; purchases join the „where from” hint in 1.8.0). Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: „the »where from« hint will not know purchases until 1.8.0.” Resolution: stays in December; Enter and the bar protect the December and January approvals; purchases are added to the hint in January.
- FR-014: User reads the security sections in Polish, a phone menu without keyboard hints, readable Budget headers and a clear „Usuń konto” (S-59). Shipped as patch 1.6.1 at the start of December. Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: „these are fixes, not features; by the versioning rules they can ship now as a patch.” Resolution: patch 1.6.1, still part of this milestone.
- FR-015: User with reduced motion set sees dialogs close without animation, and the browser tests no longer wait extra for animations (#277). Shipped as patch 1.6.1. Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: as FR-014. Resolution: patch 1.6.1.
- FR-016: User sees the month first on the Dashboard with full notice labels and one month tile: „Do wydania X” (to the Month Plan) and „Czeka: rachunki Y, zakupy ok. Z” (to Agenda), replacing the FR-002 tile (S-53, release 1.8.0). Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: „Agenda's »waiting« tile and S-53's To Spend tile are two tiles about the same month.” Resolution: one month tile.
- FR-017: User reads a Month Plan row with „Zostało”, without extra columns, with section totals and the To Spend formula (F-10, S-49, release 1.9.0); in 1.8.0 the Month Plan shows purchases only as an ⓘ at the Category amount, without changing the row layout. Priority: must-have. Change: modified
  > Socrates: Counter-argument considered: „from January the row also shows purchases, so rebuilding it in February is double work.” Resolution: January shows purchases minimally (ⓘ); February rebuilds the row once, purchases included.

### Preserved
- FR-018: User sees To Spend, balances, Execution, the year plan, the Month report and the MCP connector's fields and amounts equal to the grosz to today when there is no planned purchase. Priority: must-have. Change: preserved
  > Socrates: Counter-argument considered: „the MCP connector also reads the Month Plan and To Spend and is not listed.” Resolution: added; Agenda in MCP is for later.
- FR-019: User imports statements and enters operations exactly as today: Import, category suggestions and the operation dialogs do not change behaviour and say nothing about purchases. Priority: must-have. Change: preserved
  > Socrates: Counter-argument considered: „Import sees 2 389 in Elektronika i AGD in June and stays silent while the washing machine waits.” Resolution: Import stays silent; overdue reminds of the purchase.
- FR-020: Administrator can restore a snapshot made before this change. Priority: must-have. Change: preserved
  > Socrates: Counter-argument considered: „a 1.8.0 snapshot with purchases is refused by 1.7.0 after a rollback.” Resolution: accepted as rare; a rollback uses the whole-database backup and `user:restore` refuses a newer version with a clear message, as today.

## User Stories

### US-01: What is still to pay in December
- Given the December 2026 plan is approved and Kredyt (1 559,66) and Czesne (367,20) are paid while Czynsz (923,07), Ubezpieczenia na życie (135,14), Zajęcia pozalekcyjne (133,70), Telefony, Internet and Streaming are not
- When the user opens „Agenda”
- Then the paid Fixed Charges are marked paid, the others waiting, the „waiting” total equals the sum of the waiting plans, and the Dashboard tile shows the same total

### US-02: A washing machine in June
- Given no purchase exists and the June 2027 plan is not approved
- When the user adds „Pralka, czerwiec 2027, Elektronika i AGD, ok. 2 500”
- Then the June Proposal shows 2 500 more on Elektronika i AGD with the purchase as its source, the purchase is on June's „to pay” list, and after „Kupione” with the 2 389,00 operation it leaves the list

## Business Logic

A Fixed Charge waits while the operations of the month have paid less than its plan by more than 10% of the plan; a planned purchase waits in its month, and the Month Plan Proposal adds it to its Category, except on an Irregular Category, where it becomes an expected bill against Collected.

- **Paid / waiting (new rule).** Inputs the user sees: the Fixed Charge's plan for the month (Current Month Plan, or the Proposal before approval) and the operations of that Category dated in the month. Output: paid, or „zapłacone X · czeka Y” where Y = plan − paid when the shortfall is more than 10% of the plan; a smaller shortfall counts as paid. It is a reading on Agenda and its tile; To Spend keeps its own rule (a Fixed Charge counts the actual amount after the first positive operation), so the two readings differ on purpose for a partly paid charge.
- **Purchase in the Proposal (modified rule).** The system currently writes a Month Plan Proposal per Category from its Rhythm. This change adds the amounts of the month's planned purchases to their Fixed Charge, Running or Even Annual Category in that Proposal. On an Irregular Category the Proposal stays the Irregular Rate and the purchase is shown as an expected bill: Collected, the purchase amount and the surplus over Collected; To Spend feels the surplus only when the bill is paid, as today. In a month whose plan is approved nothing changes without the user's „Dodać do planu?”; moving or deleting such a purchase asks „Zdjąć z planu?”.
- **Totals.** The „to pay” list shows two totals: waiting bills (exact) and the month's purchases not yet bought („ok.” when any is approximate).
- **Overdue.** A purchase not marked bought after its month ends is overdue until moved, bought or deleted; the next month's Proposal ignores it until it is moved.

## Non-Functional Requirements

- The „waiting” totals on Agenda and on the Dashboard tile are equal to the grosz to the sum of the waiting amounts by the rule above, in every place they appear.
- With no planned purchase, every amount the app shows today (To Spend, balances, Execution, year plan, Month report, MCP answers) is unchanged to the grosz.
- Adding, editing and moving a purchase and „Kupione” can be done by keyboard alone with a visible focus; with „reduce motion” set, nothing animates on closing.
- Agenda meets the app's existing speed and phone thresholds; no new targets.

## Constraints & Preserved Behavior

- **Glossary first.** ADR-0104 removed Agenda, Cash Expectation and Settlement candidate; „Forecast”, „Schedule”, „due date” and „a Category with a due month” are _Avoid_. Step 1 starts with a new glossary entry (Agenda, paid / waiting) and a new ADR; step 2 with an entry for the planned purchase and an ADR for its effect on the Proposal and on Irregular Categories. The old ADRs 0017–0022 stay superseded.
- **Data.** Existing data does not change; purchases are new records. Rolling back release 1.8.0 refuses while any purchase exists (FR-010).
- **Snapshots.** `user:backup` gets a new snapshot version carrying purchases, restored with their Category and optional operation; older versions restore with no purchases; a newer snapshot is refused by older code with a clear message.
- **MCP connector.** Same tools, fields and amounts; Agenda in MCP is not part of this change.
- **Import and operation dialogs.** No change in behaviour or copy about purchases.
- **UI.** Atrament design system: tokens only; every Agenda state on its design-system preview page and under the UI check.
- **Versioning.** 1.6.1 is a patch (fixes only); 1.7.0, 1.8.0 and 1.9.0 are minor versions under the CHANGELOG rules.

## Product framing

- Product type: no change — existing web app.
- Target scale: no change — one household, one person entering data.
- Time: hard deadline 2026-12-31 for release 1.7.0 (Agenda „to pay”, before the year turn); no hard date for 1.8.0 and 1.9.0; after-hours work.

## Non-Goals

- **No receivables or expected income.** Agenda holds spending only: no „someone will pay me back”, no expected inflows (issue #343 stays separate).
- **No recurring purchases.** A planned purchase is one-off; anything that returns every month or year is a Category's Rhythm.
- **No change to Fixed Charges.** Agenda adds no field to a Category (payment day, Account) and does not change the To Spend rule for a Fixed Charge; paid / waiting is a reading of existing data.
- **No Irregular Categories on Agenda without a purchase** (FR-011 removed in the Socratic round).

## Open Questions

1. F-11: „Faktycznie” or „Wydane” for the actual amount of the month, and the other names of the consistency list. — Owner: user; decided in release 1.7.0.
2. F-10: the new Polish name for Month Remaining, how an Even Annual month overrun shows, whether Year after the Month stays. — Owner: user; release 1.9.0.
3. S-50: does Enter in a Proposal amount field approve the plan today? — Owner: plan (reproduce with a test first).
4. Even Annual purchase: the Proposal adds the purchase to the month; whether the year signal („W roku … z …”) should also expect it. — Owner: plan of release 1.8.0.
5. The glossary name of a planned purchase (Polish UI „zakup”, „planowany zakup”) and of paid / waiting, under the _Avoid_ list („due date”, „Schedule”). — Owner: user, in the ADRs of steps 1 and 2.

## Forward: technical roadmap

Moved out of the body on 2026-11-30 when `/10x-prd` flagged them as implementation detail; for `/10x-plan`, not for the PRD.

- The purchase migration's `down()` drops the table only when it is empty and otherwise refuses with a message (FR-010, keeps 1.8.0 minor).
- Migrations and amount readings are tested on PostgreSQL.
- #277: Playwright runs with reduced motion; the global `expect.timeout` workaround from `e2e-in-ci` comes off.
- A `/dev/...` kitchen sink for every Agenda state; `npm run check:ui` guards the views.
- Every Inertia prop change on both sides with an `assertInertia` test.
- `user:restore` remaps the purchase's Category and optional operation ids.

## Quality cross-check

2026-11-30, brownfield: Access Control, Business Logic (one-sentence rule), project artifacts, timeline-cost acknowledgment, Non-Goals and preserved behavior all present. Accepted by the user; no gaps carried to the PRD.
