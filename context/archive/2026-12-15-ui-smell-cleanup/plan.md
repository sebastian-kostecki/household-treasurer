# UI smell cleanup Implementation Plan

## Overview

Remove the "LLM UI smells" found by the audit from the sign-in screen, the welcome page and three in-app texts. The governing rule: an element stays only when it tells the user what the tool does, where they are, or what to do next. The app has one user, its owner, so the sign-in screen and the welcome page persuade nobody. ADR-0120 records the decision and supersedes the affected parts of ADR-0055, ADR-0056 and ADR-0057 before any code changes.

## Current State Analysis

- **Sign-in aside** (`resources/js/layouts/auth/AuthCardLayout.vue:36-76`): from `lg` the dark `.auth-aside` shows the pitch `h2` and lead, the year block (`.auth-year`, twelve `.auth-months` tiles from `authYearProgress`), three `.auth-points` with `Check` icons, and `.auth-legal` ("© :year Domowy Skarbnik", year taken from `yearProgress.year`). Below `lg` the aside already collapses to a bar with `BrandMark` and the name (ADR-0056:5). Texts: `lang/pl/ui.php:47-56` (`auth.aside.*`). `resources/js/lib/auth-year-progress.ts` and its test have no other consumer.
- **Welcome page** (`resources/js/pages/Welcome.vue`): hero `Badge variant="ok"` with `hero_badge` "Budżet domowy, nie arkusz" (:152); hero `.landing-points` list with three ✓ points (:186-191), two of them implementation leaks (`hero_point_money` "Kwoty w groszach, wyświetlane w złotych", `hero_point_privacy` "Jedno konto użytkownika, dane u Ciebie"); `label-caps` eyebrows repeating the nav labels above the `h2` of `#features` (:201) and `#how` (:227); `features_lead` "Operacyjny panel do planu, płynności i księgowania." (:207); six `LandingFeatureCard` cards with `.landing-icon` tiles in `.landing-grid` (:211-219); steps numbered "01"–"04" in `.landing-step-no` (`label-caps`, :237-240, data at :63-84); the `.landing-cta` band "Gotowy do pracy z budżetem?" with a third login button (:248-276). `feature_privacy_description` says "Jedno konto użytkownika … bez współdzielenia gospodarstwa" (architecture limits).
- **Month plan state hint** (`resources/js/pages/MonthPlan.vue:380-394`, rendered by `MonthPlanTitleRow.vue:32`): `proposal_hint` repeats the approval bar ("Zatwierdź do :date, 23:59"), `changing_hint` repeats the edit bar, `approved_hint` repeats the "Zatwierdzony" badge in its first sentence; its second sentence ("Do końca miesiąca możesz zmienić jego kwoty") is the only place the change deadline is written. `approved_past_hint` and `blocked_hint` carry facts no badge or button shows.
- **Sidebar shortcut line** (`AppSidebar.vue:45-48,89`, `LandingAppPreview.vue:31,164`, CSS `app.css:709-716`): "Skróty: 1–:last widoki, N nowa operacja, / szukaj, Esc zamknij." Every shortcut it names is shown elsewhere: the view digits as `kbd` in `NavMain.vue:40`, ⌘K as `kbd` on "Szukaj i przejdź" (`AppSidebar.vue:70`), N as `kbd` in the palette (`command-palette-items.ts:66`); "/" is a second key for the same palette. Origin: ADR-0055:15. The key is a typed field `shell.shortcuts_hint` of `UiTranslations` (`resources/js/types/shell.ts:42`) inside the shared `translations` prop.
- **Import suggestion** (`ImportPreviewRow.vue:689`): `<span aria-hidden="true">✦</span>` before "podpowiedź". The suggestion comes from `ImportCategorySuggestionModel`, a word-weight model over the user's own operation history in pure PHP (`app/Support/CsvImport/ImportCategorySuggestionModel.php:7-11`), not a language model.
- **Passkey pill** (`PasskeyItem.vue:27-32`): hand-built `meta bg-muted … uppercase ring-1` pill for the authenticator name; design-system.md:89 and `.ai/rules/js.md` say pills go through `Badge` (variant `neutral` exists).
- **Dead keys** (no consumer in `resources/js`, `app`, `tests`): `budget.start_execution_hint` (:302), `accounts.add_hint` (:722), `operations.import_hint` (:1046).

