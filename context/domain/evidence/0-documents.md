# Sources: documents

- documents: 7 requirements, ~210 narrative (106 ADRs, 102 archived changes, 1 open change, roadmap, changelog), 6 reference, 8 engineering

> Rewritten after the synthesis started: the first copy disappeared from the working tree together with the untracked documents marked **(gone)** below. The docs agent read them while they existed; their citations in `1-docs-language.md` can no longer be reopened, and the report rests no drift row on them.

## Domain documents

### Requirements and vision

| path | kind | what it is about |
| --- | --- | --- |
| `context/foundation/prd-mvp.md` | requirements (MVP PRD, 553 lines) | the original product requirements: summary, problem, goals, flows, functional requirements, business rules (§8), edge cases, acceptance criteria, out of scope |
| `context/foundation/mvp.md` | vision (182 lines) | short MVP description: goal, assumptions, scope, main objects (§4), main rules (§6), success criteria |
| `context/foundation/prd.md` | change PRD v1 (2026-11-01, brownfield) | first change after the MVP |
| `context/foundation/prd-v2.md` | change PRD v2 (2026-11-04) | second change |
| `context/foundation/prd-v3.md` | change PRD v3 (2026-11-08) | third change |
| `context/foundation/prd-v4.md` **(gone)** | change PRD v4 (2026-11-22, untracked draft) | readability of views and one vocabulary across views |
| `context/foundation/shape-notes.md` (+ `archive/shape-notes-*.md`) | discovery notes feeding the PRDs | the modified copy and `shape-notes-2026-11-22-1321.md` are gone |

### Narrative and history

| path | kind | what it is about |
| --- | --- | --- |
| `context/foundation/adr/*.md` | 106 ADRs (0001–0112, gaps) | decisions; ADR-0104 marks 0017–0022, 0029, 0030 as never built |
| `context/archive/<date>-<id>/` | 102 closed changes | change history |
| `context/changes/counterparty-icons/` **(gone)** | open change | research in progress |
| `context/foundation/roadmap.md` | roadmap with milestones and slices | the modified M-6 copy is gone; the committed copy shows M-5 (done) |
| `context/foundation/development-directions.md` | candidate future directions | includes the 2026-11-22 decision that the next version is UX fixes |
| `CHANGELOG.md` | release notes for people | versions to 1.6.0 |
| `context/audits/ux/2026-11-21_app-wide-review/*.md` **(gone)** | UX audit incl. a cross-view consistency table of names | |
| `context/audits/observability/2026-11-19_*.md` | observability audit | |

### Reference

| path | kind | what it is about |
| --- | --- | --- |
| `context/foundation/glossary.md` | glossary (262 lines) — the team's domain language | the richest single source of terms and rules |
| `README.md` | setup | |
| `AGENTS.md`, `CLAUDE.md` | agent instructions describing hard rules of the product | |
| `.ai/rules/*.md` | path-scoped rules for agents (23 files) | product rules per area |
| `context/foundation/agents/domain.md` | how to read domain docs | |
| `context/foundation/operations.md` | operations runbook (added by a commit during the run) | not read |

### Engineering

`context/foundation/tech-stack.md`, `test-plan.md`, `test-stack.md`, `health-check.md`, `stack-assessment.md`, `infrastructure.md`, `error-tracking.md`, `design-system.md` — read for rules only.

## Product goals

- `context/foundation/prd-mvp.md:5` — "Household Treasurer jest responsywną aplikacją webową do planowania rocznego budżetu domowego, rejestrowania jego wykonania oraz kontrolowania rzeczywistych środków na rachunkach bankowych, kontach gotówkowych i lokatach bankowych (Term Deposit)."
- `context/foundation/prd-mvp.md:7-10` — "Produkt łączy dwie odrębne perspektywy: **budżet** — plan początkowy, plan aktualny i wykonanie kategorii … **płynność** — Spendable Liquidity (salda kont) i Total funds (te salda plus bieżące salda lokat)."
- `context/foundation/prd-mvp.md:12` — "MVP obsługuje wielu niezależnych użytkowników. Konta logowania tworzy administrator. Każdy użytkownik zarządza wyłącznie własnymi danymi, używając stałej waluty bazowej PLN."
- `context/foundation/prd-mvp.md:30-36` (§3.1 Cele) — complete annual budget; unchanged initial plan apart from the current plan; income and expense tied to account and category; own transfers; term deposits and capital movements without effect on execution; controlled import; a clear picture of execution, Planned Balance, Month Result, Month Remaining, Spendable Liquidity and Total funds.
- `context/foundation/prd-mvp.md:39-56` (§3.2) — 14 success measures.
- `context/foundation/mvp.md:5` — "Household Treasurer pomaga jednej osobie przygotować roczny budżet domowy, rejestrować jego wykonanie i kontrolować środki na rachunkach bankowych, w gotówce oraz na lokatach (Term Deposit)."
- `context/foundation/mvp.md:171-182` (§8) — 8 success criteria, ending "rozróżniać wykonanie budżetu od bieżącego stanu środków."
- `AGENTS.md:3` — "Single-user household budget and liquidity tracker".
- `context/foundation/glossary.md:3` — "A single-user household budget and liquidity tracker: annual category plans versus real cash on bank and cash accounts."
- Non-goals: `context/foundation/prd-mvp.md:483-528` (§12) and `context/foundation/mvp.md:148-170` (§7).

## Change goals

- `context/foundation/prd-v4.md:46-60` **(gone)** — weekly reading of the Month Plan without decoding columns; one name per concept across views.
- `context/foundation/development-directions.md:55-57` — the next version is UX fixes.
- `prd.md`, `prd-v2.md`, `prd-v3.md` — Success Criteria sections of earlier changes (not used to judge the Core).

## Limitations

- Documents are abundant; the narrative is sampled (ADRs newest first plus those the glossary cites); the glossary is read in full.
- Tension in goals: multi-user (`prd-mvp.md:12`) vs one person / single-user (`mvp.md:5`, `AGENTS.md:3`).
- prd-v4.md, the UX audit and the M-6 roadmap disappeared during the run (see the note above).
