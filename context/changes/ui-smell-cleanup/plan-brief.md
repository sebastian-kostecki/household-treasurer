# UI smell cleanup — Plan Brief

> Full plan: `context/changes/ui-smell-cleanup/plan.md`

## What & Why

Remove the "LLM UI smells" an audit found on the sign-in screen, the welcome page and three in-app texts. An element stays only when it tells the user what the tool does, where they are, or what to do next. The app has one user, its owner, so the sign-in and welcome screens have nobody to persuade.

## Starting Point

The sign-in aside (ADR-0056) carries a slogan, a lead, a decorative 12-tile year bar and three ✓ points. The welcome page (ADR-0057) has a "nie arkusz" badge, a ✓ list with implementation leaks ("Kwoty w groszach"), `label-caps` eyebrows that repeat the nav, six icon cards, "01"–"04" capitals and a CTA band with a third login button. In the app, the month plan hints repeat the bars and the badge, the sidebar shortcut line repeats the `kbd` markers, the import suggestion has an "AI" ✦, and the passkey pill is built by hand.

## Desired End State

The sign-in aside shows the brand, one factual sentence and "© <year> Domowy Skarbnik". The welcome page is: hero (title, lead, buttons, preview), a plain two-column feature list, numbered steps with plain digits, and the footer. The month plan shows a hint only when it adds a fact. The sidebar has no shortcut line, the import suggestion reads "podpowiedź" alone, and the passkey authenticator is a neutral Badge. ADR-0120, the design-system page and the path rules describe exactly this.

## Key Decisions Made

| Decision | Choice | Why (1 sentence) |
| --- | --- | --- |
| Sign-in aside | Brand + one sentence + © footer, layout kept | Says what the tool does without reopening the ADR-0056 layout. |
| Hero ✓ list | Removed entirely | Two of three points were leaks; import is already a feature entry. |
| Feature section | Plain two-column list, no cards or icon tiles; `LandingFeatureCard` deleted | Content without wrapping; one fewer guarded file. |
| Step numbers | Plain muted digit "1."–"4." on the title line (CSS counter) | The steps are a real sequence; capitals were decoration. |
| CTA band | Removed with its keys and CSS | A third login button for the only user. |
| `features_lead` | Removed | The list under "Co robi aplikacja" is the answer. |
| Privacy copy | "Weryfikacja e-mail, kody 2FA i klucze dostępu chronią logowanie." | States the benefit, not the architecture limit. |
| Approved month hint | Only "Kwoty możesz zmieniać do końca miesiąca." | The deadline is the one fact no badge or button shows. |
| Proposal / change hints | Removed (`proposal_hint`, `changing_hint`) | They repeat the approve bar and the edit bar. |
| Sidebar shortcut line | Removed in the app and the landing preview | Every shortcut has a visible `kbd`; "/" duplicates ⌘K. |
| ✦ glyph | Removed, no replacement icon | The suggestion is a history word-weight model, not a language model. |
| Passkey pill | `Badge variant="neutral"`, no capitals | Pills go through Badge (design-system). |

## Scope

**In scope:**
- ADR-0120; "Superseded in part" notes in ADR-0055, 0056, 0057 and 0103; design-system.md; `js-landing`, `js-auth` and `js-sidebar` rules
- AuthCardLayout, Welcome, CSS cleanup, deletion of `auth-year-progress` (with its test) and `LandingFeatureCard`
- MonthPlan hint logic and sink, AppSidebar, LandingAppPreview, ImportPreviewRow, PasskeyItem, three dead keys
- Translation-prop tests (`->missing` / `->where`), the E2E mobile-menu spec, before/after screenshots

**Out of scope:**
- The Dashboard "W realizacji" badge, the month plan "Zatwierdzony" badge, and JetBrains Mono for amounts (separate change with an ADR)
- The `.auth-shell` layout, the hero title and lead, the preview, the footer, and the remaining feature texts
- New tokens, `components/ui/*`, glossary

## Architecture / Approach

Documents first, then code. P1 records the decision. P2 and P3 each start with "before" screenshots (1280/390 px, light/dark), change markup, CSS and copy, update the kitchen sinks in the same commit, and end with "after" screenshots. A translation key that is typed or asserted is removed together with its type field and its `assertInertia` assertion in one commit. A changed assertion is justified in the commit message by the changed requirement.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. Decision and documents | ADR-0120, supersession notes, design-system and rules | A supersession that misses a sentence, leaving docs contradicting code |
| 2. Sign-in and welcome | Aside stripped, welcome page without the decorations, copy fixed | Step digits changing cell height; a guard still listing the deleted card |
| 3. In-app texts | Month plan hints, no shortcut line, no ✦, Badge pill, dead keys | Removing `shortcuts_hint` without the type, test and E2E in the same commit |

**Prerequisites:** Sail stack running; a worktree preview for screenshots (`context/foundation/agents/worktree-preview.md`).
**Estimated effort:** ~2 sessions across 3 phases, stopping after each.

## Open Risks & Assumptions

- design-system.md is written in Polish and is edited in Polish. The ADR and the plan are in English.
- The `/dev/ui/settings` sample passkeys are assumed to include one with an `authenticator`. The phase checks this and adds one if it is missing.

## Success Criteria (Summary)

- The before/after screenshots show the sign-in and welcome pages with only the brand, the task copy and the actions, and in-app texts that each add a fact.
- `composer ci:check`, `vendor/bin/sloppy ci`, `npm run check:ui` and the E2E mobile-menu spec are green.
- Every removed element is named in ADR-0120, and no doc or rule still describes it.