## Desired End State

- From `lg`, the sign-in aside shows `BrandMark` with the name at the top, one factual sentence, and "© <year> Domowy Skarbnik" at the bottom; the year comes from `appDayYear(shell.today)`. No year block, no ✓ points, no `auth-year-progress` module.
- The welcome page hero is title, lead, buttons and the preview; the features section is `h2` plus a plain two-column list of six title + description pairs; the steps section is `h2`, lead and a numbered list showing plain digits "1."–"4." without capitals; the page ends with the steps and the footer. No eyebrows, no hero badge, no ✓ list, no CTA band, no `LandingFeatureCard`.
- The month plan title row shows a hint only for: approved current month ("Kwoty możesz zmieniać do końca miesiąca."), approved past month (`approved_past_hint`), blocked proposal (`blocked_hint`).
- The sidebar footer (app and landing preview) has no shortcut line; the `kbd` markers stay.
- The import suggestion reads "podpowiedź" without ✦; the passkey authenticator name is a `Badge variant="neutral"`.
- ADR-0120, the amended ADRs, design-system.md and the path rules describe exactly this. Verify with the screenshots and the gate (`composer ci:check`, `vendor/bin/sloppy ci`, `npm run check:ui`).

### Key Discoveries:

- ADR format: no frontmatter; title, a context paragraph ending "Decided on <date>.", decision paragraphs opened by a lead word, a rejected-alternatives paragraph; partial supersession is written both ways: "This supersedes in part ADR-00xx (…)" in the new ADR and "Superseded in part by ADR-00yy: …" appended to the old one (`adr/0059…md:11`, `adr/0057…md:56`).
- ADR-0056:5,11,25,31 (aside contents, class map, year block); ADR-0057:13,21,23,36 (class map, eyebrow `label-caps`, numbered steps and icon feature cards, preview `.sidebar-hint`); ADR-0055:15 (the shortcut line); ADR-0103:9 (login year progress from `shell.today`).
- design-system.md is written in Polish; edit it in Polish. Lines: :3 (ADR summary paragraph), :18 (`label-caps` only above metrics and in the sidebar), :95 (Gotowe elementy: auth and landing class lists), :112/:114 (auth/welcome sinks), :127 (month plan sink, screenshot procedure), :150 (`.sidebar-hint`), :153 (landing preview replica).
- Path rules that state the removed elements: `.ai/rules/js-landing.md:11` (`label-caps` above a section heading, `card-title` for feature/step titles), `.ai/rules/js-landing.md` CTA band paragraph, `.ai/rules/js-auth.md:16` (year block from `authYearProgress`), `.ai/rules/js-sidebar.md:27` (the "1–n" hint).
- Guards listing `LandingFeatureCard.vue`: `resources/js/ui-contract.test.ts:349-351`, `tests/Unit/WelcomeHardcodedUiTest.php:11`, `scripts/check-ui-literals.mjs:45`. `ui-contract.test.ts:341` requires `BrandMark` in `AuthCardLayout` (stays true).
- Tests on changed texts: `tests/Feature/AppShellTest.php:50` (`shortcuts_hint`), `tests/Feature/MonthPlanPageTest.php:55` (`changing_hint`), `tests/e2e/shell-mobile-menu.spec.ts:34,51` (`'Skróty:'`). `tests/Feature/LandingPageTest.php:15-20,33` asserts none of the removed keys.
- Kitchen sinks render the real components: `/dev/ui/auth` (real `auth/*` pages), `/dev/ui/welcome` (real `Welcome`), `/dev/ui/sidebar` (real `AppSidebar`), `/dev/import-preview` (real `ImportPreviewRow`, `suggestedCategoryRow` fixture), `/dev/ui/settings` (real `Security.vue` with `samplePasskeys`). `/dev/month-plan` passes `:hint` by hand to `MonthPlanTitleRow` (`MonthPlanSink.vue:641,655,673`).
- Screenshot procedure (design-system.md:127, `context/foundation/agents/worktree-preview.md`): `npm run build`, preview server, a one-off uncommitted Playwright script, names `<screen>-<state>-<1280|390>-<light|dark>.png` as in `context/archive/2026-11-07-welcome-atrament-ui/screenshots/`.

