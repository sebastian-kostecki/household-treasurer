# Security and phone copy fixes — Plan Brief

> Full plan: `context/changes/security-and-phone-copy-fixes/plan.md`

## What & Why

S-59 (issue #320, FR-014) is patch 1.6.1. The user should:

- read the two-factor and passkey sections in Polish, error messages included;
- see no keyboard hints in the phone menu;
- read Budget headers that do not run into each other;
- understand that „Usuń konto” deletes the login account and all its data, not a bank Account.

These are fixes, so they ship as a patch and do not wait for the Agenda work.

## Starting Point

- **Security sections.** About 40 English literals sit in six 2FA and passkey components, still on `Heading`, an exception `.ai/rules/js.md` keeps „until their own change”. Fortify, passkey-server and passkey-client messages show in English, including at login.
- **Phone menu.** The mobile sheet (`data-mobile="true"`) renders the `kbd` marks and the „Skróty: …” line.
- **Budget headers.** `table-header` is `nowrap`, so „Plan początkowy ⓘ” (about 115 px) overflows its 104 px column at 1280 px.
- **Danger zone.** It says „Usuń konto”, and only its description says „konto logowania”.

## Desired End State

- **Settings → Security.** Three `SettingsPanel`s, entirely in Polish in every state. Passkey errors read in Polish in Settings, at login and at password confirmation, and the tracker still gets the original error.
- **Phone menu.** No hints at 390 px; the desktop sidebar keeps them.
- **Budget headers.** Labels wrap to a second line with the ⓘ after the last word.
- **Danger zone.** „Usuń konto logowania”, with the description and dialog listing the data that disappears. The glossary records „konto logowania” for User.

## Key Decisions Made

| Decision                    | Choice                                                                                                  | Why (1 sentence)                                                                                        |
| --------------------------- | ------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- |
| Scope of the Polish copy    | Everything: component texts, `SettingsPanel`, ten Fortify/passkey server lines in `lang/pl.json`, client passkey errors mapped by `name` and, for `ServerError`, by status (422 own message, 423 „potwierdź hasło”, other generic) | A cancelled passkey prompt, a wrong 2FA code or an expired password confirmation would otherwise still show an English sentence. |
| Where the error mapping sits | One pure function `resources/js/lib/auth-passkey-error.ts` with `t.auth.passkey` messages               | Entry-screen libs are `auth-*.ts` (js-auth rule); one function serves `PasskeyRegister` and `PasskeyVerify`. |
| Passkey removal             | `ConfirmActionDialog` with `destroy.form(id)` instead of the hand-written dialog                          | The settings recipe (ADR-0049) requires it once the section adopts `SettingsPanel`.                        |
| Phone menu hints            | Hidden only in the mobile sheet (`[data-mobile='true']` CSS)                                           | Matches „phone menu” exactly, with no JS and no `components/ui` edit; tablets with the fixed sidebar keep hints. |
| Budget headers              | Amount header labels wrap to two lines, ⓘ after the last word, columns unchanged                       | Keeps the one-line table from `xl` and the room for Category names; wider columns would squeeze names.  |
| „Usuń konto” copy           | „Usuń konto logowania” everywhere, description and dialog list the data; glossary User gets the Polish UI copy | Resolves ambiguity B-01 where the user reads first, and gives later screens one name.                    |
| ADR                         | None                                                                                                    | No glossary rule, _Avoid_ term, token or colour meaning changes; the `Heading` exception was temporary. |

## Scope

**In scope:**

- six 2FA and passkey components, `useTwoFactorAuth`, `PasskeyVerify`;
- `lang/pl/ui.php`, `lang/pl.json`;
- the new `auth-passkey-error` lib with its test;
- the settings kitchen sink, the UI guards, `js.md` and `design-system.md`;
- two CSS rules in `app.css` and the phone-menu E2E;
- the danger-zone copy, the glossary User line and the `CHANGELOG` „Fixed” section.

**Out of scope:**

- `components/ui/**` edits, including the English sr-only „Sidebar” title;
- the 2FA wizard flow;
- hints on touch tablets;
- Budget columns and breakpoints, and Month Plan headers;
- other „konto” renames (F-11, S-51);
- the version bump and the release.

## Architecture / Approach

- **Copy.** It moves into the translation files the views already read (`t.settings.*`, `t.auth.passkey`).
- **Package messages.** Server messages are translated through `lang/pl.json`. Client errors are translated by one pure function keyed on the error `name`, and `reportClientError` keeps the original.
- **Layout.** Both CSS fixes are scoped by selector (`[data-mobile='true']`, `.budget-category-header-row`), so no other view moves.

## Phases at a Glance

| Phase                                   | What it delivers                                                                 | Key risk                                                                                          |
| --------------------------------------- | -------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------- |
| 1. Security sections in Polish          | Polish 2FA and passkey panels on `SettingsPanel`, Polish package messages, guards and sink states | The sections sit behind password confirmation and real WebAuthn prompts, so they need a manual pass in the running app. |
| 2. Phone menu and Budget headers        | No hints in the mobile sheet (E2E-guarded); wrapping Budget amount headers        | A `ColumnHeaderHint` change could shift the Month Plan headers, so they get a manual check.       |
| 3. „Usuń konto logowania” and close-out | Danger-zone copy, glossary line, CHANGELOG „Fixed”, full gate                      | The data list in the copy must match the cascade (Budgets, Categories, Accounts, Term Deposits, operations). |

**Prerequisites:** none (S-59 has no roadmap prerequisites). It runs in parallel with S-60 for 1.6.1.
**Estimated effort:** about 2 sessions. Phase 1 is most of it; phases 2 and 3 are small.

## Open Risks & Assumptions

- `diffForHumans()` is assumed to already give Polish („2 dni temu”) under `app.locale = pl`. The Phase 1 feature test checks this first; if it fails, the controller sets the locale explicitly.
- Fortify and passkey server messages go through `__()`, so `lang/pl.json` keys must match the English strings exactly. A Laravel package update that rewords them would bring English back, and the Phase 1 feature test catches that for the 2FA code. „Password confirmation required.” (423) and „Too Many Attempts.” (429) have no `__()`, so the client maps them by status.
- The local `.env` has `APP_LOCALE=en`: the manual Phase 1 pass needs `pl` there, or server messages and dates stay English locally while production (`pl`) is fine.

## Success Criteria (Summary)

- The user goes through enabling and disabling 2FA and adding, cancelling and removing a passkey, in Settings and at login, without one English sentence.
- On the phone the menu is just views and the year. On a 1280 px laptop the Budget headers are readable.
- The danger zone says „Usuń konto logowania” and lists what disappears.
