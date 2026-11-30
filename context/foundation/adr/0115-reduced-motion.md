# Reduced motion switches off CSS animations and transitions

With the operating-system setting „reduce motion” on, the app still played every enter and exit animation (WCAG 2.3.3, Animation from Interactions). Reka's `Presence` keeps a closing element mounted while its computed `animation-name` is an animation and waits for `animationend`, so a closed dialog stayed in the DOM until its 200 ms exit animation ended, and on a loaded E2E runner that wait passed 5 s (issue #277). Neither the app nor the Atrament design system had a rule for motion. Decided on 2026-11-30.

Rule. One block `@media (prefers-reduced-motion: reduce)` in `@layer base` of `resources/css/app.css` applies to every element, `::before` and `::after`, except an element with `.animate-spin`: `animation-name: none`, `transition-duration: 0s` and `transition-delay: 0s`, all `!important`.

- `animation-name: none`, not a near-zero duration, because `Presence` then unmounts at once; a 0.01 ms animation would still wait for `animationend`.
- `!important` because a utility such as `data-[state=closed]:animate-out` has a higher specificity than a plain override. In cascade layers `!important` in the earlier layer `base` beats the declarations of `utilities`, so the block wins over every `animate-*` and `transition-*` utility.
- The one exception is the rotating `Spinner` (and the `animate-spin` loader of the toasts): it is the only motion that carries information, that something is still loading or saving.

The rule is global, so `components/ui/*` stays as shadcn-vue ships it and a new component needs no `motion-reduce:` variant. It is a media query, not a value, so it adds no token.

Consequences. Besides dialogs, sheets, menus, selects, tooltips and the execution meter, this also stops:

- the `animate-pulse` skeletons;
- the blinking caret of the 2FA code field (`animate-caret-blink` in `InputOTPSlot.vue`), now a steady bar;
- the vuedraggable swap in Categories and the Budget (`:animation="150"`): the stylesheet `!important` beats SortableJS's inline transition, so the swap is instant.

Motion driven by JavaScript is not covered: the Unovis chart of Reports and `scrollIntoView({ behavior: 'smooth' })` still move. Nothing in the app waits for `transitionend` or `animationend` (there is no Vue `<Transition>`), so 0 s transitions hang nothing. The browser spec `tests/e2e/reduced-motion.spec.ts` (`@gate`) guards the rule and its exception.

We rejected:

- switching off only dialogs and overlays through `[data-state]`: menus, tooltips, the meter and every later component would still move;
- `motion-reduce:` variants per component in `components/ui`: a plain `motion-reduce:animate-none` loses on specificity to the `data-[state=*]` utilities, the files would diverge from shadcn-vue on update, and a new component would be missed;
- stopping the `Spinner` too: a still icon does not say that the loading or saving is still running;
- keeping the skeleton pulse: it is decoration, the skeleton shows the loading state without it.