## What We're NOT Doing

- The Dashboard "W realizacji" badge, the month plan "Zatwierdzony" badge and the JetBrains Mono amount face: a separate change with its own ADR.
- The `.auth-shell` layout (dark aside + card, switch at `lg`), the card itself, the welcome bar, the hero title/lead, the app preview, the footer: unchanged.
- `how_lead`, `hero_lead`, the feature titles and the other feature descriptions: unchanged (they state what the tool does or where the steps appear).
- No new design token, no change to `components/ui/*`, no glossary change (no domain term changes).
- No replacement icon for ✦ (the word "podpowiedź" is enough).

## Implementation Approach

Documents first (P1), so every code change in P2 and P3 follows a recorded decision. P2 and P3 each start with "before" screenshots of their views, change the code, update the kitchen sinks in the same commit, and end with "after" screenshots and the phase checks. Removing a translation key read by a typed field or asserted by a test changes both sides of the shared `translations` prop in one commit, with the `assertInertia` assertion updated (`->missing(...)` for a removed key, `->where(...)` for a changed text); commit messages say the assertion changed because the requirement changed.

## Critical Implementation Details

- **Year in the aside footer.** `auth.aside.legal` takes `:year` from `yearProgress.year` today; once `auth-year-progress` is gone, take it from `appDayYear(shell.today)` (`@/lib/app-day`, as `Welcome.vue:28` does). No `new Date()` (`.ai/rules/app-day.md`; `AppDayClockGuardTest` fails on it).
- **Step digits without changing cell height.** `.landing-steps` is a grid of `li` cells; `::marker` does not render on grid items reliably. Use a CSS counter on `.landing-steps` with the digit printed before the step title in `text-muted-foreground` (no `label-caps`), so the digit sits on the title line, not on its own line.

## Phase 1: Decision and documents

### Overview

Record the decision in ADR-0120 and bring the ADRs, the design-system page and the path rules in line with it, before any code changes.

### Changes Required:

#### 1. ADR-0120

**File**: `context/foundation/adr/0120-ui-without-decoration.md` (English)

**Intent**: Record the rule (an element stays only if it says what the tool does, where the user is, or what to do next; the app has one user, so sign-in and welcome screens do not sell) and each removal with its reason. Name the rejected alternatives (aside with brand only; dropping the aside entirely; keeping cards without icons; steps without numbers; rewriting the CTA band; removing the whole approved-month hint; a Lucide icon instead of ✦).

**Contract**: Follows the format of ADR-0119 (title, context paragraph ending "Decided on 2026-12-15.", decision paragraphs, rejected alternatives, "It changes no rule in the glossary."). States: "This supersedes in part ADR-0055 (the shortcut line in the sidebar footer), ADR-0056 (the aside's pitch, year block and points; the year now comes from `shell.today` through `appDayYear`) and ADR-0057 (the `label-caps` label above a section heading, the "01"–"04" step numbers, the feature card with its icon tile, the call-to-action band, `.sidebar-hint` in the preview)." Decisions covered: aside content; landing hero without badge and ✓ list, features as a plain list, steps with plain digits, no CTA band, literal copy for `feature_privacy_description` and no `features_lead`; month plan hint only for approved-current (deadline sentence), approved-past and blocked; no sidebar shortcut line; no ✦ (the suggestion is the history word-weight model, not a language model); authenticator pill through `Badge neutral`.

