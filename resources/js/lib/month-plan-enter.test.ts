import { expect, test } from 'vite-plus/test';
import { nextPlanAmountIndex } from './month-plan-enter';

test('the next visible field is picked', () => {
    expect(nextPlanAmountIndex([true, true, true], 0)).toBe(1);
});

test('hidden fields are skipped', () => {
    expect(nextPlanAmountIndex([true, false, false, true], 0)).toBe(3);
});

test('the last field has no next one and does not wrap', () => {
    expect(nextPlanAmountIndex([true, true], 1)).toBeNull();
    expect(nextPlanAmountIndex([true, true, false], 1)).toBeNull();
});

test('a hidden starting field still leads to the next visible one', () => {
    expect(nextPlanAmountIndex([true, false, true], 1)).toBe(2);
});
