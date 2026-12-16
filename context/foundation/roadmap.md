---
project: 'Household Treasurer'
version: 6
status: draft
created: 2026-11-02
updated: 2026-12-16
prd_version: 4
main_goal: quality
top_blocker: decisions
milestone_id: agenda-and-views-at-a-glance
milestone_seq: 6
milestone_status: open
---

# Roadmap: Household Treasurer

> Derived from `context/foundation/prd-v4.md` (v4, 2026-11-30) + codebase baseline re-checked in the repo on 2026-11-30.
> Edit-in-place; the next milestone continues this file. Archive only when an independent roadmap replaces it.
> Slices below are listed in dependency order. The "At a glance" table is the index.
> IDs continue the numbering: M-1 is F-01 and S-01…S-10, the abandoned M-2 F-02 and S-11…S-17, M-3 F-03…F-06 and S-18…S-33, M-4 F-07 and S-34…S-38, M-5 F-08, F-09 and S-39…S-48 (in `## Done` and `## Milestone History`). F-10, F-11 and S-49…S-59 were reserved on 2026-11-21 by the GitHub milestone „M-6: Views read at a glance” (issues #308–#320); this milestone keeps those IDs for the UX fixes it takes and starts the new items at F-12 and S-60.

## Milestone

**M-6: Agenda and views read at a glance** — Status: open

- **Intent:** The user sees in one place what is still to pay this month and keeps a list of planned purchases that the Month Plan Proposal reads, while every amount without a purchase stays equal to the grosz; eight UX fixes recorded on 2026-11-21 ship alongside, so the Month Plan, the Dashboard and the names read at a glance.
- **Source materials:** `context/foundation/prd-v4.md` (v4), with `context/foundation/shape-notes.md` (`## Forward: technical roadmap`) for implementation notes.
- **Releases (PRD v4 §Scope of Change):** 1.6.1 patch = S-59, S-60; 1.7.0, hard date 2026-12-31 = F-11, F-12, S-61, S-50; 1.8.0 = F-13, S-62…S-65, S-53; 1.9.0 = F-10, S-49, S-51.
- **Done when:** every F-NN and S-NN below is `done`, release 1.7.0 is on production before 2026-12-31, and the user has walked both steps of the PRD v4 Primary success criterion on production with their own data.
- **Scope anchors:** FR-001…FR-020 (FR-011 removed in the PRD), US-01, US-02.

## Vision recap

The user cannot see in one place what is still to pay this month, and has no place for purchases planned for a later month with an approximate amount. The Month Plan already carries most bills, so Agenda adds what it lacks: which Fixed Charges are paid or still to pay (a reading of existing data, no new entry), and planned purchases that the Proposal of their month adds to their Category, or, on an Irregular Category, shows as an expected bill against Collected. The UX fixes make the Month Plan row, the Dashboard and the Polish names read without explanation.

## North star

**S-61: user opens „Agenda” and sees which Fixed Charges of the month are paid and which are „do zapłaty”, with the To Pay total, also on a Dashboard tile** — the first step of the PRD's Primary criterion and the user's first pain („nie widzę co mam jeszcze do zapłacenia w jednym miejscu”), needs no new data and must be on production before the year turn.

> The north star is the smallest end-to-end slice whose delivery proves the milestone works; it stands as early as its prerequisites allow, because the rest only matters if it does.

## At a glance

| ID   | Change ID                       | Outcome (user can …)                                                                                                   | Prerequisites          | PRD refs                                | Status   |
| ---- | ------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------- | --------------------------------------- | -------- |
| F-11 | one-ui-name-per-concept         | (foundation) the glossary records one Polish UI name per concept (F-11, #309)                                          | —                      | FR-012                                  | done        |
| F-12 | agenda-to-pay-decision          | (foundation) a glossary entry and a new ADR define Agenda and the To Pay reading of a Fixed Charge (10% rule)         | —                      | FR-001, Business Logic Changes          | done |
| F-13 | planned-purchase-decision       | (foundation) a glossary entry and a new ADR define the planned purchase and its effect on the Proposal and on Irregular | F-12                   | FR-005, FR-006, Business Logic Changes  | done        |
| F-10 | month-plan-row-decision         | (foundation) a new ADR changing ADR-0060 decides what a Month Plan row shows, purchases included (F-10, #308)          | F-13                   | FR-017                                  | done        |
| S-61 | agenda-to-pay                   | see in „Agenda” and on a Dashboard tile which Fixed Charges are paid and which are „do zapłaty”, with the total        | F-12                   | US-01, FR-001, FR-002, FR-018           | done        |
| S-59 | security-and-phone-copy-fixes   | read Polish security sections, a phone menu without key hints, readable Budget headers and a clear „Usuń konto”        | —                      | FR-014                                  | done        |
| S-60 | reduced-motion-dialogs          | close dialogs without animation when reduced motion is set; browser tests stop waiting for animations (#277)           | —                      | FR-015                                  | done        |
| S-50 | month-plan-proposal-entry       | fill a Proposal with Enter between fields, see where amounts come from, approve only in a sticky bar with To Spend     | —                      | FR-013                                  | done        |
| S-62 | planned-purchase-list           | add, edit and delete planned purchases, see them by month and on the month's „to pay” list with two totals            | F-13, S-61             | US-02, FR-003, FR-004, FR-007, FR-010, FR-020 | done |
| S-63 | purchase-in-month-plan-proposal | see a month's purchases in its Proposal on their Category, or against Collected on an Irregular Category               | S-62                   | US-02, FR-005, FR-013, FR-017, FR-018   | proposed |
| S-64 | purchase-in-approved-plan       | answer „Dodać do planu?” / „Zdjąć z planu?” for a purchase in a month whose plan is approved                            | S-63                   | FR-006, FR-018                          | proposed |
| S-65 | purchase-bought-and-overdue     | mark a purchase „Kupione” with an optional operation, and handle purchases left overdue                                | S-62                   | US-02, FR-008, FR-009, FR-019           | proposed |
| S-53 | dashboard-month-first           | see the month first on the Dashboard with full notice labels and one month tile for To Spend and To Pay                | S-61, S-62             | FR-016                                  | proposed |
| S-49 | month-plan-row-at-a-glance      | read a Month Plan row as ADR-0119 has it: „Zostało” in words, section totals, the To Spend formula (S-49, #310)        | F-10, S-63             | FR-017                                  | proposed |
| S-51 | one-name-everywhere             | meet one Polish name per concept in every view and message, Agenda and the Import preview included (S-51, #312)        | F-11, S-49, S-53, S-65 | FR-012                                  | proposed |

## Streams

Navigation aid — groups items that share a Prerequisites chain. Canonical ordering still lives in the dependency graph below; this table is the proposed reading order across parallel tracks.

| Stream | Theme                    | Chain                                                   | Note                                                                                                                              |
| ------ | ------------------------ | ------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------- |
| A      | To pay (1.7.0)           | `F-12` → `S-61`                                         | The north star; with the quality goal the ADR comes first, and the hard date 2026-12-31 applies here.                             |
| B      | Planned purchases (1.8.0) | `F-13` → `S-62` → `S-63` → `S-64` · `S-65` → `S-53`    | Joins Stream A at `F-12` (the Agenda term) and `S-61` (the „to pay” list); `S-64` and `S-65` run in parallel after their parents. |
| C      | Month Plan row (1.9.0)   | `F-10` → `S-49`                                         | Joins Stream B at `F-13` and `S-63`, so the row is rebuilt once with purchases in it.                                             |
| D      | Names                    | `F-11` → `S-51`                                         | `F-11` can start now; `S-51` closes the milestone after `S-49`, `S-53` and `S-65`, so every view is renamed once.                 |
| E      | Fixes now                | `S-59` · `S-60` · `S-50`                                | No prerequisites: `S-59` and `S-60` are patch 1.6.1, `S-50` protects the December and January plan approvals.                     |

## Baseline

What's already in place in the codebase as of `2026-11-30` (re-checked in the repo, user-confirmed; replaces the 2026-11-18 state from M-5).
Foundations below assume these are present and do NOT re-scaffold them.

- **Frontend:** present — Inertia/Vue pages, Dashboard with tiles and notices, Month Plan with groups; no Agenda page and no purchase UI; `resources/css/app.css` has no reduced-motion rule (#277).
- **Backend / API:** present — the Month Plan Proposal from Rhythms (`app/Support/MonthPlanProposal.php`), To Spend with a Fixed Charge at plan until its first positive operation (`app/Support/ToSpendCalculator.php:84`), Collected (`app/Support/CollectedCalculator.php`), Dashboard notices.
- **Data:** present — PostgreSQL, snapshot version 13 (`app/Actions/BackupUserData.php:20`); no record of a planned purchase.
- **Auth:** present — Fortify, 2FA, passkeys, policies in `app/Policies`; Passport for the MCP connector.
- **Deploy / infra:** partial — manual `scripts/deploy.sh` with a database copy; CI runs `composer ci:check` on PostgreSQL, Sloppy and the E2E gate (S-44); Playwright runs with `reducedMotion: 'reduce'` and the default assertion timeout since S-60 (ADR-0115, #277).
- **Observability:** present — Bugsink through `sentry/sentry-laravel` (S-45).

## Foundations

### F-11: One Polish UI name per concept

- **Outcome:** (foundation) the glossary records one Polish UI name for each concept on the F-11 list (executed amount, remainder, plan, income, budget phase, Own Transfer, Capital Movement, Spendable Liquidity, Total funds caption, Set-aside, Fixed Charge, Counterparty, going to the Budget), including „Faktycznie” or „Wydane” for the actual amount of the month.
- **Change ID:** one-ui-name-per-concept
- **PRD refs:** FR-012
- **Unlocks:** S-51; names for every new Agenda label after S-51.
- **Prerequisites:** —
- **Parallel with:** F-12, F-13, F-10, S-61, S-59, S-60, S-50, S-62, S-63, S-64, S-65, S-53, S-49
- **Blockers:** —
- **Unknowns:**
  - Resolved 2026-12-01: „Faktycznie” for the actual amount of the month; the other names on the list are in ADR-0116 (PRD Open Question 1).
- **Risk:** Documents only; it ships in 1.7.0 but changes no view, because Agenda is built on today's names and S-51 renames everything at once (FR-012).
- **Status:** done

### F-12: Agenda and To Pay

- **Outcome:** (foundation) a new glossary entry and a new ADR define Agenda and the To Pay reading of a Fixed Charge (ADR-0114): „do zapłaty” while the operations of the month have paid less than its plan by more than 10% of the plan, as a reading separate from the To Spend rule, which the Month Plan badge of a Fixed Charge follows too; ADR 0017–0022 stay superseded.
- **Change ID:** agenda-to-pay-decision
- **PRD refs:** FR-001, Business Logic Changes
- **Unlocks:** S-61; F-13 (the Agenda term it extends).
- **Prerequisites:** —
- **Parallel with:** F-11, S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:**
  - Resolved 2026-11-30: the glossary name is To Pay, „do zapłaty” (ADR-0114; PRD Open Question 5).
- **Risk:** AGENTS.md requires the glossary entry and ADR before code because ADR-0104 removed Agenda; a rule written straight into code would also let the two readings of a partly paid Fixed Charge (Agenda vs To Spend) drift apart unnoticed.
- **Status:** done

### F-13: Planned purchase

- **Outcome:** (foundation) a new glossary entry and a new ADR define the planned purchase (month, description, expense Category, amount exact or „ok.”), how the Proposal adds it to a Running or Even Annual Category, how it shows as an expected bill against Collected on an Irregular Category, the „Dodać do planu?” / „Zdjąć z planu?” rule for an approved month, „Kupione” and overdue.
- **Change ID:** planned-purchase-decision
- **PRD refs:** FR-005, FR-006, Business Logic Changes
- **Unlocks:** S-62, S-63, S-64, S-65; F-10 (how a purchase shows in the row).
- **Prerequisites:** F-12
- **Parallel with:** F-11, S-61, S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:**
  - The glossary name of a planned purchase („zakup”, „planowany zakup”) (PRD Open Question 5). — Owner: user. Block: no (this is the content of the decision). Resolved on 2026-12-03: Planned Purchase, „zakup” (ADR-0118).
  - Should the Even Annual year signal („W roku … z …”) also expect a purchase the Proposal adds to the month (PRD Open Question 4)? — Owner: user, in this ADR. Block: no. Resolved on 2026-12-03: no (ADR-0118).
- **Risk:** It changes the Proposal rule that every Month Plan reads; deciding the Irregular case and the approved-plan question here keeps S-63 and S-64 from settling them differently in two plans.
- **Status:** done

### F-10: What a Month Plan row shows

- **Outcome:** (foundation) a new ADR changing ADR-0060 (ADR-0119) decides what a Month Plan row shows: „Zostało” for Running and Even Annual („ponad o X” over plan), how an Even Annual month overrun shows, the year caption as the Budget's Available Limit, whether Year after the Month stays anywhere, the approved amount as a marker at „Plan”, a new Polish name for Month Remaining, and how a purchase shows in the row.
- **Change ID:** month-plan-row-decision
- **PRD refs:** FR-017
- **Unlocks:** S-49
- **Prerequisites:** F-13
- **Parallel with:** F-11, S-61, S-59, S-60, S-50, S-62, S-63, S-64, S-65, S-53
- **Blockers:** —
- **Unknowns:**
  - Resolved 2026-12-14: Month Remaining is „pozostałość miesiąca”, an Even Annual month overrun within the year reads „ponad o X” without colour, Year after the Month stays only in the section total (ADR-0119; PRD Open Question 2).
- **Risk:** Waits for F-13 so the row is decided once with purchases in it (FR-017 Socratic); decided earlier, S-49 would rebuild a row that the January ⓘ already changed.
- **Status:** done

## Slices

### S-61: To pay this month

- **Outcome:** user opens „Agenda” from the menu and the ⌘K palette and sees for the current month which Fixed Charges are paid and which are „do zapłaty” („zapłacone X · do zapłaty Y” for a shortfall over 10%), with the To Pay total, and the same total on a simple Dashboard tile that leads to Agenda; the Month Plan badge of a Fixed Charge follows To Pay (ADR-0114), with To Spend unchanged; every other amount and the MCP connector stay as today
- **Change ID:** agenda-to-pay
- **PRD refs:** US-01, FR-001, FR-002, FR-018
- **Prerequisites:** F-12
- **Parallel with:** F-11, F-13, F-10, S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:** —
- **Risk:** The north star and the hard date of 1.7.0 (2026-12-31); the tile is minimal on purpose because S-53 replaces it in 1.8.0, and the To Pay total must equal the sum of To Pay amounts to the grosz on both surfaces (NFR).
- **Status:** done

### S-59: Security sections, phone menu, Budget headers, „Usuń konto”

- **Outcome:** user reads the two-factor and passkey sections in Polish, a phone menu without keyboard hints, Budget table headers that do not run into each other, and a „Usuń konto” that says it deletes the login account and all its data, not a bank Account
- **Change ID:** security-and-phone-copy-fixes
- **PRD refs:** FR-014
- **Prerequisites:** —
- **Parallel with:** every other item in M-6
- **Blockers:** —
- **Unknowns:** —
- **Risk:** Fixes only, so it ships as patch 1.6.1 under the versioning rules; it must not wait for an Agenda decision.
- **Status:** done

### S-60: Dialogs respect reduced motion

- **Outcome:** user with reduced motion set sees dialogs (and likely sheets and notifications) close without animation per Atrament, and the browser tests run with reduced motion without the extra wait for animations
- **Change ID:** reduced-motion-dialogs
- **PRD refs:** FR-015
- **Prerequisites:** —
- **Parallel with:** every other item in M-6
- **Blockers:** —
- **Unknowns:** —
- **Risk:** Patch 1.6.1; removing the extra wait first would make the E2E gate flaky, so the motion rule lands before the wait comes off (issue #277).
- **Status:** done

### S-50: Proposal entry and the approval bar

- **Outcome:** user fills a Month Plan Proposal with Enter moving to the next field, sees where each proposed amount comes from and the deadline „zatwierdź do 31.12, 23:59”, and approves only by clicking „Zatwierdź” in a sticky bar that shows the live To Spend
- **Change ID:** month-plan-proposal-entry
- **PRD refs:** FR-013
- **Prerequisites:** —
- **Parallel with:** every other item in M-6 except S-63 (which extends its „where from” hint)
- **Blockers:** —
- **Unknowns:**
  - Does Enter in a Proposal amount field approve the plan today (PRD Open Question 3)? — Owner: plan (reproduce with a test first). Block: no.
- **Risk:** In 1.7.0 because it protects the December and January approvals around the year turn; the „where from” hint learns purchases only in S-63.
- **Status:** done

### S-62: Planned purchase list

- **Outcome:** user adds, edits and deletes a planned purchase (month, description, expense Category, amount exact or „ok.”), sees on Agenda the list for later months with no horizon limit („brak budżetu RRRR” in a year without a Budget in execution), and sees a month's purchases on its „to pay” list with two totals („stałe opłaty do zapłaty X · zakupy ok. Y”); backups carry purchases, older snapshots still restore, and rolling back the release refuses while any purchase exists
- **Change ID:** planned-purchase-list
- **PRD refs:** US-02, FR-003, FR-004, FR-007, FR-010, FR-020
- **Prerequisites:** F-13, S-61
- **Parallel with:** F-11, F-10, S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:** —
- **Risk:** The first slice that writes new records, so backup, restore and the refusing rollback come with it rather than later; otherwise a production purchase list could exist that no backup carries.
- **Status:** done

### S-63: Purchases in the Month Plan Proposal

- **Outcome:** user sees a month's purchases in its Proposal: added to a Running or Even Annual Category with the purchase as a source in the „where from” hint, a Running Proposal copying the source month minus the purchases that amount contains (the hint names the subtraction), or on an Irregular Category as an expected bill against Collected („zebrane 1 200 · nadwyżka ok. 1 300”) with the plan unchanged; the Month Plan shows purchases as an ⓘ at the Category amount; with no purchase every amount stays equal to the grosz
- **Change ID:** purchase-in-month-plan-proposal
- **PRD refs:** US-02, FR-005, FR-013, FR-017, FR-018
- **Prerequisites:** S-62
- **Parallel with:** F-11, F-10, S-65, S-53, S-59, S-60
- **Blockers:** —
- **Unknowns:**
  - If F-13 decides the Even Annual year signal expects the purchase, which readings change with it (PRD Open Question 4)? — Owner: plan of this slice. Block: no. Resolved on 2026-12-03: no year signal change (ADR-0118).
- **Risk:** The only modified domain rule in the milestone: a purchase counted on the plan and again against Collected would double the Irregular case, so the amount invariants run on PostgreSQL with and without purchases.
- **Status:** proposed

### S-64: Purchase in a month with an approved plan

- **Outcome:** user adding a purchase to a month whose plan is approved answers „Dodać do planu?”; yes raises the Current Month Plan of the Category (the Approved Month Plan stays) and To Spend falls; moving a purchase into such a month asks the same; moving or deleting that purchase later asks „Zdjąć z planu?”, changing its amount asks „Zmienić plan o ±D?” and changing its Category asks „Zdjąć z planu?” on the old one and „Dodać do planu?” on the new one; not asked when the month holding the purchase is past, and not asked on an Irregular Category
- **Change ID:** purchase-in-approved-plan
- **PRD refs:** FR-006, FR-018
- **Prerequisites:** S-63
- **Parallel with:** F-11, F-10, S-65, S-53, S-49, S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:** —
- **Risk:** The guardrail „an Approved Month Plan never changes” sits here; a „yes” that writes to the approved amount instead of the current one breaks the comparison the Month Plan already shows.
- **Status:** proposed

### S-65: Bought and overdue

- **Outcome:** user marks a purchase „Kupione”, optionally linking one operation of that Category and month from a list that suggests close amounts (deleting the operation later only drops the link); „Kupione” before the purchase month moves the purchase to the month of buying, with a link in that month (and „Zdjąć z planu?” if the former month is approved with it, „Dodać do planu?” if the month of buying is approved), a purchase bought in its own month staying in that month's Proposal, while an overdue purchase offers operations from its month through the current month; a purchase not bought in its month shows as overdue at the top of Agenda until moved, bought or deleted; Import and the operation dialogs stay silent about purchases
- **Change ID:** purchase-bought-and-overdue
- **PRD refs:** US-02, FR-008, FR-009, FR-019
- **Prerequisites:** S-62
- **Parallel with:** F-11, F-10, S-63, S-64, S-53, S-49, S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:** —
- **Risk:** The link touches operations, which Import and the dialogs own; keeping „Kupione” on Agenda only is what keeps FR-019 (Import unchanged) true.
- **Status:** proposed

### S-53: Dashboard with the month first

- **Outcome:** user sees the month first on the Dashboard: planned income / expenses / balance as one line, Accounts and Term Deposits above the budget block on a phone, notice cards with full labels, „as of” stated once, and one month tile with „Do wydania X” (to the Month Plan) and „Stałe opłaty do zapłaty Y, zakupy ok. Z” (to Agenda) replacing the S-61 tile; every notice keeps its link to its filtered place (ADR-0050)
- **Change ID:** dashboard-month-first
- **PRD refs:** FR-016
- **Prerequisites:** S-61, S-62
- **Parallel with:** F-11, F-10, S-63, S-64, S-65, S-49, S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:** —
- **Risk:** Rebuilds the most-visited view; the tile's To Pay total must stay equal to Agenda's, and a notice that loses its link breaks ADR-0050.
- **Status:** proposed

### S-49: A Month Plan row that reads at a glance

- **Outcome:** user reads a Month Plan row as decided in F-10 (ADR-0119): a „Zostało” column in place of „Odchylenie” („Artykuły spożywcze” reads „1 388,57” instead of a green −1 388,57; „ponad o X” over plan, with no colour for an Even Annual month overrun within the year), „do zapłaty X” on a Fixed Charge, „z zebranych X” for the part of a bill Collected covered or „nadwyżka” on an Irregular row, „brakuje X” / „ponad o X” on income; the Available Limit under the name; no separate „Zatwierdzony” column („zatw. X” in the „Plan” cell); purchases in the row („w tym zakupy X”, „nadwyżka ok. Y” on Irregular); section totals for plan and actual with the Year after the Month line; the To Spend formula with its amounts, and column meaning by click or tap; every amount equals today's reading to the grosz
- **Change ID:** month-plan-row-at-a-glance
- **PRD refs:** FR-017
- **Prerequisites:** F-10, S-63
- **Parallel with:** F-11, S-64, S-65, S-53, S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:** —
- **Risk:** Rebuilds the row once, after the January ⓘ (S-63); a layout change must not change a single amount.
- **Status:** proposed

### S-51: One name everywhere

- **Outcome:** user meets the F-11 name for each concept in every view and confirmation message, Agenda and the Import preview included, while Import behaves as today and the MCP connector keeps returning the same fields
- **Change ID:** one-name-everywhere
- **PRD refs:** FR-012
- **Prerequisites:** F-11, S-49, S-53, S-65
- **Parallel with:** S-59, S-60, S-50
- **Blockers:** —
- **Unknowns:** —
- **Risk:** Last on purpose: renaming before S-49 and S-53 rebuild their views would mean renaming twice; copy in tests and E2E selectors changes with it. The names come from ADR-0116: its „Replaces” column is the search list, and the code map in `context/archive/2026-12-01-one-ui-name-per-concept/plan.md` („Code places for S-51”) is the starting point.
- **Status:** proposed

## Backlog Handoff

| Roadmap ID | Change ID                       | Suggested issue title                                                    | Ready for `/10x-plan` | Notes                                              |
| ---------- | ------------------------------- | ------------------------------------------------------------------------ | --------------------- | -------------------------------------------------- |
| F-11       | one-ui-name-per-concept         | Glossary: one Polish name per concept                                    | no                    | Done, archived 2026-12-01; issue #309              |
| F-12       | agenda-to-pay-decision          | Glossary + ADR: Agenda and To Pay of a Fixed Charge                      | no                    | Done, archived 2026-11-30                          |
| F-13       | planned-purchase-decision       | Glossary + ADR: planned purchase and its effect on the Proposal          | no                    | Done, archived 2026-12-03 (ADR-0118); #347       |
| F-10       | month-plan-row-decision         | Glossary + ADR: what a Month Plan row shows                              | no                    | Implemented 2026-12-14 (ADR-0119); #308            |
| S-61       | agenda-to-pay                   | Agenda: Fixed Charges paid and to pay, with a Dashboard tile             | no                    | Done, archived 2026-12-01; issue #299              |
| S-59       | security-and-phone-copy-fixes   | Polish security sections, phone menu, Budget headers, „Usuń konto”       | no                    | Done, archived 2026-11-30; released in 1.6.1       |
| S-60       | reduced-motion-dialogs          | Dialogs respect reduced motion; E2E drops the animation wait             | no                    | Done, archived 2026-11-30; released in 1.6.1       |
| S-50       | month-plan-proposal-entry       | Month Plan proposal: Enter between fields, sticky approval bar           | no                    | Done, archived 2026-12-01; issue #311              |
| S-62       | planned-purchase-list           | Agenda: planned purchase list with backup and restore                    | yes                   | Run `/10x-plan planned-purchase-list`; #347        |
| S-63       | purchase-in-month-plan-proposal | Month Plan Proposal reads planned purchases                              | no                    | After S-62; issue #347                             |
| S-64       | purchase-in-approved-plan       | Agenda: „Dodać do planu?” / „Zdjąć z planu?” in an approved month        | no                    | After S-63; issue #347                             |
| S-65       | purchase-bought-and-overdue     | Agenda: „Kupione” with an operation link, overdue purchases              | no                    | After S-62; issue #347                             |
| S-53       | dashboard-month-first           | Dashboard: the month first, full notice labels, one month tile           | no                    | After S-62; issue #314                             |
| S-49       | month-plan-row-at-a-glance      | Month Plan: „Zostało”, fewer numbers, section totals                     | no                    | After F-10 and S-63; issue #310                    |
| S-51       | one-name-everywhere             | One name per concept in every view and message                           | no                    | Last; issue #312                                   |

This table is the clean handoff to Jira/Linear or any MCP-backed backlog. Include one row for every `F-NN` and `S-NN`. It should be compact enough to copy into issues, but it must not duplicate the detailed roadmap body.

## Open Roadmap Questions

1. **F-11: „Faktycznie” or „Wydane” for the actual amount of the month, and the other names of the consistency list?** — Owner: user. Block: F-11, then S-51 (PRD Open Question 1). Resolved on 2026-12-01: „Faktycznie”; the other names are in ADR-0116.
2. **F-10: the new Polish name for Month Remaining, how an Even Annual month overrun shows, whether Year after the Month stays?** — Owner: user. Block: F-10, then S-49 (PRD Open Question 2). Resolved on 2026-12-14: „pozostałość miesiąca”; an Even Annual month overrun within the year reads „ponad o X” without colour; Year after the Month stays only in the section total (ADR-0119).
3. **S-50: does Enter in a Proposal amount field approve the plan today?** — Owner: plan (reproduce with a test first). Block: no; S-50 (PRD Open Question 3). Resolved on 2026-12-01: it did; since S-50 Enter never approves or saves, in a Proposal or in change mode (ADR-0117).
4. **Even Annual purchase: the Proposal adds the purchase to the month; should the year signal („W roku … z …”) also expect it?** — Owner: plan of release 1.8.0. Block: no; F-13, S-63 (PRD Open Question 4). Resolved on 2026-12-03: no (ADR-0118).
5. **The glossary name of a planned purchase („zakup”, „planowany zakup”), under the _Avoid_ list („due date”, „Schedule”)?** — Owner: user, in the ADR of step 2. Block: F-13 (PRD Open Question 5). Resolved for bills on 2026-11-30: To Pay, „do zapłaty” (ADR-0114). Resolved on 2026-12-03: Planned Purchase, „zakup” (ADR-0118).
6. ~~**The GitHub milestone „M-6: Views read at a glance”.**~~ Resolved 2026-11-30: renamed to „M-6: Agenda and views read at a glance” with #277, #299 and #347 added; S-52 and S-54…S-58 (#313, #315–#319) moved to the new GitHub milestone „Views read at a glance (later)”.
7. **Last deploy before the year turn.** Release 1.7.0 has the hard date 2026-12-31; up to which day to deploy so that production stands on a checked version on 31 December? — Owner: user. Block: no; F-12, S-61, S-50, F-11.
8. **Deploy snapshots without retention** (carried from M-5). `scripts/deploy.sh` writes a `user:backup` of every user before each deploy and nothing deletes them; S-62 makes each snapshot carry purchases too. How many to keep, and prune them in `deploy.sh`? — Owner: user. Block: no; no slice.

## Parked

- **Receivables and expected income** — Why parked: PRD v4 §Non-Goals; Agenda holds spending only (issue #343 stays separate).
- **Recurring purchases** — Why parked: PRD v4 §Non-Goals; anything that returns every month or year is a Category's Rhythm.
- **New Fixed Charge fields (payment day, Account) or a new To Spend rule for a Fixed Charge** — Why parked: PRD v4 §Non-Goals; To Pay is a reading of existing data.
- **Irregular Categories on Agenda without a purchase** — Why parked: PRD v4 §Non-Goals (FR-011 removed; a purchase in the Irregular Category does the same).
- **Agenda in the MCP connector** — Why parked: PRD v4 §Non-Goals; the connector keeps its tools and fields (FR-018).
- **Purchases in Import** (settling or mentioning them) — Why parked: PRD v4 §Non-Goals (FR-019).
- **Rest of the UX review** (GitHub milestone „Views read at a glance (later)”): S-52 #313, S-54 #315, S-55 #316, S-56 #317, S-57 #318, S-58 #319 — Why parked: PRD v4 §Non-Goals; for a later milestone.
- **Liquidity over time (#342) and a Term Deposit maturity calendar (#307)** — Why parked: outside the PRD v4 FRs; not ruled out as non-goals by the user.
- **Automatic deployment, remaining test plan phases** (#340, #341) — Why parked: carried from M-5; deployment stays manual.
- **Year Close and Reserve in code** — Why parked: carried from M-5; never built, a return starts with a new glossary entry and ADR (ADR-0104).

## Milestone History

- **M-1: Kontrola miesiąca bez arkusza** (`month-control-without-spreadsheet`) — closed 2026-11-03. Wszystkie elementy F-01 i S-01 do S-10 mają status `done`; warunek „pełny miesiąc w aplikacji” (kryterium sukcesu PRD) do potwierdzenia w użyciu.
- **M-2: Raporty okresu i wydatki nieregularne** (`period-reports-and-irregular-expenses`) — abandoned 2026-11-08. Zastąpiony przez PRD v3 (`context/foundation/prd-v3.md`), który przebudował zakres: jedna lista kategorii zamiast powiązania 1:1, rytmy zamiast flag, raporty po grupach. Żaden z elementów F-02, S-11…S-17 nie był `done`; zmianę `period-report-by-category` usunięto w sesji shape 2026-11-07.
- **M-3: Jedna lista kategorii, rytmy i raporty** (`category-list-rhythms-reports`) — closed 2026-11-12. Wszystkie elementy F-03…F-06 i S-18…S-33 mają status `done`; kod na produkcji, pary kategorii scalone (S-21), a pięć kroków głównego kryterium sukcesu PRD v3 użytkownik przeszedł na produkcji.
- **M-4: Kategorie przez lata i widoki Atramentu** (`categories-across-years-and-atrament-views`) — closed 2026-11-15. Wszystkie elementy F-07 i S-34…S-38 mają status `done`; kod na produkcji jako v1.5.0 (`budget.kostecki.dev`), a użytkownik porównał kategorię przez lata 2020–2026 w „Latach” i doszedł z niej do panelu kategorii.
- **M-5: Pierwszy pełny cykl na produkcji** (`first-full-cycle-on-production`) — closed 2026-11-20. Wszystkie elementy F-08, F-09 i S-39…S-48 mają status `done`; kod na produkcji jako v1.6.0, a S-48 sprawdził zmiany przełomu roku i konektor MCP na danych użytkownika. Dwa warunki „Done when” zależne od kalendarza zostają do potwierdzenia w użyciu (decyzja użytkownika 2026-11-20): plan stycznia 2027 zatwierdzony bez ręcznych poprawek po przełomie i lista tarć z grudnia i stycznia (MS-10), z której wynika wybór funkcji.

## Done

(Wpisy dodaje `/10x-archive`.)

- **F-01: (foundation) nowy ADR zastąpił ADR-0024 w części o „drugim budżecie miesięcznym”, a nowe terminy oraz progi powiadomień o wadze `warning` są w `context/foundation/glossary.md`.** — Archived 2026-11-02 → `context/archive/2026-11-02-month-plan-domain-decisions/`. Lesson: —.
- **S-01: użytkownik może zobaczyć propozycję planu, poprawić ją, zatwierdzić i odczytać „do wydania”** — Archived 2026-11-02 → `context/archive/2026-11-02-month-plan-and-to-spend/`. Lesson: —.
- **S-02: użytkownik może wpisać w planie kwotę „odkładam / dobieram” i zobaczyć jej wpływ na „do wydania”** — Archived 2026-11-02 → `context/archive/2026-11-02-set-aside-and-draw/`. Lesson: —.
- **S-03: użytkownik może zmienić zatwierdzony plan w trakcie miesiąca** — Archived 2026-11-02 → `context/archive/2026-11-02-approved-plan-changes/`. Lesson: —.
- **S-04: użytkownik może zobaczyć plan i faktyczną kwotę każdej pozycji oraz kategorie jednorazowe** — Archived 2026-11-02 → `context/archive/2026-11-02-month-items-plan-vs-actual/`. Lesson: —.
- **S-05: użytkownik może zobaczyć tempo wydatków względem upływu dni miesiąca** — Archived 2026-11-03 → `context/archive/2026-11-03-month-spending-pace/`. Lesson: —.
- **S-06: użytkownik może odczytać „do wydania” na Dashboardzie i stronie Budżet, także w miesiącu bez planu** — Archived 2026-11-02 → `context/archive/2026-11-02-to-spend-replaces-remaining/`. Lesson: —.
- **S-07: użytkownik może zobaczyć na Dashboardzie powiadomienia związane z planem miesiąca** — Archived 2026-11-03 → `context/archive/2026-11-03-month-plan-notices/`. Lesson: —.
- **S-08: użytkownik może zobaczyć przy operacji i w podglądzie Importu ostrzeżenia liczone z planu** — Archived 2026-11-03 → `context/archive/2026-11-02-plan-based-entry-warnings/`. Lesson: —.
- **S-09: użytkownik może zobaczyć podsumowanie miesiąca, w tym odkładanie zamierzone i realne** — Archived 2026-11-03 → `context/archive/2026-11-03-month-summary/`. Lesson: —.
- **S-10: użytkownik może porównać plany miesięcy z budżetem rocznym** — Archived 2026-11-03 → `context/archive/2026-11-03-month-plans-vs-year/`. Lesson: —.
- **F-03: (foundation) nowy ADR zastępuje ADR-0014 i zmienia ADR-0016 i ADR-0034, a wpisy w `context/foundation/glossary.md` opisują kategorię przez lata (bez terminu _Avoid_ „a Category identity that spans years”), grupę kategorii, archiwum globalne i regułę migracji (nazwa + typ → jedna kategoria listy).** — Archived 2026-11-09 → `context/archive/2026-11-09-category-list-domain-decisions/`. Lesson: —.
- **F-04: (foundation) wdrożenie robi kopię bazy przed migracją, przywrócenie z niej jest raz sprawdzone na kopii lokalnej, a reguły migracji danych, tożsamości kategorii i konwersji starszego snapshotu (poprawki 1 i 2 z health-check) ładują się agentowi z `.ai/rules`.** — Archived 2026-11-09 → `context/archive/2026-11-09-safe-first-data-migration/`. Lesson: —.
- **S-18: użytkownik może otworzyć „Kategorie” i zobaczyć jedną listę kategorii przez lata z sekcją archiwum, a budżet 2026, ~1 000 operacji, Budżet roczny, plan miesiąca, Import i `user:backup` / `user:restore` działają na tej liście bez ręcznej pracy i bez zmiany kwot** — Archived 2026-11-10 → `context/archive/2026-11-09-category-list-after-migration/`. Lesson: —.
- **F-05: (foundation) nowy ADR zmienia ADR-0024 i ADR-0033: cztery rytmy zastępują flagi, mapowanie flag na rytm przy migracji jest ustalone, a wpisy w `context/foundation/glossary.md` nazywają stawkę i „zebrane” (po polsku i angielsku), regułę „do wydania” dla wydatku nieregularnego i przejście zebranego przez 31 grudnia.** — Archived 2026-11-10 → `context/archive/2026-11-09-rhythm-and-irregular-decisions/`. Lesson: —.
- **S-19: użytkownik może utworzyć kategorię i edytować jej nazwę, ikonę, kolor, kolejność, typ i opis, zarchiwizować ją i przywrócić; archiwalna znika z wyboru w operacjach i planie, a na istniejącej operacji zostaje widoczna w selektorze** — Archived 2026-11-10 → `context/archive/2026-11-10-category-edit-and-archive/`. Lesson: —.
- **S-20: użytkownik może utworzyć nowy budżet, który bierze aktywne kategorie z listy i podpowiada kwoty planu z planu aktualnego poprzedniego roku** — Archived 2026-11-10 → `context/archive/2026-11-10-new-budget-from-category-list/`. Lesson: —.
- **S-22: użytkownik może utworzyć, nazwać, uporządkować i usunąć grupę (przychodów albo wydatków), przypisać do niej kategorie i widzieć kategorie w grupach z sumą grupy w „Kategoriach”, w Budżecie rocznym i w selektorze kategorii operacji** — Archived 2026-11-10 → `context/archive/2026-11-10-category-groups/`. Lesson: —.
- **S-28: użytkownik może otworzyć „Raporty”, wybrać miesiąc albo rok i zobaczyć przychody, wydatki, wynik oraz grupy z rozwinięciem do kategorii, z kwotą i udziałem % wydatków, jako wykres i tabelę** — Archived 2026-11-10 → `context/archive/2026-11-10-period-report-by-group/`. Lesson: —.
- **S-24: użytkownik może zobaczyć rytm nadany istniejącym kategoriom z dzisiejszych flag, poprawić go, a propozycja planu miesiąca liczy kwotę z rytmu (stała opłata, bieżąca, równomierna roczna z odczytem „zostało X na Y mies.”)** — Archived 2026-11-10 → `context/archive/2026-11-10-category-rhythm/`. Lesson: —.
- **S-29: użytkownik może porównać okres raportu z tym samym okresem rok wcześniej (kwota, różnica) na tej samej kategorii listy** — Archived 2026-11-11 → `context/archive/2026-11-11-year-over-year-report/`. Lesson: —.
- **S-26: użytkownik może oznaczyć kategorię jako nieregularną i podać zebrane startowe, widzieć w planie miesiąca i w Podsumowaniu miesiąca stawkę oraz „zebrane”, a rachunek zużywa zebrane i obniża „do wydania” tylko o nadwyżkę; „odkładam / dobieram” działa jak dotąd** — Archived 2026-11-11 → `context/archive/2026-11-11-irregular-expense-collected/`. Lesson: —.
- **S-27: użytkownik może zobaczyć w nowym budżecie zebrane startowe kategorii nieregularnej przeniesione ze stanu na 31 grudnia, a stawka nowego roku wynika z nowego planu rocznego** — Archived 2026-11-11 → `context/archive/2026-11-11-collected-carry-over-new-year/`. Lesson: —.
- **S-30: użytkownik może zobaczyć kwoty grup i kategorii w kolejnych miesiącach roku, domyślnie po grupach** — Archived 2026-11-11 → `context/archive/2026-11-11-report-trend-by-month/`. Lesson: —.
- **S-21: użytkownik może scalić dwie kategorie listy w jedną po podglądzie liczb (ile operacji, jakie plany), a operacje, plany i zebrane przechodzą na kategorię docelową.** — Archived 2026-11-11 → `context/archive/2026-11-11-category-merge/`. Lesson: —. Scalenie par na produkcji po F-06 i wdrożeniu.
- **S-31: użytkownik może przejść z kategorii w raporcie do jej operacji w wybranym okresie** — Archived 2026-11-12 → `context/archive/2026-11-12-report-to-operations/`. Lesson: —.
- **S-25: użytkownik może zobaczyć w planie miesiąca kategorie w zwijanych grupach z sumą grupy i kategorie bez grupy osobno, a przekroczenie kategorii widać też na wierszu zwiniętej grupy** — Archived 2026-11-12 → `context/archive/2026-11-12-month-plan-groups/`. Lesson: —.
- **F-06: (foundation) `user:restore` wczytuje snapshot także na użytkownika z danymi: id konta w tożsamości importu idzie przez mapę kont, a digest jest liczony od nowa (ADR-0080).** — Archived 2026-11-12 → `context/archive/2026-11-12-restore-import-identity-accounts/`. Lesson: —.
- **S-32: użytkownik może wybrać okres raportu „ostatnie 12 miesięcy”** — Archived 2026-11-12 → `context/archive/2026-11-12-rolling-twelve-month-report/`. Lesson: —.
- **S-33: użytkownik może ustawić domyślny procent planowanych przychodów, który propozycja planu wpisuje jako „odkładam”** — Archived 2026-11-12 → `context/archive/2026-11-12-default-set-aside-percent/`. Lesson: —.
- **S-23: użytkownik może importować operacje z podpowiedziami wskazującymi kategorię listy, trafnymi co najmniej tak jak przed zmianą** — Archived 2026-11-12 → `context/archive/2026-11-12-import-suggestions-on-category-list/`. Lesson: —.
- **S-37: użytkownik może przeglądać „Kategorie” w zakładkach Wydatki, Przychody i Archiwum z licznikami, szukać po nazwie i opisie, filtrować wydatki po rytmie i widzieć lata w budżecie jako pasek komórek** — Archived 2026-11-14 → `context/archive/2026-11-14-categories-tabs-and-filters/`. Lesson: —.
- **F-07: (foundation) ADR opisuje piątą pozycję okresu „Lata”, ranking z panelem kategorii w miejsce wykresu słupkowego i kolory wykresów (ADR-0097), a słownik nazywa nowy odczyt** — Archived 2026-11-14 → `context/archive/2026-11-14-report-redesign-decisions/`. Lesson: —.
- **S-38: użytkownik może zobaczyć w menu „Rok budżetu”, który rok jest bieżący, a który jest szkicem, z latami w grupach Ostatnie i Starsze i podpisem „szkic z planem roku N−1” przy „Dodaj rok N”** — Archived 2026-11-14 → `context/archive/2026-11-14-budget-year-menu-state/`. Lesson: —.
- **S-34: użytkownik może otworzyć Raporty → „Lata” i porównać każdą kategorię i grupę w latach 2020–2026, licząc każdy rok do tego samego dnia albo w pełnych latach, ze zmianą od 2020 i mini-wykresem, dla wydatków i przychodów** — Archived 2026-11-14 → `context/archive/2026-11-14-report-categories-across-years/`. Lesson: —.
- **S-35: użytkownik może zobaczyć raport roku jako listę kategorii od największych z paskiem udziału i różnicą do poprzedniego roku, przełączyć na grupy i otworzyć panel jednej kategorii z kwotą 2026 i 2025, różnicą, udziałem, miesiącami roku i przejściem do Operacji** — Archived 2026-11-14 → `context/archive/2026-11-14-report-ranking-and-category-panel/`. Lesson: —.
- **S-36: użytkownik może kliknąć kategorię w tabeli „Lata” i zobaczyć w panelu kategorii Raportu zakładkę „Lata” z jej latami 2020–2026** — Archived 2026-11-14 → `context/archive/2026-11-14-report-panel-years-tab/`. Lesson: —.
- **S-46: użytkownik i agent czytają słownik i ADR bez pułapek: dwa ADR 0008 mają osobne numery z poprawionymi odnośnikami, a Year Close, Reserve, Earmark, Agenda i Cash Expectation są w słowniku oznaczone jako „nie w kodzie” albo usunięte** — Archived 2026-11-19 → `context/archive/2026-11-19-docs-match-code/`. Lesson: —.
- **F-09: (foundation) `test-plan.md` odpowiada stanowi repo: faza 1 zamknięta z odnośnikiem do archiwum, fazy 2–5 bez odwołań do porzuconego M-2, z miejscem na testy przełomu roku i z listą przepływów E2E, które są bramką CI.** — Archived 2026-11-19 → `context/archive/2026-11-19-test-plan-refresh/`. Lesson: —.
- **S-42: użytkownik importuje wyciąg z 29.12–02.01, gdy 2027 jest szkicem, zapisuje wiersze grudnia, a przy wierszach stycznia widzi, że trzeba rozpocząć realizację Budżetu 2027; test `_known_gap` z `CsvImportTest` przechodzi jako zwykły test** — Archived 2026-11-19 → `context/archive/2026-11-18-import-across-draft-year/`. Lesson: —.
- **F-08: (foundation) nowy ADR ustala, który dzień kalendarzowy jest „dziś” dla aplikacji i że przeglądarka bierze ten sam dzień co serwer (ADR-0103, App Day w Europe/Warsaw), a słownik i starsze ADR przestają mówić „dziś w UTC” na własną rękę.** — Archived 2026-11-19 → `context/archive/2026-11-18-app-day-decision/`. Lesson: —. Wpis i status dopisane przez `/10x-roadmap` 2026-11-19, bo zamknięcie zmiany nie zaktualizowało roadmapy.
- **S-39: użytkownik o 00:30 1 stycznia (i o każdej porze wokół północy) widzi w menu roku, na Dashboardzie i jako domyślną datę w dialogach operacji, rachunku, lokaty, ruchu kapitału i uzgodnienia salda ten sam dzień i rok** — Archived 2026-11-19 → `context/archive/2026-11-19-one-app-day/`. Lesson: —.
- **S-44: użytkownik (właściciel repo) widzi czerwone CI na pushu i PR do `development`, gdy zmiana psuje przepływ, który odświeżony plan testów wskazał jako bramkę** — Archived 2026-11-19 → `context/archive/2026-11-19-e2e-in-ci/`. Lesson: —.
- **S-43: użytkownik 1–N stycznia widzi w „Latach” i w raporcie rok do roku odczyt, który porównuje coś więcej niż jeden dzień poprzednich lat, a wynik rok do roku na 1 stycznia jest sprawdzony** — Archived 2026-11-19 → `context/archive/2026-11-19-years-report-in-early-january/`. Lesson: —.
- **S-41: użytkownik widzi w grudniu w „Wymaga uwagi”, że plan grudnia czeka na zatwierdzenie i po północy nie da się go już zatwierdzić, czy Budżet następnego roku jest szkicem (Import nie przyjmie jego wierszy), a po uruchomieniu menu roku i Dashboard mówią, że Budżet czeka na rok kalendarzowy** — Archived 2026-11-19 → `context/archive/2026-11-19-year-turn-notices/`. Lesson: —.
- **S-47: użytkownik pyta Claude'a (Claude Code, claude.ai, Desktop, telefon) o To Spend, plan i wykonanie, salda i ostatnie operacje oraz dopisuje wydatek gotówkowy z telefonu** — Archived 2026-11-19 → `context/archive/2026-11-19-mcp-read-only-server/`. Lesson: —.
- **S-40: użytkownik, który w grudniu pracował w roku 2026, po przełomie otwiera aplikację w roku 2027 bez ręcznej zmiany roku, a test `_known_gap` luki 3 przechodzi jako zwykły test** — Archived 2026-11-19 → `context/archive/2026-11-19-session-year-follows-year-turn/`. Lesson: —.
- **S-48: użytkownik (właściciel) po wdrożeniu zmian M-5 przechodzi na produkcji, na własnych danych, listę sprawdzeń: konektor MCP z telefonu i z claude.ai (To Spend równy Dashboardowi, wpis gotówki, przełącznik `MCP_WRITE_ENABLED`) oraz zmiany przełomu roku (S-40, S-41, S-43), i zapisuje wynik** — Archived 2026-11-20 → `context/archive/2026-11-20-production-smoke-tests/`. Lesson: —.
- **S-45: użytkownik (właściciel) dostaje zgłoszenie wyjątku z produkcji ze stosem wywołań i kontekstem żądania, bez szukania go w pliku logu** — Archived 2026-11-20 → `context/archive/2026-11-20-production-error-tracking/`. Lesson: —.
- **F-12: (foundation) a new glossary entry and a new ADR define Agenda and the To Pay reading of a Fixed Charge (ADR-0114): „do zapłaty” while the operations of the month have paid less than its plan by more than 10% of the plan, as a reading separate from the To Spend rule, which the Month Plan badge of a Fixed Charge follows too; ADR 0017–0022 stay superseded.** — Archived 2026-11-30 → `context/archive/2026-11-30-agenda-to-pay-decision/`. Lesson: —.
- **S-59: user reads the two-factor and passkey sections in Polish, a phone menu without keyboard hints, Budget table headers that do not run into each other, and a „Usuń konto” that says it deletes the login account and all its data, not a bank Account** — Archived 2026-11-30 → `context/archive/2026-11-30-security-and-phone-copy-fixes/`. Lesson: —.
- **S-60: user with reduced motion set sees dialogs (and likely sheets and notifications) close without animation per Atrament, and the browser tests run with reduced motion without the extra wait for animations** — Archived 2026-11-30 → `context/archive/2026-11-30-reduced-motion-dialogs/`. Lesson: —.
- **S-61: user opens „Agenda” from the menu and the ⌘K palette and sees for the current month which Fixed Charges are paid and which are „do zapłaty” („zapłacone X · do zapłaty Y” for a shortfall over 10%), with the To Pay total, and the same total on a simple Dashboard tile that leads to Agenda; the Month Plan badge of a Fixed Charge follows To Pay (ADR-0114), with To Spend unchanged; every other amount and the MCP connector stay as today** — Archived 2026-12-01 → `context/archive/2026-11-30-agenda-to-pay/`. Lesson: —.
- **F-11: (foundation) the glossary records one Polish UI name for each concept on the F-11 list (executed amount, remainder, plan, income, budget phase, Own Transfer, Capital Movement, Spendable Liquidity, Total funds caption, Set-aside, Fixed Charge, Counterparty, going to the Budget), including „Faktycznie” or „Wydane” for the actual amount of the month.** — Archived 2026-12-01 → `context/archive/2026-12-01-one-ui-name-per-concept/`. Lesson: —.
- **S-50: user fills a Month Plan Proposal with Enter moving to the next field, sees where each proposed amount comes from and the deadline „zatwierdź do 31.12, 23:59”, and approves only by clicking „Zatwierdź” in a sticky bar that shows the live To Spend** — Archived 2026-12-01 → `context/archive/2026-12-01-month-plan-proposal-entry/`. Lesson: —.
- **F-13: (foundation) a new glossary entry and a new ADR define the planned purchase (month, description, expense Category, amount exact or „ok.”), how the Proposal adds it to a Running or Even Annual Category, how it shows as an expected bill against Collected on an Irregular Category, the „Dodać do planu?” / „Zdjąć z planu?” rule for an approved month, „Kupione” and overdue.** — Archived 2026-12-03 → `context/archive/2026-12-03-planned-purchase-decision/`. Lesson: —.
- **F-10: (foundation) a new ADR changing ADR-0060 (ADR-0119) decides what a Month Plan row shows: „Zostało” for Running and Even Annual („ponad o X” over plan), how an Even Annual month overrun shows, the year caption as the Budget's Available Limit, whether Year after the Month stays anywhere, the approved amount as a marker at „Plan”, a new Polish name for Month Remaining, and how a purchase shows in the row.** — Archived 2026-12-15 → `context/archive/2026-12-03-month-plan-row-decision/`. Lesson: —.
- **S-62: user adds, edits and deletes a planned purchase (month, description, expense Category, amount exact or „ok.”), sees on Agenda the list for later months with no horizon limit („brak budżetu RRRR” in a year without a Budget in execution), and sees a month's purchases on its „to pay” list with two totals („stałe opłaty do zapłaty X · zakupy ok. Y”); backups carry purchases, older snapshots still restore, and rolling back the release refuses while any purchase exists** — Archived 2026-12-16 → `context/archive/2026-12-03-planned-purchase-list/`. Lesson: —.
