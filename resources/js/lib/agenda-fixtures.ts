import type { CategoryPickerOption } from '@/lib/category-appearance';
import type {
    AgendaItem,
    AgendaPageProps,
    AgendaPurchaseItem,
    AgendaPurchases,
} from '@/types/agenda';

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

function purchase(
    id: number,
    description: string,
    year: number,
    month: number,
    category: CategoryPickerOption,
    amount: number,
    isApproximate: boolean,
    overrides: Partial<AgendaPurchaseItem> = {},
): AgendaPurchaseItem {
    return {
        id,
        description,
        year,
        month,
        category_id: category.id,
        name: category.name,
        icon: category.icon,
        color: category.color,
        is_archived: category.is_archived ?? false,
        amount_minor_units: amount,
        is_approximate: isApproximate,
        needs_other_category: false,
        ...overrides,
    };
}

const gifts: CategoryPickerOption = {
    id: 21,
    name: 'Prezenty',
    icon: 'gift',
    color: 'pink',
    type: 'expense',
};
const appliances: CategoryPickerOption = {
    id: 22,
    name: 'Elektronika i AGD',
    icon: 'laptop',
    color: 'blue',
    type: 'expense',
};
const clothes: CategoryPickerOption = {
    id: 23,
    name: 'Ubrania',
    icon: 'shirt',
    color: 'purple',
    type: 'expense',
};
const oldHobby: CategoryPickerOption = {
    id: 24,
    name: 'Dawne hobby',
    icon: 'tag',
    color: 'gray',
    type: 'expense',
    is_archived: true,
};

/** The dialog's options: active expense Categories without a Fixed Charge. */
const purchaseCategories: CategoryPickerOption[] = [gifts, appliances, clothes];

const noPurchases: AgendaPurchases = {
    overdue: [],
    current: [],
    later: [],
    total_minor_units: 0,
    total_is_approximate: false,
    current_budget_missing: false,
};

const december = {
    year: 2026,
    month: 12,
    budget_phase: 'execution' as const,
    purchases: noPurchases,
    purchase_categories: purchaseCategories,
};

const decemberAgenda = {
    state: 'approved' as const,
    to_pay_minor_units: 133_787,
    to_pay: [rent, insurance, classes, phones, internet, streaming],
    paid: [loan, tuition],
};

