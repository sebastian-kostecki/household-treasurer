<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import BudgetController from '@/actions/App/Http/Controllers/BudgetController';
import PlannedPurchaseController from '@/actions/App/Http/Controllers/PlannedPurchaseController';
import AgendaPurchaseRow from '@/components/AgendaPurchaseRow.vue';
import AgendaRow from '@/components/AgendaRow.vue';
import ConfirmActionDialog from '@/components/ConfirmActionDialog.vue';
import CreateBudgetDialog from '@/components/CreateBudgetDialog.vue';
import IndexEmptyState from '@/components/IndexEmptyState.vue';
import ListSurface from '@/components/ListSurface.vue';
import PlannedPurchaseFormDialog from '@/components/PlannedPurchaseFormDialog.vue';
import StatPanel from '@/components/StatPanel.vue';
import type { StatPanelMetric } from '@/components/StatPanel.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/composables/useTranslations';
import { formatMoney } from '@/lib/format';
import { monthNamesLocativeFrom } from '@/lib/operation-dialog-preview';
import type { AgendaPageProps, AgendaPurchaseItem } from '@/types/agenda';

const props = defineProps<AgendaPageProps>();

const t = useTranslations();

const createBudgetDialogOpen = ref(false);

const monthLabel = computed(
    () =>
        `${t.budget[`month_name_${props.month}` as keyof typeof t.budget]} ${props.year}`,
);

/** Why there is no list: the year's Budget is a draft or does not exist. */
const unavailable = computed(() => {
    const copy =
        props.budget_phase === 'draft'
            ? {
                  title: t.agenda.draft_title,
                  description: t.agenda.draft_description,
              }
            : {
                  title: t.agenda.no_budget_title,
                  description: t.agenda.no_budget_description,
              };

    return {
        title: copy.title.replace(':year', String(props.year)),
        description: copy.description,
    };
});

const purchaseDialogOpen = ref(false);
const purchaseDialogMode = ref<'create' | 'edit'>('create');
const editingPurchase = ref<AgendaPurchaseItem | null>(null);
const deleteDialogOpen = ref(false);
const deletingPurchase = ref<AgendaPurchaseItem | null>(null);

function openCreateDialog(): void {
    purchaseDialogMode.value = 'create';
    editingPurchase.value = null;
    purchaseDialogOpen.value = true;
}

function openEditDialog(purchase: AgendaPurchaseItem): void {
    purchaseDialogMode.value = 'edit';
    editingPurchase.value = purchase;
    purchaseDialogOpen.value = true;
}

function openDeleteDialog(purchase: AgendaPurchaseItem): void {
    deletingPurchase.value = purchase;
    deleteDialogOpen.value = true;
}

function monthName(month: number): string {
    return t.budget[`month_name_${month}` as keyof typeof t.budget];
}

const deleteDescription = computed(() =>
    t.agenda.purchase_delete_description
        .replace(':description', deletingPurchase.value?.description ?? '')
        .replace(
            ':month',
            deletingPurchase.value
                ? `${monthName(deletingPurchase.value.month)} ${deletingPurchase.value.year}`
                : '',
        ),
);

const currentMonthTitle = computed(() =>
    t.agenda.purchases_in_month.replace(
        ':month',
        monthNamesLocativeFrom(t.budget)[props.month - 1] ?? '',
    ),
);

/** Fixed Charges and the current month's purchases, between them in the Agenda order. */
const sections = computed(() =>
    [
        {
            key: 'overdue',
            title: t.agenda.overdue_purchases,
            charges: [],
            purchases: props.purchases.overdue,
            overdue: true,
            /** Only these rows carry amounts, which are without the unit. */
            hasAmounts: true,
        },
        {
            key: 'to-pay',
            title: t.agenda.to_pay,
            charges: props.agenda?.to_pay ?? [],
            purchases: [],
            overdue: false,
            hasAmounts: true,
        },
        {
            key: 'current-purchases',
            title: currentMonthTitle.value,
            charges: [],
            purchases: props.purchases.current,
            overdue: false,
            hasAmounts: true,
        },
        {
            key: 'paid',
            title: t.month_plan.settled_bill,
            charges: props.agenda?.paid ?? [],
            purchases: [],
            overdue: false,
            hasAmounts: false,
        },
    ].filter(
        (section) => section.charges.length > 0 || section.purchases.length > 0,
    ),
);

const purchaseMeasure = computed<StatPanelMetric>(() => {
    const total = formatMoney(props.purchases.total_minor_units);

    return {
        id: 'purchases',
        label: t.agenda.purchases_measure,
        value: props.purchases.total_is_approximate
            ? `${t.agenda.approximate_prefix} ${total}`
            : total,
    };
});

/** The card shows the purchases measure without a reading only when there are purchases this month. */
const summaryMetrics = computed<StatPanelMetric[]>(() => {
    if (props.agenda === null) {
        return props.purchases.current.length > 0
            ? [purchaseMeasure.value]
            : [];
    }

    return [
        {
            id: 'fixed-charges',
            label: t.agenda.fixed_charges_to_pay,
            value: formatMoney(props.agenda.to_pay_minor_units),
        },
        purchaseMeasure.value,
    ];
});

const hasLaterPurchases = computed(() => props.purchases.later.length > 0);

const hasNoPurchases = computed(
    () =>
        props.purchases.overdue.length === 0 &&
        props.purchases.current.length === 0 &&
        !hasLaterPurchases.value,
);

const allPaid = computed(
    () =>
        props.agenda !== null &&
        props.agenda.to_pay.length === 0 &&
        props.agenda.paid.length > 0,
);
</script>

