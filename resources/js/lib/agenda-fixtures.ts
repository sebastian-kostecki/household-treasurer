import type { AgendaItem, AgendaPageProps } from '@/types/agenda';

/** Scenarios of the Agenda kitchen sink (`/dev/ui/agenda`). */
export type AgendaScenario = {
    key: string;
    caption: string;
    props: AgendaPageProps;
};

function charge(
    id: number,
    name: string,
    icon: string,
    color: string,
    plan: number,
    paid: number,
    toPay: number,
    isArchived = false,
): AgendaItem {
    return {
        category_id: id,
        name,
        icon,
        color,
        is_archived: isArchived,
        plan_minor_units: plan,
        paid_minor_units: paid,
        to_pay_minor_units: toPay,
        has_operations: paid !== 0,
    };
}

/** December 2026 of PRD v4 US-01 and ADR-0114. */
const loan = charge(1, 'Kredyt', 'home', 'blue', 155_966, 155_966, 0);
const tuition = charge(2, 'Czesne', 'book', 'purple', 36_720, 36_720, 0);
const rent = charge(3, 'Czynsz', 'home', 'orange', 92_307, 0, 92_307);
const insurance = charge(
    4,
    'Ubezpieczenia na życie',
    'shield',
    'green',
    13_514,
    0,
    13_514,
);
const classes = charge(
    5,
    'Zajęcia pozalekcyjne',
    'book',
    'pink',
    13_370,
    0,
    13_370,
);
const phones = charge(6, 'Telefony', 'phone', 'blue', 7_000, 0, 7_000);
const internet = charge(7, 'Internet', 'wifi', 'green', 6_097, 0, 6_097);
const streaming = charge(8, 'Streaming', 'tv', 'purple', 1_499, 0, 1_499);

const december = {
    year: 2026,
    month: 12,
    budget_phase: 'execution' as const,
    purchases: {
        overdue: [],
        current: [],
        later: [],
        total_minor_units: 0,
        total_is_approximate: false,
        current_budget_missing: false,
    },
    purchase_categories: [],
};

export const agendaScenarios: AgendaScenario[] = [
    {
        key: 'december',
        caption: 'Grudzień 2026, plan zatwierdzony: do zapłaty 1 337,87.',
        props: {
            ...december,
            agenda: {
                state: 'approved',
                to_pay_minor_units: 133_787,
                to_pay: [rent, insurance, classes, phones, internet, streaming],
                paid: [loan, tuition],
            },
        },
    },
    {
        key: 'partly-paid',
        caption:
            'Opłata zapłacona częściowo: „zapłacone 56,95 · do zapłaty 78,19”.',
        props: {
            ...december,
            agenda: {
                state: 'approved',
                to_pay_minor_units: 7_819,
                to_pay: [
                    charge(
                        4,
                        'Ubezpieczenia na życie',
                        'shield',
                        'green',
                        13_514,
                        5_695,
                        7_819,
                    ),
                ],
                paid: [loan],
            },
        },
    },
    {
        key: 'all-paid',
        caption: 'Wszystko zapłacone: do zapłaty 0,00.',
        props: {
            ...december,
            agenda: {
                state: 'approved',
                to_pay_minor_units: 0,
                to_pay: [],
                paid: [loan, tuition],
            },
        },
    },
    {
        key: 'proposal',
        caption:
            'Propozycja („Niezatwierdzony”) obniżona do kwoty z poprzedniego miesiąca.',
        props: {
            ...december,
            agenda: {
                state: 'proposal',
                to_pay_minor_units: 5_695,
                to_pay: [
                    charge(
                        4,
                        'Ubezpieczenia na życie',
                        'shield',
                        'green',
                        5_695,
                        0,
                        5_695,
                    ),
                ],
                paid: [],
            },
        },
    },
    {
        key: 'archived',
        caption: 'Zarchiwizowana pozycja i długa nazwa.',
        props: {
            ...december,
            agenda: {
                state: 'approved',
                to_pay_minor_units: 92_307,
                to_pay: [
                    charge(
                        9,
                        'Czynsz, fundusz remontowy i opłaty za garaż podziemny',
                        'home',
                        'orange',
                        92_307,
                        0,
                        92_307,
                    ),
                ],
                paid: [
                    charge(
                        10,
                        'Stary abonament',
                        'tag',
                        'gray',
                        0,
                        2_000,
                        0,
                        true,
                    ),
                ],
            },
        },
    },
    {
        key: 'no-fixed-charge',
        caption: 'Miesiąc bez stałych opłat.',
        props: {
            ...december,
            agenda: {
                state: 'approved',
                to_pay_minor_units: 0,
                to_pay: [],
                paid: [],
            },
        },
    },
    {
        key: 'draft',
        caption: 'Budżet roku jest szkicem.',
        props: {
            year: 2027,
            month: 1,
            budget_phase: 'draft',
            agenda: null,
            purchases: { ...december.purchases, current_budget_missing: true },
            purchase_categories: [],
        },
    },
    {
        key: 'no-budget',
        caption: 'Rok bez budżetu.',
        props: {
            year: 2027,
            month: 1,
            budget_phase: null,
            agenda: null,
            purchases: { ...december.purchases, current_budget_missing: true },
            purchase_categories: [],
        },
    },
];
