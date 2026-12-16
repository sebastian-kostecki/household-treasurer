<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import PlannedPurchaseController from '@/actions/App/Http/Controllers/PlannedPurchaseController';
import CategorySelect from '@/components/CategorySelect.vue';
import FormField from '@/components/FormField.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { useShell, useTranslations } from '@/composables/useTranslations';
import type { CategoryPickerOption } from '@/lib/category-appearance';
import {
    minorUnitsToMoneyInput,
    parseMoneyInputToMinorUnits,
} from '@/lib/format';
import type { AgendaPurchaseItem } from '@/types/agenda';

type FormBinding = InstanceType<typeof Form>['$props'];

const props = defineProps<{
    open: boolean;
    mode: 'create' | 'edit';
    purchase?: AgendaPurchaseItem | null;
    /** Active expense Categories without a Fixed Charge (`purchase_categories`). */
    categories: CategoryPickerOption[];
    /** Overrides the Wayfinder binding; used only by the dialogs kitchen sink. */
    form?: Pick<FormBinding, 'action' | 'method'>;
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const shell = useShell();
const t = useTranslations();

const description = ref('');
const month = ref(1);
const year = ref('');
const categoryId = ref<number | ''>('');
const amountInput = ref('');
const approximate = ref(false);

const amountMinorUnits = computed(() =>
    parseMoneyInputToMinorUnits(amountInput.value),
);
const amountInvalid = computed(() => amountMinorUnits.value === null);
const amountError = computed(() =>
    amountInput.value.trim() !== '' && amountInvalid.value
        ? t.agenda.purchase_amount_invalid
        : undefined,
);

const monthOptions = computed(() =>
    Array.from({ length: 12 }, (_, index) => ({
        value: index + 1,
        label: t.budget[`month_name_${index + 1}` as keyof typeof t.budget],
    })),
);

/**
 * The picker renders only a Category it lists. A purchase whose Category was
 * archived or became a Fixed Charge is missing from `categories`, so edit mode
 * appends it from the purchase itself and the server error then shows.
 */
const categoryOptions = computed<CategoryPickerOption[]>(() => {
    const purchase = props.purchase;

    if (
        props.mode !== 'edit' ||
        !purchase ||
        props.categories.some(
            (category) => category.id === purchase.category_id,
        )
    ) {
        return props.categories;
    }

    return [
        ...props.categories,
        {
            id: purchase.category_id,
            name: purchase.name,
            icon: purchase.icon,
            color: purchase.color,
            type: 'expense',
            is_archived: purchase.is_archived,
        },
    ];
});

const formBinding = computed(() => {
    if (props.form) {
        return props.form;
    }

    return props.mode === 'create'
        ? PlannedPurchaseController.store.form()
        : PlannedPurchaseController.update.form(props.purchase ?? { id: 0 });
});

watch(
    () => [props.open, props.mode, props.purchase] as const,
    ([open]) => {
        if (!open) {
            return;
        }

        if (props.mode === 'edit' && props.purchase) {
            description.value = props.purchase.description;
            month.value = props.purchase.month;
            year.value = String(props.purchase.year);
            categoryId.value = props.purchase.category_id;
            amountInput.value = minorUnitsToMoneyInput(
                props.purchase.amount_minor_units,
            );
            approximate.value = props.purchase.is_approximate;

            return;
        }

        const [todayYear, todayMonth] = shell.value.today
            .split('-')
            .map(Number);

        description.value = '';
        month.value = todayMonth;
        year.value = String(todayYear);
        categoryId.value = '';
        amountInput.value = '';
        approximate.value = false;
    },
    { immediate: true },
);

const busy = ref(false);

function closeDialog(): void {
    emit('update:open', false);
}

function onOpenChange(next: boolean): void {
    if (!next && busy.value) {
        return;
    }

    emit('update:open', next);
}
</script>

<template>
    <Dialog :open="open" @update:open="onOpenChange">
        <DialogContent :show-close-button="!busy">
            <Form
                v-bind="formBinding"
                class="grid gap-4"
                @start="busy = true"
                @finish="busy = false"
                @success="closeDialog"
                v-slot="{ errors, processing, clearErrors }"
            >
                <DialogHeader>
                    <DialogTitle>
                        {{
                            mode === 'create'
                                ? t.agenda.purchase_create_title
                                : t.agenda.purchase_edit_title
                        }}
                    </DialogTitle>
                    <DialogDescription>
                        {{
                            mode === 'create'
                                ? t.agenda.purchase_create_description
                                : t.agenda.purchase_edit_description
                        }}
                    </DialogDescription>
                </DialogHeader>

                <FormField
                    id="planned-purchase-description"
                    :label="t.agenda.purchase_description"
                    :error="errors.description"
                    v-slot="{ id, describedBy, invalid }"
                >
                    <Input
                        :id="id"
                        name="description"
                        v-model="description"
                        required
                        maxlength="255"
                        autocomplete="off"
                        :aria-describedby="describedBy"
                        :aria-invalid="invalid"
                    />
                </FormField>

                <div class="form-field-row">
                    <FormField
                        id="planned-purchase-month"
                        :label="t.agenda.purchase_month"
                        :error="errors.month"
                        v-slot="{ id, describedBy, invalid }"
                    >
                        <select
                            :id="id"
                            name="month"
                            v-model.number="month"
                            class="native-select"
                            required
                            :aria-describedby="describedBy"
                            :aria-invalid="invalid"
                        >
                            <option
                                v-for="option in monthOptions"
                                :key="option.value"
                                :value="option.value"
                            >
                                {{ option.label }}
                            </option>
                        </select>
                    </FormField>

                    <FormField
                        id="planned-purchase-year"
                        :label="t.agenda.purchase_year"
                        :error="errors.year"
                        v-slot="{ id, describedBy, invalid }"
                    >
                        <Input
                            :id="id"
                            name="year"
                            v-model="year"
                            type="number"
                            inputmode="numeric"
                            min="1"
                            max="9999"
                            required
                            :aria-describedby="describedBy"
                            :aria-invalid="invalid"
                        />
                    </FormField>
                </div>

                <FormField
                    id="planned-purchase-category"
                    :label="t.agenda.purchase_category"
                    :error="errors.category_id"
                    v-slot="{ id, describedBy, invalid }"
                >
                    <CategorySelect
                        :id="id"
                        name="category_id"
                        v-model="categoryId"
                        :categories="categoryOptions"
                        :placeholder="t.agenda.purchase_category_placeholder"
                        :archived-suffix="
                            t.agenda.purchase_category_archived_suffix
                        "
                        required
                        :aria-describedby="describedBy"
                        :aria-invalid="invalid"
                    />
                </FormField>

                <FormField
                    id="planned-purchase-amount"
                    :label="t.agenda.purchase_amount"
                    money
                    :error="amountError ?? errors.amount_minor_units"
                    v-slot="{ id, describedBy, invalid, controlClass }"
                >
                    <Input
                        :id="id"
                        v-model="amountInput"
                        :class="controlClass"
                        inputmode="decimal"
                        autocomplete="off"
                        required
                        :aria-describedby="describedBy"
                        :aria-invalid="invalid"
                    />
                    <input
                        type="hidden"
                        name="amount_minor_units"
                        :value="amountMinorUnits ?? ''"
                    />
                </FormField>

                <div class="form-check-row">
                    <Checkbox
                        id="planned-purchase-approximate"
                        v-model="approximate"
                    />
                    <label for="planned-purchase-approximate">
                        {{ t.agenda.purchase_approximate }}
                    </label>
                    <input
                        type="hidden"
                        name="is_approximate"
                        :value="approximate ? 1 : 0"
                    />
                </div>

                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button
                            type="button"
                            variant="ghost"
                            :disabled="processing"
                            @click="
                                () => {
                                    clearErrors();
                                    closeDialog();
                                }
                            "
                        >
                            {{ t.agenda.purchase_cancel }}
                        </Button>
                    </DialogClose>
                    <Button
                        type="submit"
                        :disabled="processing || amountInvalid"
                    >
                        <Spinner v-if="processing" />
                        {{ t.agenda.purchase_save }}
                    </Button>
                </DialogFooter>
            </Form>
        </DialogContent>
    </Dialog>
</template>