#### 2. Superseded-in-part notes

**Files**: `context/foundation/adr/0055-sidebar-actions-and-shell-without-header.md`, `0056-auth-follows-page-login.md`, `0057-welcome-follows-page-welcome.md`, `0103-one-app-day-in-europe-warsaw.md`

**Intent**: Append "Superseded in part by ADR-0120: …" naming exactly which sentences no longer hold (0055: the shortcut line; 0056: pitch, year block, points, and the year-block clock remark; 0057: eyebrow, step numbers, feature card and icon tile, CTA band, `.sidebar-hint` in the preview; 0103: the login year progress no longer exists, the aside footer year still comes from `shell.today`).

**Contract**: One appended paragraph per ADR, same wording pattern as `0057…md:56`. Existing text is not rewritten.

#### 3. Design system page

**File**: `context/foundation/design-system.md` (Polish)

**Intent**: Remove the deleted parts from the descriptions and add ADR-0120 to the ADR summary.

**Contract**: :3 adds "ADR-0120 (…)" and its supersessions; :95 "Gotowe elementy": `.auth-aside` lists `.auth-pitch` (one sentence) and `.auth-legal` only; the landing list drops `.landing-points`, `.landing-feature`, `.landing-icon`, `.landing-step-no`, `.landing-cta` and describes `.landing-grid` as a two-column list and `.landing-steps` with the counter digit; :112/:114 sink descriptions updated if they mention removed parts; :150 Sidebar section drops the `.sidebar-hint` line; :153 preview replica without the hint.

#### 4. Path rules

**Files**: `.ai/rules/js-landing.md`, `.ai/rules/js-auth.md`, `.ai/rules/js-sidebar.md`

**Intent**: Keep agents from rebuilding the removed elements.

**Contract**: js-landing: no `label-caps` above a section heading (headings use `heading`, leads `lead`); features are a list on `.landing-grid` with `card-title` titles, no cards or icon tiles; steps carry the counter digit; the CTA band paragraph and its `Button variant="brand"` sentence go; the three guarded files become two (`Welcome.vue`, `LandingAppPreview.vue`). js-auth: the aside holds `BrandMark` with the name, one sentence (`auth.aside.tagline`) and `.auth-legal` with the year from `appDayYear(shell.today)`; the `authYearProgress` sentence goes. js-sidebar: the "1–n" hint reference goes (the numbers still come from `useAppViews`). Run `php artisan boost:index-rules` if a rule's `paths:` changes (js-landing drops `LandingFeatureCard`, which is matched by the `Landing*.vue` glob, so likely no change).

### Success Criteria:

#### Automated Verification:

- `context/foundation/adr/0120-ui-without-decoration.md` exists and ADR-0055, 0056, 0057 and 0103 each end with a "Superseded in part by ADR-0120" paragraph: `grep -l "Superseded in part by ADR-0120" context/foundation/adr/*.md`
- No remaining mention of the removed classes in docs and rules: `grep -rn "auth-year\|auth-months\|auth-points\|landing-step-no\|landing-feature\|landing-icon\|landing-cta\|sidebar-hint" context/foundation/design-system.md .ai/rules` returns nothing
- Formatter passes on docs: `npx vp check`

#### Manual Verification:

- ADR-0120 reads as a decision a newcomer can follow, and every supersession names the exact sentence it replaces

**Implementation Note**: After this phase, stop and report; wait for confirmation before Phase 2.

---

## Phase 2: Sign-in screen and welcome page

### Overview

Apply findings 1–4: strip the aside to brand, one sentence and footer; strip the welcome page of the badge, ✓ list, eyebrows, cards, step capitals and the CTA band; fix the leaking copy.

### Changes Required:

#### 0. Screenshots before

**Intent**: Capture the starting state before any code edit.

