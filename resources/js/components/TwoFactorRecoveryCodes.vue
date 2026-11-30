<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { Eye, EyeOff, LockKeyhole, RefreshCw } from '@lucide/vue';
import { nextTick, onMounted, ref, useTemplateRef } from 'vue';
import AlertError from '@/components/AlertError.vue';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/composables/useTranslations';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import { regenerateRecoveryCodes } from '@/routes/two-factor';

const t = useTranslations();
const { recoveryCodesList, fetchRecoveryCodes, errors } = useTwoFactorAuth();
const isRecoveryCodesVisible = ref<boolean>(false);
const recoveryCodeSectionRef = useTemplateRef('recoveryCodeSectionRef');

const toggleRecoveryCodesVisibility = async () => {
    if (!isRecoveryCodesVisible.value && !recoveryCodesList.value.length) {
        await fetchRecoveryCodes();
    }

    isRecoveryCodesVisible.value = !isRecoveryCodesVisible.value;

    if (isRecoveryCodesVisible.value) {
        await nextTick();
        recoveryCodeSectionRef.value?.scrollIntoView({ behavior: 'smooth' });
    }
};

onMounted(async () => {
    if (!recoveryCodesList.value.length) {
        await fetchRecoveryCodes();
    }
});
</script>

<template>
    <section class="border-border space-y-3 border-t pt-4">
        <div class="space-y-1">
            <h3 class="section-title flex items-center gap-2">
                <LockKeyhole class="size-4" />{{
                    t.settings.recovery_codes_title
                }}
            </h3>
            <p class="meta text-muted-foreground">
                {{ t.settings.recovery_codes_description }}
            </p>
        </div>

        <div
            class="flex flex-col gap-3 select-none sm:flex-row sm:items-center sm:justify-between"
        >
            <Button
                variant="outline"
                class="w-fit"
                @click="toggleRecoveryCodesVisibility"
            >
                <component
                    :is="isRecoveryCodesVisible ? EyeOff : Eye"
                    class="size-4"
                />
                {{
                    isRecoveryCodesVisible
                        ? t.settings.recovery_codes_hide
                        : t.settings.recovery_codes_show
                }}
            </Button>

            <Form
                v-if="isRecoveryCodesVisible && recoveryCodesList.length"
                v-bind="regenerateRecoveryCodes.form()"
                method="post"
                :options="{ preserveScroll: true }"
                @success="fetchRecoveryCodes"
                #default="{ processing }"
            >
                <Button
                    variant="secondary"
                    type="submit"
                    :disabled="processing"
                >
                    <RefreshCw /> {{ t.settings.recovery_codes_regenerate }}
                </Button>
            </Form>
        </div>
        <div
            :class="[
                'relative overflow-hidden transition-all duration-300',
                isRecoveryCodesVisible ? 'h-auto' : 'invisible h-0',
            ]"
        >
            <AlertError
                v-if="errors?.length"
                :errors="errors"
                :title="t.settings.two_factor_error_title"
            />
            <div v-else class="space-y-3">
                <div
                    ref="recoveryCodeSectionRef"
                    class="bg-muted grid gap-1 rounded-lg p-4 font-mono text-sm"
                >
                    <div v-if="!recoveryCodesList.length" class="space-y-2">
                        <div
                            v-for="n in 8"
                            :key="n"
                            class="bg-muted-foreground/20 h-4 animate-pulse rounded"
                        ></div>
                    </div>
                    <div
                        v-else
                        v-for="(code, index) in recoveryCodesList"
                        :key="index"
                    >
                        {{ code }}
                    </div>
                </div>
                <p class="text-muted-foreground text-xs select-none">
                    {{ t.settings.recovery_codes_help }}
                </p>
            </div>
        </div>
    </section>
</template>
