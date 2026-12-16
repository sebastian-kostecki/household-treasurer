// E2E test: a Planned Purchase on the Agenda by keyboard alone (S-62, ADR-0118).
// Risk it protects: the add / edit / delete path of a purchase cannot be done
// without a mouse (the month select, the Category picker, the „ok.” checkbox
// and the row menu are separate widgets), a control loses its visible focus,
// or the money input does not reach the server as Minor units. Vitest and HTTP
// tests cannot see focus order or a real browser submit on Enter.
// The test user has the demo household (demo:seed-household). The purchase gets
// the App Day month and the first Category of the picker, so it stands under
// „Zakupy w <miesiąc>”. The test deletes it at the end, also after a failure.
import { test, expect, type Locator, type Page } from '@playwright/test';
import { withCleanup } from './support/cleanup';
import { SERVER_RESPONSE_TIMEOUT } from './support/timeouts';

// Moves focus with Tab until the target holds it, and checks that the focus is
// visible: a control that is only reachable without a focus ring fails here.
async function tabTo(page: Page, target: Locator): Promise<void> {
    const control = target.first();

    for (let step = 0; step < 150; step++) {
        const isFocused = await control
            .evaluate((element) => element === document.activeElement)
            .catch(() => false);

        if (isFocused) {
            const isVisible = await control.evaluate((element) =>
                element.matches(':focus-visible'),
            );
            expect(isVisible, 'focus ring is visible').toBe(true);

            return;
        }

        await page.keyboard.press('Tab');
    }

    throw new Error('Tab did not reach the control within 150 steps.');
}

function purchaseRow(page: Page, description: string): Locator {
    return page.locator('[data-purchase-row]').filter({ hasText: description });
}

function rowMenu(page: Page, description: string): Locator {
    return page.getByRole('button', {
        name: `Więcej działań zakupu ${description}`,
    });
}

test('a purchase is added, edited and deleted by keyboard alone', async ({
    page,
}) => {
    const description = `E2E zakup ${Date.now()}`;
    const dialog = page.getByRole('dialog');

    await page.goto('/agenda');
    await expect(
        page.getByRole('heading', { level: 1, name: 'Agenda' }),
    ).toBeVisible();

    await withCleanup(
        async () => {
            // 1. Add: tab to „Dodaj zakup” and open the dialog with Enter.
            await tabTo(
                page,
                page.getByRole('button', { name: 'Dodaj zakup' }),
            );
            await page.keyboard.press('Enter');
            await expect(dialog).toBeVisible();

            // 2. Fill the fields in the tab order: description, month (kept),
            // year (kept), Category (first option), amount.
            await tabTo(page, dialog.getByLabel('Co kupujesz'));
            await page.keyboard.type(description);

            await tabTo(page, dialog.getByLabel('Miesiąc'));
            await tabTo(page, dialog.getByLabel('Rok'));
            await tabTo(
                page,
                dialog.getByRole('combobox', { name: 'Kategoria' }),
            );
            await page.keyboard.press('Enter');
            await expect(page.getByRole('listbox')).toBeVisible();
            await page.keyboard.press('Enter');
            await expect(page.getByRole('listbox')).toHaveCount(0);

            await tabTo(page, dialog.getByLabel('Kwota'));
            await page.keyboard.type('123,45');

            // Enter in the amount field submits the form.
            await page.keyboard.press('Enter');
            await expect(dialog).toHaveCount(0, {
                timeout: SERVER_RESPONSE_TIMEOUT,
            });

            // 3. The row stands under „Zakupy w <miesiąc>” with an exact amount.
            const row = purchaseRow(page, description);
            await expect(row).toBeVisible();
            await expect(row).toContainText('123,45');
            await expect(row).not.toContainText('ok.');

            // 4. Edit the amount and mark it „ok.”, by keyboard.
            await tabTo(page, rowMenu(page, description));
            await page.keyboard.press('Enter');
            await expect(page.getByRole('menu')).toBeVisible();
            await page.keyboard.press('Enter');
            await expect(dialog).toBeVisible();

            await tabTo(page, dialog.getByLabel('Kwota'));
            await page.keyboard.press('Control+A');
            await page.keyboard.type('200,00');
            await tabTo(page, dialog.getByRole('checkbox'));
            await page.keyboard.press('Space');
            await expect(dialog.getByRole('checkbox')).toBeChecked();
            await tabTo(
                page,
                dialog.getByRole('button', { name: 'Zapisz', exact: true }),
            );
            await page.keyboard.press('Enter');
            await expect(dialog).toHaveCount(0, {
                timeout: SERVER_RESPONSE_TIMEOUT,
            });

            await expect(row).toContainText('ok. 200,00');
            await expect(row).not.toContainText('123,45');

            // 5. Delete with the confirmation.
            await tabTo(page, rowMenu(page, description));
            await page.keyboard.press('Enter');
            await expect(page.getByRole('menu')).toBeVisible();
            await page.keyboard.press('ArrowDown');
            await page.keyboard.press('Enter');
            await expect(
                dialog.getByRole('heading', { name: 'Usunąć zakup?' }),
            ).toBeVisible();
            await expect(dialog).toContainText(description);
            await tabTo(
                page,
                dialog.getByRole('button', { name: 'Usuń', exact: true }),
            );
            await page.keyboard.press('Enter');
            await expect(dialog).toHaveCount(0, {
                timeout: SERVER_RESPONSE_TIMEOUT,
            });
            await expect(row).toHaveCount(0);
        },
        async () => {
            // A failed flow leaves the purchase behind: delete it with the mouse.
            await page.goto('/agenda');

            if ((await purchaseRow(page, description).count()) === 0) {
                return;
            }

            await rowMenu(page, description).click();
            await page.getByRole('menuitem', { name: 'Usuń' }).click();
            await dialog
                .getByRole('button', { name: 'Usuń', exact: true })
                .click();
            await expect(dialog).toHaveCount(0, {
                timeout: SERVER_RESPONSE_TIMEOUT,
            });
            await expect(purchaseRow(page, description)).toHaveCount(0);
        },
    );
});
