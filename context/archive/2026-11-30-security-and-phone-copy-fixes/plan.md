# Security and phone copy fixes Implementation Plan

## Overview

Roadmap slice S-59 (issue #320, PRD v4 FR-014, patch 1.6.1) bundles four fixes:

- the user reads the two-factor and passkey sections of Settings → Security in Polish, including the messages that come from Fortify, the passkey server and the `@laravel/passkeys` client;
- the phone menu shows no keyboard hints;
- the Budget table headers no longer run into each other;
- „Usuń konto” clearly deletes the login account and all its data, not a bank Account.

It adds no data, migration, prop or domain rule.

## Current State Analysis

- **Two-factor and passkey sections are English and off-recipe.** Six components carry about 40 English literals in templates and scripts:
    - `resources/js/components/ManageTwoFactor.vue`
    - `resources/js/components/TwoFactorSetupModal.vue` (`modalConfig` at :51–67, „Back”, „Confirm”)
    - `resources/js/components/TwoFactorRecoveryCodes.vue`
    - `resources/js/components/ManagePasskeys.vue`
    - `resources/js/components/PasskeyItem.vue`
    - `resources/js/components/PasskeyRegister.vue`

  `resources/js/composables/useTwoFactorAuth.ts:44,58,87` adds three more („Failed to fetch …”); those already report the cause through `reportClientError`. Both sections use `Heading` instead of `SettingsPanel`. The exception is written down as temporary in `.ai/rules/js.md` („`Heading` stays only in the two-factor and passkeys sections until their own change”) and in `context/foundation/design-system.md:93,95`. The archived `settings-atrament-ui` change deferred this work as „a separate change” (`context/archive/2026-11-06-settings-atrament-ui/plan-brief.md:42,63`).
- **Package messages are English.**
    - Fortify: „The provided two factor authentication code was invalid.” and the recovery-code variant (`vendor/laravel/fortify/src/...`).
    - Passkeys server, all through `__()` (`vendor/laravel/passkeys/src`):
        - request validation: „Invalid credential format.”, „Passkey registration session expired. Please try again.”, „Passkey verification session expired. Please try again.”;
        - `InvalidPasskeyException::make()` (key `credential`): „Unable to register passkey. Please try again.”, „Unable to register this passkey.”, „Unable to verify passkey. Please try again.”, „Passkey not recognized. It may have been removed from your account.”, „Unable to sign in with this account.”
    - Without `__()`, so not translatable: `RequirePassword` answers 423 „Password confirmation required.” (the `user/passkeys` routes, options included, sit behind `password.confirm`), and the throttle answers 429 „Too Many Attempts.”.
    - None of these is in `lang/pl.json`.
    - The local `.env` has `APP_LOCALE=en` (`.env.example`, `.env.prod` and `phpunit.xml` have `pl`), so the local app shows these messages and `diffForHumans()` in English whatever `lang/pl.json` says.
    - The `@laravel/passkeys` client wraps browser failures into named errors: `NotSupportedError`, `UserCancelledError`, `PasskeyExistsError`, `ServerError` (server message), `InvalidDomainError`, `UnexpectedResponseError`, generic `PasskeyError`. Each carries an English `message` (`node_modules/@laravel/passkeys/dist/passkeys-CvoJRafx.js:3-40`).
    - `usePasskeyRegister` and `usePasskeyVerify` expose both the message ref and the error object.
    - `PasskeyRegister.vue` and `PasskeyVerify.vue:74` (login and password confirmation) print the English message as is.
- **Passkey removal uses a hand-written `Dialog`.** `PasskeyItem.vue` emits `remove` to `ManagePasskeys.vue`, which calls `router.delete(destroy.url(id))`. The settings rule says confirmations use `ConfirmActionDialog` with a Wayfinder `.form()`.
- **The phone menu shows keyboard hints.** `NavMain.vue:40` (digit `kbd` per view), `AppSidebar.vue:70` (`Ctrl+K`/`⌘K` `kbd`) and `AppSidebar.vue:89` („Skróty: 1–7 widoki, …”, `.sidebar-hint`) render in the mobile `Sheet` too. Below 768 px the sidebar is a `SheetContent` with `data-mobile="true"` (`resources/js/components/ui/sidebar/Sidebar.vue:37`). The command palette's `.kbd` lives in its own dialog, outside that sheet.
- **Budget headers overflow.** The `table-header` utility has `whitespace-nowrap` (`resources/css/app.css:302`). From `xl` the four amount columns are `minmax(6.5rem, 1fr)` (`app.css:1238`).
    - At 1280 px with the sidebar those columns sit at their 104 px minimum.
    - „Plan początkowy ⓘ” (about 115 px) and „Pozostały limit ⓘ” overflow into the 12 px gap and the neighbour.
    - The labels come from `BudgetCategoryHeaderRow.vue` through `ColumnHeaderHint.vue`. `ColumnHeaderHint` is also used by `MonthPlanTable.vue`.
- **„Usuń konto” is ambiguous.** `lang/pl/ui.php:158-163`: the title and button say „Usuń konto”, the dialog says „Czy na pewno chcesz usunąć konto?”, and only the description says „konto logowania”. This is ambiguity B-01 in `context/domain/domain-distillation.md:135`. The glossary User entry (`context/foundation/glossary.md:7-9`) avoids „Account” for the login but names no Polish UI copy.

    Deleting a User cascades to Budgets, the Category list and Category Groups, Accounts, Term Deposits, Financial Operations, Own Transfers, Capital Movements, Balance Reconciliations, MCP operation requests and passkeys (`cascadeOnDelete` in the migrations).

## Desired End State

- **Settings → Security.** Password, two-factor and passkey sections are three `SettingsPanel`s with Polish copy from `t.settings.*`. Nothing English shows in any state: 2FA off, setup modal (QR, key, code), 2FA on with recovery codes, passkey list, add, remove, unsupported browser, a wrong 2FA code, a cancelled passkey prompt.
- **Login and password confirmation.** A passkey failure reads in Polish.
- **Phone menu.** At 390 px the open menu shows no `kbd` and no „Skróty: …” line. From 768 px the sidebar keeps both.
- **Budget table.** At 1280 px with the sidebar, every header label stays inside its column. Long labels wrap to a second line, with the ⓘ after the last word.
- **Danger zone.** Settings shows „Usuń konto logowania” as the panel title, the button and the confirm label. The description and the dialog list what disappears. The glossary records „konto logowania” as the Polish UI copy of User.
- **Gate and changelog.** `composer ci:check` and Sloppy are green. `CHANGELOG.md` `[Unreleased]` has a „Fixed” section for these four fixes.

### Key Discoveries:

- `SettingsPanel` + `FormField` + `ConfirmActionDialog` is the settings recipe (ADR-0049, `.ai/rules/js.md` „Settings pages follow ADR-0049”). `DeleteUser.vue` is the reference implementation.
- `tests/Unit/SettingsHardcodedUiTest.php:8-18` lists the guarded settings files. It forbids `import Heading` and checks that every `t.settings.<key>` exists in `lang/pl/ui.php`. `scripts/check-ui-literals.mjs:61-65` guards the same views for `npm run check:ui`.
- `.ai/rules/js-auth.md`:
    - lib files for entry screens are named `resources/js/lib/auth-*.ts`;
    - `PasskeyVerify` labels come from `t.auth.*` (`lang/pl/ui.php:60` `auth.passkey`);
    - a new entry-screen state goes to `/dev/ui/auth`.
- Settings kitchen sink `resources/js/pages/dev/SettingsKitchenSink.vue:144-171` has only „Bezpieczeństwo bez 2FA i kluczy dostępu” and „z 2FA i kluczami dostępu” (2FA off, no passkeys).
- `tests/Feature/Settings/SecurityTest.php` already asserts the Security props with `assertInertia`. `passkeys[].created_at_diff` / `last_used_at_diff` come from `diffForHumans()` in `app/Http/Controllers/Settings/SecurityController.php:34-35`.
- `tests/e2e/shell-mobile-menu.spec.ts` already opens the phone menu at 390 px.
- Budget states live in `/dev/kitchen-sink/budget` (`routes/web.php:58`). Month Plan headers (the other `ColumnHeaderHint` user) live in `/dev/month-plan`.
- `CHANGELOG.md` rule: a patch never has an „Added” section.

## What We're NOT Doing

- No change to `resources/js/components/ui/**`. This includes the English sr-only „Sidebar” / „Displays the mobile sidebar.” in `ui/sidebar/Sidebar.vue:44-46`, which is a shell-wide primitive edit for its own change.
- No change to the two-factor setup wizard's flow or layout. `TwoFactorSetupModal` stays a dialog wizard, and only its copy changes.
- No hiding of keyboard hints on touch devices at 768 px and above (tablets with the fixed sidebar keep them). `aria-keyshortcuts` stays on the links.
- No change to the Budget columns, breakpoints or the `table-header` utility for other tables. Month Plan headers stay as they are.
- No other renaming of „konto”. F-11 / S-51 own the names of the other concepts. The bank Account stays „konto”.
- No version bump, tag or release. Releasing 1.6.1 (with S-60) happens outside this plan.
- No ADR. No glossary rule or _Avoid_ term changes: the User entry only gains its Polish UI copy, as other entries have. No token or colour meaning changes. The `Heading` exception was temporary by its own wording (ADR-0049).

## Implementation Approach

The work runs in three phases.

1. **Security sections.** The biggest piece goes first, alone. Copy moves to `lang/pl/ui.php`, both sections adopt the settings recipe, package messages get Polish lines in `lang/pl.json`, and one pure function maps client passkey errors by `name` to Polish for both the settings and the entry screens. The tracker keeps receiving the original error.
2. **Two CSS fixes.** The phone menu and the Budget headers land together, each scoped by a selector, so no other view moves.
3. **Copy, glossary and changelog.** The danger-zone copy, the glossary line and the changelog close the change with the full gate.

## Phase 1: Security sections in Polish

### Overview

Two-factor and passkey sections become `SettingsPanel`s with Polish copy. Messages from Fortify, the passkey server and the passkey client read in Polish wherever they show. The kitchen sink and the UI guards cover the new states and files.

### Changes Required:

#### 1. Polish copy

**File**: `lang/pl/ui.php`, `lang/pl.json`

**Intent**: Move every visible two-factor and passkey string into translations so no English literal stays in the components, and translate the package messages that reach the user.

**Contract**:

- New flat keys in the `settings` group, prefixed `two_factor_*`, `recovery_codes_*` and `passkeys_*`. They cover:
    - panel titles and descriptions;
    - enabled and disabled body text, buttons, the setup modal configurations, back and confirm;
    - recovery-code texts, list metadata („Dodano …”, „Ostatnio użyty …”), add, register and remove texts, the placeholder and help text;
    - the remove confirmation and the error strings of `useTwoFactorAuth`.
- New keys in `auth.passkey` for the client error messages, shared by settings and entry screens: cancelled, already registered, unsupported, password confirmation expired („Potwierdź hasło ponownie i spróbuj jeszcze raz.”), generic.
- `lang/pl.json` gains Polish lines for the ten translatable server messages quoted in Current State Analysis (two Fortify, eight passkeys).
- Terminology: „uwierzytelnianie dwuskładnikowe” (2FA) and „klucz dostępu” (passkey), matching the existing `auth.passkey` copy and the kitchen-sink captions.

#### 2. Passkey error mapping

**File**: `resources/js/lib/auth-passkey-error.ts` (new), `resources/js/lib/auth-passkey-error.test.ts` (new)

**Intent**: Turn a `@laravel/passkeys` error into the Polish sentence the user sees.

**Contract**:

- Signature: a pure function taking the error (`{ name: string; message: string; status?: number } | null`, the composables' `errorInstance`) and the `auth.passkey` messages, returning `string | null`.
- Mapping by `name`:
    - `UserCancelledError` → cancelled;
    - `PasskeyExistsError` → already registered;
    - `NotSupportedError` → unsupported;
    - `ServerError` by `status`: 422 → its own `message` (validation and `InvalidPasskeyException`, Polish from `lang/pl.json`); 423 → password confirmation expired; any other status (429, 5xx) → generic, so the untranslatable „Too Many Attempts.” and server errors never show;
    - anything else, including `InvalidDomainError`, `UnexpectedResponseError` and plain `PasskeyError` → generic.
- `null` in → `null` out.
- The test covers each branch, each `ServerError` status included.

#### 3. Two-factor section

**File**: `resources/js/components/ManageTwoFactor.vue`, `resources/js/components/TwoFactorSetupModal.vue`, `resources/js/components/TwoFactorRecoveryCodes.vue`, `resources/js/composables/useTwoFactorAuth.ts`

**Intent**: Put the section on the settings recipe and read every text from `t.settings.*`.

**Contract**:

- `ManageTwoFactor` renders a `SettingsPanel` (title and description from `t.settings`) instead of `Heading`. The enable, continue and disable actions sit in the panel footer per ADR-0049, and „Wyłącz” stays `destructive`.
- Props are unchanged.
- The composable keeps `reportClientError(error)` before pushing the Polish message.

#### 4. Passkey section

**File**: `resources/js/components/ManagePasskeys.vue`, `resources/js/components/PasskeyItem.vue`, `resources/js/components/PasskeyRegister.vue`

**Intent**: Put the section on the settings recipe, read texts from `t.*`, show Polish passkey errors, and confirm removal through the shared confirmation.

**Contract**:

- `ManagePasskeys` renders a `SettingsPanel`.
- `PasskeyItem` removal becomes a `ConfirmActionDialog` with `destroy.form(passkey.id)`, from the Wayfinder action `@/actions/Laravel/Passkeys/Http/Controllers/PasskeyRegistrationController`. The `remove` emit and the `router.delete` handler in `ManagePasskeys` go away.
- The pre-Atrament classes that the guards reject go too: `text-[11px]`, `hover:bg-destructive/10` and `rounded-xl` in `PasskeyItem`, `rounded-2xl` in `ManagePasskeys`, replaced by named styles and tokens (`meta`, `rounded-lg`, the `IconAction` / `ConfirmActionDialog` trigger).
- `PasskeyRegister` shows `passkeyErrorMessage(errorInstance, t.auth.passkey)` instead of the raw `error`. `onError: reportClientError` stays.
- `PasskeyRegister` shows the „unsupported” line only after mount. `isSupported` starts `false` and is set in the composable's `onMounted`, so today the line flashes in every browser.

#### 5. Entry-screen passkey errors

**File**: `resources/js/components/PasskeyVerify.vue`

**Intent**: The login and password-confirmation passkey error reads in Polish, through the same function.

**Contract**:

- `InputError` gets `passkeyErrorMessage(errorInstance, t.auth.passkey)` instead of the raw `error`.
- No new `/dev/ui/auth` state. That sink is driven by props (`AuthKitchenSinkController::SCREENS`), while the passkey error is client state after a browser prompt. The function test and a manual cancelled login cover it.

#### 6. Kitchen sink, guards, rules

**File**: `resources/js/pages/dev/SettingsKitchenSink.vue`, `tests/Unit/SettingsHardcodedUiTest.php`, `scripts/check-ui-literals.mjs`, `resources/js/ui-contract.test.ts`, `.ai/rules/js.md`, `context/foundation/design-system.md`

**Intent**: Show every new state, guard the six components like the other settings files, and remove the temporary `Heading` exception from the docs.

**Contract**:

- The kitchen sink adds two Security scenarios from props:
    - 2FA enabled, with sample recovery codes;
    - a passkey list with one key used and one never used.

  With 2FA on, `TwoFactorRecoveryCodes` fetches the codes in `onMounted` when the list is empty, from a `password.confirm` route that `/dev/ui/settings` does not confirm. The sink therefore sets `useTwoFactorAuth().recoveryCodesList.value` to sample codes in its setup, before the scenario renders, so no request is sent. The setup modal and the unsupported-browser line depend on HTTP calls or browser support, so they are checked manually.
- The six components join `SETTINGS_VIEW_FILES` and the settings list in `check-ui-literals.mjs`.
- The `PasskeyItem.vue` exception in `resources/js/ui-contract.test.ts:57` (cancel button of its hand-written dialog) is removed with that dialog. The exception list only shrinks.
- In `.ai/rules/js.md`, delete the sentence „`Heading` stays only in the two-factor and passkeys sections until their own change.”
- In `design-system.md`, delete `Heading` (only in the 2FA/passkeys sections) from the „Gotowe elementy” list at :93, and delete the exception clause at :95.
- After editing the rule, run `php artisan boost:index-rules`.

#### 7. Feature tests

**File**: `tests/Feature/Settings/SecurityTest.php` (and a Fortify 2FA confirmation test file if one fits better)

**Intent**: Prove the server-side texts the user reads are Polish.

**Contract**:

- With a passkey created in the test, `assertInertia` shows `passkeys.0.created_at_diff` in Polish (for example, it contains „temu”). If it does not, the controller sets the locale explicitly. This test is written first.
- Posting a wrong code to the 2FA confirmation returns the Polish Fortify message in the `confirmTwoFactorAuthentication` error bag.

### Success Criteria:

#### Automated Verification:

- `auth-passkey-error.test.ts` passes for every error name: `vendor/bin/sail npm run test -- resources/js/lib/auth-passkey-error.test.ts`
- `SecurityTest` passes with the Polish `created_at_diff` and the Polish wrong-code message: `vendor/bin/sail artisan test --compact tests/Feature/Settings/SecurityTest.php`
- `SettingsHardcodedUiTest` passes with the six components listed: `vendor/bin/sail artisan test --compact tests/Unit/SettingsHardcodedUiTest.php`
- UI literal guard, UI contract test and type check pass: `vendor/bin/sail npm run check:ui`, `vendor/bin/sail npm run test -- resources/js/ui-contract.test.ts` and `vendor/bin/sail npm run types:check`
- No English literal is left in the six components and `useTwoFactorAuth.ts`. Check with `grep -nE "['\">][A-Z][a-z]+ [a-z]+" resources/js/components/{ManageTwoFactor,TwoFactorSetupModal,TwoFactorRecoveryCodes,ManagePasskeys,PasskeyItem,PasskeyRegister}.vue resources/js/composables/useTwoFactorAuth.ts`: the only hits allowed are class names and props.

#### Manual Verification:

- With `APP_LOCALE=pl` in the local `.env` (it is `en` today; run `php artisan config:clear` after the change), in the running app, behind password confirmation, Settings → Security shows three panels, all in Polish. Check 2FA off, the setup modal (QR, key, code step), a wrong code, 2FA on with recovery codes shown and regenerated, and 2FA off again.
- Adding a passkey and then cancelling the browser prompt shows the Polish „cancelled” message. Adding one succeeds and lists it with „Dodano …” in Polish. Removing it goes through the confirmation dialog.
- Login with a passkey, cancelled, shows the Polish message.
- `/dev/ui/settings` shows the new scenarios in light and dark mode. In a browser without passkey support (or with WebAuthn disabled), the passkey panel shows the Polish „unsupported” line.

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase. Phase blocks use plain bullets; the corresponding checkboxes live in `## Progress`.

---

## Phase 2: Phone menu and Budget headers

### Overview

Two scoped CSS fixes. The mobile sheet hides keyboard hints, and the Budget execution header lets long amount labels wrap.

### Changes Required:

#### 1. No keyboard hints in the phone menu

**File**: `resources/css/app.css` (next to `.kbd` and `.sidebar-hint`, about :688–695)

**Intent**: Hide the `kbd` marks and the shortcut line when the sidebar is the mobile sheet, without touching `components/ui`.

**Contract**:

- One rule under `[data-mobile='true']` hides `.kbd` and `.sidebar-hint`.
- The command palette's `.kbd` (outside the sheet) and the desktop sidebar are unaffected.
- `aria-keyshortcuts` on the links stays.

#### 2. E2E assertion

**File**: `tests/e2e/shell-mobile-menu.spec.ts`

**Intent**: Keep the phone menu free of hints, and keep them on desktop.

**Contract**:

- After „Otwórz menu” at 390 px, the sheet's `.kbd` elements and the „Skróty:” line are hidden.
- A second test at a desktop width (for example 1280 px) sees the digit `kbd` next to a view and the shortcut line.

#### 3. Budget header labels wrap

**File**: `resources/css/app.css` (`.budget-category-header-row`, about :2121–2135), `resources/js/components/ColumnHeaderHint.vue`

**Intent**: In the Budget execution header, amount labels may wrap to two lines inside their column. The ⓘ stays after the last word and never sits alone on a line. Columns and breakpoints stay as they are.

**Contract**:

- The header cells `initial`, `current`, `execution` and `remaining` of `.budget-category-header-row` get `white-space: normal` and align to the bottom of the header row. The amount cells stay right-aligned. `@apply table-header` inlines `nowrap` into the row rule in `@layer components`, so a rule on these cells wins.
- `ColumnHeaderHint` changes `items-center` to `items-end`. It is an `inline-flex` with the label and the button as flex items, so with `items-center` a two-line label gets the ⓘ centred between its lines, not after the last word. With `items-end` the ⓘ sits on the last line.
- Month Plan headers (its other user, still `nowrap` through `table-header`) render the same as before: on one line the 16 px label line and the 16 px button align either way.

#### 4. Design system sentence

**File**: `context/foundation/design-system.md` (:148)

**Intent**: Record that the shortcut marks and the shortcut line are not shown in the phone menu.

**Contract**: Add one clause to the existing `kbd` / `.sidebar-hint` sentence.

### Success Criteria:

#### Automated Verification:

- Phone menu E2E passes: `npx playwright test tests/e2e/shell-mobile-menu.spec.ts` (E2E setup and credentials as in `README.md` „Testing and quality”)
- UI literal guard passes: `vendor/bin/sail npm run check:ui`
- Build passes: `vendor/bin/sail npm run build`

#### Manual Verification:

- `/dev/kitchen-sink/budget` at 1280 px with the sidebar, expense and income execution tables: no header label touches its neighbour, and „Plan początkowy ⓘ” and „Pozostały limit ⓘ” wrap with the ⓘ after the last word. Check at 1440 px and 1920 px that headers stay on one line where they fit.
- `/dev/month-plan` headers look unchanged.
- On a 390 px viewport the open menu shows no digits, no `Ctrl+K` and no „Skróty: …”. At 1280 px all three are back.

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 3: „Usuń konto logowania” and close-out

### Overview

The danger zone names the login account and the data that goes with it. The glossary records the Polish name. The changelog lists the four fixes, and the full gate runs.

### Changes Required:

#### 1. Danger-zone copy

**File**: `lang/pl/ui.php` (`settings.delete_*`, :158–163)

**Intent**: Remove the bank-Account reading of „konto”.

**Contract**:

- `delete_account` (title, button, confirm label) becomes „Usuń konto logowania”.
- `delete_account_description` names the data. Proposed: „Usuwa Twój login i wszystkie dane w aplikacji: budżety, kategorie, konta bankowe i gotówkowe, lokaty i operacje.”
- `delete_confirm_title` becomes „Usunąć konto logowania?”.
- `delete_confirm_body` says that the login and all data (the same list) disappear for good, and asks for the password.
- Only translation values change: no key renames, and `DeleteUser.vue` is untouched.

#### 2. Glossary

**File**: `context/foundation/glossary.md` (User entry, :7–9)

**Intent**: Give User its Polish UI copy so later screens reuse it.

**Contract**: Add „Polish UI copy: „konto logowania”.” to the User entry. Keep the _Avoid_ line as is.

#### 3. Changelog

**File**: `CHANGELOG.md` (`## [Unreleased]`)

**Intent**: Record the patch content.

**Contract**:

- A `### Fixed` section with four bullets (security sections in Polish including passkey and 2FA messages; phone menu without keyboard hints; Budget headers wrap instead of overlapping; „Usuń konto logowania”).
- Each bullet names the change id `security-and-phone-copy-fixes`. No „Added” section.

### Success Criteria:

#### Automated Verification:

- Settings guard still passes (keys exist): `vendor/bin/sail artisan test --compact tests/Unit/SettingsHardcodedUiTest.php`
- Full gate passes: `vendor/bin/sail composer ci:check` (in a worktree: `scripts/worktree-run.sh testing_<db> composer ci:check`, see `context/foundation/agents/parallel-changes.md`). The Sail run uses SQLite, which is enough here: the change touches no migration, raw SQL or constraint.
- Sloppy passes on the host: `vendor/bin/sloppy ci`
- Pint leaves PHP clean: `vendor/bin/sail bin pint --dirty --format agent`

#### Manual Verification:

- Settings → Profil shows „Usuń konto logowania” as the panel title and the button. The dialog title and body list the data. Cancel leaves everything as it was.
- The `CHANGELOG.md` „Fixed” entries read correctly for a 1.6.1 patch.

**Implementation Note**: After completing this phase and all automated verification passes, pause for the human's manual confirmation before closing the change.

---

## Testing Strategy

### Unit Tests:

- `auth-passkey-error.test.ts`: every named error, a 422 `ServerError` that passes its message through, a 423 one mapped to the password confirmation message, a 429 one falling back to generic, an unknown name falling back to generic, and `null`.
- `SettingsHardcodedUiTest`: now also covers the six security components (no `Heading`, every `t.settings` key exists).

### Integration Tests:

- `SecurityTest`: Polish `created_at_diff` for a stored passkey, and a Polish Fortify wrong-code message on 2FA confirmation.
- `shell-mobile-menu.spec.ts`: hints hidden in the phone sheet and visible on desktop.

### Manual Testing Steps:

1. Confirm the password, open Settings → Security, enable 2FA, enter a wrong code, then the right one, show and regenerate recovery codes, then disable 2FA.
2. Add a passkey, cancel the prompt, add it again, then remove it through the dialog.
3. Log out, start a passkey login, cancel it.
4. Open `/dev/kitchen-sink/budget` at 1280, 1440 and 1920 px.
5. Open the app at 390 px, then the menu.
6. Open Settings → Profil, open the delete dialog and cancel it.

## References

- Roadmap: `context/foundation/roadmap.md` (S-59), issue #320, PRD `context/foundation/prd-v4.md` (FR-014)
- Settings recipe: ADR-0049, `resources/js/components/DeleteUser.vue`, `.ai/rules/js.md`
- Prior deferral: `context/archive/2026-11-06-settings-atrament-ui/plan-brief.md`
- Entry screens: `.ai/rules/js-auth.md`
- Ambiguity of „konto”: `context/domain/domain-distillation.md:135` (B-01)

## Addendum: fixes from the implementation review (2026-11-30)

Made after all phases, from `reviews/impl-review.md`. They go beyond the phases above and are not Progress rows.

- Turning 2FA off clears the recovery codes and setup data held by `useTwoFactorAuth` (`ManageTwoFactor.vue`; E2E `two-factor-recovery-codes.spec.ts`). The bug predates this change.
- Carbon's Polish "… temu" takes the accusative („1 godzinę temu”), set in `AppServiceProvider`.
- Tests: a real wrong 2FA code, all eight passkey server messages translated, and deleting a User with demo data leaves no rows.
- Smaller: negative sample passkey ids in the kitchen sink, `maxlength="255"` on the passkey name, and the unused `Heading.vue` removed together with its mention in `.ai/rules/js.md`.

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: Security sections in Polish

#### Automated

- [x] 1.1 auth-passkey-error.test.ts passes for every error name — 4e5a120b
- [x] 1.2 SecurityTest passes with Polish created_at_diff and Polish wrong-code message — 4e5a120b
- [x] 1.3 SettingsHardcodedUiTest passes with the six components listed — 4e5a120b
- [x] 1.4 check:ui, ui-contract.test.ts and types:check pass — 4e5a120b
- [x] 1.5 No English literal left in the six components and useTwoFactorAuth.ts — 4e5a120b

#### Manual

- [x] 1.6 Security page in the running app: three Polish panels through the whole 2FA flow — 4e5a120b
- [x] 1.7 Passkey add, cancel and remove read in Polish; removal through the confirmation dialog — 4e5a120b
- [x] 1.8 Cancelled passkey login shows the Polish message — 4e5a120b
- [x] 1.9 /dev/ui/settings shows the new scenarios in light and dark mode; unsupported line in Polish — 4e5a120b

### Phase 2: Phone menu and Budget headers

#### Automated

- [x] 2.1 Phone menu E2E passes — bd4a5de0
- [x] 2.2 check:ui passes — bd4a5de0
- [x] 2.3 Build passes — bd4a5de0

#### Manual

- [x] 2.4 Budget kitchen sink headers do not touch at 1280 px and wrap with ⓘ after the last word — bd4a5de0
- [x] 2.5 Month Plan headers look unchanged — bd4a5de0
- [x] 2.6 Phone menu at 390 px shows no hints; desktop at 1280 px shows them — bd4a5de0

### Phase 3: „Usuń konto logowania” and close-out

#### Automated

- [x] 3.1 SettingsHardcodedUiTest still passes — aa765fbf
- [x] 3.2 composer ci:check passes — aa765fbf
- [x] 3.3 sloppy ci passes — aa765fbf
- [x] 3.4 Pint leaves PHP clean — aa765fbf

#### Manual

- [x] 3.5 Profile danger zone shows „Usuń konto logowania” with the data list in the dialog — aa765fbf
- [x] 3.6 CHANGELOG Fixed entries read correctly for a 1.6.1 patch — aa765fbf
