// E2E test: on a phone the sidebar is reachable through the menu button.
// Risk it protects: without the header bar there is no other entry to the
// navigation sheet below 768 px, so a regression leaves the app without menu.
// The sheet also hides the keyboard hints, which stay on the desktop sidebar.
import { test, expect } from '@playwright/test';

test.describe('phone', () => {
    test.use({ viewport: { width: 390, height: 844 } });

    test('phone shows no fixed sidebar and opens the menu sheet from the bar', async ({
        page,
    }) => {
        await page.goto('/dashboard');

        await expect(page.locator('[data-slot="sidebar"]')).toBeHidden();

        await page.getByRole('button', { name: 'Otwórz menu' }).click();
        await page.getByRole('link', { name: 'Konta', exact: true }).click();

        await expect(page).toHaveURL(/\/accounts$/);
    });

    test('the menu sheet shows no keyboard hints', async ({ page }) => {
        await page.goto('/dashboard');
        await page.getByRole('button', { name: 'Otwórz menu' }).click();

        const sheet = page.locator('[data-mobile="true"]');
        await expect(
            sheet.getByRole('link', { name: 'Konta', exact: true }),
        ).toBeVisible();

        await expect(sheet.locator('.kbd')).not.toHaveCount(0);
        await expect(sheet.locator('.kbd:visible')).toHaveCount(0);
        await expect(sheet.getByText('Skróty:')).toBeHidden();
    });
});

test.describe('desktop', () => {
    test.use({ viewport: { width: 1280, height: 800 } });

    test('the sidebar shows the keyboard hints', async ({ page }) => {
        await page.goto('/dashboard');

        const sidebar = page.locator('[data-slot="sidebar"]');

        await expect(
            sidebar
                .getByRole('link', { name: 'Konta', exact: true })
                .locator('.kbd'),
        ).toBeVisible();
        await expect(sidebar.getByText('Skróty:')).toBeVisible();
    });
});
