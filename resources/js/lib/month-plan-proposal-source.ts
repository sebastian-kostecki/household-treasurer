import type { ProposalSource } from '../types/month-plan';
import type { UiTranslations } from '../types/shell';
import { formatMoney } from './format';

type SourceTranslations = Pick<
    UiTranslations,
    'month_plan' | 'budget' | 'categories'
>;

/** The one sentence of the ⓘ at a proposed amount (ADR-0117). */
export function monthPlanProposalSourceText(
    source: ProposalSource,
    t: SourceTranslations,
): string {
    switch (source.kind) {
        case 'last_paid':
            // „we wrześniu”, not „w wrześniu”: September has its own sentence.
            return (
                source.month === 9
                    ? t.month_plan.source_last_paid_september
                    : t.month_plan.source_last_paid
            )
                .replace(
                    ':month',
                    t.budget[`month_name_locative_${source.month}`],
                )
                .replace(':year', String(source.year))
                .replace(':amount', formatMoney(source.amount_minor_units));
        case 'previous_month':
            return (
                source.from === 'approved'
                    ? t.month_plan.source_previous_approved
                    : t.month_plan.source_previous_proposal
            )
                .replace(
                    ':month',
                    t.categories[`month_genitive_${source.month}`],
                )
                .replace(':year', String(source.year));
        case 'annual_share':
            return (
                source.december_remainder
                    ? t.month_plan.source_annual_share_december
                    : t.month_plan.source_annual_share
            ).replace(':amount', formatMoney(source.annual_minor_units));
        case 'not_in_previous_month':
            return t.month_plan.source_not_in_previous
                .replace(
                    ':month',
                    t.categories[`month_genitive_${source.month}`],
                )
                .replace(':year', String(source.year));
    }
}
