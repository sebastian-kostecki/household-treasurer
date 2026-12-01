<script setup lang="ts">
import { Check } from '@lucide/vue';
import { useId } from 'vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useTranslations } from '@/composables/useTranslations';
import { formatDayMonth, formatMoney } from '@/lib/format';

withDefaults(
    defineProps<{
        /** `approve`: an approvable Proposal; `change`: change mode of an approved plan (ADR-0117). */
        mode: 'approve' | 'change';
        processing: boolean;
        canSubmit: boolean;
        /** The live To Spend of the typed amounts; null while one of them cannot be read. */
        toSpendMinorUnits: number | null;
        /** The deadline of a Proposal ('YYYY-MM-DD', from the server, ADR-0109). */
        approveBy?: string | null;
        error?: string;
        invalidCount?: number;
    }>(),
    { approveBy: null, invalidCount: 0 },
);

const emit = defineEmits<{
    cancel: [];
}>();

const t = useTranslations();

const invalidCountId = useId();
</script>

<template>
    <div
        role="region"
        :aria-label="
            mode === 'approve'
                ? t.month_plan.approve_bar_label
                : t.month_plan.edit_bar_label
        "
        class="month-plan-editbar"
    >
        <template v-if="mode === 'change'">
            <span class="text-sm font-semibold">
                {{ t.month_plan.edit_bar_label }}
            </span>
            <span class="meta">{{ t.month_plan.edit_bar_effect }}</span>
        </template>
        <span
            v-else-if="approveBy !== null"
            class="text-sm font-semibold tabular-nums"
        >
            {{
                t.month_plan.approve_by.replace(
                    ':date',
                    formatDayMonth(approveBy),
                )
            }}
        </span>
        <span
            v-if="invalidCount > 0"
            :id="invalidCountId"
            class="text-sm font-medium"
        >
            {{
                t.month_plan.invalid_amounts.replace(
                    ':count',
                    String(invalidCount),
                )
            }}
        </span>
        <p v-if="error" role="alert" class="text-sm font-medium">
            {{ error }}
        </p>
        <div
            class="ml-auto flex flex-wrap items-center justify-end gap-x-4 gap-y-2"
        >
            <span class="text-sm">
                {{ t.month_plan.to_spend }}
                <span
                    class="font-semibold tabular-nums"
                    :class="
                        toSpendMinorUnits !== null && toSpendMinorUnits < 0
                            ? 'month-plan-editbar-negative'
                            : ''
                    "
                >
                    {{
                        toSpendMinorUnits === null
                            ? '—'
                            : formatMoney(toSpendMinorUnits)
                    }}
                </span>
            </span>
            <div class="flex items-center gap-2">
                <Button
                    v-if="mode === 'change'"
                    type="button"
                    variant="ghost-inverse"
                    @click="emit('cancel')"
                >
                    {{ t.month_plan.cancel }}
                </Button>
                <Button
                    type="submit"
                    variant="brand"
                    :disabled="processing || !canSubmit"
                    :aria-describedby="
                        invalidCount > 0 ? invalidCountId : undefined
                    "
                >
                    <Spinner v-if="processing" />
                    <Check v-else-if="mode === 'approve'" aria-hidden="true" />
                    {{
                        mode === 'approve'
                            ? t.month_plan.approve
                            : t.month_plan.save_changes
                    }}
                </Button>
            </div>
        </div>
    </div>
</template>