<template>
    <Head :title="t.agenda.title" />

    <div class="flex flex-1 flex-col gap-4 p-4 md:gap-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="grid gap-1">
                <h1 class="page-title">{{ t.agenda.title }}</h1>
                <p class="meta text-muted-foreground">{{ monthLabel }}</p>
            </div>
            <Button type="button" @click="openCreateDialog">
                {{ t.agenda.add_purchase }}
            </Button>
        </div>

        <StatPanel
            v-if="summaryMetrics.length > 0"
            :metrics="summaryMetrics"
            data-testid="agenda-total"
        >
            <template #label-extra-fixed-charges>
                <Badge v-if="agenda?.state === 'proposal'" variant="outline">
                    {{ t.month_plan.state_proposal }}
                </Badge>
            </template>
        </StatPanel>

        <IndexEmptyState
            v-if="agenda === null"
            :title="unavailable.title"
            :description="unavailable.description"
        >
            <!-- Both act on the App Day year: a plain link to the Budget would
                 open the year selected in the session. -->
            <template #actions>
                <Form
                    v-if="budget_phase === 'draft'"
                    v-bind="BudgetController.selectYear.form()"
                    v-slot="{ processing }"
                >
                    <input type="hidden" name="year" :value="year" />
                    <Button type="submit" :disabled="processing">
                        {{
                            t.agenda.open_budget.replace(':year', String(year))
                        }}
                    </Button>
                </Form>
                <CreateBudgetDialog
                    v-else
                    v-model:open="createBudgetDialogOpen"
                    year-input-id="agenda-create-budget-year"
                    :suggested-year="year"
                >
                    <template #trigger>
                        <Button>
                            {{
                                t.agenda.add_budget.replace(
                                    ':year',
                                    String(year),
                                )
                            }}
                        </Button>
                    </template>
                </CreateBudgetDialog>
            </template>
        </IndexEmptyState>

        <Alert v-if="allPaid" variant="ok">
            <AlertDescription>{{ t.agenda.all_paid }}</AlertDescription>
        </Alert>

        <IndexEmptyState
            v-if="
                agenda !== null &&
                agenda.to_pay.length + agenda.paid.length === 0
            "
            :title="t.agenda.empty_title"
            :description="t.agenda.empty_description"
        />

        <ListSurface
            v-for="section in sections"
            :key="section.key"
            flush
            :data-section="section.key"
        >
            <template #header>
                <h2 class="section-title">{{ section.title }}</h2>
            </template>

            <ul>
                <!-- Without a footer the last line would double the card border. -->
                <AgendaRow
                    v-for="item in section.charges"
                    :key="item.category_id"
                    :class="section.hasAmounts ? '' : 'last:border-b-0'"
                    :item="item"
                    :year="year"
                    :month="month"
                />
                <AgendaPurchaseRow
                    v-for="purchase in section.purchases"
                    :key="purchase.id"
                    :purchase="purchase"
                    :overdue="section.overdue"
                    @edit="openEditDialog"
                    @delete="openDeleteDialog"
                />
            </ul>

            <template v-if="section.hasAmounts" #footer>
                <p class="meta text-muted-foreground">
                    {{ t.common.amounts_in_zl }}
                </p>
            </template>
        </ListSurface>

        <ListSurface
            v-if="hasLaterPurchases || hasNoPurchases"
            flush
            data-section="planned-purchases"
        >
            <template #header>
                <h2 class="section-title">{{ t.agenda.planned_purchases }}</h2>
            </template>

            <div
                v-if="hasNoPurchases"
                class="flex flex-wrap items-center justify-between gap-3 px-4 py-3"
            >
                <p class="meta text-muted-foreground">
                    {{ t.agenda.purchases_empty }}
                </p>
                <Button
                    type="button"
                    variant="outline"
                    @click="openCreateDialog"
                >
                    {{ t.agenda.add_purchase }}
                </Button>
            </div>

            <section
                v-for="group in purchases.later"
                :key="`${group.year}-${group.month}`"
                :data-purchase-month="`${group.year}-${group.month}`"
            >
                <h3
                    class="table-header border-border-soft flex flex-wrap gap-x-2 border-b px-4 py-2"
                >
                    {{
                        t.agenda.purchase_month_heading
                            .replace(':month', monthName(group.month))
                            .replace(':year', String(group.year))
                    }}
                    <span v-if="group.budget_missing">
                        ·
                        {{
                            t.agenda.purchase_budget_missing.replace(
                                ':year',
                                String(group.year),
                            )
                        }}
                    </span>
                </h3>
                <ul>
                    <AgendaPurchaseRow
                        v-for="purchase in group.items"
                        :key="purchase.id"
                        :purchase="purchase"
                        @edit="openEditDialog"
                        @delete="openDeleteDialog"
                    />
                </ul>
            </section>

            <template v-if="hasLaterPurchases" #footer>
                <p class="meta text-muted-foreground">
                    {{ t.common.amounts_in_zl }}
                </p>
            </template>
        </ListSurface>

        <PlannedPurchaseFormDialog
            v-model:open="purchaseDialogOpen"
            :mode="purchaseDialogMode"
            :purchase="editingPurchase"
            :categories="purchase_categories"
        />

        <ConfirmActionDialog
            v-model:open="deleteDialogOpen"
            :form="
                PlannedPurchaseController.destroy.form(
                    deletingPurchase ?? { id: 0 },
                )
            "
            :title="t.agenda.purchase_delete_title"
            :description="deleteDescription"
            :confirm-label="t.agenda.purchase_delete"
            :cancel-label="t.agenda.purchase_cancel"
            destructive
        />
    </div>
</template>
