<script setup lang="ts">
import { KeyRound, Trash2 } from '@lucide/vue';
import { destroy } from '@/actions/Laravel/Passkeys/Http/Controllers/PasskeyRegistrationController';
import ConfirmActionDialog from '@/components/ConfirmActionDialog.vue';
import IconAction from '@/components/IconAction.vue';
import { useTranslations } from '@/composables/useTranslations';
import type { Passkey } from '@/types/auth';

defineProps<{
    passkey: Passkey;
}>();

const t = useTranslations();
</script>

<template>
    <div class="flex items-center justify-between border-b p-4 last:border-b-0">
        <div class="flex items-center gap-4">
            <div
                class="bg-muted flex size-10 shrink-0 items-center justify-center rounded-lg"
            >
                <KeyRound class="text-muted-foreground size-5" />
            </div>
            <div class="space-y-1">
                <div class="flex items-center gap-2.5">
                    <p class="font-medium tracking-tight">{{ passkey.name }}</p>
                    <span
                        v-if="passkey.authenticator"
                        class="meta bg-muted text-muted-foreground ring-border inline-flex items-center gap-1 rounded-md px-2 py-0.5 uppercase ring-1 ring-inset"
                    >
                        {{ passkey.authenticator }}
                    </span>
                </div>
                <p class="text-muted-foreground text-sm">
                    {{
                        t.settings.passkeys_added.replace(
                            ':time',
                            passkey.created_at_diff,
                        )
                    }}
                    <template v-if="passkey.last_used_at_diff">
                        <span class="mx-1" aria-hidden="true">/</span>
                        {{
                            t.settings.passkeys_last_used.replace(
                                ':time',
                                passkey.last_used_at_diff,
                            )
                        }}
                    </template>
                </p>
            </div>
        </div>

        <ConfirmActionDialog
            :form="destroy.form(passkey.id)"
            destructive
            :title="t.settings.passkeys_remove_title"
            :description="
                t.settings.passkeys_remove_body.replace(':name', passkey.name)
            "
            :confirm-label="t.settings.passkeys_remove"
            :cancel-label="t.settings.cancel"
        >
            <template #trigger>
                <IconAction
                    :icon="Trash2"
                    :label="t.settings.passkeys_remove"
                    destructive
                    as-dialog-trigger
                />
            </template>
        </ConfirmActionDialog>
    </div>
</template>
