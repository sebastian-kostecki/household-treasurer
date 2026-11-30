// Regression E2E test: turning 2FA off and on again shows the new recovery codes.
// Risk it protects: the codes fetched before 2FA was turned off stay on the
// page, so the user saves codes that no longer work and is locked out without
// the phone. The test turns 2FA off at the end, also when an assertion fails.
import { createHmac } from 'node:crypto';
import { test, expect, type Page } from '@playwright/test';

const BASE32 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

// RFC 6238 code (SHA-1, 30 s, 6 digits), as an authenticator app computes it.
function totp(secret: string): string {
    const bits = Array.from(
        secret.replace(/[\s=]/g, '').toUpperCase(),
        (char) => BASE32.indexOf(char).toString(2).padStart(5, '0'),
    ).join('');
    const key = Buffer.from(
        (bits.match(/.{8}/g) ?? []).map((byte) => parseInt(byte, 2)),
    );
    const counter = Buffer.alloc(8);
    counter.writeBigUInt64BE(BigInt(Math.floor(Date.now() / 30_000)));
    const hash = createHmac('sha1', key).update(counter).digest();
    const offset = hash[hash.length - 1] & 0xf;
    const code = (hash.readUInt32BE(offset) & 0x7fffffff) % 1_000_000;

    return String(code).padStart(6, '0');
}

async function openSecurity(page: Page): Promise<void> {
    await page.goto('/settings/security');

    const password = page.getByLabel('Hasło', { exact: true });
    const panel = page.getByRole('heading', {
        name: 'Uwierzytelnianie dwuskładnikowe',
        exact: true,
    });
    await expect(password.or(panel).first()).toBeVisible();

    if (page.url().includes('/confirm-password')) {
        await password.fill(process.env.E2E_PASSWORD ?? '');
        await page.locator('[data-test="confirm-password-button"]').click();
    }

    await expect(panel).toBeVisible();
}

async function enableTwoFactor(page: Page): Promise<void> {
    await page.getByRole('button', { name: 'Włącz', exact: true }).click();

    const setup = page.getByRole('dialog');
    const key = await setup.locator('input[readonly]').inputValue();
    await setup.getByRole('button', { name: 'Kontynuuj' }).click();
    await setup.locator('input:not([type="hidden"])').fill(totp(key));
    await setup.getByRole('button', { name: 'Potwierdź', exact: true }).click();

    await expect(setup).toBeHidden();
}

async function shownRecoveryCodes(page: Page): Promise<string[]> {
    await page.getByRole('button', { name: 'Pokaż kody odzyskiwania' }).click();

    const codes = page.locator('.font-mono > div').filter({ hasText: /\w/ });
    await expect(codes).toHaveCount(8);

    return codes.allInnerTexts();
}

async function disableTwoFactor(page: Page): Promise<void> {
    await page.getByRole('button', { name: 'Wyłącz', exact: true }).click();
    await expect(
        page.getByRole('button', { name: 'Włącz', exact: true }),
    ).toBeVisible();
}

test('turning two-factor off and on again shows the new recovery codes', async ({
    page,
}) => {
    await openSecurity(page);

    try {
        await enableTwoFactor(page);
        const first = await shownRecoveryCodes(page);

        // Same page visit: no reload between turning off and on again.
        await disableTwoFactor(page);
        await enableTwoFactor(page);
        const second = await shownRecoveryCodes(page);

        expect(second).not.toEqual(first);
    } finally {
        await openSecurity(page);
        const disable = page.getByRole('button', {
            name: 'Wyłącz',
            exact: true,
        });

        if (await disable.isVisible()) {
            await disableTwoFactor(page);
        }
    }
});
