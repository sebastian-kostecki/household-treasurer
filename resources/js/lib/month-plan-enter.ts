/**
 * The amount field Enter moves to (ADR-0116): the first visible one after
 * `from`, or null at the end (no wrap).
 */
export function nextPlanAmountIndex(
    visibility: readonly boolean[],
    from: number,
): number | null {
    const next = visibility.findIndex(
        (isVisible, index) => index > from && isVisible,
    );

    return next === -1 ? null : next;
}
