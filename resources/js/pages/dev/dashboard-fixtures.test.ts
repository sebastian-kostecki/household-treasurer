import { expect, test } from 'vite-plus/test';
import { dashboardScenarios } from './dashboard-fixtures';

function scenario(key: string) {
    const found = dashboardScenarios.find((item) => item.key === key);

    if (!found) {
        throw new Error(`Missing scenario ${key}`);
    }

    return found.props;
}

test('scenario keys are unique and cover the state matrix', () => {
    const keys = dashboardScenarios.map((item) => item.key);

    expect(new Set(keys).size).toBe(keys.length);
    expect(keys).toEqual(
        expect.arrayContaining([
            'many-categories',
            'income-over-100',
            'overrun',
            'all-notice-kinds',
            'december-before-turn',
            'next-year-missing',
            'next-year-waiting',
            'forgotten-start',
            'december-draft-turn',
            'deposits-only',
            'month-start',
            'month-end',
            'pace-unknown',
            'no-month-plan',
        ]),
    );
});

test('many-categories shows more than five categories in each group', () => {
    const props = scenario('many-categories');

    expect(props.incomeCategories.length).toBeGreaterThan(5);
    expect(props.expenseCategories.length).toBeGreaterThan(5);
});

test('income-over-100 and overrun go past their plan', () => {
    const income = scenario('income-over-100');
    const overrun = scenario('overrun');

    expect(income.incomeTotals.remaining_minor_units).toBeLessThan(0);
    expect(overrun.expenseTotals.remaining_minor_units).toBeLessThan(0);
    expect(overrun.expenseCategories.some((item) => item.is_over_limit)).toBe(
        true,
    );
});

test('all-notice-kinds has nine kinds and more than six cards', () => {
    const notices = scenario('all-notice-kinds').dashboardNotices;

    expect(notices.length).toBeGreaterThan(6);
    expect(new Set(notices.map((notice) => notice.kind)).size).toBe(9);
});

test('deposits-only has term deposits and no accounts', () => {
    const props = scenario('deposits-only');

    expect(props.accounts).toEqual([]);
    expect(props.termDeposits.length).toBeGreaterThan(0);
});

test('month pace scenarios hit their edges', () => {
    expect(scenario('month-start').month_pace?.elapsed_day).toBe(1);

    const end = scenario('month-end').month_pace;
    expect(end?.elapsed_day).toBe(end?.days_in_month);

    expect(scenario('pace-unknown').month_pace?.percent).toBeNull();

    const none = scenario('no-month-plan');
    expect(none.month_to_spend).toBeNull();
    expect(none.month_pace).toBeNull();
});

test('liquidity caption has both states: with and without the collected total', () => {
    expect(scenario('all-notice-kinds').collected_minor_units).toBe(60_000);
    expect(scenario('no-month-plan').collected_minor_units).toBeNull();
});

test('a draft current year has its card; in December the next year follows it', () => {
    expect(scenario('draft').dashboardNotices).toEqual([
        expect.objectContaining({ year: 2026, state: 'draft' }),
    ]);
    expect(
        scenario('december-draft-turn').dashboardNotices.map(
            (notice) => 'year' in notice && notice.year,
        ),
    ).toEqual([2026, 2027]);
});

test('December scenarios read a December day', () => {
    for (const key of [
        'december-before-turn',
        'next-year-missing',
        'next-year-waiting',
    ]) {
        expect(scenario(key).year_elapsed_as_of?.slice(0, 7)).toBe('2026-12');
        expect(scenario(key).current_month).toBe(12);
    }
});

test('next-year-waiting names the waiting Budget year and the others do not', () => {
    expect(scenario('next-year-waiting').waiting_budget_year).toBe(2027);
    expect(scenario('december-before-turn').waiting_budget_year).toBeNull();
    expect(scenario('many-categories').waiting_budget_year).toBeNull();
});

test('To Pay is absent exactly where To Spend is absent', () => {
    for (const { key, props } of dashboardScenarios) {
        expect(props.month_to_pay === null, key).toBe(
            props.month_to_spend === null,
        );
    }
});

test('the To Pay measure shows an amount, a Proposal and all paid', () => {
    expect(scenario('default').month_to_pay).toEqual({
        state: 'approved',
        to_pay_minor_units: 133_787,
    });
    expect(scenario('zero-amounts').month_to_pay?.state).toBe('proposal');
    expect(scenario('month-end').month_to_pay?.to_pay_minor_units).toBe(0);
});
