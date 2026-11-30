<script setup lang="ts">
import type { UrlMethodPair } from '@inertiajs/core';
import { router } from '@inertiajs/vue3';
import { usePasskeyVerify } from '@laravel/passkeys/vue';
import { KeyRound } from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useTranslations } from '@/composables/useTranslations';
import { passkeyErrorMessage } from '@/lib/auth-passkey-error';
import { reportClientError } from '@/lib/error-tracking';
import { dashboard } from '@/routes';

type Props = {
    routes?: {
        options: UrlMethodPair;
        submit: UrlMethodPair;
    };
    label: string;
    loadingLabel: string;
    separator: string;
};

const props = defineProps<Props>();

const isOAuthAuthorizeUrl = (url: string): boolean => {
    const target = new URL(url, window.location.origin);

    return (
        target.origin === window.location.origin &&
        target.pathname.startsWith('/oauth/authorize')
    );
};

const t = useTranslations();

const { verify, isLoading, errorInstance, isSupported } = usePasskeyVerify({
    ...(props.routes
        ? {
              routes: {
                  options: props.routes.options.url,
                  submit: props.routes.submit.url,
              },
          }
        : {}),
    onSuccess: (response) => {
        const destination = response.redirect ?? dashboard().url;

        // The authorization endpoint may answer with a 302 to an external redirect_uri, which an XHR visit cannot follow.
        if (isOAuthAuthorizeUrl(destination)) {
            window.location.assign(destination);

            return;
        }

        router.visit(destination);
    },
    // The component shows the message; the tracker gets the failure too.
    onError: reportClientError,
});

const errorMessage = computed(
    () => passkeyErrorMessage(errorInstance.value, t.auth.passkey) ?? undefined,
);
</script>

<template>
    <div v-if="isSupported" class="flex flex-col gap-4">
        <div class="grid gap-2">
            <Button
                type="button"
                variant="outline"
                class="auth-submit"
                @click="verify"
                :disabled="isLoading"
            >
                <Spinner v-if="isLoading" />
                <KeyRound v-else class="size-4" />
                {{ isLoading ? props.loadingLabel : props.label }}
            </Button>

            <InputError
                v-if="errorMessage"
                :message="errorMessage"
                class="text-center"
            />
        </div>

        <div class="auth-or">{{ props.separator }}</div>
    </div>
</template>
