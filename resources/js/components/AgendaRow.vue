<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import CategoryChip from '@/components/CategoryChip.vue';
import { Badge } from '@/components/ui/badge';
import { useTranslations } from '@/composables/useTranslations';
import { formatMoneyAmount } from '@/lib/format';
import { reportCategoryOperationsQuery } from '@/lib/report-category-operations';
import { operations } from '@/routes';
import type { AgendaItem } from '@/types/agenda';

const props = defineProps<{
    item: AgendaItem;
    /** Year and month the name links to in Operations. */
    year: number;
    month: number;
}>();

const t = useTranslations();

const isPaid = computed(() => props.item.to_pay_minor_units === 0);

const operationsQuery = computed(() =>
    reportCategoryOperationsQuery(
        {
            id: props.item.category_id,
            has_operations: props.item.has_operations,
        },
        props.year,
        props.month,
    ),
);

const operationsLinkLabel = computed(() => {
    const monthName =
        t.budget[`month_name_${props.month}` as keyof typeof t.budget];

    return t.reports.operations_link_label
        .replace(':name', props.item.name)
        .replace(':period', `${monthName} ${props.year}`);
});

const toPayText = computed(() => {
    const due = formatMoneyAmount(props.item.to_pay_minor_units);

    if (props.item.paid_minor_units <= 0) {
        return `${t.month_plan.status_due} ${due}`;
    }

    return t.agenda.line_partly_paid
        .replace(':paid', formatMoneyAmount(props.item.paid_minor_units))
        .replace(':due', due);
});
</script>

<template>
    <li
        class="border-border-soft min-h-row flex flex-wrap items-center justify-between gap-x-3 gap-y-1 border-b px-4 py-2 text-sm"
        :class="item.is_archived ? 'text-muted-foreground' : ''"
    >
        <div class="flex max-w-full min-w-0 flex-wrap items-center gap-2">
            <Link
                v-if="operationsQuery !== null"
                :href="operations({ query: operationsQuery })"
                class="report-name-link"
                :aria-label="operationsLinkLabel"
            >
                <CategoryChip
                    :name="item.name"
                    :icon="item.icon"
                    :color="item.color"
                />
            </Link>
            <CategoryChip
                v-else
                :name="item.name"
                :icon="item.icon"
                :color="item.color"
            />
            <Badge v-if="item.is_archived" variant="neutral">
                {{ t.reports.archived_badge }}
            </Badge>
        </div>
        <Badge v-if="isPaid" variant="ok" class="ml-auto">
            {{ t.month_plan.settled_bill }}
        </Badge>
        <span v-else class="amount ml-auto text-right">{{ toPayText }}</span>
    </li>
</template>
