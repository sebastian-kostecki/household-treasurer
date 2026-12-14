---
project: "Household Treasurer"
version: 4
status: draft
created: 2026-11-30
context_type: brownfield
product_type: web-app
target_scale:
  users: small
timeline_budget:
  delivery_weeks: 9
  hard_deadline: 2026-12-31
  after_hours_only: true
---

# PRD: Household Treasurer — Agenda

Source: `context/foundation/shape-notes.md` (2026-11-30). Earlier PRDs: `prd-mvp.md`, `prd.md` (Month Plan), `prd-v2.md`, `prd-v3.md` (one Category list, Rhythms and reports).

## Current System Overview

Household Treasurer is a responsive web app for one household budget (glossary: `context/foundation/glossary.md`).

- **Architecture:** a Laravel monolith with an Inertia + Vue front end on PostgreSQL; production at `budget.kostecki.dev`, version 1.6.0 (M-5 closed 2026-11-20).
- **Users:** accounts are created by the administrator, each User sees only their own data; one person uses it.
- **What exists that Agenda touches:**
  - Category: one list across years, with a Rhythm for expenses (Fixed Charge, Running, Even Annual, Irregular) and an optional description.
  - Month Plan: a Proposal per month written by the Rhythm rules, approved by the User; To Spend read from it. A Fixed Charge counts its plan until the first operation with a positive amount in the month, then the actual amount, so „paid / do zapłaty” is readable from existing data (issue #299) but no view shows it as a list.
  - Irregular Categories: a monthly Irregular Rate builds Collected, and a bill is paid from Collected.
  - Dashboard notices, Month report, Budget (year plan vs Execution), Operations, Import, MCP connector, `user:backup` / `user:restore`.
- **What does not exist:** no record of a future purchase or of any dated, not-yet-booked spending; the old Agenda / Cash Expectation design (ADR 0017–0022, `context/archive/2026-09-10-agenda-cash-expectations/spec.md`) was never built and was removed from the glossary (ADR-0104).
- **Production November 2026** (read on 2026-11-30): Fixed Charges Kredyt 1 559,66, Czynsz 923,07, Czesne 367,20, Ubezpieczenia na życie 135,14 (paid 56,95), Zajęcia pozalekcyjne 133,70, Telefony 70,00, Internet 60,97, Streaming 14,99; To Spend −1 695,57 zł (Eksploatacja auta 2 212 zł against a 150 zł Irregular Rate, Apteka 2 058 zł); Spendable Liquidity 11 879,24 zł, three Term Deposits 16 332,37 zł.
- **Open issues in this area:** #299 (Fixed Charges paid and to pay on the Month Plan, due before the year turn), #347 (planned purchases), #342 (liquidity over time), #343 (receivables), #307 (Term Deposit maturity calendar).

## Problem Statement & Motivation

Change: a new „Agenda” page that shows in one place what is still to pay in the current month (Fixed Charges paid and to pay, and the month's planned purchases) and keeps a purchase list for later months; a planned purchase (approximate month, what to buy, Category, exact or approximate amount) enters the Month Plan Proposal of its month on its Category. Eight UX fixes recorded earlier (GitHub milestone „M-6: Views read at a glance”) join the same milestone.

Pain / gap (user's words, condensed):
1. „nie widzę co mam jeszcze do zapłacenia w jednym miejscu”,
2. no place for a purchase list with an approximate date (e.g. a month), what to buy, Category and an exact or approximate amount, which other views would use.

User's words (verbatim): „nie widzę co mam jeszcze do zapłacenia w jednym miejscu, potrzbuje czegos w rodzaju tez listy zakupowej - czyli określam przyblizoną datę (np. miesiac) - tresc zakupu, kategorie oraz dokladną lub przybliżoną kwotę - chce aby inne widoki to wykorzystywały”.

Why now: the user asked for one bigger action and named Agenda, replacing the 2026-11-22 decision that the next version is UX fixes only; the „to pay” view should exist before the year turn (2026-12-31), when the December and January plans are approved.

Insight (why not earlier): the September Agenda design predated Rhythms and the Month Plan and was a calendar of unbooked cash events with settlement in Import; it was never built. The Month Plan now carries most bills, so what is missing is the „when” and the purchases the plan does not know about.

Current workaround: none in the app; what is still to pay is pieced together from the Month Plan and Operations, and future purchases are kept outside the app.

Change category: new module (Agenda page and purchase list) + modified rule (the Month Plan Proposal reads planned purchases) + UX fixes.

## User & Persona

One person runs the household budget: logs in, enters everything including the other person's income and spending, plans the months and keeps the purchase list. Unchanged; this person gains the Agenda page and the purchase list.

## Success Criteria

### Primary
- Step 1 (release 1.7.0, before 2026-12-31): the user opens „Agenda” and sees for the current month which Fixed Charges are paid and which are „do zapłaty” (a payment short of the plan by more than 10% leaves the rest to pay), with the To Pay total; the same total is on a Dashboard tile. No new data entry is needed.
- Step 2 (release 1.8.0, January 2027), in order:
  1. the user adds a planned purchase: approximate month, what to buy, Category, exact or approximate amount;
  2. a purchase in a future month enters the Month Plan Proposal of that month on its Category; a purchase in a month whose plan is approved asks „Dodać do planu?” and on yes raises the Current Month Plan of the Category;
  3. the month's purchases appear on its „to pay” list next to the Fixed Charges, with two totals („stałe opłaty do zapłaty X · zakupy ok. Y”); on an Irregular Category the purchase shows against Collected instead of raising the plan;
  4. after buying, „Kupione” takes the purchase off the list, optionally linked to one operation of that Category and month;
  5. a purchase not bought in its month stays as overdue at the top of Agenda until moved, marked bought or deleted.

### Secondary
- None. The one candidate (Irregular Categories on Agenda with Collected) was removed in the Socratic round (FR-011); the user picked no other.

### Guardrails
- With no planned purchase, To Spend, balances, Execution, the year plan and the Month report are equal to the grosz to what they are today.
- An Approved Month Plan never changes; a purchase changes the Current Month Plan only after the user's „tak” (ADR-0118).
- Import, category suggestions and the operation dialogs behave as today.
- The MCP connector returns the same fields and amounts as today.
- `user:backup` / `user:restore` carry purchases; snapshots from before the change still restore.

## User Stories

### US-01: What is still to pay in December

- **Given** the December 2026 plan is approved and Kredyt (1 559,66) and Czesne (367,20) are paid while Czynsz (923,07), Ubezpieczenia na życie (135,14), Zajęcia pozalekcyjne (133,70), Telefony, Internet and Streaming are not
- **When** the user opens „Agenda”
- **Then** the paid Fixed Charges are marked paid, the others „do zapłaty”, the To Pay total equals the sum of the plans of the unpaid charges, and the Dashboard tile shows the same total

Before: no view lists paid and unpaid Fixed Charges; the user reads them off the Month Plan and Operations.

### US-02: A washing machine in June

- **Given** no purchase exists and the June 2027 plan is not approved
- **When** the user adds „Pralka, czerwiec 2027, Elektronika i AGD, ok. 2 500”
- **Then** with that Category Running or Even Annual in June 2027 (ADR-0118), the June Proposal shows 2 500 more on Elektronika i AGD with the purchase as its source, the purchase is on June's „to pay” list, and after „Kupione” with the 2 389,00 operation it leaves the list

Before: the app has no record of a future purchase; the June Proposal knows only the Category's Rhythm.

## Scope of Change

### Releases

Three releases and a patch under one PRD, about 9 weeks after hours from 2026-12-01 to the end of February 2027:

- 1.6.1, start of December 2026 (patch): S-59, #277.
- 1.7.0, December 2026, hard date 2026-12-31 (the year turn): F-11 names, Agenda „to pay” for Fixed Charges + simple Dashboard tile, S-50.
- 1.8.0, January 2027: planned purchases (Proposal, „Dodać do planu?” / „Zdjąć z planu?”, „Kupione”, overdue, backup/restore), S-53 Dashboard with one month tile, purchases as ⓘ on the Month Plan.
- 1.9.0, February 2027: F-10 + S-49 Month Plan row, S-51 one name everywhere.

### Agenda: to pay (release 1.7.0) and planned purchases (release 1.8.0)

- [new] FR-001: User can open „Agenda” from the menu and the ⌘K palette and see, for the current month, which Fixed Charges are paid and which are „do zapłaty”, with the To Pay total; a Fixed Charge paid below its plan by more than a threshold percentage shows „zapłacone X · do zapłaty Y” and Y counts in the total, a smaller shortfall counts as paid. The Month Plan badge of a Fixed Charge follows the same reading (ADR-0114); To Spend is unchanged. Priority: must-have
  > Socrates: Counter-argument considered: „Ubezpieczenia na życie (plan 135,14, paid 56,95 for one of two people) would show paid under the To Spend rule while the second payment waits.” Resolution: partial payment shows the rest as waiting; To Spend is unchanged. Follow-up: „Internet 60,97 against 61,00 would show czeka 0,03.” Resolution: a percentage threshold; its value is open (Business Logic).
- [new] FR-002: User can see the To Pay total on a simple Dashboard tile that leads to Agenda. Priority: must-have
  > Socrates: Counter-argument considered: „S-53 rebuilds the Dashboard in January, so a December tile is reworked a month later.” Resolution: kept as a minimal tile in today's layout; S-53 absorbs it (FR-016).
- [new] FR-003: User can add, edit and delete a planned purchase with a month, a description, an expense Category and one amount marked exact or approximate („ok.”). Priority: must-have
  > Socrates: Counter-argument considered: „the Proposal takes one number anyway, so »ok.« computes nothing.” Resolution: kept as a label shown on Agenda and at „Kupione” (plan vs actual); no ranges.
- [new] FR-004: User can see on Agenda the purchase list for later months, any month ahead; a purchase in a year without a Budget is marked „brak budżetu RRRR” and enters the Proposal once that Budget is in execution. Priority: must-have
  > Socrates: Counter-argument considered: „March 2028 has no Budget and no Proposal to enter.” Resolution: no horizon limit; the purchase waits for the Budget.
- [modified] FR-005: User can see the purchases of a month in that month's Month Plan Proposal: on a Running or Even Annual Category the Proposal adds the purchase amount to the Category; on an Irregular Category the plan (Irregular Rate) stays and the purchase shows as an expected bill against Collected („zebrane 1 200 · nadwyżka ok. 1 300”), with To Spend feeling the surplus only at payment, as today. A Fixed Charge takes no purchase: a one-off extra on a bill is typed into the plan of that month, as today (ADR-0118). Priority: must-have
  > Socrates: Counter-argument considered: „Elektronika i AGD is Irregular; adding 2 500 to its plan would count the purchase twice with Collected.” Resolution: on Irregular the purchase is an expected bill against Collected, the plan does not change.
- [modified] FR-006: User can, when adding a purchase to a month with an approved plan, answer „Dodać do planu?”; yes raises the Current Month Plan of the Category (the Approved Month Plan stays); moving a purchase into such a month asks the same; when that purchase is later moved or deleted, Agenda asks „Zdjąć z planu?”; changing the amount of a purchase in the plan asks „Zmienić plan o ±D?” for the difference, and changing its Category asks „Zdjąć z planu?” on the old Category and „Dodać do planu?” on the new one. No question is asked when the month whose plan holds the purchase is past (ADR-0118). Not asked for an Irregular Category (FR-005). Priority: must-have
  > Socrates: Counter-argument considered: „after adding 600 to the plan and deleting or moving the purchase, the plan stays 600 higher.” Resolution: Agenda asks „Zdjąć z planu?”.
- [new] FR-007: User can see the month's purchases on its „to pay” list next to the Fixed Charges, with two totals: „stałe opłaty do zapłaty X · zakupy ok. Y”. Priority: must-have
  > Socrates: Counter-argument considered: „one total mixing exact bills and approximate purchases fakes precision.” Resolution: two totals, on Agenda and on the tile.
- [new] FR-008: User can mark a purchase „Kupione”, optionally linking one operation of that Category and month, chosen from a list that suggests close amounts; „Kupione” before the purchase month moves the purchase to the month of buying (a purchase bought in its own month stays in that month's Proposal), and an overdue purchase offers operations of that Category from its month through the current month (ADR-0118); if the operation is later deleted the purchase stays bought and only loses the link, and a Category change keeps the link. Priority: must-have
  > Socrates: Counter-argument considered: „the linked operation is later deleted or recategorised after Import.” Resolution: the purchase stays bought; the link drops only on deletion.
- [new] FR-009: User can see a purchase not bought in its month as overdue at the top of Agenda and move it to another month, mark it bought or delete it; overdue covers purchases only. Priority: must-have
  > Socrates: Counter-argument considered: „an unpaid Fixed Charge from last month is overdue too.” Resolution: overdue is purchases only; a past month's bills belong to the Month report.
- [modified] FR-010: Administrator can back up and restore planned purchases with `user:backup` / `user:restore` (a new snapshot version, older versions restore with no purchases); rolling back release 1.8.0 never deletes purchases: it refuses with a message while any purchase exists, so 1.8.0 stays a minor version. Priority: must-have
  > Socrates: Counter-argument considered: „by the CHANGELOG rules a rollback that loses data is a major version; rolling back 1.8.0 would drop the purchases.” Resolution: the rollback refuses while any purchase exists.
- [removed] FR-011: Irregular Categories on Agenda with Collected in an expected month — the app has no dates for Irregular bills; a purchase in the Irregular Category (e.g. „Prąd, marzec, ok. 600”) does the same through FR-005. Moved to Non-Goals.
  > Socrates: Counter-argument considered: „the app does not know in which month a Prąd bill is expected; a purchase does exactly this.” Resolution: removed.

### UX fixes carried in

Restated from GitHub issues on 2026-11-30: their source, the UX review of 2026-11-21 and the earlier draft `prd-v4.md`, was removed on 2026-11-28, and the issues are the only record.

- **F-11 #309** (documents): the glossary records one Polish UI name per concept: executed amount, remainder, plan, income, budget phase, Own Transfer, Capital Movement, Spendable Liquidity, Total funds caption, Set-aside, Fixed Charge, Counterparty, going to the Budget; including „Faktycznie” or „Wydane” for the actual amount of the month.
- **S-50 #311**: in a Month Plan Proposal Enter moves to the next field; the user sees where proposed amounts come from (an ⓘ or once per Rhythm group) and the deadline „zatwierdź do 31.12, 23:59”; approval only by clicking „Zatwierdź” in a sticky bar showing the live To Spend.
- **S-59 #320**: two-factor and passkey sections in Polish; no keyboard hints in the phone menu; Budget table headers that do not run into each other; „Usuń konto” in Settings says it deletes the login account and all its data, not a bank Account.
- **#277**: dialogs (and likely sheets and notifications) respect the reduced-motion setting per Atrament; browser tests run with reduced motion and no longer wait extra for animations.
- **S-53 #314**: Dashboard shows the month first: planned income / expenses / balance as one line, Accounts and Term Deposits above the budget block on a phone, notice cards with full labels, a captioned number in the narrow table, a To Spend tile that explains itself, opens the Month Plan and says why it is absent without a plan, „as of” stated once; the Dashboard still shows the current calendar year. Must not lose a notice's link to its filtered place (ADR-0050).
- **F-10 #308** (documents, a new ADR changing ADR-0060): what a Month Plan row shows: „Zostało” for Running and Even Annual (today's deviation with the sign flipped, „ponad o X” over plan), how an Even Annual month overrun shows when the year is not over plan, the year caption as the Budget's Available Limit instead of Year after the Month, whether Year after the Month stays anywhere, the approved amount as a marker at „Plan” instead of its own column, a new Polish name for Month Remaining instead of „Pozostało w miesiącu”. Decided in ADR-0119.
- **S-49 #310**: the Month Plan row as decided in F-10 („Artykuły spożywcze” reads „Zostało 1 388,57” instead of a green −1 388,57), „do zapłaty X” on a Fixed Charge, „z zebranych X” for how much of a bill Collected covered on an Irregular row, no separate „Zatwierdzony” column, section totals for plan and actual with the Year after the Month line, the To Spend formula with its amounts, column meaning by click or tap. Every amount equals today's reading to the grosz.
- **S-51 #312**: one name per concept (from F-11) in every view and confirmation message, the Import preview included, while Import behaves as today; the MCP connector keeps returning the same fields.

- [modified] FR-012: User meets one Polish name per concept in every view and message (F-11 in 1.7.0 decides the names, recorded in ADR-0116; S-51 in 1.9.0 renames every view, Agenda included). Agenda is built on today's names. Priority: must-have
  > Socrates: Counter-argument considered: „between F-11 in December and S-51 in February Agenda would speak new names and the rest old ones.” Resolution: Agenda uses today's names; S-51 renames everything at once.
- [modified] FR-013: User can fill a Month Plan Proposal with Enter moving between fields, see where each proposed amount comes from, and approve only through a sticky „Zatwierdź” bar with the live To Spend (S-50, release 1.7.0; purchases join the „where from” hint in 1.8.0). Priority: must-have
  > Socrates: Counter-argument considered: „the »where from« hint will not know purchases until 1.8.0.” Resolution: stays in December; Enter and the bar protect the December and January approvals; purchases are added to the hint in January.
- [modified] FR-014: User reads the security sections in Polish, a phone menu without keyboard hints, readable Budget headers and a clear „Usuń konto” (S-59). Shipped as patch 1.6.1 at the start of December. Priority: must-have
  > Socrates: Counter-argument considered: „these are fixes, not features; by the versioning rules they can ship now as a patch.” Resolution: patch 1.6.1, still part of this milestone.
- [modified] FR-015: User with reduced motion set sees dialogs close without animation, and the browser tests no longer wait extra for animations (#277). Shipped as patch 1.6.1. Priority: must-have
  > Socrates: Counter-argument considered: as FR-014. Resolution: patch 1.6.1.
- [modified] FR-016: User sees the month first on the Dashboard with full notice labels and one month tile: „Do wydania X” (to the Month Plan) and „Stałe opłaty do zapłaty Y, zakupy ok. Z” (to Agenda), replacing the FR-002 tile (S-53, release 1.8.0). Priority: must-have
  > Socrates: Counter-argument considered: „Agenda's »waiting« tile and S-53's To Spend tile are two tiles about the same month.” Resolution: one month tile.
- [modified] FR-017: User reads a Month Plan row with „Zostało”, without extra columns, with section totals and the To Spend formula (F-10, ADR-0119, S-49, release 1.9.0); in 1.8.0 the Month Plan shows purchases only as an ⓘ at the Category amount, without changing the row layout. Priority: must-have
  > Socrates: Counter-argument considered: „from January the row also shows purchases, so rebuilding it in February is double work.” Resolution: January shows purchases minimally (ⓘ); February rebuilds the row once, purchases included.

### Preserved

- [preserved] FR-018: User sees To Spend, balances, Execution, the year plan, the Month report and the MCP connector's fields and amounts equal to the grosz to today when there is no planned purchase. Priority: must-have
  > Socrates: Counter-argument considered: „the MCP connector also reads the Month Plan and To Spend and is not listed.” Resolution: added; Agenda in MCP is for later.
- [preserved] FR-019: User imports statements and enters operations exactly as today: Import, category suggestions and the operation dialogs do not change behaviour and say nothing about purchases. Priority: must-have
  > Socrates: Counter-argument considered: „Import sees 2 389 in Elektronika i AGD in June and stays silent while the washing machine waits.” Resolution: Import stays silent; overdue reminds of the purchase.
- [preserved] FR-020: Administrator can restore a snapshot made before this change. Priority: must-have
  > Socrates: Counter-argument considered: „a 1.8.0 snapshot with purchases is refused by 1.7.0 after a rollback.” Resolution: accepted as rare; a rollback uses the whole-database backup and `user:restore` refuses a newer version with a clear message, as today.

Left out of this milestone, for later: S-52 #313 (explanations by one rule on Budget, Dashboard, Reports), S-54 #315 and S-55 #316 (amounts, Accounts and Term Deposits link to operations), S-56 #317 (report links), S-57 #318 (year change stays on the Month Plan; changes ADR-0087), S-58 #319 (the month travels between views).

## Constraints & Compatibility

- **Glossary first.** ADR-0104 removed Agenda, Cash Expectation and Settlement candidate; „Forecast”, „Schedule”, „due date” and „a Category with a due month” are _Avoid_. Step 1 starts with a new glossary entry (Agenda, To Pay) and a new ADR; step 2 with an entry for the planned purchase and an ADR for its effect on the Proposal and on Irregular Categories. The old ADRs 0017–0022 stay superseded.
- **Data.** Existing data does not change; purchases are new records. Rolling back release 1.8.0 refuses while any purchase exists (FR-010).
- **Snapshots.** `user:backup` gets a new snapshot version carrying purchases, restored with their Category and optional operation; older versions restore with no purchases; a newer snapshot is refused by older code with a clear message.
- **MCP connector.** Same tools, fields and amounts; Agenda in MCP is not part of this change.
- **Import and operation dialogs.** No change in behaviour or copy about purchases.
- **UI.** Atrament design system: tokens only; every Agenda state on its design-system preview page and under the UI check.
- **Versioning.** 1.6.1 is a patch (fixes only); 1.7.0, 1.8.0 and 1.9.0 are minor versions under the CHANGELOG rules.
- **Preserved behavior.** With no planned purchase every amount the app shows today is unchanged to the grosz (FR-018); Import, category suggestions and the operation dialogs unchanged (FR-019); snapshots from before the change restore (FR-020); an Approved Month Plan never changes.
- **Timeline acknowledgment.** Acknowledged on 2026-11-30: a 9-week milestone in releases of at most three weeks each requires sustained dedication; the user chose the three-step split with the UX fixes added and accepted it. The hard deadline 2026-12-31 applies to release 1.7.0 only.

### Non-functional requirements

- The To Pay totals on Agenda and on the Dashboard tile are equal to the grosz to the sum of the To Pay amounts by the rule above, in every place they appear.
- With no planned purchase, every amount the app shows today (To Spend, balances, Execution, year plan, Month report, MCP answers) is unchanged to the grosz.
- Adding, editing and moving a purchase and „Kupione” can be done by keyboard alone with a visible focus; with „reduce motion” set, nothing animates on closing.
- Agenda meets the app's existing speed and phone thresholds; no new targets.

## Business Logic Changes

A Fixed Charge is „do zapłaty” while the operations of the month have paid less than its plan by more than 10% of the plan; a planned purchase waits in its month, and the Month Plan Proposal adds it to its Category, except on an Irregular Category, where it becomes an expected bill against Collected.

- **Paid / To Pay (new rule).** Inputs the user sees: the Fixed Charge's plan for the month (Current Month Plan, or the Proposal before approval) and the operations of that Category dated in the month. Output: paid, or „zapłacone X · do zapłaty Y” where Y = plan − max(0, paid) when the shortfall is more than 10% of the plan; a smaller shortfall counts as paid (formula and edge cases: ADR-0114). It is a reading on Agenda and its tile, and the Month Plan badge of a Fixed Charge follows the same reading (ADR-0114); To Spend is unchanged and keeps its own rule (a Fixed Charge counts the actual amount after the first positive operation), so the two readings differ on purpose for a partly paid charge.
- **Purchase in the Proposal (modified rule).** Current rule: the Month Plan Proposal is written per Category from its Rhythm. Change: the amounts of the month's planned purchases, bought or not, are added to their Running or Even Annual Category in that Proposal; a Fixed Charge takes no purchase. A Running Proposal copies the source month's amount minus the purchases that amount contains, never below 0, so a one-off purchase does not return in later months (ADR-0118). On an Irregular Category the Proposal stays the Irregular Rate and the purchase is shown as an expected bill: Collected, the purchase amount and the surplus over Collected; To Spend feels the surplus only when the bill is paid, as today. In a month whose plan is approved nothing changes without the user's „Dodać do planu?”; moving or deleting such a purchase asks „Zdjąć z planu?”, changing its amount asks „Zmienić plan o ±D?” and changing its Category asks both questions.
- **Totals.** The „to pay” list shows two totals: To Pay of the bills (exact) and the month's purchases not yet bought („ok.” when any is approximate).
- **Overdue.** A purchase not marked bought after its month ends is overdue until moved, bought or deleted; the next month's Proposal ignores it until it is moved.

## Access Control Changes

No access control changes — current model preserved. Accounts are created by the administrator (`user:create`), self-registration is off, each User sees only their own data; 2FA and passkeys available; the MCP connector reads the signed-in User's data only. Planned purchases are private per User like every other record.

## Non-Goals

- **No receivables or expected income.** Agenda holds spending only: no „someone will pay me back”, no expected inflows (issue #343 stays separate).
- **No recurring purchases.** A planned purchase is one-off; anything that returns every month or year is a Category's Rhythm.
- **No change to Fixed Charges.** Agenda adds no field to a Category (payment day, Account) and does not change the To Spend rule for a Fixed Charge; To Pay is a reading of existing data.
- **No Irregular Categories on Agenda without a purchase** (FR-011 removed in the Socratic round).
- **No Agenda in the MCP connector** in this change; the connector keeps its tools and fields (FR-018).
- **No change to Import** for purchases: Import does not settle or mention them (FR-019).
- **The rest of M-6 stays for later:** S-52 #313, S-54 #315, S-55 #316, S-56 #317, S-57 #318, S-58 #319.

Not ticked by the user as non-goals, though outside the FRs: dates and a balance forecast over time (#342), a Term Deposit maturity calendar (#307).

## Open Questions

1. **F-11: „Faktycznie” or „Wydane” for the actual amount of the month, and the other names of the consistency list?** — Owner: user. By: release 1.7.0 (2026-12-31). Resolved on 2026-12-01: „Faktycznie” for the actual amount of the month in both sections; the other names of the list are in ADR-0116.
2. **F-10: the new Polish name for Month Remaining, how an Even Annual month overrun shows, whether Year after the Month stays?** — Owner: user. By: release 1.9.0 (February 2027). Resolved on 2026-12-14: „pozostałość miesiąca”; an Even Annual month overrun within the year reads „ponad o X” without colour; Year after the Month stays only in the section total (ADR-0119).
3. **S-50: does Enter in a Proposal amount field approve the plan today?** — Owner: plan (reproduce with a test first). By: release 1.7.0.
4. **Even Annual purchase: the Proposal adds the purchase to the month; should the year signal („W roku … z …”) also expect it?** — Owner: plan of release 1.8.0. Resolved on 2026-12-03: no; the year signal stays as today and the overrun shows in the purchase month (ADR-0118).
5. **The glossary name of a planned purchase (Polish UI „zakup”, „planowany zakup”), under the _Avoid_ list („due date”, „Schedule”)?** — Owner: user, in the ADR of step 2. Resolved for bills on 2026-11-30: To Pay, „do zapłaty” (ADR-0114); the purchase name stayed open for F-13. Resolved on 2026-12-03: Planned Purchase, Polish UI „zakup” (ADR-0118).
