<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ShieldCheck } from '@lucide/vue';
import { onUnmounted, ref, watch } from 'vue';
import SettingsPanel from '@/components/SettingsPanel.vue';
import TwoFactorRecoveryCodes from '@/components/TwoFactorRecoveryCodes.vue';
import TwoFactorSetupModal from '@/components/TwoFactorSetupModal.vue';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/composables/useTranslations';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import { disable, enable } from '@/routes/two-factor';

export type Props = {
    canManageTwoFactor?: boolean;
    requiresConfirmation?: boolean;
    twoFactorEnabled?: boolean;
};

const props = withDefaults(defineProps<Props>(), {
    canManageTwoFactor: false,
    requiresConfirmation: false,
    twoFactorEnabled: false,
});

const t = useTranslations();
const { hasSetupData, clearTwoFactorAuthData } = useTwoFactorAuth();
const showSetupModal = ref<boolean>(false);

// Turning 2FA off keeps this component mounted, and the codes and setup data
// held by the composable belong to the secret that is gone.
watch(
    () => props.twoFactorEnabled,
    (enabled) => {
        if (!enabled) {
            clearTwoFactorAuthData();
        }
    },
);

onUnmounted(() => clearTwoFactorAuthData());
</script>

<template>
    <SettingsPanel
        v-if="canManageTwoFactor"
        :title="t.settings.two_factor_title"
        :description="t.settings.two_factor_description"
    >
        <p class="text-muted-foreground text-sm">
            {{
                twoFactorEnabled
                    ? t.settings.two_factor_enabled_body
                    : t.settings.two_factor_disabled_body
            }}
        </p>

        <TwoFactorRecoveryCodes v-if="twoFactorEnabled" />

        <TwoFactorSetupModal
            v-model:isOpen="showSetupModal"
            :requiresConfirmation="requiresConfirmation"
            :twoFactorEnabled="twoFactorEnabled"
        />

        <template #footer>
            <Form
                v-if="twoFactorEnabled"
                v-bind="disable.form()"
                #default="{ processing }"
            >
                <Button
                    variant="destructive"
                    type="submit"
                    :disabled="processing"
                >
                    {{ t.settings.two_factor_disable }}
                </Button>
            </Form>
            <Button v-else-if="hasSetupData" @click="showSetupModal = true">
                <ShieldCheck />{{ t.settings.two_factor_continue }}
            </Button>
            <Form
                v-else
                v-bind="enable.form()"
                @success="showSetupModal = true"
                #default="{ processing }"
            >
                <Button type="submit" :disabled="processing">
                    {{ t.settings.two_factor_enable }}
                </Button>
            </Form>
        </template>
    </SettingsPanel>
</template>
