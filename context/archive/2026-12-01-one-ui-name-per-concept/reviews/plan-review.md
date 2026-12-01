<!-- PLAN-REVIEW-REPORT -->
# Plan Review: One Polish UI name per concept (F-11)

- **Plan**: context/changes/one-ui-name-per-concept/plan.md
- **Mode**: Deep
- **Date**: 2026-12-01
- **Verdict**: REVISE (SOUND after fixes)
- **Findings**: 0 critical, 3 warnings, 2 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | WARNING |
| Lean Execution | PASS |
| Architectural Fitness | PASS |
| Blind Spots | WARNING |
| Plan Completeness | WARNING |

## Grounding

- Paths: 8/8 found (six ADRs, PRD v4, glossary).
- Code-map grep: 23 of 25 hits are listed.
- brief↔plan: consistent.
- Progress↔Phase: consistent.

The sub-agent confirmed the following claims:
- The only Polish UI copy outside `lang/` is `Spinner.vue` „Ładowanie” and the unit „zł” in `format.ts`.
- The MCP descriptions are in English.
- The test list holds.

## Findings

### F1 — ADR-0116 is also claimed by S-50

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Blind Spots
- **Location**: Key Discoveries; Phase 1 §1
- **Detail**:
  - The plan of `month-plan-proposal-entry` (S-50, `plan.md:74,110`) also writes ADR-0116.
  - S-50 ships in the same release 1.7.0 and runs in parallel with F-11 (`roadmap.md:109`).
  - The F-11 plan hard-coded 0116 in the file name, the glossary citations, the amended-by lines, the PRD, the roadmap and every check.
- **Fix A ⭐ Recommended**: Use 0116 or the next free number, and put that number in place of 0116 everywhere.
  - Strength: Works in either order and mirrors the rule already in S-50.
  - Tradeoff: The checks must be read with the substituted number.
  - Confidence: HIGH — the same convention as S-50.
  - Blind spot: None significant.
- **Fix B**: Reserve 0116 for F-11 and move S-50 to 0117.
  - Strength: Fixed numbers in both plans.
  - Tradeoff: Edits another change's plan. If S-50 lands first, the clash returns.
  - Confidence: MED — the implementation order is not set.
  - Blind spot: The implementation order.
- **Decision**: FIXED (Fix A). The plan now says so in Key Discoveries and as a „Number” paragraph in Phase 1 §1. The risk is listed in the brief.

### F2 — S-51 code map incomplete; check 2.4 would fail

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 2, „Code places for S-51” and check 2.4
- **Detail**:
  - The check 2.4 grep matches two lines that are not on the map:
    - `ui.php:300` „Realizacja”, the phase badge, which stays.
    - `ui.php:1220` on the Landing: „łączne środki z lokatami”.
  - The map also missed these places:
    - `README.pl.md:33,35,176`
    - `test-plan.md:212`
    - `design-system.md:76,89,93,120`
- **Fix**: Add the missing places to the map, list `:300-305` under „Unchanged”, and let check 2.4 count the „Unchanged” item.
- **Decision**: FIXED

### F3 — ADR-0038 and ADR-0079 also state a replaced name

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: End-State Alignment
- **Location**: Phase 1 §3, check 1.7
- **Detail**:
  - ADR-0038:5 names the menu „(Dochód, …)”.
  - ADR-0079:3 names the sections „(Dochody, Wydatki)”.
  - Neither was on the amended list.
- **Fix**: Add both ADRs with their old → new lines, check eight ADRs in check 1.7, and update the Desired End State, the ADR's Relation section and the brief.
- **Decision**: FIXED

### F4 — Check 1.6 sees only entry headings

- **Severity**: OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 1, check 1.6
- **Detail**:
  - A glossary entry is a `**Term**:` heading line followed by a definition line and an `_Avoid_` line.
  - The old grep matched only the heading line.
- **Fix**: Compare each F-10 entry block in HEAD with the working file using awk and diff.
- **Decision**: FIXED

### F5 — Check 2.2 expects Socratic quotes; S-62 not named

- **Severity**: OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 2 §2, check 2.2
- **Detail**:
  - The PRD has no Socratic quote with „rachunki do zapłaty”.
  - `roadmap.md:198` (S-62) carries the phrase, but the plan named only S-53.
- **Fix**: Check 2.2 returns a plain 0, and the roadmap contract names S-62 (:198).
- **Decision**: FIXED
