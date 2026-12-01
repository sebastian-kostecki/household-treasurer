<script setup lang="ts">
import { Info } from '@lucide/vue';
import { computed } from 'vue';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { useTranslations } from '@/composables/useTranslations';
import { monthPlanProposalSourceText } from '@/lib/month-plan-proposal-source';
import type { ProposalSource } from '@/types/month-plan';

const props = defineProps<{
    source: ProposalSource;
    /** What the amount belongs to, so the buttons differ to a screen reader. */
    name: string;
}>();

const t = useTranslations();

const text = computed(() => monthPlanProposalSourceText(props.source, t));
</script>

<template>
    <!-- A popover, not a tooltip: a tooltip never opens on touch (ADR-0088, ADR-0117). -->
    <Popover>
        <PopoverTrigger as-child>
            <!-- type="button": the view is one form, and a submit here would approve the plan. -->
            <button
                type="button"
                class="month-plan-source text-muted-foreground hover:text-foreground focus-visible:text-foreground focus-visible:ring-ring focus-visible:ring-2 focus-visible:outline-none"
                :aria-label="`${name}: ${text}`"
            >
                <Info class="size-3.5" aria-hidden="true" />
            </button>
        </PopoverTrigger>
        <!-- reka names the dialog by the trigger, so by the name and the same sentence. -->
        <PopoverContent
            :collision-padding="16"
            class="flex w-auto max-w-72 flex-col gap-1 px-3 py-2 text-left text-sm"
        >
            <p>{{ text }}</p>
        </PopoverContent>
    </Popover>
</template>
