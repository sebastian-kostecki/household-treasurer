<!-- PLAN-REVIEW-REPORT -->
# Plan Review: Dialogs Respect Reduced Motion

- **Plan**: context/changes/reduced-motion-dialogs/plan.md
- **Mode**: Deep
- **Date**: 2026-11-30
- **Verdict**: SOUND
- **Findings**: 0 critical, 1 warning, 3 observations

## Verdicts

| Dimension | Verdict |
|-----------|---------|
| End-State Alignment | WARNING |
| Lean Execution | PASS |
| Architectural Fitness | PASS |
| Blind Spots | WARNING |
| Plan Completeness | WARNING |

## Grounding

7/7 paths ✓, 5/5 symbols ✓, brief↔plan ✓, Progress↔Phase ✓ (6+5 rows). Codebase verification confirmed:
- **Cascade.** `tw-animate-css` 1.4.0 and Tailwind utilities sit in `@layer utilities`, and `app.css` `@layer base` merges into the single Tailwind base layer. vue-sonner CSS is unlayered and loses to layered `!important`.
- **Dialog under test.** `ExpenseFormDialog` uses `ui/dialog` `DialogContent`, and the keyframes are `enter` and `exit`.
- **Spinner.** `animate-spin` is on the root SVG of `Spinner.vue`.
- **Kitchen sink.** `/dev/ui/settings` is served under `APP_ENV=local` in E2E and CI.
- **Playwright config.** No project overrides `reducedMotion`.
- **Motion events.** The app has no Vue `<Transition>` and no `transitionend` or `animationend` listeners.

## Findings

### F1 — The Reports charts keep animating; the end state promises "nothing moves"

- **Severity**: ⚠️ WARNING
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: End-State Alignment
- **Location**: Desired End State; brief "Desired End State"; What We're NOT Doing
- **Detail**: `@unovis/vue` 1.8.1 (`ReportTrendChart.vue:3`) animates through d3-transition in JS, so the CSS rule does not reach it. The brief said "nothing else fades, zooms, slides or pulses".
- **Fix**: Narrow the end state to CSS animations and transitions, and add the Unovis animation to What We're NOT Doing as a later candidate.
- **Decision**: FIXED

### F2 — The unmount assertion passes before the fix too

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 1 → Regression spec
- **Detail**: The check "count 0 within ~1000 ms after Escape" passes with the 200 ms exit animation as well. Only the `animationName` assertions go red, and the Spinner check is green before and after.
- **Fix**: State in the spec contract which assertion is the red signal and which ones are guards.
- **Decision**: FIXED

### F3 — Stale line numbers and an undecided "may" on scroll-behavior

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Plan Completeness
- **Location**: Current State Analysis; Critical Implementation Details; References; Phase 1 §4
- **Detail**: The references pointed to `DialogContent.vue:37`, `DialogOverlay.vue:17` and `usePresence.js:50`; the correct lines are :33, :15 and :44. The plan said "scroll-behavior: auto may join" without deciding, and left `boost:index-rules` conditional although the index does not change.
- **Fix**: Correct the references, drop `scroll-behavior`, and state that `boost:index-rules` is not needed.
- **Decision**: FIXED

### F4 — The ADR and docs miss three side effects and test-plan.md

- **Severity**: 💡 OBSERVATION
- **Impact**: 🏃 LOW — quick decision; fix is obvious and narrowly scoped
- **Dimension**: Blind Spots
- **Location**: Phase 1 → Decision record; Phase 2 → Test-stack documentation
- **Detail**: The rule also stops the 2FA caret blink (`InputOTPSlot.vue:29`) and the vuedraggable swap animation, besides `animate-pulse`. `context/foundation/test-plan.md:214` still credits the config timeout fix.
- **Fix**: Add a consequences list to the ADR contract, and add the `test-plan.md:214` note to Phase 2.
- **Decision**: FIXED
