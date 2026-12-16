# An element stays only if it says what the tool does, where the User is, or what to do next

An audit against the guide "LLM UI Smells" found elements that fill space and tell the User nothing: a sales pitch, a year of twelve tiles and three ✓ points on the sign-in panel (ADR-0056); a badge "Budżet domowy, nie arkusz", a ✓ list, two eyebrows that repeat the navigation, "01"–"04" in capitals, six cards with icon tiles and a closing band "Gotowy do pracy z budżetem?" on the welcome page (ADR-0057); copy that leaks the implementation ("Kwoty w groszach, wyświetlane w złotych", "Jedno konto użytkownika … bez współdzielenia gospodarstwa"); hints that repeat a button or a badge (the three Month Plan state hints and the shortcut line of the sidebar, ADR-0055); a ✦ before the category suggestion in the import, which readers take for "AI" although the suggestion is a word-weight model over the User's own history; and a hand-built pill for the authenticator name of a passkey. The application has one User, its owner, so the sign-in and the welcome screens persuade nobody. The rule from now on: an element stays only if it tells the User what the tool does, where they are, or what to do next. Decided on 2026-12-15.

Sign-in panel. From `lg` the dark `.auth-aside` shows `BrandMark` with the name at the top, one factual sentence (`auth.aside.tagline`: "Plan roku, płynność kont i lokat oraz operacje gospodarstwa domowego.") and "© <year> Domowy Skarbnik" at the bottom. The pitch heading, the lead, the year block with its twelve tiles and the three points go, with `.auth-year`, `.auth-months`, `.auth-points`, the module `auth-year-progress` and its test. The year in the footer comes from `appDayYear(shell.today)`, not from the browser clock (ADR-0103). Below `lg` the panel is a bar with the mark, as before.

Welcome page. The hero is the title, the lead, the buttons and the preview: the badge and the ✓ list (`.landing-points`) go. The two `label-caps` eyebrows above the section headings go, because they repeat the heading and the bar. The features are a plain two-column list of a `card-title` title and a description, with no card and no icon tile (`.landing-feature`, `.landing-icon`, `LandingFeatureCard`); `features_lead` goes. The steps keep their order in the `<ol>` and print a plain digit "1."–"4." in `muted-foreground` before the title, in place of the "01"–"04" in capitals (`.landing-step-no`). The closing band `.landing-cta` goes: the hero and the bar already carry the sign-in button, and the page ends with the steps and the footer. The preview of the application is the Dashboard alone, cropped from `lg` to 20 rem with a fade at the bottom: the dark replica of the sidebar took the eye from the hero text, so it goes from the preview (with `.landing-preview-side`, `.landing-preview-nav-item` and the sidebar copy, the shortcut line included), and the preview no longer carries `BrandMark`, which stays in the bar and the footer. `feature_privacy_description` states what protects the sign-in ("Weryfikacja e-mail, kody 2FA i klucze dostępu chronią logowanie."), and the copy about amounts in grosze and the single account goes.

Month Plan hint. The title row shows a hint only when it says what neither the badge nor the buttons say: an approved current month ("Kwoty możesz zmieniać do końca miesiąca.", the only place the change deadline is written), an approved past month (`approved_past_hint`) and a blocked Proposal (`blocked_hint`). A Proposal that can be approved and the change mode show no hint: the approval bar and the edit bar say it. `proposal_hint` and `changing_hint` go.

Sidebar. The line "Skróty: 1–n widoki, N nowa operacja, / szukaj, Esc zamknij." goes from the sidebar and from its replica in the welcome preview, with `.sidebar-hint` and `shell.shortcuts_hint`. Every shortcut it names has a visible `kbd` marker: the digits on the menu items, ⌘K on "Szukaj i przejdź", N in the palette. The markers, `aria-keyshortcuts` and the shortcuts themselves do not change.

Import suggestion. The ✦ goes; the word "podpowiedź" stays. The suggestion is the history word-weight model (`ImportCategorySuggestionModel`), not a language model, and a glyph that readers take for "AI" misstates it. No replacement icon.

Passkey. The authenticator name is `Badge variant="neutral"`, with no capitals, as every pill goes through `Badge`.

Dead keys. `budget.start_execution_hint`, `accounts.add_hint` and `operations.import_hint` have no consumer and go.

Relation to other ADRs. This supersedes in part ADR-0055 (the shortcut line in the sidebar footer), ADR-0056 (the aside's pitch, year block and points; the year now comes from `shell.today` through `appDayYear`) and ADR-0057 (the `label-caps` label above a section heading, the "01"–"04" step numbers, the feature card with its icon tile, the call-to-action band, `.sidebar-hint` in the preview and the static replica of the sidebar in the preview). It amends ADR-0103: the login year progress no longer exists, and the year of the aside footer still comes from `shell.today`. Out of its scope, for a separate decision: the "W realizacji" badge of the Dashboard, the "Zatwierdzony" badge of the Month Plan and the amount face (JetBrains Mono).

Consequences. The shared `translations` prop loses keys (`auth.aside.*`, `landing.*`, `month_plan.proposal_hint`, `month_plan.changing_hint`, `shell.shortcuts_hint` and the dead keys) and gains `auth.aside.tagline`; each removal changes both sides (the PHP array and the `UiTranslations` type) in one commit with an `assertInertia` check. No domain behaviour, amount or route changes.

We rejected:

- a replica of the sidebar in the hero preview, dimmed or cropped: a dark block beside the title still outweighs a one-sentence lead;
- an aside with the brand only: the panel would be an empty dark column, and one factual sentence tells a guest which tool this is;
- dropping the aside and centring the card: it changes the layout of ADR-0056 for no gain in meaning;
- keeping the feature cards without icons: the border and the padding still frame six sentences that need no frame;
- steps without numbers: the order is the content of "Jak to działa", and a digit on the title line shows it without capitals;
- rewriting the closing band instead of removing it: a third sign-in button below two others says nothing new;
- removing the whole hint of an approved month: its second sentence is the only statement of the change deadline;
- a Lucide icon in place of ✦: the suggestion needs no mark, and the word says what it is.

It changes no rule in `context/foundation/glossary.md` and no _Avoid_ term, and adds no package and no design token.
