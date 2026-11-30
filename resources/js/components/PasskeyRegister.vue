<script setup lang="ts">
import { usePasskeyRegister } from '@laravel/passkeys/vue';
import { computed, onMounted, ref } from 'vue';
import FormField from '@/components/FormField.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useTranslations } from '@/composables/useTranslations';
import { passkeyErrorMessage } from '@/lib/auth-passkey-error';
import { reportClientError } from '@/lib/error-tracking';

const emit = defineEmits<{
    success: [];
}>();

const getDefaultPasskeyName = () => {
    const ua = navigator.userAgent;

    const browser = [
        { pattern: /Edg|Edge/, name: 'Edge' },
        { pattern: /OPR|Opera|OPiOS/, name: 'Opera' },
        { pattern: /Firefox|FxiOS/, name: 'Firefox' },
        { pattern: /Chrome|CriOS/, name: 'Chrome' },
        { pattern: /Safari/, name: 'Safari' },
    ].find(({ pattern }) => pattern.test(ua))?.name;

    const os = [
        { pattern: /iPhone/, name: 'iPhone' },
        { pattern: /iPad|Macintosh(?=.*Mobile)/, name: 'iPad' },
        { pattern: /Android/, name: 'Android' },
        { pattern: /Mac/, name: 'Mac' },
        { pattern: /Windows/, name: 'Windows' },
    ].find(({ pattern }) => pattern.test(ua))?.name;

    return [browser, os].filter(Boolean).join(' · ');
};

const name = ref(getDefaultPasskeyName());
const showForm = ref(false);

const t = useTranslations();

const { register, isLoading, errorInstance, isSupported } = usePasskeyRegister({
    onSuccess: () => {
        name.value = '';
        showForm.value = false;
        emit('success');
    },
    // The component shows the message; the tracker gets the failure too.
    onError: reportClientError,
});

const errorMessage = computed(
    () => passkeyErrorMessage(errorInstance.value, t.auth.passkey) ?? undefined,
);

// `isSupported` stays false until the composable's onMounted has run.
const isMounted = ref(false);
onMounted(() => {
    isMounted.value = true;
});

const handleSubmit = async (event: Event) => {
    event.preventDefault();

    if (!name.value.trim()) {
        return;
    }

    await register(name.value);
};

const handleCancel = () => {
    showForm.value = false;
    name.value = '';
};
</script>

<template>
    <Button
        v-if="isSupported && !showForm"
        variant="outline"
        class="self-start"
        @click="showForm = true"
    >
        {{ t.settings.passkeys_add }}
    </Button>

    <form
        v-else-if="isSupported"
        @submit="handleSubmit"
        class="border-border bg-muted/50 space-y-4 rounded-lg border p-4"
    >
        <FormField
            id="passkey-name"
            :label="t.settings.passkeys_name"
            :hint="t.settings.passkeys_name_help"
            v-slot="{ id, describedBy, controlClass }"
        >
            <Input
                :id="id"
                type="text"
                v-model="name"
                maxlength="255"
                :class="controlClass"
                :aria-describedby="describedBy"
                :placeholder="t.settings.passkeys_name_placeholder"
                autofocus
            />
        </FormField>

        <InputError :message="errorMessage" />

        <div class="flex gap-2">
            <Button type="submit" :disabled="isLoading || !name.trim()">
                {{
                    isLoading
                        ? t.settings.passkeys_registering
                        : t.settings.passkeys_register
                }}
            </Button>
            <Button type="button" variant="ghost" @click="handleCancel">
                {{ t.settings.cancel }}
            </Button>
        </div>
    </form>

    <p v-else-if="isMounted" class="text-muted-foreground text-sm">
        {{ t.auth.passkey.unsupported }}
    </p>
</template>
