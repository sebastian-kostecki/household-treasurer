# One Polish UI name per concept (F-11) — Plan Brief

> Full plan: `context/changes/one-ui-name-per-concept/plan.md`

## What & Why

The same reading carries different Polish names between views, and some words mean two things on one screen:
- „Realizacja” is both the Budget phase badge and the amount column on the Dashboard.
- „Wykonanie” is an amount in the Budget, a percent on the Dashboard and the phase in a toast.
- „Dodaj dochód” ends with „Przychód zapisany.”

PRD v4 FR-012 asks for one name per concept. F-11 decides every name once, in the glossary and ADR-0116. S-51 (release 1.9.0) then renames every view at once, and S-53 builds its tile with the right words.

## Starting Point

All copy lives in `lang/pl/ui.php` and `lang/pl.json`. The glossary has no Polish name for Execution, Current Plan, Available Limit, Own Transfer, Capital Movement, Counterparty, Spendable Liquidity, Total funds or the execution phase. The UX review's consistency table that issue #309 cites was deleted. An earlier F-11 draft of 2026-11-23 survived as git blobs, and its 15-row table was re-decided here.

## Desired End State

ADR-0116 holds a 17-row table: concept → Polish name → variants it replaces → views. Each glossary entry carries its name in `Polish UI copy` and the old variants in `_Avoid_`. Eight older ADRs point to ADR-0116. PRD Open Question 1 is answered, and „stałe opłaty do zapłaty” replaces „rachunki do zapłaty” in the PRD, S-53 and S-62. S-51 has a code map of keys, tests and rules to rename. No view changes in this change.

## Key Decisions Made

| Decision | Choice | Why (1 sentence) |
| --- | --- | --- |
| Actual amount of the month | „Faktycznie”, both sections | One word for one value, different from the year's „Wykonanie”; the Month Plan does not change. |
| Income | „Przychody / przychód” everywhere | User's choice; Reports, Categories and every toast already say it. |
| Year amount, percent, phase | „Wykonanie”, „% planu”, „realizacja” (toast „Realizacja budżetu rozpoczęta.”) | Each word gets one meaning; „Postęp” no longer sits next to „Postęp roku”. |
| Year remainder | „Pozostały limit” (expense), „Do zrealizowania” (income) | Keeps the Budget; distinct from the Month Plan's „Zostało” (F-10). |
| Set-aside noun | „Odkładanie / dobieranie”; switch stays „Odkładam \| Dobieram”; „Domyślne odkładanie” | A noun reads naturally in the formula, the summary and Settings. |
| Fixed Charge | „stałe opłaty”, total „Stałe opłaty do zapłaty Y” (no „rachunki” exception) | One name, as on Agenda; „rachunek” stays the bank Account. |
| Batch from the 23.11 table | „Transfer własny”, „Ruch kapitału”, „Płynność dysponowalna” („konta, bez lokat”; the Dashboard Accounts footer is „Suma kont”, changed after the implementation review), „Łączne środki” („konta i lokaty”), „Nadawca / odbiorca”, „Przejdź do budżetu”, „Plan bieżący”, Reports „Kwota” → „Wykonanie” | In each row one variant already prevails or the glossary already rules. |
| New rows | „Wynik” instead of „Faktycznie (Wynik)”; „w szkicu” instead of „Budżet w przygotowaniu”; To Pay, Month Plan family, draft „Plan” and form fields unchanged | „Faktycznie” keeps one meaning; the draft phase has one name. |
| Where the names live | Glossary entries plus ADR-0116 | AGENTS.md requires an ADR for _Avoid_ changes; the glossary is where agents look a name up. |
| Rules, design system, README | Changed by S-51 with the code | A rule must not contradict the running code between the two changes. |

## Scope

**In scope:**
- ADR-0116 with the 17-row table.
- The glossary entries Execution, Year Elapsed, Budget, Current Plan, Available Limit, Category, Financial Operation, Set-aside, Default Set-aside Percent, Irregular Rate, Month Result, Rhythm, To Pay, Own Transfer, Capital Movement, Spendable Liquidity, Total funds and Counterparty.
- „Amended by” lines in ADR-0038, 0043, 0044, 0045, 0050, 0079, 0084 and 0093.
- PRD v4: Open Question 1, FR-007, FR-012, FR-016 and step 2.3.
- Roadmap: F-11, S-51, S-53 and S-62.
- The S-51 code map.

**Out of scope:**
- `lang/`, code, tests, `.ai/rules/`, `design-system.md` and the READMEs (all S-51).
- The Month Plan row readings: the new name of Month Remaining, „Zostało”, „zostaje” (all F-10).
- Calculations, MCP fields, stored data, and issues #309 and #312.

## Architecture / Approach

The ADR comes first, because the glossary cites it and AGENTS.md requires it for _Avoid_ changes. Each name then goes into the entry of its concept, and only there. The hand-off (PRD, roadmap, code map) comes last and points S-51 and S-53 at the ADR. The worked examples use the user's figures: Artykuły spożywcze 36 000,00 / 32 640,29 / 3 359,71 / 91% in 2026, and December To Spend 244,13 with „stałe opłaty do zapłaty” 3 404,88.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. ADR-0116 and the glossary | Decision table, names and _Avoid_ variants in 18 entries, eight amended ADRs | A glossary edit slips into F-10's entries (Month Remaining, Year after the Month, To Spend) |
| 2. Hand-off | PRD OQ1 and „stałe opłaty do zapłaty”, roadmap F-11/S-51/S-53, checked S-51 code map | The code map drifts if `development` changes `lang/` before the phase runs |

**Prerequisites:** none; PRD v4 and the roadmap are on `development`.
**Estimated effort:** one short session, documents only.

## Open Risks & Assumptions

- **Glossary ahead of code.** Until S-51 (release 1.9.0), the glossary names copy the app does not show yet. AGENTS.md prescribes this order (glossary and ADR, then code), and Agenda stays on today's names (FR-012).
- **„Do zrealizowania” and „realizacja” share a root.** Accepted: as a verb form it reads differently from the phase.
- **F-10 runs later on the same glossary.** It renames Month Remaining. „Pozostały limit” is already taken by Available Limit here, so F-10 must pick another word.
- **S-50 claims ADR-0116 too** (same release 1.7.0). The change that writes first takes 0116; if S-50 lands first, Phase 1 uses the next free number and puts it in place of 0116 everywhere.
- **The 23.11 draft lives only in unreachable git blobs** and may be garbage-collected. The plan carries its content, so nothing depends on the blobs.

## Success Criteria (Summary)

- Every concept on the F-11 list has exactly one Polish name in the glossary, with the old variants on `_Avoid_`.
- S-51 can rename every view from ADR-0116 and the code map without asking a naming question.
- No file outside `context/` changes.
