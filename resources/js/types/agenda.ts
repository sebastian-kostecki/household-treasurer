/** Mirror of the props of `AgendaController` (ADR-0114). */

export type AgendaItem = {
    /** Id of the list Category (not of the budget line). */
    category_id: number;
    name: string;
    icon: string;
    color: string;
    is_archived: boolean;
    plan_minor_units: number;
    paid_minor_units: number;
    to_pay_minor_units: number;
    has_operations: boolean;
};

export type AgendaReading = {
    state: 'proposal' | 'approved';
    to_pay_minor_units: number;
    /** Fixed Charges with To Pay, in Month Plan order. */
    to_pay: AgendaItem[];
    /** Paid Fixed Charges, in Month Plan order. */
    paid: AgendaItem[];
};

export type AgendaPageProps = {
    /** Year and month of the App Day. */
    year: number;
    month: number;
    /** Phase of the Budget of that year; `null` without one. */
    budget_phase: 'draft' | 'execution' | null;
    /** `null` without a Budget in execution. */
    agenda: AgendaReading | null;
};
