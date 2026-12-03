# Enter never submits the Month Plan, and a Proposal is approved only in the sticky bar

Enter in an amount field of the Month Plan approved the plan. The view is one form whose first submit button is „Zatwierdź”, so the browser's implicit submission clicked it as soon as every amount was valid, and an Approved Month Plan cannot be undone. In change mode the same rule clicked „Zapisz zmiany”. Roadmap S-50 (FR-013) protects the January 2027 approval and every later one. It also asks that the approval shows its deadline and To Spend where the click happens, and that every proposed amount says where it comes from. Decided on 2026-12-01.

Rule.

- Enter in any input of the Month Plan form never submits it, in a Proposal and in change mode. In a plan amount field or the set-aside field it moves the focus to the next visible amount field in screen order and selects its text; fields of a collapsed Category Group or of the closed section of idle Even Annual items are skipped. On the last field it does nothing. Enter during text composition is left to the input method. The typed text is not reformatted (ADR-0092), and the order is the DOM order, with no `tabindex` (ADR-0056). A field or ⓘ that gets the focus keeps a scroll margin, so the sticky bar does not cover it.
- A Proposal is approved only by clicking „Zatwierdź” in a bar stuck to the bottom of the screen; the button leaves the title row. The button stays a submit button inside the form, and every other button in the form, except „Zapisz zmiany”, is `type="button"`.
- The bar shows the live To Spend in a Proposal and in change mode. In a Proposal it also shows the deadline („zatwierdź do 31.01, 23:59”), a date the server sends (ADR-0109); the browser computes no deadline.
- While a typed amount cannot be read, the bar shows „—” instead of To Spend. While another month is loading, the submit is disabled, because the month strip already marks the clicked month. A negative To Spend stands on `destructive-soft`, as `destructive` does not read on `primary`.
- Each proposed amount of a Category in a Proposal, and a Set-aside copied from the source month, has an ⓘ that opens a popover naming its source (such as the last paid amount, the previous month, or the annual plan ÷ 12). The sentence begins „Propozycja:”, so it still reads true after the amount is edited, and the accessible name of the button says which Category it belongs to. A Set-aside from the Default Set-aside Percent, a 0 without a source month, a 0 after a Draw and a Category that can join the plan have none. A popover and not a tooltip, because a tooltip never opens on touch and cannot be the only carrier of information (ADR-0088).

We rejected:

- moving „Zatwierdź” out of the form, or making it a plain button: the form must keep submitting by that button, so the fix is to stop Enter;
- a key handler on each input: one listener on the form also covers the fields that join the plan and any field added later;
- Enter on the last field focusing „Zatwierdź”: two quick presses would approve irreversibly;
- Shift+Enter or arrow keys to go back: Shift+Tab already does (in a Proposal by way of the row's ⓘ).

Relation to other ADRs. Amends ADR-0042: the sticky bar is shown also for an approvable Proposal, and „Zatwierdź” stands in it instead of the title row. The Button variant `brand` stays at most one per view. No rule in `context/foundation/glossary.md` changes: what approval does is the same.

Amended by ADR-0118: the „where from” hint names the Planned Purchases and the subtraction.
