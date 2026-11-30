# Dialogs Respect Reduced Motion — Plan Brief

> Full plan: `context/changes/reduced-motion-dialogs/plan.md`

## What & Why

The app ignores the operating-system setting "reduce motion": dialogs, menus and selects fade and zoom anyway, and a closed dialog stays in the DOM until its exit animation ends. On a loaded E2E runner that took over 5 s and failed the gate. Playwright has worked around it since then with a global 10 s assertion timeout (issue #277, roadmap S-60, PRD v4 FR-015, patch 1.6.1).

## Starting Point

The shadcn-vue components animate with `tw-animate-css` classes and have no `motion-reduce:` variant. Reka `Presence` waits for `animationend` before it unmounts. Neither `app.css` nor the design system (Atrament) has a motion rule. Toasts (`vue-sonner`) already respect the setting.

## Desired End State

With "reduce motion" on, „Dodaj wydatek” appears and disappears in the same frame, and no CSS animation or transition plays anywhere else. Only the save `Spinner` keeps rotating. JS-driven motion (the Unovis chart on Reports) is outside the rule. A `@gate` spec guards this, and Playwright runs with reduced motion and the default 5 s assertion timeout. ADR-0115 and the design-system page record the rule.

## Key Decisions Made

| Decision | Choice | Why (1 sentence) | Source |
| --- | --- | --- | --- |
| Scope of the rule | One global `@media (prefers-reduced-motion: reduce)` block in `app.css` | One place covers dialogs, menus, the meter and future components, without editing `components/ui`. | Plan |
| Mechanism | `animation-name: none` and zero transition duration, `!important`, in `@layer base` | `Presence` unmounts at once only on `none`, and layered `!important` beats the `data-[state=*]` utilities. | Plan (research) |
| Spinner and skeletons | `animate-spin` exempt; `animate-pulse` stops | A rotating spinner is the only motion that carries information (WCAG 2.3.3). | Plan |
| Documentation | ADR-0115, a „Ruch” section on `design-system.md`, one rule in `.ai/rules/css.md` | A later shadcn update or cleanup cannot drop the rule without a trace. | Plan |
| Regression test | New Playwright spec with tag `@gate` that checks computed `animation-name` and spinner `getAnimations()` | Red before and green after, without timing, and CI catches a regression. | Plan |
| Order | Rule and spec first, then remove the timeout workaround | Removing the wait first would make the gate flaky. | Roadmap S-60 |

## Scope

**In scope:**
- reduced-motion block in `resources/css/app.css`
- `tests/e2e/reduced-motion.spec.ts` (`@gate`)
- ADR-0115, `design-system.md`, `.ai/rules/css.md`
- `playwright.config.ts`: `reducedMotion: 'reduce'`, `expect.timeout` removed
- `test-stack.md` and `test-plan.md` updates and a 20-round stability trial

**Out of scope:**
- `motion-reduce:` variants in `components/ui/*`
- JS smooth scroll in `TwoFactorRecoveryCodes.vue`
- the Unovis chart animation on Reports (d3, JS)
- the `waitForTimeout` calls in the drag-and-drop and Reports specs
- changes to `vue-sonner`
- new design tokens

## Architecture / Approach

A single CSS media-query block in the `base` layer, with `!important`, sets `animation-name: none` and transition duration and delay to `0s` on every element and pseudo-element except `.animate-spin`. Reka `Presence` sees `none` and unmounts closed dialogs at once. Playwright emulates `prefers-reduced-motion: reduce` for every project, so the E2E suite runs against the motionless UI.

## Phases at a Glance

| Phase | What it delivers | Key risk |
| --- | --- | --- |
| 1. Reduced-motion rule with its regression spec | Red→green `@gate` spec, the CSS block, ADR-0115 and the design-system and `css.md` entries | Spinner exemption missed by the selector, or the block placed outside `@layer base` and losing the cascade |
| 2. E2E gate without the animation workaround | Global `reducedMotion: 'reduce'`, `expect.timeout` removed, `test-stack.md`, 20-round trial | A spec that relied on the 10 s wait for a reason other than animation shows up as a flake |

**Prerequisites:** the local E2E stack (`scripts/e2e-server.sh`, test user from `.env`), with the Sail network up.
**Estimated effort:** about one session. Most of the time goes into the E2E runs and the 20-round trial.

## Open Risks & Assumptions

- Assumes no gate spec needs more than 5 s for a reason other than animation. The 20-round trial tests this assumption. A spec that fails gets its own explicit timeout, not a global one.
- The drag-and-drop swap in Categories becomes instant under reduced motion. Its specs wait 300 ms anyway, so they should pass, but phase 2 runs the whole `chromium` project to confirm.

## Success Criteria (Summary)

- With "reduce motion" on, dialogs, menus and selects open and close with no animation, and the save spinner still rotates.
- `npm run e2e:gate` passes with Playwright's default assertion timeout, and 20 rounds in a row stay green.
- A removed or broken rule turns the `@gate` spec red in CI.
