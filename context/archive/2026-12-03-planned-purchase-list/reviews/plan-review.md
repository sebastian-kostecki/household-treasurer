<!-- PLAN-REVIEW-REPORT -->
# Plan Review: Planned Purchase List (S-62)

- **Plan**: context/changes/planned-purchase-list/plan.md
- **Mode**: Deep
- **Date**: 2026-12-14
- **Verdict**: REVISE (SOUND after the fixes)
- **Findings**: 1 critical, 5 warnings, 2 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | WARNING |
| Lean Execution | PASS |
| Architectural Fitness | WARNING |
| Blind Spots | FAIL |
| Plan Completeness | WARNING |

## Grounding

Referenced paths and symbols found in code, brief and plan consistent, Progress matches the phases. Account deletion against the restrict foreign key was not probed (PostgreSQL was not running); the Phase 1 profile test covers it.

## Findings

### F1 — Rollback can stop halfway

- **Severity**: ❌ CRITICAL
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 1 — migrations
- **Detail**: The plan had two migrations. The migrator runs each `down()` in its own transaction, newest first, so with purchases and all parts at 0 the part column is dropped and then the table migration refuses. The deployed code then reads a missing column (merge fails; a v14 backup would write a null part that restore refuses).
- **Fix**: One migration; `down()` checks purchases before dropping anything.
- **Decision**: FIXED

### F2 — Way back cannot clear purchase parts

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Blind Spots
- **Location**: Phase 1 and Phase 2 runbook
- **Detail**: `down()` refused on a non-zero part, but ADR-0118 keeps a part after its purchase is deleted, so "delete purchases in the app" would not unblock it once S-63/S-64 write parts. PRD v4 FR-010 asks for a refusal only while a purchase exists.
- **Fix**: Refuse only while a purchase exists; the runbook names the lost parts. S-65 extends the runbook for bought purchases.
- **Decision**: FIXED

### F3 — Restored Category misses the executing Budget

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: End-State Alignment
- **Location**: Phase 1 — join at start
- **Detail**: A Category archived when execution starts is skipped; `RestoreCategory.php:25-33` never adds a line to an executing Budget, so the waiting purchase stays without one.
- **Fix**: `RestoreCategory` adds the 0-plan line where a purchase of that year has none, with a test.
- **Decision**: FIXED

### F4 — v13 loses reconciliation validation

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 2 — Restore
- **Detail**: `RestoreUserData.php:178` is `=== SNAPSHOT_VERSION`, not a version list, so "add 13 to every list" misses it and no existing test would fail.
- **Fix**: Accept 13 and 14 there; add a v13 refusal test.
- **Decision**: FIXED

### F5 — Rollback file lists and unload test missing

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 1 — Tests
- **Detail**: `CategoryListMigrationTest.php` and `ControlNumbersCommandTest.php` roll back S-18, which drops `categories`; the new foreign key would block it. The unload tests are in `LoadBudgetSheetTest.php`, which the plan did not name.
- **Fix**: Add the migration to both lists and both files to the success criteria.
- **Decision**: FIXED

### F6 — Phase 5 misses UI conventions

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Architectural Fitness
- **Location**: Phase 5
- **Detail**: Month field was a reka `Select` (rule: `.native-select`); no locative for the month heading; no „Kwoty w zł” footer; `check-ui-literals.mjs` not listed; `CategorySelect` hides a pick that is not in its options; a bare checkbox does not fit the `boolean` rule.
- **Fix**: Contracts updated for each.
- **Decision**: FIXED

### F7 — Merge copy omits purchases

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: End-State Alignment
- **Location**: Phase 1 — Category Merge
- **Detail**: `categories.merge_description` lists operations, plans and Collected only.
- **Fix**: Name purchases in the copy; no preview count.
- **Decision**: FIXED

### F8 — README check passes without the Polish file

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 2 success criteria
- **Detail**: `README.pl.md:160` says „wersja 13”, which `grep "version 13"` does not match.
- **Fix**: Grep both spellings.
- **Decision**: FIXED
