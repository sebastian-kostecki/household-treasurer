<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import AgendaRow from '@/components/AgendaRow.vue';
import IndexEmptyState from '@/components/IndexEmptyState.vue';
import ListSurface from '@/components/ListSurface.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { useTranslations } from '@/composables/useTranslations';
import { formatMoney } from '@/lib/format';
import { budget as budgetRoute } from '@/routes';
import type { AgendaPageProps } from '@/types/agenda';

const props = defineProps<AgendaPageProps>();

const t = useTranslations();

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

const groups = computed(() =>
    [
        {
            key: 'to-pay',
            title: t.agenda.to_pay,
            items: props.agenda?.to_pay ?? [],
            /** Only these rows carry amounts, which are without the unit. */
            hasAmounts: true,
        },
        {
            key: 'paid',
            title: t.month_plan.settled_bill,
            items: props.agenda?.paid ?? [],
            hasAmounts: false,
        },
    ].filter((group) => group.items.length > 0),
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
        <div class="grid gap-1">
            <h1 class="page-title">{{ t.agenda.title }}</h1>
            <p class="meta text-muted-foreground">{{ monthLabel }}</p>
        </div>

        <IndexEmptyState
            v-if="agenda === null"
            :title="unavailable.title"
            :description="unavailable.description"
        >
            <template #actions>
                <Button as-child>
                    <Link :href="budgetRoute()">
                        {{ t.agenda.go_to_budget }}
                    </Link>
                </Button>
            </template>
        </IndexEmptyState>

        <template v-else>
            <Card class="gap-1 px-4 py-4" data-testid="agenda-total">
                <p
                    class="label-caps text-muted-foreground flex flex-wrap items-center gap-2"
                >
                    {{ t.agenda.to_pay }}
                    <Badge v-if="agenda.state === 'proposal'" variant="outline">
                        {{ t.month_plan.state_proposal }}
                    </Badge>
                </p>
                <p class="kpi-lg tabular-nums">
                    {{ formatMoney(agenda.to_pay_minor_units) }}
                </p>
            </Card>

            <Alert v-if="allPaid" variant="ok">
                <AlertDescription>{{ t.agenda.all_paid }}</AlertDescription>
            </Alert>

            <IndexEmptyState
                v-if="groups.length === 0"
                :title="t.agenda.empty_title"
                :description="t.agenda.empty_description"
            />

            <ListSurface v-for="group in groups" :key="group.key" flush>
                <template #header>
                    <h2 class="section-title">{{ group.title }}</h2>
                </template>

                <ul>
                    <AgendaRow
                        v-for="item in group.items"
                        :key="item.category_id"
                        :item="item"
                        :year="year"
                        :month="month"
                    />
                </ul>

                <template v-if="group.hasAmounts" #footer>
                    <p class="meta text-muted-foreground">
                        {{ t.common.amounts_in_zl }}
                    </p>
                </template>
            </ListSurface>
        </template>
    </div>
</template>
