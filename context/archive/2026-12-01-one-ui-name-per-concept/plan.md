# One Polish UI name per concept (F-11) Implementation Plan

## Overview

Foundation F-11 of milestone M-6 (`context/foundation/roadmap.md:88-100`, issue #309, PRD v4 FR-012 and Open Question 1). A new ADR-0116 and the glossary record one Polish UI name for each concept on the F-11 list (executed amount, remainder, plan, income, Budget phase, Own Transfer, Capital Movement, Spendable Liquidity, Total funds caption, Set-aside, Fixed Charge, Counterparty, going to the Budget) and list the variants each name replaces. PRD v4 and the roadmap then speak those names, and S-51 (`one-name-everywhere`, release 1.9.0) gets a checked map of the places to rename. Documents only: no `lang/`, code, test, rule or design-system change; the release 1.7.0 shows no new name.

## Current State Analysis

Every Polish label comes from `lang/pl/ui.php` (Inertia `translations`, read as `t.<section>.<key>`) or `lang/pl.json` (toasts, validation). Production Vue/TS holds no hard-coded Polish apart from `Spinner.vue` „Ładowanie”. Line numbers below are as of `development` dc62249c.

- **Executed amount.**
  - The year's Execution is „Wykonanie” in the Budget (`ui.php:311`) and „Realizacja” on the Dashboard (`:270`). „Realizacja” is also the phase badge (`:300`), so both stand on the Dashboard at once.
  - The percent is „Wykonanie” on the Dashboard (`:246`) and „Postęp” in the Budget (`:331`), next to „Postęp roku” (Year Elapsed).
  - The Reports column is „Kwota” (`:526`).
  - The month's actual amount is „Faktycznie” (`:654`, `:585`). The Month Summary also says „Faktycznie (Wynik)” for the real set-aside, i.e. Month Result (`:592`).
- **Year remainder (Available Limit).** It goes by four names: „Pozostało” on the Dashboard for income and expense (`:245`), „Pozostały limit” / „Do zrealizowania” in the Budget (`:314`, `:313`), and „Roczny limit kategorii” with the hint „Dostępny limit…” in the entry dialogs (`:979`, `:1160-1161`).
- **Plan.**
  - Current Plan is „Plan bieżący” (`:310`), „Aktualny plan…” (`:316`) and „Plan aktualny” in Category Merge (`:915`).
  - The Month Plan family („Plan”, „Zatwierdzony”, „Końcowy”, „propozycja”) is consistent.
- **Income.**
  - „Dochód / Dochody” appears in about 35 keys: Dashboard, Budget, Month Plan, Operations, palette, Landing, Import errors in `pl.json:81-82`.
  - „Przychód / Przychody” appears in about 24: Reports `:482-556`, Categories `:787-861`, reconciliation `:777`, Settings `:159`, and every income toast in `pl.json:52,64-68,75,77,84`.
  - The dialog „Dodaj dochód” (`:1142`) ends in the toast „Przychód zapisany.”
- **Budget phase.**
  - Draft is „Szkic” / „w szkicu” everywhere except the Reports empty state „Budżet w przygotowaniu” (`:572`).
  - Execution is „Realizacja”, „w realizacji” and „Rozpocznij realizację” in the views (`:300-305`).
  - Some messages say „wykonanie” for the phase instead: the start toast „Wykonanie budżetu rozpoczęte.” (`pl.json:42`), „w budżecie w wykonaniu … rozpocznij jego wykonanie” (`pl.json:61,65`, also returned by the MCP add tool), `ui.php:473,573`.
- **Own Transfer / Capital Movement.**
  - Views say „Transfer własny” and „Ruch kapitału”.
  - Every toast and validation message says „Przelew własny” and „Ruch kapitałowy” (`pl.json:26,28,44-46,52-54,63,69,75-80,120-122`). So does the reconciliation dialog (`ui.php:779`).
  - The mismatch goes back to `context/archive/2026-11-13-v1-4-0-fixes/plan.md:258`, which called these "the glossary's Polish copy" although the glossary has none.
- **Spendable Liquidity / Total funds.**
  - „Płynność dysponowalna” is on the tiles. „Łączna płynność” (`:714`) is the Dashboard holdings footer (`resources/js/components/DashboardHoldings.vue:146`): the sum of the visible rows, which differs from Spendable Liquidity when an archived Account holds money.
  - The Total funds caption is „z lokatami” on the Dashboard and Accounts (`:260`, `:756`) and „konta i lokaty” on Term Deposits (`:965`).
- **Set-aside.** The noun forms in use:
  - „Odkładam / dobieram” as the row label (`:641`)
  - „Odkładanie” in the Summary and the formula caption „dochody − wydatki − odkładanie” (`:589`, `:604`)
  - „Domyślne odkładam” in Settings (`:160`)
- **Fixed Charge.**
  - „Stała opłata / stałe opłaty” is the Rhythm name (ADR-0066), and Agenda already uses it (`:692-694`).
  - The Month Plan caption says „rachunki wg faktu, bieżące wg wyższej” (`:607`).
  - PRD v4 FR-007, FR-016 and step 2.3 and roadmap S-53 plan the totals „rachunki do zapłaty X” / „Rachunki do zapłaty Y”.
  - „Rachunek” is also the bank Account (`:721`).
- **Counterparty.** The field is „Nadawca / odbiorca” (`:1132`); the Operations search says „…kontrahencie…” (`:988`).
- **Going to the Budget.** It reads „Otwórz budżet” (`:253`), „Otwórz budżet na rok :year” (`:699`), „Przejdź do budżetu” (`:576`, `:682`) and „Przejdź do Budżetu :year” (`:1120`).
- **Glossary.**
  - No Polish copy line on: Execution, Current Plan, Available Limit, Own Transfer, Capital Movement, Counterparty, Spendable Liquidity, Total funds, the execution phase.
  - Existing copy lines: Month Remaining „Pozostało w miesiącu”, Set-aside „odkładam / dobieram”, Default Set-aside Percent „domyślne odkładam”, Rhythm „stała opłata”, To Pay „do zapłaty” / „Zapłacone”.
- **The source table is gone.** Issue #309 points at the consistency table of `context/audits/ux/2026-11-21_app-wide-review/cross-view-journeys.md`, which was never committed and was removed on 2026-11-28. An earlier F-11 plan of 2026-11-23 (change-id `one-vocabulary-decision`, never committed) survived as unreachable git blobs `7b00131e` (plan) and `2b49344f` (brief). Its 15-row decision table is the base of this plan, re-decided on 2026-12-01.

### Key Discoveries:

- **Copy-only ADR shape:** `context/foundation/adr/0086-align-is-wyrownaj-in-the-ui.md` (context, „Rule.”, „Consequences.”, „We rejected:”). Amendment convention: a trailing „Amended by ADR-NNNN: …” line in the older ADR (`0086` last line, `0066` last line).
- **AGENTS.md hard rule:** a change to a term marked _Avoid_ starts with the glossary entry and a new ADR (`AGENTS.md:9`). Next free number: 0116. The S-50 plan (`context/changes/month-plan-proposal-entry/plan.md:74,110`, same release 1.7.0) claims 0116 too; whichever change writes its ADR first takes it, and the other takes the next free number.
- **Older ADRs that spell a replaced name** (each gets an „Amended by ADR-0116” line):
  - ADR-0038 :5: „Dochód” in the „Dodaj operację” menu.
  - ADR-0079 :3: „Dochody” as a Month Plan type section.
  - ADR-0043 :9, :15: „Dochody”, „Zrealizowano”, „Pozostało”, „Wykonanie” as a percent, „Łączna płynność”.
  - ADR-0044 :9: „z lokatami”.
  - ADR-0045 :5: „Dochody”, „Realizacja | Pozostało | Wykonanie”, „Otwórz budżet”, „Suma dochodów”.
  - ADR-0050 :22: „Planowane dochody”, „Dochody”, „Otwórz budżet”.
  - ADR-0084 :5: „Budżet w przygotowaniu”.
  - ADR-0093 :8: „Dochody”.
- **Older ADRs that already agree with the decisions:** ADR-0097 and ADR-0099 („Przychody”), ADR-0051 („konta i lokaty”), ADR-0042 („Realizacja” as the phase badge).
- **No test or script reads `glossary.md` or the ADRs.** `*HardcodedUiTest.php` checks colours and arbitrary values; `UiTranslationKeysTest.php` checks key existence. The checks of this change are `grep` on documents, as in F-12 (`context/archive/2026-11-30-agenda-to-pay-decision/plan.md`).
- **Tests that assert strings S-51 will rename:**
  - `tests/Feature/BudgetTest.php:834-837` („Pozostało”, „Wykonanie”, „Pozostały limit”, „Do zrealizowania”)
  - `tests/Feature/Mcp/AddCashOperationToolTest.php:176` („…w budżecie w wykonaniu”)
  - `tests/Feature/AppShellTest.php:54,58` („szkic”)
  - `tests/e2e/reports.spec.ts` („Dochód”, „Dodaj dochód”, „Budżet w przygotowaniu”) and `tests/e2e/reports-view.spec.ts`
  - `resources/js/lib/category-filter-options.test.ts` („Dochody”) and `resources/js/lib/import-row-reasons.test.ts`

## Desired End State

- `context/foundation/adr/0116-one-polish-ui-name-per-concept.md` holds the decision table below (concept → Polish name → variants it replaces → views), the rejected options, and the consequences for S-51 and S-53.
- Each glossary entry of a concept on the table carries its name in `Polish UI copy` and the replaced variants in `_Avoid_`, citing ADR-0116.
- ADR-0038, 0043, 0044, 0045, 0050, 0079, 0084 and 0093 end with an „Amended by ADR-0116” line naming the names that changed.
- PRD v4 Open Question 1 is answered („Faktycznie”). FR-007, FR-016 and step 2.3 say „stałe opłaty do zapłaty”. The roadmap closes F-11's Unknown, points S-51 at ADR-0116, and S-53's tile reads „Stałe opłaty do zapłaty Y”.
- A reader planning S-51 can rename every view from ADR-0116 and the code map in this plan without a naming question. For example, „Przelew własny usunięty.” becomes „Transfer własny usunięty.”, and the Dashboard header „Plan bieżący | Realizacja | Pozostało | Wykonanie” becomes „Plan bieżący | Wykonanie | Pozostały limit | % planu”.
- `git status` shows changes only under `context/`.

### Decisions (settled in planning, 2026-12-01)

After the implementation review (`reviews/impl-review.md`, F1) row 9 no longer replaces „Łączna płynność” and row 17 was added.

| # | Concept (glossary term) | Polish UI name | Replaces | Views |
|---|---|---|---|---|
| 1 | Actual amount of the month (Execution of a Category from operations dated in the month) | „Faktycznie”, in both sections | „Wydane”; „Wpłynęło” as a column (it stays the income badge) | Month Plan, Month Summary |
| 2 | Executed amount of the year or a period (Execution) | „Wykonanie” | „Realizacja” and „Zrealizowano” as an amount; „Kwota” as the Reports column | Dashboard, Budget, Reports |
| 3 | Execution as a percent of Current Plan | „% planu” | „Wykonanie” as a percent; „Postęp” („Postęp roku” stays Year Elapsed) | Dashboard, Budget |
| 4 | Year remainder (Available Limit; income: Current Plan − Execution) | „Pozostały limit” (expense), „Do zrealizowania” (income) | „Pozostało” as the year remainder, „Roczny limit kategorii”, „Dostępny limit” | Dashboard, Budget, entry dialogs |
| 5 | Income (type) | „Przychody / przychód” | „Dochody / dochód” (also „Planowane dochody”, „Suma dochodów”, „Kategoria dochodowa”, „dochody − wydatki − odkładanie”) | every view, toast and message |
| 6 | Budget phase | draft: „szkic” / „w szkicu”; execution: „realizacja” („Realizacja”, „w realizacji”, „Rozpocznij realizację”, toast „Realizacja budżetu rozpoczęta.”) | „Budżet w przygotowaniu”; „wykonanie budżetu”, „w wykonaniu”, „rozpocznij jego wykonanie”, „rozpoczęciu wykonania” | Budget, Dashboard, Reports, Import, toasts, MCP message |
| 7 | Own Transfer | „Transfer własny” | „Przelew własny” | Operations, Import, reconciliation, toasts |
| 8 | Capital Movement | „Ruch kapitału” | „Ruch kapitałowy” | Operations, Import, Term Deposits, toasts |
| 9 | Spendable Liquidity | „Płynność dysponowalna”, caption „konta, bez lokat” | — | Dashboard, Accounts |
| 10 | Total funds | „Łączne środki”, caption „konta i lokaty” | „z lokatami” | Dashboard, Accounts, Term Deposits |
| 11 | Set-aside (and Draw) | noun „Odkładanie / dobieranie”; the switch stays „Odkładam \| Dobieram”; Default Set-aside Percent „Domyślne odkładanie”, „% planowanych przychodów” | „Odkładam / dobieram” as a name, „Domyślne odkładam”, „jako odkładam” | Month Plan, Month Summary, Settings |
| 12 | Fixed Charge | „stała opłata / stałe opłaty”; the To Pay total of a month „stałe opłaty do zapłaty” | „rachunki” for Fixed Charges („rachunki wg faktu”, „rachunki do zapłaty”) | Month Plan, Agenda, Dashboard tile (S-53) |
| 13 | Counterparty | „Nadawca / odbiorca” | „kontrahent” | Operations, entry dialogs, Import mapping |
| 14 | Going to the Budget | „Przejdź do budżetu” (lower case, also „Przejdź do budżetu :year”) | „Otwórz budżet”, „Otwórz budżet na rok :year”, „Przejdź do Budżetu” | Dashboard, Agenda, Month Plan, Reports, Import |
| 15 | Current Plan | „Plan bieżący” | „Plan aktualny”, „Aktualny plan” | Budget, Dashboard, Category Merge |
| 16 | Month Result in the Month Summary | „Wynik” | „Faktycznie (Wynik)” | Month Summary |
| 17 | Sum of the visible rows of the Dashboard Accounts panel (ADR-0043), not Spendable Liquidity | „Suma kont” | „Łączna płynność” | Dashboard |

Unchanged and recorded as such:
- The Month Plan family („Plan”, „Zatwierdzony”, „Końcowy”, „propozycja” / „niezatwierdzony”).
- To Pay „do zapłaty” / „Zapłacone” (ADR-0114).
- The draft column „Plan” and the Category form fields „Planowana kwota” / „Limit” (a draft has one plan).
- The Import file-format column labels (BNP „Nadawca / odbiorca”), which name bank file columns, not the concept.

## What We're NOT Doing

- No change in `lang/`, `resources/`, `app/`, `tests/`, `.ai/rules/`, `context/foundation/design-system.md` or the READMEs. S-51 renames the views, messages, tests, rules and design-system lines at once (FR-012), so no rule contradicts the running code before then.
- No Month Plan row readings: the new name of Month Remaining („Pozostało w miesiącu”), „Zostało”, „zostaje” / Year after the Month and „zostało X na Y mies.” belong to F-10 (#308). The Month Remaining, Year after the Month and To Spend entries are not touched.
- No new glossary term. Income gets its copy at Category and Financial Operation. The Budget phase gets it at Budget. The income remainder gets it at Available Limit as its income counterpart.
- No change to To Pay's names, to calculations, the MCP connector's fields or stored data. The MCP message „…w budżecie w wykonaniu” changes with `pl.json` in S-51.
- No change to GitHub issue #309 or #312; `/10x-archive` and S-51 close them.
- No edit to `development-directions.md` (dated snapshot) or `context/domain/` (a past distillation run).

## Implementation Approach

First the decision (ADR-0116, the glossary, the amendment lines), then the documents that point at it (PRD v4, roadmap) and the hand-off to S-51. Everything is in English with glossary terms; UI copy is quoted in Polish. The worked examples use the user's figures:
- 2026: Artykuły spożywcze, Current Plan 36 000,00, Wykonanie 32 640,29, Pozostały limit 3 359,71, 91% planu.
- Sebastian (income): Do zrealizowania 4 585,21.
- December 2026: przychody 11 884,01 − wydatki 11 139,88 − odkładanie 500,00 = Do wydania 244,13; stałe opłaty do zapłaty 3 404,88 on 1.12.

## Phase 1: ADR-0116 and the glossary

### Overview

Records the decision table as an ADR, puts each name into the glossary entry of its concept, and marks the older ADRs whose incidental names it replaces.

### Changes Required:

#### 1. New ADR

**File**: `context/foundation/adr/0116-one-polish-ui-name-per-concept.md`

**Intent**: State one list of names, so that S-51 and S-53 rename each concept the same way and no slice invents a variant.

**Number**: run `ls context/foundation/adr` before writing. If 0116 is already taken (S-50 may land first), use the next free number and put it in place of „0116” everywhere this plan names it: the file name, the glossary citations, the „Amended by” lines, PRD v4, the roadmap, the brief and the checks of both phases.

**Contract**: Title `# One Polish UI name per concept`, in the shape of ADR-0086 with a table. The ADR has these parts:

- **Context paragraph.** It covers:
  - PRD v4 FR-012 and Open Question 1, issue #309.
  - The deleted consistency table, and the 2026-11-23 draft that this decision re-decides.
  - Three examples of the problem: „Realizacja” as both the phase and the amount on one Dashboard, „Dodaj dochód” → „Przychód zapisany.”, and „Transfer własny” in the view against „Przelew własny” in the toast.
- **„Rule.”** The 17-row decision table of this plan, then the unchanged list (Month Plan family, To Pay, draft column and form fields, Import file-format columns), then a sentence that the Month Plan row readings are F-10's.
- **„Examples.”**
  - The Dashboard row before and after: „Plan bieżący | Realizacja | Pozostało | Wykonanie” → „Plan bieżący | Wykonanie | Pozostały limit | % planu”, with Artykuły spożywcze 36 000,00 | 32 640,29 | 3 359,71 | 91%.
  - The formula caption „przychody − wydatki − odkładanie” with 11 884,01 − 11 139,88 − 500,00 = 244,13.
  - The tile „Stałe opłaty do zapłaty 3 404,88”.
  - The toast „Transfer własny usunięty.”
- **„Relation to other ADRs.”**
  - It amends the names stated in ADR-0038, 0043, 0044, 0045, 0050, 0079, 0084, 0093.
  - ADR-0066 keeps the Rhythm names.
  - ADR-0114 keeps „do zapłaty” / „Zapłacone”.
  - ADR-0097 and 0099 already say „Przychody”.
  - ADR-0051 already says „konta i lokaty”.
- **„Consequences.”**
  - The glossary entries carry the names.
  - No rule, prop, token, calculation or MCP field changes now.
  - S-51 changes `lang/pl/ui.php`, `lang/pl.json`, the string assertions, `.ai/rules/js.md`, `js-month-plan.md`, `js-operations.md`, `design-system.md` and `README.pl.md`, from the code map in this plan. The „Replaces” column is its search list.
  - S-53 builds its tile with „Stałe opłaty do zapłaty”.
  - The dead keys (`dashboard.execution_title`, `dashboard.initial_plan`, `dashboard.month_remaining`, `budget.remaining`, `budget.month_income`) are S-51's to remove or rename.
- **„We rejected:”**
  - „Wydane” / „Wpłynęło” for the month: one value under two names by section, and „Wpłynęło” is the income badge.
  - „Dochody”: the user chose „Przychody”.
  - „Wykonanie %” and „Postęp” for the percent: a near-twin column, and a collision with „Postęp roku”.
  - „wykonanie” for the phase: it collides with the amount.
  - „Pozostało” for the year remainder: it collides with „Pozostało w miesiącu” and F-10's „Zostało”, and is already _Avoid_ for To Spend and Year Result.
  - „Do planu” for the income remainder: a new phrase that reads oddly when over plan.
  - „Odkładam / dobieram” as a name: a verb inside a formula.
  - „Rachunki do zapłaty” as an exception: a second name and a second meaning of „rachunek”.
  - „Kontrahent”: the user keeps the descriptive „Nadawca / odbiorca”.

#### 2. Glossary entries

**File**: `context/foundation/glossary.md`

**Intent**: Each name lives in the entry of its concept, in the existing `Polish UI copy` sentence (created where the entry has none) and the `_Avoid_` line, so an agent finds the name and the forbidden variants where it looks a term up.

**Contract**: Each entry cites ADR-0116. What each entry gets:

| Entry | `Polish UI copy` | Adds to `_Avoid_` |
|---|---|---|
| **Execution** | „Wykonanie” (year or period: Dashboard, Budget, Reports), „Faktycznie” (actual amount of a month, Month Plan and Month Summary, both sections), „% planu” (Execution as a percent of Current Plan). The current `_Avoid_` item becomes `Actuals (in code names)`. | „Realizacja” and „Zrealizowano” (as an amount), „Kwota” (as the Reports column), „Wydane”, „Wpłynęło” (as a column), „Postęp” and „Wykonanie” (as the percent) |
| **Year Elapsed** | „Postęp roku” stays | „% planu” |
| **Budget** | draft „szkic” / „w szkicu” (the existing „Budżet w szkicu” stays); execution „realizacja” („Realizacja”, „w realizacji”, „Rozpocznij realizację”, „Realizacja budżetu rozpoczęta.”); the way to the page „Przejdź do budżetu” | „Budżet w przygotowaniu”, „wykonanie budżetu”, „w wykonaniu”, „Otwórz budżet”, „Przejdź do Budżetu” |
| **Current Plan** | „Plan bieżący” | „Plan aktualny”, „Aktualny plan” |
| **Available Limit** | „Pozostały limit”; for an income Category the same difference (Current Plan − Execution) is „Do zrealizowania” | „Pozostało” (for this reading), „Roczny limit kategorii”, „Dostępny limit” |
| **Category** | income Categories are „przychody” | „dochody” |
| **Financial Operation** | income is „przychód” | „dochód” |
| **Set-aside** | name „odkładanie / dobieranie”; the Month Plan switch „Odkładam \| Dobieram” | „Odkładam / dobieram” (as a name) |
| **Default Set-aside Percent** | „Domyślne odkładanie”, „% planowanych przychodów” | „Domyślne odkładam” |
| **Irregular Rate** | — | „odkładanie” |
| **Month Result** | „Wynik” (also in the Month Summary) | „Faktycznie (Wynik)” |
| **Rhythm** (Fixed Charge line) | plural „stałe opłaty” | „rachunki” (for Fixed Charges) |
| **To Pay** | the To Pay total of a month „stałe opłaty do zapłaty”; „do zapłaty” / „Zapłacone” unchanged | „rachunki do zapłaty” |
| **Own Transfer** | „Transfer własny” | „Przelew własny” |
| **Capital Movement** | „Ruch kapitału” | „Ruch kapitałowy” |
| **Spendable Liquidity** | „Płynność dysponowalna”, caption „konta, bez lokat” | „Łączna płynność” |
| **Total funds** | „Łączne środki”, caption „konta i lokaty” | „z lokatami” |
| **Counterparty** | „Nadawca / odbiorca” | „kontrahent” |

Month Remaining, Year after the Month and To Spend are not touched (F-10). The stale reference `lang/pl/ui.php:121,163` in the Current Month Plan entry is corrected to `lang/pl/ui.php:310,316` while that line is open, without changing its rule.

#### 3. Amended-by lines in older ADRs

**File**: `context/foundation/adr/0038-operations-tabs-day-rows-and-expense-colour.md`, `0043-dashboard-layout-follows-atrament.md`, `0044-accounts-table-follows-atrament.md`, `0045-dashboard-accounts-and-cancel-follow-design-system-pages.md`, `0050-dashboard-notice-labels-and-budget-block.md`, `0079-category-group-row-in-the-month-plan.md`, `0084-reports-view-states-chart-space-and-narrow-share.md`, `0093-operations-category-filter-like-the-picker.md`

**Intent**: A reader of an old layout ADR sees which of its names no longer hold, without rewriting its decision.

**Contract**: Append one trailing line to each file: „Amended by ADR-0116: …”, naming the old → new names it states.
- 0038: „Dochód” → „Przychód”.
- 0079: „Dochody” → „Przychody”.
- 0043: „Dochody” → „Przychody”, „Zrealizowano” → „Wykonanie”, „Pozostało” → „Pozostały limit” / „Do zrealizowania”, „Wykonanie” (percent) → „% planu”, „Łączna płynność” → „Suma kont”.
- 0044: „z lokatami” → „konta i lokaty”.
- 0045: „Dochody” and „Suma dochodów” → „Przychody”, „Suma przychodów”; „Realizacja | Pozostało | Wykonanie” → „Wykonanie | Pozostały limit | % planu”; „Otwórz budżet” → „Przejdź do budżetu”.
- 0050: „Planowane dochody”, „Dochody” → „Planowane przychody”, „Przychody”; „Otwórz budżet” → „Przejdź do budżetu”.
- 0084: „Budżet w przygotowaniu” → „Budżet w szkicu”.
- 0093: „Dochody” → „Przychody”.

The rest of each file stays unchanged.

### Success Criteria:

#### Automated Verification:

- Exactly one ADR 0116: `ls context/foundation/adr | grep -c '^0116-'` returns `1`
- The ADR names every chosen name: `for n in 'Faktycznie' 'Wykonanie' '% planu' 'Pozostały limit' 'Do zrealizowania' 'Przychody' 'Rozpocznij realizację' 'w szkicu' 'Transfer własny' 'Ruch kapitału' 'Płynność dysponowalna' 'konta, bez lokat' 'konta i lokaty' 'Odkładanie / dobieranie' 'Domyślne odkładanie' 'stałe opłaty do zapłaty' 'Nadawca / odbiorca' 'Przejdź do budżetu' 'Plan bieżący' 'Wynik'; do grep -qF "$n" context/foundation/adr/0116-*.md || echo "missing $n"; done` prints nothing
- The ADR carries the worked examples: `grep -c -e '3 359,71' -e '244,13' -e '3 404,88' context/foundation/adr/0116-*.md` returns at least `3`
- Every replaced variant sits on an `_Avoid_` line of the glossary: `for v in 'Realizacja' 'Zrealizowano' 'Wydane' '% planu' 'Budżet w przygotowaniu' 'w wykonaniu' 'Otwórz budżet' 'Plan aktualny' 'Roczny limit kategorii' 'Dostępny limit' 'dochody' 'dochód' 'Domyślne odkładam' 'Faktycznie (Wynik)' 'rachunki' 'Przelew własny' 'Ruch kapitałowy' 'Łączna płynność' 'z lokatami' 'kontrahent'; do grep '^_Avoid_' context/foundation/glossary.md | grep -qF "$v" || echo "missing $v"; done` prints nothing
- The glossary cites the ADR in the touched entries: `grep -c 'ADR-0116' context/foundation/glossary.md` returns at least `15`
- Month Remaining, Year after the Month and To Spend are untouched (heading, definition and `_Avoid_` line of each entry): `for t in 'Month Remaining' 'Year after the Month' 'To Spend'; do diff <(git show HEAD:context/foundation/glossary.md | awk -v t="**$t**:" '$0==t{p=1;print;next} p&&/^\*\*/{p=0} p') <(awk -v t="**$t**:" '$0==t{p=1;print;next} p&&/^\*\*/{p=0} p' context/foundation/glossary.md) >/dev/null || echo "changed $t"; done` prints nothing
- Eight older ADRs point at 0116: `grep -l 'Amended by ADR-0116' context/foundation/adr/00{38,43,44,45,50,79,84,93}-*.md | wc -l` returns `8`
- Only documents under `context/` changed: `git status --porcelain --untracked-files=all | grep -v ' context/'` prints nothing

#### Manual Verification:

- The user reads the ADR-0116 table and confirms each row matches the planning answers: „Faktycznie”, „Przychody”, „Wykonanie / % planu / realizacja”, „Pozostały limit / Do zrealizowania”, „Odkładanie / dobieranie”, the rest of the table approved as a batch, and „stałe opłaty do zapłaty”
- The user looks up „Przelew własny”, „dochód” and „Wydane” in the glossary and lands each time on an `_Avoid_` line in the entry that names the chosen word

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 2: Hand-off: PRD v4, roadmap and the S-51 code map

### Overview

The product documents use the decided names, Open Question 1 is closed, and S-51 starts from a checked list of code places.

### Changes Required:

#### 1. PRD v4

**File**: `context/foundation/prd-v4.md`

**Intent**: The PRD that S-53 and S-51 read speaks the ADR-0116 names, so no plan reintroduces „rachunki do zapłaty” or reopens „Faktycznie”.

**Contract**:
- Open Question 1 (:215): mark it resolved on 2026-12-01 with „Faktycznie” for the month in both sections. The other names of the list are in ADR-0116.
- Replace „rachunki do zapłaty X” / „Rachunki do zapłaty Y” with „stałe opłaty do zapłaty X” / „Stałe opłaty do zapłaty Y” in step 2.3 (:64), FR-007 (:121) and FR-016 (:153). The Socratic quotes stay as written.
- FR-012 (:145) names ADR-0116 as the source of the names.
- Other wording stays.

#### 2. Roadmap

**File**: `context/foundation/roadmap.md`

**Intent**: S-51 and S-53 start from ADR-0116, and F-11's own Unknown is closed.

**Contract**:
- F-11 Unknowns (:96-97): resolved 2026-12-01 („Faktycznie”, the rest in ADR-0116).
- S-51 (:269-279): the Risk or Unknowns line names ADR-0116 as the source of names. Its „Replaces” column is the search list, and the code map in `context/changes/one-ui-name-per-concept/plan.md` is the starting point.
- S-53 Outcome (:247): „Rachunki do zapłaty Y” → „Stałe opłaty do zapłaty Y”.
- S-62 Outcome (:198): „rachunki do zapłaty X” → „stałe opłaty do zapłaty X”.
- Any other „rachunki do zapłaty” for the To Pay total in the file changes the same way.
- The F-11 status follows the 10x skills (`/10x-plan` set `planning`); it is not hand-edited here.

#### 3. Code map for S-51

**File**: `context/changes/one-ui-name-per-concept/plan.md` (the section „Code places for S-51” below)

**Intent**: S-51 plans on a list that matches the code when this change closes.

**Contract**: Re-run the grep from Success Criteria on `development`. If lines moved, correct the list below. ADR-0116 itself carries no line numbers.

### Code places for S-51

State of 2026-12-01 (`development`, dc62249c). S-51 checks it again before its plan; it also renames whatever S-49, S-53 and S-65 add before it.

- **Execution / percent / Reports.**
  - `ui.php:240` `dashboard.execution_title` (dead), `:246` `percent_complete`, `:270` `execution_column`
  - `:311` `budget.execution`, `:331` `budget.progress`, `:526` `reports.amount`
  - `:585,592` the Month Summary („Faktycznie (Wynik)” → „Wynik”)
- **Year remainder.**
  - `dashboard.remaining` is one header for both type tables (`DashboardExecutionPanel.vue:77,113`, `CategoryMeterRow.vue:67`): S-51 splits it by type
  - `ui.php:245` `dashboard.remaining`, `:312` `budget.remaining` (dead, asserted in a test), `:398` (Align dialog sentence „Pozostało będzie…”)
  - `:979` `operations.preview_category_limit`, `:1160-1161` `available_limit_hint`, `over_limit_warning`
- **Income.**
  - `ui.php`: `:41`, `:241`, `:290`, `:307`, `:317`, `:344`, `:350`, `:365`, `:369`, `:385`, `:407` (dead), `:449`, `:587`, `:604-605`, `:650`, `:987`, `:1000`, `:1101-1103`, `:1118-1119`, `:1136`, `:1140-1149`, `:1179`, `:1191`, `:1218`, `:1222`, `:1236`
  - `pl.json:81-82`
- **Phase.** `ui.php:473`, `:572-573`; `pl.json:42` („Wykonanie budżetu rozpoczęte.” → „Realizacja budżetu rozpoczęta.”), `:61,65`.
- **Own Transfer / Capital Movement.**
  - `ui.php:51`, `:779`
  - `pl.json:26`, `:28`, `:44-46`, `:52-54`, `:63`, `:69`, `:75-80`, `:103`, `:115` („przelewu” alone), `:120-122`
  - S-51 also searches for „przelew”, not only „Przelew własny”
- **Accounts footer and Total funds captions.** `ui.php:714` (`DashboardHoldings.vue:146`, „Łączna płynność” → „Suma kont”; the sum itself does not change), `:260`, `:756`.
- **Landing.** `ui.php:1220` („łączne środki z lokatami”, „osobno od wykonania budżetu”: the amount, so „Wykonanie” stays in a form S-51 words, and the caption follows Total funds).
- **Set-aside.** `ui.php:159-160`, `:641`; the switch `:643-644` stays.
- **Fixed Charge.** `ui.php:607` („rachunki wg faktu…”); the S-53 tile when it lands.
- **Counterparty.** `ui.php:988`.
- **Going to the Budget.** `ui.php:253`, `:699`, `:1120` (and `:576`, `:682` already right).
- **Current Plan.** `ui.php:316`, `:915`.
- **Tests:**
  - `tests/Feature/BudgetTest.php:834-837`
  - `tests/Feature/Mcp/AddCashOperationToolTest.php:176`
  - `tests/Feature/AppShellTest.php:54,58` (stays „szkic”)
  - `tests/e2e/reports.spec.ts`, `tests/e2e/reports-view.spec.ts`
  - `resources/js/lib/category-filter-options.test.ts`, `resources/js/lib/import-row-reasons.test.ts`
- **Dev kitchen sinks and fixtures** (hard-coded copies of replaced names; S-51 greps `resources/js/pages/dev` and the `*fixtures.ts` files again):
  - `resources/js/lib/reports-fixtures.ts:1495,1858` („Budżet w przygotowaniu”)
  - `resources/js/pages/dev/DialogsKitchenSink.vue:868` (the Align dialog sentence with „Pozostało”)
  - `resources/js/pages/dev/DashboardKitchenSink.vue:42,50`, `resources/js/pages/dev/AgendaKitchenSink.vue:33` („Otwórz budżet…”)
  - `resources/js/pages/dev/ImportPreviewSink.vue:319`, `resources/js/lib/import-preview-fixtures.ts:124` („Przelew własny”)
  - `resources/js/pages/dev/DialogsKitchenSink.vue:216-219`, `BudgetKitchenSink.vue:576,596,621`, `MonthPlanSink.vue:296`, `SettingsKitchenSink.vue:110`, `OperationsSink.vue:85` (scenario descriptions)
- **CSS comments (optional):** `resources/css/app.css:1613` („Plan aktualny”), `:2458`, `:2501` („Dochody”, „Suma dochodów”)
- **Rules and docs:**
  - `.ai/rules/js.md:40`, `.ai/rules/js-month-plan.md:15`, `.ai/rules/js-operations.md:23`
  - `context/foundation/design-system.md:58` („Przelew własny”), `:76` („ruch kapitałowy”), `:89`, `:93` („dostępny limit”, „z lokatami”), `:120` („Plan aktualny”), `:55`, `:74`, `:106` (dochód), `:18` („przelewu własnego”), `:19`, `:72` („dostępny limit”), `:99` („odkładam / dobieram”), `:100` (the Dashboard line: „Otwórz budżet”, „Dochody”, „Plan bieżący | Realizacja | Pozostało | Wykonanie”), `:102` („Dochód”); S-51 greps the whole file again
  - `README.pl.md:35` („plan aktualny”), `:42`, `:46`, `:176` („dochód gotówkowy”)
  - `context/foundation/test-plan.md:212` („w wykonaniu”)
  - Code comments (optional): `resources/js/lib/operations-create-availability.ts:13` („Przelew własny”)
- **Unchanged:** `app/Mcp/**` tool descriptions (English), the Import format column labels `ui.php:1055-1056`, Agenda's „stałe opłaty” `:692-694`, the phase badge and start action `ui.php:300-305` („Realizacja”, „Rozpocznij realizację”).

### Success Criteria:

#### Automated Verification:

- PRD Open Question 1 cites the ADR: `grep -n 'ADR-0116' context/foundation/prd-v4.md` finds the Open Question 1 line and FR-012
- No „rachunki do zapłaty” left in the PRD and roadmap: `grep -ci 'rachunki do zapłaty' context/foundation/prd-v4.md context/foundation/roadmap.md` returns `0` for both
- The roadmap points F-11 and S-51 at the ADR: `grep -c 'ADR-0116' context/foundation/roadmap.md` returns at least `2`
- The code map still matches the code: `grep -nE "Realizacja'|'Pozostało'|Roczny limit kategorii|Przelew własny|Ruch kapitałow|Łączna płynność|z lokatami|Domyślne odkładam|Faktycznie \(Wynik\)|Budżet w przygotowaniu|Otwórz budżet|Plan aktualny|kontrahenc|rachunki wg" lang/pl/ui.php lang/pl.json` lists only lines named in „Code places for S-51” (the „Unchanged” item included)
- Only documents under `context/` changed: `git status --porcelain --untracked-files=all | grep -v ' context/'` prints nothing

#### Manual Verification:

- The user reads PRD FR-016 and roadmap S-53 and sees the tile as „Do wydania X · Stałe opłaty do zapłaty Y, zakupy ok. Z”

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Testing Strategy

Documents only: no unit, feature or E2E test changes (AGENTS.md: pure copy needs no new tests, and nothing here reaches the code). The checks are the greps of each phase. The string assertions that will change when the names reach the code are listed in the S-51 code map.

### Manual Testing Steps:

1. Read the ADR-0116 table against the Decisions table of this plan, row by row.
2. Look up „Przelew własny”, „dochód”, „Wydane” and „Otwórz budżet” in the glossary the way an agent would; each lands on an `_Avoid_` line in the entry that names the chosen word.
3. Check that Month Remaining, Year after the Month and To Spend are unchanged (F-10's).

## Migration Notes

None. No stored data, prop, route or translation key changes.

## References

- Roadmap: `context/foundation/roadmap.md:88-100` (F-11), `:245-257` (S-53), `:269-279` (S-51)
- PRD: `context/foundation/prd-v4.md:136,145,153,215`
- Issues: #309 (F-11), #312 (S-51)
- Earlier draft: 2026-11-23 F-11 plan and brief (change-id `one-vocabulary-decision`), recovered from git blobs `7b00131ee7b98773cfc65e47e721e4873e93a936` and `2b49344f8efc1d323466441cdc6ee2aac83c97e0`
- Copy-only ADR pattern: `context/foundation/adr/0086-align-is-wyrownaj-in-the-ui.md`
- Closest precedent: `context/archive/2026-11-30-agenda-to-pay-decision/plan.md`
- Naming evidence: `context/domain/evidence/1-docs-language.md:266-284`, `context/domain/domain-distillation.md:236-239,285,289`
- To Pay names: `context/foundation/adr/0114-agenda-and-to-pay-of-a-fixed-charge.md`
- Parallel foundation that owns the Month Plan row names: F-10 (#308)

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: ADR-0116 and the glossary

#### Automated

- [x] 1.1 Exactly one ADR 0116 — a3e52f86
- [x] 1.2 The ADR names every chosen name — a3e52f86
- [x] 1.3 The ADR carries the worked examples — a3e52f86
- [x] 1.4 Every replaced variant sits on an _Avoid_ line of the glossary — a3e52f86
- [x] 1.5 The glossary cites the ADR in the touched entries — a3e52f86
- [x] 1.6 Month Remaining, Year after the Month and To Spend are untouched — a3e52f86
- [x] 1.7 Eight older ADRs point at 0116 — a3e52f86
- [x] 1.8 Only documents under context/ changed — a3e52f86

#### Manual

- [ ] 1.9 The user confirms the ADR-0116 table matches the planning answers
- [ ] 1.10 The user finds replaced variants on the right _Avoid_ lines

### Phase 2: Hand-off: PRD v4, roadmap and the S-51 code map

#### Automated

- [x] 2.1 PRD Open Question 1 cites the ADR — 3c20651d
- [x] 2.2 No „rachunki do zapłaty” left in the PRD and roadmap — 3c20651d
- [x] 2.3 The roadmap points F-11 and S-51 at the ADR — 3c20651d
- [x] 2.4 The code map still matches the code — 3c20651d
- [x] 2.5 Only documents under context/ changed — 3c20651d

#### Manual

- [ ] 2.6 The user sees the S-53 tile as „Stałe opłaty do zapłaty”