**Contract**: `context/changes/ui-smell-cleanup/screenshots/before/`: `/dev/ui/auth` (login screen, default state) and `/dev/ui/welcome?state=guest` at 1280 and 390 px, light and dark, full page; names `<screen>-<state>-<1280|390>-<light|dark>.png`. One-off Playwright script, not committed.

#### 1. Sign-in aside

**Files**: `resources/js/layouts/auth/AuthCardLayout.vue`, `resources/css/app.css` (:425-475), `lang/pl/ui.php` (`auth.aside`), delete `resources/js/lib/auth-year-progress.ts` and `resources/js/lib/auth-year-progress.test.ts`

**Intent**: Keep the brand link, one factual sentence and the footer; remove the pitch heading and lead, the year block and the points with their CSS and the progress module (its only consumer is this layout).

**Contract**: `auth.aside` keeps `legal` and gains `tagline` = "Plan roku, płynność kont i lokat oraz operacje gospodarstwa domowego."; `pitch`, `lead`, `point_plan`, `point_operations`, `point_to_spend`, `year_label`, `progress_label` are removed. Template: `.auth-pitch` holds one `<p>` with the tagline (hidden below `lg` as today). CSS: drop `.auth-pitch h2`, `.auth-year*`, `.auth-months*`, `.auth-points*`; keep `.auth-pitch` (+ `p`) and `.auth-legal`. Year: `appDayYear(useShell().today)`. `Check` import goes.

#### 2. Welcome page

**Files**: `resources/js/pages/Welcome.vue`, `resources/css/app.css` (:559-605), `lang/pl/ui.php` (`landing`), delete `resources/js/components/LandingFeatureCard.vue`; remove its entries from `resources/js/ui-contract.test.ts:349-351`, `tests/Unit/WelcomeHardcodedUiTest.php:11`, `scripts/check-ui-literals.mjs:45`

**Intent**: Remove the hero badge and ✓ list, both eyebrows, the feature lead, the card wrapping and icon tiles, the "01"–"04" capitals and the CTA band; fix the privacy copy.

**Contract**:
- Keys removed: `hero_badge`, `hero_point_money`, `hero_point_import`, `hero_point_privacy`, `features_lead`, `cta_band_title`, `cta_band_lead`. Changed: `feature_privacy_description` = "Weryfikacja e-mail, kody 2FA i klucze dostępu chronią logowanie.". `nav_features` and `nav_how` stay (the bar uses them).
- Hero: no `Badge` (import goes), no `.landing-points` (`Check` and `heroPoints` go).
- Features: `ul.landing-grid` of `li` with `h3.card-title` and `p.text-muted-foreground.text-sm`; no icons (the six Lucide imports and `icon` fields go). `.landing-grid` becomes one column, two from `md`, with row/column gaps from the existing scale; `.landing-feature` and `.landing-icon` are deleted.
- Steps: `steps` loses `number` (key by `titleKey`); `.landing-step-no` and its span are deleted; `.landing-steps` gets a CSS counter printing "1."–"4." before the step title in `text-muted-foreground` (see Critical Implementation Details).
- CTA band: the whole section and `.landing-cta` (+ `:is(h2,h3)`, `:focus-visible`) are deleted.
- Eyebrows: the two `p.label-caps` above the section `h2` are deleted.

#### 3. Tests for the changed translations

**Files**: `tests/Feature/LandingPageTest.php`, `tests/Feature/AppShellTest.php` (`test_login_page_includes_polish_translations`, :139-147)

**Intent**: The shared `translations` prop loses keys; assert it on the PHP side in the same commit (Inertia prop rule).

**Contract**: LandingPageTest adds `->missing('translations.landing.hero_badge')`, `->missing('translations.landing.cta_band_title')` and `->where('translations.landing.feature_privacy_description', 'Weryfikacja e-mail, kody 2FA i klucze dostępu chronią logowanie.')`; AppShellTest's login test adds `->where('translations.auth.aside.tagline', …)` and `->missing('translations.auth.aside.year_label')`. The deleted `auth-year-progress.test.ts` goes with its module (requirement removed, named in the commit message).

