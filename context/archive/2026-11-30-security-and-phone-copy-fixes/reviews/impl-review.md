<!-- IMPL-REVIEW-REPORT -->
# Implementation Review: Security and phone copy fixes

- **Plan**: context/changes/security-and-phone-copy-fixes/plan.md
- **Scope**: Full plan
- **Reviewed phases**: 1, 2, 3
- **Date**: 2026-11-30
- **Verdict**: NEEDS ATTENTION
- **Findings**: 0 critical, 3 warnings, 4 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| Plan Adherence | WARNING |
| Scope Discipline | PASS |
| Safety & Quality | WARNING |
| Architecture | PASS |
| Pattern Consistency | WARNING |
| Success Criteria | PASS |

## Evidence

- Commits `4e5a120b`, `bd4a5de0`, `aa765fbf`, `d4ed9c02` (base `1c60a8cd`). Every planned change is present; none is missing.
- Run for this review on `d4ed9c02`: `composer ci:check` exit 0 (2214 passed, 4 skipped), `vendor/bin/sloppy ci` exit 0 (3 medium, 3 low), `npm run build` exit 0, `shell-mobile-menu.spec.ts` 4/4, the plan's English-literal grep with no hits.
- Manual rows: all 9 confirmed by the user on 2026-11-30.
- Checked and rejected: "passkey removal no longer keeps the scroll position". `resources/js/lib/visit-scroll.ts` keeps it for writes that return to the same page.
- `development` has moved (`59fe2c64`); the gate above ran before any rebase.
- After the fixes (uncommitted, on top of `d4ed9c02`): `composer ci:check` exit 0 (2220 passed, 4 skipped), `vendor/bin/sloppy ci` exit 0 (3 medium, 3 low), `shell-mobile-menu.spec.ts` and `two-factor-recovery-codes.spec.ts` passed. The verdicts below describe the state before the fixes.
- Rebased onto `59fe2c64` on 2026-11-30. Repeated there: `composer ci:check` exit 0 (2220 passed, 4 skipped), Sloppy exit 0, E2E 6/6 including `reduced-motion.spec.ts`.
- Rebased again onto `c68e2336` before the merge; commit ids here and in the plan are those of this second rebase.

## Findings

### F1 — Old recovery codes show after 2FA is turned off and on again

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: resources/js/composables/useTwoFactorAuth.ts:26, resources/js/components/TwoFactorRecoveryCodes.vue (onMounted)
- **Detail**: Pre-existing (same logic at `1c60a8cd`). `recoveryCodesList` is module state, cleared only when `ManageTwoFactor` unmounts. Disable is a non-GET Inertia `Form`, which preserves page state, so the component stays mounted. After enabling again and confirming, `TwoFactorRecoveryCodes` finds a non-empty list and does not fetch. The user can save codes that no longer work. Traced in code, not reproduced in a browser.
- **Fix A ⭐ Recommended**: Clear the list when `twoFactorEnabled` becomes false, in this branch, with a browser test written first.
  - Strength: Small change; removes a lock-out risk in the section this patch already rewrites.
  - Tradeoff: Goes beyond the plan (needs an addendum) and needs an E2E flow with a real 2FA enable.
  - Confidence: HIGH — the state flow is short and fully traced.
  - Blind spot: Not reproduced in a browser.
- **Fix B**: Open a separate bug change and GitHub issue.
  - Strength: Keeps S-59 as reviewed and manually checked.
  - Tradeoff: 1.6.1 ships with the bug.
  - Confidence: HIGH — nothing in S-59 depends on it.
  - Blind spot: Release timing of the follow-up.
- **Decision**: FIXED via Fix A (E2E test red before the fix, green after)

### F2 — Passkey dates read "1 godzina temu", and a test requires it

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Safety & Quality
- **Location**: app/Http/Controllers/Settings/SecurityController.php:34-35, tests/Feature/Settings/SecurityTest.php:139
- **Detail**: Carbon's `pl` locale uses the accusative only for `from_now`, not for `ago`, so the list shows "Dodano 1 minuta temu" or "Ostatnio użyty 1 godzina temu" (correct: "1 minutę / godzinę temu"). The plan's goal is Polish copy, and the test asserts the wrong form as expected.
- **Fix A ⭐ Recommended**: Give Carbon's `pl` `ago` the same accusative handling as `from_now`, and correct the assertion (test first).
  - Strength: Fixes seconds, minutes and hours at the source; these two lines are the only `diffForHumans()` calls in `app/`.
  - Tradeoff: A locale override to maintain.
  - Confidence: MEDIUM — the override mechanism has not been tried here.
  - Blind spot: Carbon upgrades may change the underlying strings.
- **Fix B**: Show the calendar date instead of a relative time.
  - Strength: No grammar cases at all.
  - Tradeoff: Changes what the list says; not in the plan.
  - Confidence: MEDIUM — a product choice.
  - Blind spot: Which date format the user wants here.
- **Decision**: FIXED via Fix A (tests red before the fix, green after)

### F3 — The wrong-code test posts an empty code

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Adherence
- **Location**: tests/Feature/Settings/SecurityTest.php:154
- **Detail**: Plan and Progress 1.2 name a wrong code. The test posts `''`, which Fortify rejects on its `empty()` check without verifying a code. The Polish message is still proven. Related: the eight passkey strings in `lang/pl.json` have no test, so a vendor wording change would silently bring English back.
- **Fix**: Post a six-digit wrong code against a valid base32 secret, and add a short test that the eight passkey strings translate.
- **Decision**: FIXED (break-check: red without the translation)

### F4 — No test keeps the promise of the account-deletion text

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: tests/Feature/Settings/ProfileUpdateTest.php:65, lang/pl/ui.php (`settings.delete_*`)
- **Detail**: The new copy says all data disappears. The only deletion test uses a User without data, although `financial_operations`, `own_transfers` and `capital_movements` have `restrictOnDelete` foreign keys. Deletion with demo data was checked once by hand on PostgreSQL during implementation and removed everything. Separately, the OAuth tables have no foreign key to users, so MCP token rows stay (pre-existing).
- **Fix**: Add a test that deletes a User with operations, an Own Transfer and a Capital Movement, and run it on PostgreSQL.
- **Decision**: FIXED (test added, passes on PostgreSQL, red when the user is not deleted)

### F5 — The kitchen sink's passkey removal calls the real route

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: resources/js/pages/dev/SettingsKitchenSink.vue (`samplePasskeys`)
- **Detail**: The sink's header says delete dialogs go to its validation endpoint. The sample passkeys have ids 1 and 2 and use `destroy.form(id)`, so confirming removal in `/dev/ui/settings` can delete a real local passkey. Local environment only.
- **Fix**: Give the samples ids that cannot exist, or add a form override as `DeleteUser` has.
- **Decision**: FIXED (negative sample ids)

### F6 — A passkey name over 255 characters answers in English

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Safety & Quality
- **Location**: resources/js/components/PasskeyRegister.vue (name `Input`)
- **Detail**: The package validates `name` with `max:255`, the input has no `maxlength`, and `lang/pl/validation.php` has no `max` line. A 422 message is passed through to the user. Found by reading the code.
- **Fix**: Add `maxlength="255"` to the input.
- **Decision**: FIXED

### F7 — `Heading` has no users left but the rule still recommends it

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Pattern Consistency
- **Location**: .ai/rules/js.md:21, resources/js/components/Heading.vue
- **Detail**: The change removed the last two imports. `design-system.md` dropped `Heading`, but the rule still says to check it first.
- **Fix**: Remove `Heading` from the rule and delete the component.
- **Decision**: FIXED