export const agendaScenarios: AgendaScenario[] = [
    {
        key: 'december',
        caption:
            'Grudzień 2026, plan zatwierdzony: do zapłaty 1 337,87, bez zakupów (pusta sekcja „Planowane zakupy” z akcją).',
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
            purchases: { ...noPurchases, current_budget_missing: true },
            purchase_categories: purchaseCategories,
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
            purchases: { ...noPurchases, current_budget_missing: true },
            purchase_categories: purchaseCategories,
        },
    },
    {
        key: 'purchases-december',
        caption:
            'Grudzień 2026 z zakupami: dwie sumy „stałe opłaty do zapłaty 1 337,87 · zakupy ok. 800,00”, „Zakupy w grudniu” i czerwiec 2027 z „brak budżetu 2027”.',
        props: {
            ...december,
            agenda: decemberAgenda,
            purchases: {
                overdue: [],
                current: [
                    purchase(1, 'Prezenty', 2026, 12, gifts, 80_000, true),
                ],
                later: [
                    {
                        year: 2027,
                        month: 6,
                        budget_missing: true,
                        items: [
                            purchase(
                                2,
                                'Pralka',
                                2027,
                                6,
                                appliances,
                                250_000,
                                true,
                            ),
                        ],
                    },
                ],
                total_minor_units: 80_000,
                total_is_approximate: true,
                current_budget_missing: false,
            },
        },
    },
    {
        key: 'purchases-exact',
        caption:
            'Zakupy tylko z dokładnymi kwotami (bez „ok.”): suma 1 250,00, a styczeń 2027 ma budżet w realizacji.',
        props: {
            ...december,
            agenda: decemberAgenda,
            purchases: {
                overdue: [],
                current: [
                    purchase(
                        3,
                        'Kurtka zimowa',
                        2026,
                        12,
                        clothes,
                        45_000,
                        false,
                    ),
                    purchase(
                        4,
                        'Słuchawki',
                        2026,
                        12,
                        appliances,
                        80_000,
                        false,
                    ),
                ],
                later: [
                    {
                        year: 2027,
                        month: 1,
                        budget_missing: false,
                        items: [
                            purchase(
                                5,
                                'Prezent urodzinowy',
                                2027,
                                1,
                                gifts,
                                15_000,
                                false,
                            ),
                        ],
                    },
                ],
                total_minor_units: 125_000,
                total_is_approximate: false,
                current_budget_missing: false,
            },
        },
    },
    {
        key: 'purchases-later-months',
        caption:
            'Tylko późniejsze miesiące: czerwiec i wrzesień 2027 oraz marzec 2028, każdy rok bez budżetu w realizacji („brak budżetu RRRR”); karta bez sumy zakupów.',
        props: {
            ...december,
            agenda: decemberAgenda,
            purchases: {
                overdue: [],
                current: [],
                later: [
                    {
                        year: 2027,
                        month: 6,
                        budget_missing: true,
                        items: [
                            purchase(
                                6,
                                'Pralka',
                                2027,
                                6,
                                appliances,
                                250_000,
                                true,
                            ),
                            purchase(
                                7,
                                'Wakacje',
                                2027,
                                6,
                                gifts,
                                600_000,
                                true,
                            ),
                        ],
                    },
                    {
                        year: 2027,
                        month: 9,
                        budget_missing: true,
                        items: [
                            purchase(
                                8,
                                'Plecak do szkoły',
                                2027,
                                9,
                                clothes,
                                30_000,
                                false,
                            ),
                        ],
                    },
                    {
                        year: 2028,
                        month: 3,
                        budget_missing: true,
                        items: [
                            purchase(
                                9,
                                'Rower',
                                2028,
                                3,
                                appliances,
                                400_000,
                                true,
                            ),
                        ],
                    },
                ],
                total_minor_units: 0,
                total_is_approximate: false,
                current_budget_missing: false,
            },
        },
    },
    {
        key: 'purchases-overdue',
        caption:
            '2 stycznia 2027: niekupiony zakup z grudnia stoi na górze jako „zaległy zakup”, a miesiąc ma własny zakup.',
        props: {
            ...december,
            year: 2027,
            month: 1,
            agenda: decemberAgenda,
            purchases: {
                overdue: [
                    purchase(10, 'Prezenty', 2026, 12, gifts, 80_000, true),
                ],
                current: [
                    purchase(11, 'Kalendarz', 2027, 1, gifts, 3_500, false),
                ],
                later: [],
                total_minor_units: 3_500,
                total_is_approximate: false,
                current_budget_missing: false,
            },
        },
    },
    {
        key: 'purchase-other-category',
        caption:
            'Kategoria zakupu stała się stałą opłatą: „Stała opłata — wybierz inną kategorię” otwiera edycję, a kwota nie wchodzi do sumy.',
        props: {
            ...december,
            agenda: decemberAgenda,
            purchases: {
                overdue: [],
                current: [
                    purchase(
                        12,
                        'Router',
                        2026,
                        12,
                        {
                            id: 7,
                            name: 'Internet',
                            icon: 'wifi',
                            color: 'green',
                        },
                        35_000,
                        false,
                        { needs_other_category: true },
                    ),
                    purchase(13, 'Prezenty', 2026, 12, gifts, 80_000, true),
                ],
                later: [],
                total_minor_units: 80_000,
                total_is_approximate: true,
                current_budget_missing: false,
            },
        },
    },
    {
        key: 'purchase-archived-category',
        caption:
            'Kategoria zakupu jest zarchiwizowana (wyciszony wiersz, dopisek).',
        props: {
            ...december,
            agenda: decemberAgenda,
            purchases: {
                overdue: [],
                current: [
                    purchase(
                        14,
                        'Sprzęt do dawnego hobby, bardzo długi opis zakupu, który nie mieści się w jednym wierszu',
                        2026,
                        12,
                        oldHobby,
                        120_000,
                        true,
                    ),
                ],
                later: [],
                total_minor_units: 120_000,
                total_is_approximate: true,
                current_budget_missing: false,
            },
        },
    },
    {
        key: 'purchases-no-budget',
        caption:
            'Rok bez budżetu, ale z zakupami: komunikat o braku budżetu, karta tylko z zakupami i lista zakupów pod nim.',
        props: {
            year: 2027,
            month: 1,
            budget_phase: null,
            agenda: null,
            purchases: {
                overdue: [],
                current: [
                    purchase(15, 'Kalendarz', 2027, 1, gifts, 3_500, false),
                ],
                later: [
                    {
                        year: 2027,
                        month: 6,
                        budget_missing: true,
                        items: [
                            purchase(
                                16,
                                'Pralka',
                                2027,
                                6,
                                appliances,
                                250_000,
                                true,
                            ),
                        ],
                    },
                ],
                total_minor_units: 3_500,
                total_is_approximate: false,
                current_budget_missing: true,
            },
            purchase_categories: purchaseCategories,
        },
    },
];