#### 4. Kitchen sinks and screenshots after

**Files**: `app/Http/Controllers/Dev/AuthKitchenSinkController.php`, `app/Http/Controllers/Dev/WelcomeKitchenSinkController.php` (only if they pass removed data)

**Intent**: Both sinks render the real page, so they pick up the change; confirm every auth screen and the three welcome states (`guest`, `guest-register`, `authenticated`) render, then capture "after".

**Contract**: `screenshots/after/` with the same names as `before/`.

### Success Criteria:

#### Automated Verification:

- Landing and login Feature tests pass: `vendor/bin/sail artisan test --compact tests/Feature/LandingPageTest.php tests/Feature/AppShellTest.php`
- `tests/Unit/WelcomeHardcodedUiTest.php` passes: `vendor/bin/sail artisan test --compact tests/Unit/WelcomeHardcodedUiTest.php`
- Vitest passes (ui-contract without `LandingFeatureCard`): `npm run test`
- UI literal guard passes: `npm run check:ui`
- Types and build pass: `npm run build && npm run types:check`
- No code reference to removed parts: `grep -rn "authYearProgress\|LandingFeatureCard\|hero_badge\|cta_band\|landing-step-no\|auth-months" resources app tests scripts` returns nothing
- Pint on changed PHP files: `vendor/bin/sail bin pint --dirty --format agent`

#### Manual Verification:

- At 1280 px the aside shows brand at the top, the tagline, "© 2026 Domowy Skarbnik" at the bottom, in both themes; at 390 px only the brand bar as before
- The welcome page at 1280 and 390 px in both themes: no badge, no ✓ list, no eyebrows, features as a plain two-column list, steps with muted "1."–"4." on the title line and unchanged cell heights, page ends with steps and footer
- before/after screenshots exist for every screen and state listed above

**Implementation Note**: After this phase, stop and report; wait for confirmation before Phase 3.

---

## Phase 3: In-app texts

### Overview

Apply findings 5–6 and the small items: month plan hints, the sidebar shortcut line (app and landing preview), ✦, the passkey pill and the dead keys.

### Changes Required:

#### 0. Screenshots before

**Contract**: `screenshots/before/`: `/dev/month-plan`, `/month-plan` (current month), `/dev/import-preview`, `/dev/ui/sidebar`, `/dev/ui/settings` (security section with passkeys), `/dev/ui/welcome?state=guest` preview area is already captured in P2; at 1280 and 390 px, light and dark.

#### 1. Month plan state hint

**Files**: `resources/js/pages/MonthPlan.vue` (:380-394), `lang/pl/ui.php` (`month_plan`), `resources/js/pages/dev/MonthPlanSink.vue` (:630-680), `tests/Feature/MonthPlanPageTest.php` (:55)

**Intent**: Show a hint only when it says something the badge and buttons do not.

**Contract**: `stateHint` returns `string | null`: changing → `null`; approved and `can_change` → `approved_hint`; approved and not `can_change` → `approved_past_hint`; proposal and `can_approve` → `null`; otherwise `blocked_hint`. `approved_hint` = "Kwoty możesz zmieniać do końca miesiąca."; `proposal_hint` and `changing_hint` are removed. The call site keeps `monthPlan.state !== 'none' ? stateHint : null`. Sink: the proposal title row gets `:hint="null"`, the approved row shows the new text, and a blocked-proposal row with `blocked_hint` is added so every hint state is shown. Test: line 55 becomes `->missing('translations.month_plan.changing_hint')` plus `->where('translations.month_plan.approved_hint', 'Kwoty możesz zmieniać do końca miesiąca.')`.

#### 2. Sidebar shortcut line

