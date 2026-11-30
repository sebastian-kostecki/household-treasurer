import { describe, expect, it } from 'vite-plus/test';
import { passkeyErrorMessage } from './auth-passkey-error';

const messages = {
    cancelled: 'anulowano',
    already_registered: 'już zapisany',
    unsupported: 'brak obsługi',
    password_expired: 'potwierdź hasło',
    failed: 'nie udało się',
};

describe('passkeyErrorMessage', () => {
    it('returns null without an error', () => {
        expect(passkeyErrorMessage(null, messages)).toBeNull();
    });

    it.each([
        ['UserCancelledError', messages.cancelled],
        ['PasskeyExistsError', messages.already_registered],
        ['NotSupportedError', messages.unsupported],
        ['InvalidDomainError', messages.failed],
        ['UnexpectedResponseError', messages.failed],
        ['PasskeyError', messages.failed],
        ['SomethingElse', messages.failed],
    ])('maps %s', (name, expected) => {
        expect(
            passkeyErrorMessage({ name, message: 'English' }, messages),
        ).toBe(expected);
    });

    it.each([
        [422, 'Komunikat z serwera.'],
        [423, messages.password_expired],
        [429, messages.failed],
        [500, messages.failed],
        [undefined, messages.failed],
    ])('maps a ServerError with status %s', (status, expected) => {
        const error = {
            name: 'ServerError',
            message: 'Komunikat z serwera.',
            status,
        };

        expect(passkeyErrorMessage(error, messages)).toBe(expected);
    });
});
