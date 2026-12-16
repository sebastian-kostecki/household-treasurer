<script setup lang="ts">
import { MoreVertical, Pencil, Trash2 } from '@lucide/vue';
import { computed } from 'vue';
import CategoryChip from '@/components/CategoryChip.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useTranslations } from '@/composables/useTranslations';
import { formatMoneyAmount } from '@/lib/format';
import type { AgendaPurchaseItem } from '@/types/agenda';

const props = defineProps<{
    purchase: AgendaPurchaseItem;
    /** Shows the „zaległy zakup” badge (an unbought purchase of a past month). */
    overdue?: boolean;
}>();

const emit = defineEmits<{
    edit: [purchase: AgendaPurchaseItem];
    delete: [purchase: AgendaPurchaseItem];
}>();

const t = useTranslations();

const amountText = computed(() => {
    const amount = formatMoneyAmount(props.purchase.amount_minor_units);

    return props.purchase.is_approximate
        ? `${t.agenda.approximate_prefix} ${amount}`
        : amount;
});

const categoryName = computed(() =>
    props.purchase.is_archived
        ? `${props.purchase.name} ${t.agenda.purchase_category_archived_suffix}`
        : props.purchase.name,
);
</script>

<template>
    <li
        class="border-border-soft min-h-row flex flex-wrap items-center justify-between gap-x-3 gap-y-1 border-b px-4 py-2 text-sm"
        :class="purchase.is_archived ? 'text-muted-foreground' : ''"
        data-purchase-row
    >
        <div
            class="flex max-w-full min-w-0 flex-wrap items-center gap-x-3 gap-y-1"
        >
            <span class="font-medium break-words">{{
                purchase.description
            }}</span>
            <CategoryChip
                :name="categoryName"
                :icon="purchase.icon"
                :color="purchase.color"
                size="sm"
            />
            <Badge v-if="overdue" variant="warning">
                {{ t.agenda.overdue_badge }}
            </Badge>
            <button
                v-if="purchase.needs_other_category"
                type="button"
                class="text-warning report-name-link"
                @click="emit('edit', purchase)"
            >
                {{ t.agenda.purchase_other_category }}
            </button>
        </div>
        <div class="ml-auto flex items-center gap-1">
            <span
                class="amount text-right"
                :class="
                    purchase.needs_other_category ? 'text-muted-foreground' : ''
                "
            >
                {{ amountText }}
            </span>
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon-sm"
                        :aria-label="
                            t.agenda.purchase_row_actions.replace(
                                ':description',
                                purchase.description,
                            )
                        "
                    >
                        <MoreVertical class="size-4" aria-hidden="true" />
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                    <DropdownMenuItem @select="emit('edit', purchase)">
                        <Pencil class="size-4" aria-hidden="true" />
                        {{ t.agenda.purchase_edit }}
                    </DropdownMenuItem>
                    <DropdownMenuItem
                        class="text-destructive focus:text-destructive"
                        @select="emit('delete', purchase)"
                    >
                        <Trash2 class="size-4" aria-hidden="true" />
                        {{ t.agenda.purchase_delete }}
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    </li>
</template>