**Files**: `resources/js/components/AppSidebar.vue` (:45-48, :89), `resources/js/components/LandingAppPreview.vue` (:31-34, :164), `resources/css/app.css` (:708-716), `resources/js/types/shell.ts` (:42), `lang/pl/ui.php` (`shell.shortcuts_hint`), `tests/Feature/AppShellTest.php` (:50), `tests/e2e/shell-mobile-menu.spec.ts` (:34, :51)

**Intent**: Remove the line in the app sidebar and its replica in the landing preview; every shortcut it names already has a visible `kbd` marker.

**Contract**: One commit (both sides of the `translations` prop): key and `UiTranslations.shell.shortcuts_hint` removed; `.sidebar-hint` rule deleted and the mobile rule becomes `[data-mobile='true'] .kbd`; `useAppViews` import in `LandingAppPreview` and `AppSidebar` stays only if still used. AppShellTest: `->missing('translations.shell.shortcuts_hint')`. E2E: drop the two `'Skróty:'` assertions and the comment sentence about the hint; the `kbd` assertions stay.

#### 3. Import suggestion glyph

**File**: `resources/js/components/ImportPreviewRow.vue` (:689)

**Intent**: The suggestion is the history word-weight model, not a language model; the AI glyph misstates it.

**Contract**: The `✦` span goes; the paragraph keeps its id (`aria-describedby`) and the "podpowiedź" text. `/dev/import-preview` already shows `suggestedCategoryRow`.

#### 4. Passkey authenticator pill

**File**: `resources/js/components/PasskeyItem.vue` (:27-32)

**Intent**: Pills go through `Badge` (design-system.md:89).

**Contract**: `<Badge variant="neutral">{{ passkey.authenticator }}</Badge>`, no `uppercase`. Check that `samplePasskeys` in `resources/js/pages/dev/SettingsKitchenSink.vue:44` includes one with an `authenticator` and one without; add if missing.

#### 5. Dead keys

**File**: `lang/pl/ui.php`

**Intent**: Remove keys with no consumer.

**Contract**: `budget.start_execution_hint`, `accounts.add_hint`, `operations.import_hint`. Re-run the consumer grep before deleting.

#### 6. Screenshots after and gate

**Contract**: `screenshots/after/` with the same names as P3 `before/`, plus `/dev/ui/welcome?state=guest` again (preview without the line).

### Success Criteria:

#### Automated Verification:

- Feature tests on PostgreSQL for the changed translation props: `docker compose exec -u sail -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE=testing laravel.test php artisan test --compact tests/Feature/AppShellTest.php tests/Feature/MonthPlanPageTest.php`
- Guard tests pass: `vendor/bin/sail artisan test --compact tests/Unit/MonthPlanHardcodedUiTest.php tests/Unit/ImportPreviewHardcodedUiTest.php tests/Unit/SettingsHardcodedUiTest.php`
- E2E mobile menu spec passes: `npx playwright test tests/e2e/shell-mobile-menu.spec.ts`
- No reference to removed keys: `grep -rn "shortcuts_hint\|proposal_hint\|changing_hint\|start_execution_hint\|sidebar-hint\|✦" resources app tests lang` returns nothing
- Full gate: `composer ci:check` and `vendor/bin/sloppy ci`
- `npm run check:ui` passes

#### Manual Verification:

- Month plan: proposal and change mode show no line under the title; approved current month shows "Kwoty możesz zmieniać do końca miesiąca."; past month and blocked proposal keep their sentences (sink and real page)
- Sidebar footer at 1280 px: separator then user row, no shortcut line; `kbd` markers unchanged; landing preview matches
- Import preview: "podpowiedź" without ✦; settings: authenticator name as a neutral Badge, not in capitals; both themes
- before/after screenshots exist for every view listed above

**Implementation Note**: After this phase, stop and report.

---

## Testing Strategy

### Unit Tests:

- No new logic in `resources/js/lib`; `auth-year-progress.test.ts` is deleted with its module. Existing guards (`ui-contract.test.ts`, `*HardcodedUiTest.php`, `check-ui-literals.mjs`) keep checking the touched files.

