import { describe, expect, it } from 'vite-plus/test';
import type { UiTranslations } from '../types/shell';
import { monthPlanProposalSourceText } from './month-plan-proposal-source';

const t = {
    month_plan: {
        source_last_paid:
            'Propozycja: ostatnio zapłacone w :month :year: :amount',
        source_last_paid_september:
            'Propozycja: ostatnio zapłacone we wrześniu :year: :amount',
        source_previous_approved: 'Propozycja: jak w planie :month :year',
        source_previous_proposal: 'Propozycja: jak w propozycji :month :year',
        source_annual_share: 'Propozycja: plan roczny :amount ÷ 12',
        source_annual_share_december:
            'Propozycja: plan roczny :amount ÷ 12, grudzień z resztą',
        source_not_in_previous: 'Propozycja: nie było w planie :month :year',
    },
    budget: {
        month_name_locative_9: 'wrześniu',
        month_name_locative_12: 'grudniu',
    },
    categories: {
        month_genitive_2: 'lutego',
        month_genitive_12: 'grudnia',
    },
} as unknown as UiTranslations;

describe('monthPlanProposalSourceText', () => {
    it('names the last paid amount with the month it was paid in', () => {
        expect(
            monthPlanProposalSourceText(
                {
                    kind: 'last_paid',
                    year: 2026,
                    month: 12,
                    amount_minor_units: 155_966,
                },
                t,
            ),
        ).toBe('Propozycja: ostatnio zapłacone w grudniu 2026: 1 559,66 zł');
    });

    it('writes „we wrześniu” for a payment of September', () => {
        expect(
            monthPlanProposalSourceText(
                {
                    kind: 'last_paid',
                    year: 2026,
                    month: 9,
                    amount_minor_units: 8_900,
                },
                t,
            ),
        ).toBe('Propozycja: ostatnio zapłacone we wrześniu 2026: 89,00 zł');
    });

    it('names the approved plan of the source month, also across the year', () => {
        // A January Proposal copies December of the previous year.
        expect(
            monthPlanProposalSourceText(
                {
                    kind: 'previous_month',
                    year: 2026,
                    month: 12,
                    from: 'approved',
                },
                t,
            ),
        ).toBe('Propozycja: jak w planie grudnia 2026');
    });

    it('says when the source month is itself a proposal', () => {
        expect(
            monthPlanProposalSourceText(
                {
                    kind: 'previous_month',
                    year: 2027,
                    month: 2,
                    from: 'proposal',
                },
                t,
            ),
        ).toBe('Propozycja: jak w propozycji lutego 2027');
    });

    it('shows the annual plan divided by 12', () => {
        expect(
            monthPlanProposalSourceText(
                {
                    kind: 'annual_share',
                    annual_minor_units: 480_000,
                    december_remainder: false,
                },
                t,
            ),
        ).toBe('Propozycja: plan roczny 4 800,00 zł ÷ 12');
    });

    it('says that December takes the remainder', () => {
        expect(
            monthPlanProposalSourceText(
                {
                    kind: 'annual_share',
                    annual_minor_units: 480_000,
                    december_remainder: true,
                },
                t,
            ),
        ).toBe('Propozycja: plan roczny 4 800,00 zł ÷ 12, grudzień z resztą');
    });

    it('says that the line was not in the source month', () => {
        expect(
            monthPlanProposalSourceText(
                { kind: 'not_in_previous_month', year: 2026, month: 12 },
                t,
            ),
        ).toBe('Propozycja: nie było w planie grudnia 2026');
    });
});
