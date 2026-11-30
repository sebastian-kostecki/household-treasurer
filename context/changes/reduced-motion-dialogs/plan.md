# Dialogs Respect Reduced Motion Implementation Plan

## Overview

With the operating-system setting "reduce motion" on, the app still plays every enter and exit animation: a closed dialog stays in the DOM until its 200 ms exit animation ends, and on a loaded E2E runner that wait passed 5 s (issue #277). This change adds one global reduced-motion rule to `resources/css/app.css` that switches off animations and transitions everywhere except the loading `Spinner`, guards it with a `@gate` browser spec, records the rule in an ADR and on the design-system page, and only then turns Playwright to `reducedMotion: 'reduce'` and removes the `expect.timeout: 10_000` workaround (roadmap S-60, PRD v4 FR-015, patch 1.6.1).

## Current State Analysis

- `resources/js/components/ui/dialog/DialogContent.vue:33` and `DialogOverlay.vue:15` animate with `tw-animate-css` classes (`data-[state=open]:animate-in`, `data-[state=closed]:animate-out`, `fade-*`, `zoom-*`, `duration-200`), with no `motion-reduce:` variant. The same holds for `SheetContent.vue`, `SheetOverlay.vue`, `SelectContent.vue`, `DropdownMenuContent.vue`, `DropdownMenuSubContent.vue`, `TooltipContent.vue` and the `navigation-menu` parts.
- Reka's `Presence` (`node_modules/reka-ui/dist/Presence/usePresence.js:44`) keeps a closing element mounted while its computed `animation-name` is an animation and waits for `animationend`. When `animation-name` is `none`, it unmounts at once.
- `resources/css/app.css:3` imports `tw-animate-css`. The file has no `prefers-reduced-motion` rule, and neither do `resources/js` nor the design system (`context/foundation/design-system.md`, the claude.ai Atrament artifact `tokens.json`). "Per Atrament" in the roadmap therefore points to no existing value: the rule is new.
- `vue-sonner` already drops its own toast transitions under `@media (prefers-reduced-motion)` (`node_modules/vue-sonner/lib/index.css:623`).
- Other motion in the app: `Spinner` (`components/ui/spinner/Spinner.vue:15`, `animate-spin`, on „Zatwierdź”, „Zapisz zmiany”, the import, settings and e-mail verification), `animate-pulse` skeletons (`components/ui/skeleton`, `TwoFactorSetupModal.vue:165`, `TwoFactorRecoveryCodes.vue:102`), `transition-all` on `ExecutionMeter.vue:48` and `TwoFactorRecoveryCodes.vue:84`, and the drag-and-drop swap animation in Categories.
- `playwright.config.ts:34` sets the global `expect: { timeout: 10_000 }` with a comment naming issue #277, and `context/foundation/test-stack.md:29` documents it as that workaround. No project sets `reducedMotion`.
- The gate (`npm run e2e:gate`, CI job `e2e` in `.github/workflows/tests.yml:192`) runs the `@gate` specs. The local stability trial is `CI=1` on a fresh database, `--project=setup`, then `--project=gate --no-deps --repeat-each=20` (`test-stack.md:30`).
- `/dev/ui/*` kitchen sinks are behind `auth` only (`routes/web.php:38-49`), so they exist in the E2E build. `/dev/ui/settings` renders a static `<Spinner />` in a disabled button (`resources/js/pages/dev/SettingsKitchenSink.vue:272`).

## Desired End State

With "reduce motion" on, opening „Dodaj wydatek” shows the dialog in its final state at once, and closing it removes it from the DOM in the same frame. Menus, selects, tooltips, sheets, the execution meter and skeletons do not move either: no CSS animation or transition plays. The `Spinner` still rotates. JS-driven motion (the Unovis chart on Reports, `scrollIntoView` smooth scrolling) is outside this rule. A `@gate` spec fails if the rule is removed. Playwright runs every project with reduced motion and without the 10 s assertion timeout, and 20 rounds of the gate pass. ADR-0115, the design-system page and `.ai/rules/css.md` state the rule and its one exception.

Verify: the new spec is green, `npm run e2e:gate` is green with the default 5 s assertion timeout, and the 20-round stability trial passes.

### Key Discoveries:

- `motion-reduce:animate-none` would not work as a plain class: it has specificity (0,1,0) and loses to `data-[state=closed]:animate-out` (0,2,0). The rule therefore uses `!important`.
- `animation-name: none`, not a near-zero duration, is what makes `Presence` skip the wait entirely (`usePresence.js:44`). A 0.01 ms animation would still wait for `animationend`.
- In cascade layers, `!important` in an earlier layer (`base`) beats `!important` and normal declarations in later layers (`utilities`). A block in `@layer base` with `!important` therefore wins over every `animate-*` and `transition-*` utility.

## What We're NOT Doing

- No `motion-reduce:` variants in `components/ui/*`: one global rule instead (rejected in planning: the specificity trap, divergence from shadcn on update, and new components would be missed).
- No change to the JS-driven `scrollIntoView({ behavior: 'smooth' })` in `TwoFactorRecoveryCodes.vue:30`: CSS cannot reach it. It is a candidate for a later issue.
- No removal of the `waitForTimeout(300/500)` calls in `tests/e2e/categories.spec.ts` and `tests/e2e/reports-category-panel.spec.ts`: they wait for a drag swap and for a layout measure, not for a dialog exit.
- No change to the Reports chart animation: `@unovis/vue` (`ReportTrendChart.vue:3`) animates through d3-transition in JS, which the CSS rule does not reach. It is a candidate for a later issue (Unovis `duration` driven by `matchMedia`).
- No change to `vue-sonner` or its toasts: they already respect the setting, and the global rule covers them too.
- No new token on the design-system page or in the Atrament artifact. The rule is a media query, not a value.

## Implementation Approach

Test first. Write the `@gate` spec with `test.use({ reducedMotion: 'reduce' })` and watch it fail on `animation-name: enter`, add the CSS block, watch it pass. Document the decision in the same phase. Only after the rule is in and green does the second phase switch Playwright's global `use.reducedMotion` and remove the assertion-timeout workaround, so the gate never runs without both the wait and the rule (roadmap S-60 risk).

## Critical Implementation Details

**Specificity and layers.** The block lives inside `@layer base` in `resources/css/app.css` and uses `!important`. Without `!important`, the `data-[state=*]` utilities win. Outside a layer, `!important` loses to layered `!important`. Exempt the spinner with `:not(.animate-spin)` on the selector, so the exemption also covers the `animate-spin` loader in `Sonner.vue`.

**What to switch off.** Set `animation-name: none` (so `Presence` unmounts at once) and set `transition-duration` and `transition-delay` to `0s`, on `*`, `::before` and `::after` minus `.animate-spin`. Do not add `scroll-behavior`: the app sets no CSS smooth scrolling, and the JS `scrollIntoView` is out of scope. Do not set `animation-iteration-count`: it is not needed once the name is `none`, and it would stop the spinner if the exemption were ever dropped.

## Phase 1: Reduced-motion rule with its regression spec

### Overview

A failing `@gate` browser spec proves the bug, one CSS block fixes it, and ADR-0115 plus the design-system page and `css.md` record the rule.

### Changes Required:

#### 1. Regression spec

**File**: `tests/e2e/reduced-motion.spec.ts` (new)

**Intent**: Prove that, with reduced motion, the dialog and its overlay have no animation, the closed dialog leaves the DOM at once, and the `Spinner` still animates. The spec is the failing test of issue #277 and stays in the gate.

**Contract**: One `test(...)` with `{ tag: '@gate' }` and `test.use({ reducedMotion: 'reduce' })` at file level (phase 2 makes it global; keep the local `test.use` anyway so the spec stays self-contained). Steps:
- On `/operations`, open „Dodaj operację” → „Wydatek”. Assert the computed `animation-name` of `[data-slot="dialog-content"]` and `[data-slot="dialog-overlay"]` is `none`, read with `evaluate(el => getComputedStyle(el).animationName)`. Before the fix this reads `enter`.
- Close with Escape. Assert the dialog has count 0 with a short explicit timeout (for example 1000 ms), not the global one.
- On `/dev/ui/settings`, assert the `.animate-spin` element has at least one running animation (`el.getAnimations().length > 0`).
- Only the two `animation-name` assertions go red before the fix. The unmount check also passes without the rule (the exit animation takes 200 ms) and stays as a smoke check; the Spinner check is green before and after and guards the exemption, not the bug.
- No data is written, so no cleanup step. Follow the header comment and `pageerror` pattern of `tests/e2e/seed.spec.ts`.

#### 2. Reduced-motion rule

**File**: `resources/css/app.css`

**Intent**: Switch off all animations and transitions when the user prefers reduced motion, except the rotating `Spinner`, so `Presence` unmounts closed dialogs immediately.

**Contract**: A block `@media (prefers-reduced-motion: reduce)` inside the existing `@layer base` (near `app.css:97`), with a comment naming ADR-0115. It follows the selectors and declarations in "Critical Implementation Details". No new token.

#### 3. Decision record

**File**: `context/foundation/adr/0115-reduced-motion.md` (new; take the next free number at implementation time, 0115 as of 2026-11-30)

**Intent**: Record the rule, its scope and why: WCAG 2.3.3, issue #277, global rule rather than `motion-reduce:` variants in `components/ui`, `animation-name: none` because of Reka `Presence`, and the spinner exception as the only motion that carries information. Also record the rejected options: overlays-only via `[data-state]`, per-component variants, stopping the spinner, and keeping the pulse. Under consequences, list what else stops: `animate-pulse` skeletons, the blinking caret in the 2FA code field (`InputOTPSlot.vue:29`, `animate-caret-blink`, now a steady bar), and the vuedraggable swap in Categories and the Budget (`:animation="150"`; the stylesheet `!important` beats SortableJS's inline transition, so the swap is instant). Note that JS motion (Unovis charts, `scrollIntoView`) is not covered, and that nothing in the app waits for `transitionend` or `animationend` (no Vue `<Transition>`), so 0 s transitions hang nothing.

**Contract**: The format of the existing ADRs (`0114-agenda-and-to-pay-of-a-fixed-charge.md`): context, rule, consequences, rejected options, in English.

#### 4. Design-system page and CSS rule

**Files**: `context/foundation/design-system.md`, `.ai/rules/css.md`

**Intent**: Put the rule where agents and humans look for it. On the design-system page, add a short Polish section „Ruch” (after „Tryb ciemny”) and add ADR-0115 to the ADR list in the intro. In `css.md`, add one rule: the reduced-motion block in `@layer base` stays, new animations need no `motion-reduce:` variant, and only `animate-spin` is exempt.

**Contract**: New heading `## Ruch` in `design-system.md`, plus an ADR mention in the intro paragraph. New `##` rule in `.ai/rules/css.md`. Its `paths:` already map `resources/css/app.css` (`.ai/rules/index.md:9`), so the index does not change and `boost:index-rules` is not needed.

### Success Criteria:

#### Automated Verification:

- The new spec fails before the CSS block lands (`animation-name` reads `enter`) and passes after it: `npx playwright test tests/e2e/reduced-motion.spec.ts --project=gate`
- The whole gate passes: `npm run e2e:gate`
- Frontend checks pass: `npm run check` and `npm run check:ui`
- The build passes: `npm run build`

#### Manual Verification:

- With "reduce motion" on (OS setting, or Chrome DevTools → Rendering → `prefers-reduced-motion: reduce`), „Dodaj wydatek”, a „⋯” row menu and a Select open and close with no fade or zoom. The „Zatwierdź” spinner on the Month Plan still rotates.
- With the setting off, the dialog still fades and zooms as before.

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Phase 2: E2E gate without the animation workaround

### Overview

All Playwright projects run with reduced motion, the 10 s assertion timeout comes off, and a 20-round stability trial proves the gate holds without it.

### Changes Required:

#### 1. Playwright config

**File**: `playwright.config.ts`

**Intent**: Emulate reduced motion for every project and go back to Playwright's default 5 s assertion timeout, now that dialogs no longer wait for an exit animation.

**Contract**: Add `reducedMotion: 'reduce'` to the top-level `use`, with a short comment naming ADR-0115 and issue #277. Remove `expect: { timeout: 10_000 }` and its comment (`playwright.config.ts:30-34`). The gate project's `timeout: 90_000` and the per-assertion timeouts in specs stay.

#### 2. Test-stack documentation

**Files**: `context/foundation/test-stack.md`, `context/foundation/test-plan.md`

**Intent**: Describe the config as it now is.

**Contract**: In `test-stack.md`, in the "E2E w CI" list, replace `expect.timeout: 10_000` and the workaround clause with `reducedMotion: 'reduce'` (ADR-0115). Add `reduced-motion` to the list of gate specs. Update the `updated:` line. In `test-plan.md:214` (the dated E2E-in-CI note that ends "po poprawce limitów w configu 100/100"), keep the history and add one Polish sentence: since S-60 the slow dialog exit is gone under `reducedMotion: 'reduce'` (ADR-0115) and the global 10 s assertion timeout is removed.

#### 3. Specs that relied on the animations

**Added**: 2026-11-30, after the first `chromium` run of this phase failed two specs under `reducedMotion: 'reduce'` (both pass with `no-preference`). The user chose to fix the specs and keep reduced motion on for them.

**Files**: `tests/e2e/categories.spec.ts`, `tests/e2e/support/budget-year.ts`, `tests/e2e/month-plan-groups.spec.ts`

**Intent**: Make both specs wait for the outcome instead of for the time an animation happened to take. Assertions stay as strong as before.

**Contract**:
- Drag onto an empty group: with the swap instant, the scripted pointer path ends before SortableJS takes the row into the group (a few more moves do it, so the app works). In `categories.spec.ts` keep moving inside the group body, measured again on each round, until the ghost is in it (`expect(...).toPass` with a bounded timeout). The ghost, the 204 and the check after reload stay.
- Year switch: `selectBudgetYear` returned when the menu closed, before `POST /budget/year` had finished. In `reports-category-panel.spec.ts` „(d)” the next `page.goto` then ran beside it, and, as sessions have no locking, the slower `GET /operations` saved the session with the old year, so „(f)” started in the previous year. `selectBudgetYear` now ends with `expectSelectedBudgetYear`, which covers every caller.
- Slow server in the 20-round trial: one run of 120 failed in `month-plan-groups.spec.ts`, where the expense dialog waited for `POST /expenses` and `GET /operations` (about 7.5 s together), not for an animation. As planned for such a spec (plan brief, Open Risks), that one assertion gets its own `timeout: 10_000`; the global timeout stays at the default, and the trial runs again from a fresh database.

### Success Criteria:

#### Automated Verification:

- The gate passes with the default assertion timeout: `npm run e2e:gate`
- The local `chromium` project passes (the drag-and-drop specs included): `npx playwright test --project=chromium`
- 20-round stability trial on a fresh database: `CI=1 npx playwright test --project=setup`, then `CI=1 npx playwright test --project=gate --no-deps --repeat-each=20`, all green
- `grep -n "expect: { timeout" playwright.config.ts` returns nothing

#### Manual Verification:

- After push, the CI job `e2e` on the branch is green.

**Implementation Note**: After completing this phase and all automated verification passes, pause here for manual confirmation from the human that the manual testing was successful before proceeding to the next phase.

---

## Testing Strategy

### Unit Tests:

- None. jsdom does not evaluate media queries or computed animations, so the browser spec is the only meaningful level.

### Integration Tests:

- `tests/e2e/reduced-motion.spec.ts` (`@gate`) checks that the dialog content and overlay have `animation-name: none`, that the closed dialog unmounts at once, and that the spinner still animates.
- The existing gate and `chromium` specs, run with reduced motion and the default timeout, act as a broad regression check (the drag-and-drop swap in `categories.spec.ts` included).

### Manual Testing Steps:

1. In Chrome DevTools → Rendering, set `prefers-reduced-motion: reduce`. Open and close „Dodaj wydatek”, a „⋯” menu, the category Select and a tooltip: nothing fades or zooms.
2. On `/dev/ui/settings` the spinner rotates. On the Month Plan, „Zatwierdź” shows a rotating spinner while it saves.
3. Set the emulation back to `no-preference`: the dialog animates as before.

## Performance Considerations

None. One media-query block, and with reduced motion the browser does less work.

## Migration Notes

None. CSS and test config only. Revert by removing the block and restoring the config lines.

## References

- Issue #277; roadmap S-60 (`context/foundation/roadmap.md`), PRD v4 FR-015 (`context/foundation/prd-v4.md:151`)
- Dialog animation: `resources/js/components/ui/dialog/DialogContent.vue:33`, `DialogOverlay.vue:15`
- Reka Presence: `node_modules/reka-ui/dist/Presence/usePresence.js:44`
- Workaround: `playwright.config.ts:30-34`, `context/foundation/test-stack.md:29-30`
- Spec pattern: `tests/e2e/seed.spec.ts`
- Toasts already reduced: `node_modules/vue-sonner/lib/index.css:623`

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles. See `references/progress-format.md`.

### Phase 1: Reduced-motion rule with its regression spec

#### Automated

- [x] 1.1 The new spec fails before the CSS block lands (`animation-name` reads `enter`) and passes after it — 59fe2c64
- [x] 1.2 The whole gate passes: `npm run e2e:gate` — 59fe2c64
- [x] 1.3 Frontend checks pass: `npm run check` and `npm run check:ui` — 59fe2c64
- [x] 1.4 The build passes: `npm run build` — 59fe2c64

#### Manual

- [ ] 1.5 With reduce motion on, dialog, row menu and Select open and close without fade or zoom; the „Zatwierdź” spinner still rotates
- [ ] 1.6 With the setting off, the dialog still fades and zooms as before

### Phase 2: E2E gate without the animation workaround

#### Automated

- [x] 2.1 The gate passes with the default assertion timeout: `npm run e2e:gate` — 3a595c88
- [x] 2.2 The local `chromium` project passes (the drag-and-drop specs included) — 3a595c88
- [x] 2.3 20-round stability trial on a fresh database, all green — 3a595c88
- [x] 2.4 `grep -n "expect: { timeout" playwright.config.ts` returns nothing — 3a595c88

#### Manual

- [x] 2.5 After push, the CI job `e2e` on the branch is green — a8e6d037
