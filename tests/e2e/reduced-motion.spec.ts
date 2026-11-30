// Reduced motion (ADR-0115), the regression spec of issue #277: with the
// operating-system setting on, a dialog has no enter or exit animation, so the
// closed dialog leaves the DOM at once, and only the Spinner still rotates.
// The test user (E2E_USERNAME) has demo data (demo:seed-household); nothing is
// written, so there is nothing to clean up.
import { test, expect } from '@playwright/test';

test.use({ reducedMotion: 'reduce' });

test(
    'with reduced motion the operation dialog does not animate and the spinner still rotates',
    { tag: '@gate' },
    async ({ page }) => {
        const pageErrors: Error[] = [];
        page.on('pageerror', (error) => pageErrors.push(error));

        await page.goto('/operations');
        await page.getByRole('button', { name: 'Dodaj operację' }).click();
        await page.getByRole('menuitem', { name: 'Wydatek' }).click();

        const dialog = page.getByRole('dialog', { name: 'Dodaj wydatek' });
        await expect(dialog).toBeVisible();

        for (const slot of ['dialog-content', 'dialog-overlay']) {
            const animationName = await page
                .locator(`[data-slot="${slot}"]`)
                .evaluate((el) => getComputedStyle(el).animationName);

            expect(animationName, slot).toBe('none');
        }

        // Smoke check: the closed dialog is gone from the DOM, on a short
        // timeout of its own.
        await page.keyboard.press('Escape');
        await expect(dialog).toHaveCount(0, { timeout: 1000 });

        // The exemption: the Spinner is the one motion that carries information.
        await page.goto('/dev/ui/settings');
        const spinner = page.locator('.animate-spin').first();
        await expect(spinner).toBeVisible();
        expect(
            await spinner.evaluate((el) => el.getAnimations().length),
        ).toBeGreaterThan(0);

        expect(pageErrors).toEqual([]);
    },
);
