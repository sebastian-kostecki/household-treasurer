import type { CategoryPickerOption } from '@/lib/category-appearance';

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

export type AgendaPurchaseItem = {
    id: number;
    description: string;
    year: number;
    month: number;
    /** Id of the list Category. */
    category_id: number;
    name: string;
    icon: string;
    color: string;
    is_archived: boolean;
    amount_minor_units: number;
    /** „ok.” */
    is_approximate: boolean;
    /** The Category is a Fixed Charge in the purchase month (ADR-0118). */
    needs_other_category: boolean;
};

export type AgendaPurchaseMonth = {
    year: number;
    month: number;
    /** The year has no Budget in execution. */
    budget_missing: boolean;
    items: AgendaPurchaseItem[];
};

export type AgendaPurchases = {
    /** Unbought, before the App Day month, oldest first. */
    overdue: AgendaPurchaseItem[];
    /** Unbought, of the App Day month. */
    current: AgendaPurchaseItem[];
    /** Later months in ascending order. */
    later: AgendaPurchaseMonth[];
    /** Y: the sum of `current`, without `needs_other_category`. */
    total_minor_units: number;
    total_is_approximate: boolean;
    current_budget_missing: boolean;
};

export type AgendaPageProps = {
    /** Year and month of the App Day. */
    year: number;
    month: number;
    /** Phase of the Budget of that year; `null` without one. */
    budget_phase: 'draft' | 'execution' | null;
    /** `null` without a Budget in execution. */
    agenda: AgendaReading | null;
    /** Independent of `agenda`: sent also without a Budget in execution. */
    purchases: AgendaPurchases;
    /** The dialog's Categories: active expense, no Fixed Charge. */
    purchase_categories: CategoryPickerOption[];
};
