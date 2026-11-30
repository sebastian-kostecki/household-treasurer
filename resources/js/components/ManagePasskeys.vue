<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { KeyRound } from '@lucide/vue';
import PasskeyItem from '@/components/PasskeyItem.vue';
import PasskeyRegister from '@/components/PasskeyRegister.vue';
import SettingsPanel from '@/components/SettingsPanel.vue';
import { useTranslations } from '@/composables/useTranslations';
import type { Passkey } from '@/types/auth';

export type Props = {
    canManagePasskeys?: boolean;
    passkeys?: Passkey[];
};

withDefaults(defineProps<Props>(), {
    canManagePasskeys: false,
    passkeys: () => [],
});

const t = useTranslations();

const handleRegisterSuccess = () => {
    router.reload();
};
</script>

<template>
    <SettingsPanel
        v-if="canManagePasskeys"
        :title="t.settings.passkeys_title"
        :description="t.settings.passkeys_description"
    >
        <div class="border-border overflow-hidden rounded-lg border">
            <template v-if="passkeys.length">
                <PasskeyItem
                    v-for="passkey in passkeys"
                    :key="passkey.id"
                    :passkey="passkey"
                />
            </template>

            <div v-else class="p-8 text-center">
                <div
                    class="bg-muted mx-auto mb-4 flex size-14 items-center justify-center rounded-lg"
                >
                    <KeyRound class="text-muted-foreground size-7" />
                </div>
                <p class="font-medium">{{ t.settings.passkeys_empty_title }}</p>
                <p class="text-muted-foreground mt-1 text-sm">
                    {{ t.settings.passkeys_empty_description }}
                </p>
            </div>
        </div>

        <PasskeyRegister @success="handleRegisterSuccess" />
    </SettingsPanel>
</template>