### Integration Tests:

- `assertInertia` on the shared `translations` prop: removed keys `->missing(...)`, changed texts `->where(...)` in LandingPageTest, the login page test, AppShellTest and MonthPlanPageTest.
- E2E `shell-mobile-menu.spec.ts` keeps proving the `kbd` markers are hidden in the phone sheet and visible on desktop.

### Manual Testing Steps:

1. Sign in screen at 1280 and 390 px, light and dark.
2. Welcome page as guest, guest-register and authenticated.
3. Month plan: proposal, approve bar, approved, "Zmień plan" mode, past month, blocked proposal.
4. Sidebar on desktop and the phone sheet; import preview with a suggested row; settings security with passkeys.

## Performance Considerations

None: markup, CSS and copy only.

## Migration Notes

None: no data or schema change. Rollback is a revert of the phase commits.

## References

- ADRs: `context/foundation/adr/0055-sidebar-actions-and-shell-without-header.md`, `0056-auth-follows-page-login.md`, `0057-welcome-follows-page-welcome.md`, `0103-one-app-day-in-europe-warsaw.md`, format from `0119-month-plan-row-readings.md`
- Design system: `context/foundation/design-system.md`
- Previous screenshots: `context/archive/2026-11-07-welcome-atrament-ui/screenshots/`, `context/archive/2026-11-07-auth-atrament-ui/plan.md:446`
- Change notes: `context/changes/ui-smell-cleanup/change.md`

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: Decision and documents

#### Automated

- [x] 1.1 ADR-0120 exists and ADR-0055, 0056, 0057 and 0103 end with a "Superseded in part by ADR-0120" paragraph — 6dff510f
- [x] 1.2 No remaining mention of the removed classes in design-system.md and .ai/rules — 6dff510f
- [x] 1.3 Formatter passes on docs — 6dff510f

#### Manual

- [x] 1.4 ADR-0120 reads as a followable decision and every supersession names the exact sentence it replaces — 6dff510f

### Phase 2: Sign-in screen and welcome page

#### Automated

- [x] 2.1 Landing and login Feature tests pass — 7e02bb9f
- [x] 2.2 WelcomeHardcodedUiTest passes — 7e02bb9f
- [x] 2.3 Vitest passes — 7e02bb9f
- [x] 2.4 npm run check:ui passes — 7e02bb9f
- [x] 2.5 Build and types:check pass — 7e02bb9f
- [x] 2.6 No code reference to removed parts — 7e02bb9f
- [x] 2.7 Pint on changed PHP files — 7e02bb9f

#### Manual

- [x] 2.8 Sign-in aside: brand, tagline, footer at 1280 px; brand bar at 390 px; both themes — 7e02bb9f
- [x] 2.9 Welcome page without badge, ✓ list, eyebrows, cards and CTA band; steps with plain digits; both widths and themes — 7e02bb9f
- [x] 2.10 before/after screenshots for auth and welcome — 7e02bb9f

### Phase 3: In-app texts

#### Automated

- [x] 3.1 AppShellTest and MonthPlanPageTest pass on PostgreSQL — c4563721
- [x] 3.2 MonthPlan, ImportPreview and Settings hardcoded-UI tests pass — c4563721
- [ ] 3.3 E2E shell-mobile-menu spec passes
- [x] 3.4 No reference to removed keys, sidebar-hint or ✦ — c4563721
- [ ] 3.5 composer ci:check and vendor/bin/sloppy ci pass
- [x] 3.6 npm run check:ui passes — c4563721

#### Manual

- [x] 3.7 Month plan hints shown only for approved-current, approved-past and blocked
- [x] 3.8 Sidebar and landing preview without the shortcut line; kbd markers unchanged
- [x] 3.9 Import suggestion without ✦; passkey authenticator as neutral Badge; both themes — c4563721
- [x] 3.10 before/after screenshots for month plan, import preview, sidebar, settings and welcome preview — c4563721
