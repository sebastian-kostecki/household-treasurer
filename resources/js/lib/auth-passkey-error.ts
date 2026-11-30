export type PasskeyClientError = {
    name: string;
    message: string;
    status?: number;
};

/**
 * The sentence the user sees for a `@laravel/passkeys` error. The client's own
 * messages are English, so only a 422 keeps its message: it comes from the
 * server and is translated in lang/pl.json.
 */
export function passkeyErrorMessage(
    error: PasskeyClientError | null,
    messages: Record<string, string>,
): string | null {
    if (error === null) {
        return null;
    }

    switch (error.name) {
        case 'UserCancelledError':
            return messages.cancelled;
        case 'PasskeyExistsError':
            return messages.already_registered;
        case 'NotSupportedError':
            return messages.unsupported;
        case 'ServerError':
            if (error.status === 422) {
                return error.message;
            }

            // 429 and 5xx carry untranslatable English texts.
            return error.status === 423
                ? messages.password_expired
                : messages.failed;
        default:
            return messages.failed;
    }
}
