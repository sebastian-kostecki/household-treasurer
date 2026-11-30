<!-- PLAN-REVIEW-REPORT -->
# Plan Review: Security and phone copy fixes

- **Plan**: context/changes/security-and-phone-copy-fixes/plan.md
- **Mode**: Deep
- **Date**: 2026-11-30
- **Verdict**: REVISE (SOUND after fixes)
- **Findings**: 0 critical, 5 warnings, 2 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | WARNING |
| Lean Execution | PASS |
| Architectural Fitness | PASS |
| Blind Spots | WARNING |
| Plan Completeness | WARNING |

## Grounding

18/18 paths ✓, 5/5 symbols ✓ (`data-mobile`, `table-header` nowrap, `destroy.form`, `SETTINGS_VIEW_FILES`, `auth.passkey`), brief↔plan ✓.

Confirmed in code:

- Fortify wraps both 2FA messages in `__()` (`FailedTwoFactorLoginResponse.php:21-22`, `ConfirmTwoFactorAuthentication.php:44-46`, error bag `confirmTwoFactorAuthentication`).
- `destroy.form()` exists (`PasskeyRegistrationController.ts:227`) and fits `ConfirmActionDialog`.
- Only `ManagePasskeys` listens to `remove`.
- `data-mobile="true"` wraps both `.kbd` and `.sidebar-hint` and appears nowhere else.
- Carbon follows `app.locale` through `Carbon\Laravel\ServiceProvider`.

## Findings

### F1 — Some server messages still reach the user in English

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: End-State Alignment
- **Location**: Phase 1 — §1 Polish copy, §2 Passkey error mapping
- **Detail**: The plan translated 3 passkey server strings and passed every `ServerError` message through. The package has five more strings, sent through `__()` by `InvalidPasskeyException::make()`:
  - „Unable to register passkey…”
  - „Unable to register this passkey.”
  - „Unable to verify passkey…”
  - „Passkey not recognized…”
  - „Unable to sign in with this account.”

  Two more strings have no `__()`:
  - `RequirePassword` answers 423 „Password confirmation required.” on the `password.confirm` passkey routes;
  - the throttle answers 429 „Too Many Attempts.”.
- **Fix A ⭐ Recommended**: Translate all ten strings in `lang/pl.json` and map `ServerError` by status:
  - 422: its own message;
  - 423: a new `auth.passkey` key, „Potwierdź hasło ponownie i spróbuj jeszcze raz.”;
  - anything else: generic.
  - Strength: The user learns what to do after the confirmation expires, and no English text can get through.
  - Tradeoff: One more key and three more test cases.
  - Confidence: HIGH — `ServerError` carries `.status` (`passkeys-CvoJRafx.js:101-106`).
  - Blind spot: A future non-422 package message falls back to generic.
- **Fix B**: The same strings, and any non-422 `ServerError` → generic.
  - Strength: Simpler, with no new key.
  - Tradeoff: There is no hint to confirm the password again.
  - Confidence: HIGH
  - Blind spot: None significant
- **Decision**: FIXED (Fix A)

### F2 — The "2FA enabled" kitchen sink scenario sends a request

- **Severity**: ⚠️ WARNING
- **Impact**: 🔎 MEDIUM — real tradeoff; pause to reason through it
- **Dimension**: Blind Spots
- **Location**: Phase 1 — §6 Kitchen sink
- **Detail**:
  - With 2FA on, `TwoFactorRecoveryCodes` fetches the codes in `onMounted` when the list is empty (`TwoFactorRecoveryCodes.vue:34-38`). The route sits behind `password.confirm`, which `/dev/ui/settings` does not confirm.
  - The scenario therefore shows an empty list or an error, so its state is not deterministic.
  - The composable state is module-level (`useTwoFactorAuth.ts:22-25`).
- **Fix A ⭐ Recommended**: The sink sets `useTwoFactorAuth().recoveryCodesList.value` to sample codes before the scenario renders.
  - Strength: A deterministic state that shows the code list itself.
  - Tradeoff: The sink depends on the composable's shared state.
  - Confidence: HIGH — the composable returns `recoveryCodesList` (`useTwoFactorAuth.ts:106`).
  - Blind spot: `ManageTwoFactor`'s `onUnmounted` clears the state when the sink switches views.
- **Fix B**: Drop the scenario and check the 2FA-on state manually.
  - Strength: No test hooks in the sink.
  - Tradeoff: It breaks "every view state in the sink".
  - Confidence: HIGH
  - Blind spot: None significant
- **Decision**: FIXED (Fix A)

### F3 — The guards will fail on more than the copy

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 1 — §4, §6
- **Detail**:
  - Adding the components to the guards fails on classes the plan never mentions:
    - `PasskeyItem`: `text-[11px]`, `hover:bg-destructive/10`, `rounded-xl`;
    - `ManagePasskeys`: `rounded-2xl`.
  - `ui-contract.test.ts:57` keeps an exception for `PasskeyItem`'s hand-written dialog. It must go once that dialog does.
- **Fix**: §4 replaces those classes; §6 removes the exception. Criterion 1.4 runs `ui-contract.test.ts`.
- **Decision**: FIXED

### F4 — The local .env has APP_LOCALE=en

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 1 — Manual Verification 1.6–1.8
- **Detail**:
  - `.env:8` has `APP_LOCALE=en`; `.env.example`, `.env.prod` and `phpunit.xml` have `pl`.
  - Under `en`, `lang/pl.json` and the Polish `diffForHumans()` do not apply.
  - The local manual pass would therefore show English even with a correct implementation.
- **Fix**: The manual step starts with `APP_LOCALE=pl` and `php artisan config:clear`. The risk is noted in Current State Analysis and in the brief.
- **Decision**: FIXED

### F5 — ColumnHeaderHint will not put ⓘ after the last word

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 2 — §3 Budget header labels wrap
- **Detail**: `ColumnHeaderHint` is `inline-flex items-center` with the label and the button as flex items. A wrapped label therefore gets the ⓘ centred beside the whole block, not after the last word. The plan said „only if needed”, but the change is needed.
- **Fix**: `ColumnHeaderHint` uses `items-end`, and the four Budget cells get `white-space: normal`. Month Plan headers are single lines, so they do not move.
- **Decision**: FIXED

### F6 — The "unsupported" line flashes before mount

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 1 — §4 PasskeyRegister
- **Detail**: `isSupported` starts as `false` (`@laravel/passkeys` `vue.js:47-49`). `PasskeyRegister.vue:66` therefore shows the line until mount in every browser.
- **Fix**: Show the line only after mount.
- **Decision**: FIXED

### F7 — "On PostgreSQL" in the Phase 3 gate is not true

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Phase 3 — Automated Verification
- **Detail**: `vendor/bin/sail composer ci:check` runs on SQLite (`phpunit.xml`). That is enough here, since the change touches no migrations or SQL, but the sentence was misleading, and the plan gave no command for a worktree.
- **Fix**: The criterion now gives the Sail command and the `scripts/worktree-run.sh testing_<db>` command.
- **Decision**: FIXED
