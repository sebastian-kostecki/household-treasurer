// E2E test: Enter in the Month Plan and the approval bar (S-50, ADR-0117).
// Risk it protects: Enter in an amount field approves the Proposal through the
// browser's implicit form submission, and approval cannot be undone. HTTP and
// Vitest tests cannot see it, because only a real browser submits a form on
// Enter. The second test keeps the approval in one place: the only submit of
// the form is „Zatwierdź” in the bar, next to the live To Spend.
// The test user has the demo household (demo:seed-household), which has no
// Month Plans, so the current month of the newest Budget in execution is an
// approvable Proposal. The test never approves for real: the approve request is
// counted and answered by the test, never reaching the server.
import { test, expect, type Page } from '@playwright/test';
import {
    expectSelectedBudgetYear,
    newestExecutionBudgetYear,
    selectBudgetYear,
} from './support/budget-year';

const alreadyApproved =
    'the current month of the e2e user is already approved; reseed the e2e database';

// Answered, not aborted: an aborted Inertia visit raises a pageerror.
async function blockApproval(page: Page): Promise<{ count: number }> {
    const approvalRequests = { count: 0 };

    await page.route('**/budgets/*/month-plans/*/approve', async (route) => {
        approvalRequests.count++;
        await route.fulfill({
            status: 409,
            body: 'Approval blocked by the E2E test.',
        });
    });

    return approvalRequests;
}

async function openCurrentMonthPlan(page: Page) {
    await page.goto('/month-plan');
    const year = await newestExecutionBudgetYear(page);
    await selectBudgetYear(page, year);
    await expectSelectedBudgetYear(page, year);
    await page.goto('/month-plan');

    await expect(
        page.getByText('Niezatwierdzony', { exact: true }),
        alreadyApproved,
    ).toBeVisible();
    await expect(
        page.getByRole('button', { name: 'Zatwierdź', exact: true }),
        alreadyApproved,
    ).toBeEnabled();
}

test(
    'Enter in a month plan amount field moves to the next one and never approves',
    { tag: '@gate' },
    async ({ page }) => {
        const pageErrors: Error[] = [];
        page.on('pageerror', (error) => pageErrors.push(error));

        const approvalRequests = await blockApproval(page);

        await openCurrentMonthPlan(page);

        // An implicit submission fires `submit` within the key press, while the
        // request it starts may come after the next assertion.
        await page.evaluate(() => {
            document.addEventListener(
                'submit',
                () => document.body.setAttribute('data-submitted', 'true'),
                true,
            );
        });
        const submitted = page.locator('body[data-submitted]');

        // Found without the `data-plan-amount` marker of the fix, so that code
        // without the fix still gets Enter pressed in a real amount field.
        const planFields = page.locator('input.cell-input:visible');
        const firstField = planFields.first();
        const secondField = planFields.nth(1);

        await firstField.fill('123,45');
        await firstField.press('Enter');

        // Soft, so a failing run also reports whether an approval was sent.
        await expect.soft(secondField).toBeFocused();
        expect(approvalRequests.count).toBe(0);
        await expect(submitted).toHaveCount(0);
        await expect(firstField).toHaveValue('123,45');
        await expect(
            page.locator('input[data-plan-amount]:visible'),
        ).toHaveCount(await planFields.count());
        expect(
            await secondField.evaluate(
                (input: HTMLInputElement) =>
                    input.selectionStart === 0 &&
                    input.selectionEnd === input.value.length,
            ),
        ).toBe(true);

        // The set-aside field is the last one: Enter stays there.
        const setAsideField = page.getByRole('textbox', {
            name: 'Kwota',
            exact: true,
        });
        await expect(planFields.last()).toHaveAccessibleName('Kwota');
        await setAsideField.focus();
        await setAsideField.press('Enter');

        await expect(setAsideField).toBeFocused();
        expect(approvalRequests.count).toBe(0);
        await expect(submitted).toHaveCount(0);
        await expect(
            page.getByText('Niezatwierdzony', { exact: true }),
        ).toBeVisible();

        // The form has only text fields today; a field of another type added
        // later must not bring the implicit submission back.
        await page.evaluate(() => {
            const input = document.createElement('input');
            input.type = 'number';
            input.dataset.probe = 'true';
            document.querySelector('input.cell-input')?.after(input);
        });
        await page.locator('input[data-probe]').press('Enter');

        await expect(submitted).toHaveCount(0);
        expect(approvalRequests.count).toBe(0);

        expect(pageErrors).toEqual([]);
    },
);

test(
    'a month plan proposal is approved only by „Zatwierdź” in the bar with the live To Spend',
    { tag: '@gate' },
    async ({ page }) => {
        const pageErrors: Error[] = [];
        page.on('pageerror', (error) => pageErrors.push(error));

        const approvalRequests = await blockApproval(page);

        await openCurrentMonthPlan(page);

        const bar = page.getByRole('region', { name: 'Zatwierdzanie planu' });
        const approve = bar.getByRole('button', {
            name: 'Zatwierdź',
            exact: true,
        });
        // One „Zatwierdź” on the page and it is the bar's: none in the title row.
        await expect(
            page.getByRole('button', { name: 'Zatwierdź', exact: true }),
        ).toHaveCount(1);
        await expect(approve).toBeEnabled();
        await expect(bar).toContainText(/Zatwierdź do \d{2}\.\d{2}, 23:59/);
        await expect(bar).toContainText(/Do wydania\s+-?[\d\s]+,\d{2} zł/);

        // The set-aside amount always counts in To Spend.
        const before = await bar.innerText();
        await page
            .getByRole('textbox', { name: 'Kwota', exact: true })
            .fill('987654,32');
        await expect.poll(() => bar.innerText()).not.toBe(before);

        // An unreadable amount counts as 0 in the formula, so the bar shows no
        // number at all.
        const setAside = page.getByRole('textbox', {
            name: 'Kwota',
            exact: true,
        });
        await setAside.fill('abc');
        await expect(bar).toContainText(/Do wydania\s+—/);
        await expect(approve).toBeDisabled();
        await setAside.fill('0,00');
        await expect(approve).toBeEnabled();

        const form = page
            .locator('form')
            .filter({ has: page.locator('input.cell-input') });
        const hint = form.locator('button.month-plan-source').first();
        const popover = page.getByRole('dialog');
        await hint.click();
        await expect(popover).toHaveText(/^Propozycja: /);
        // The accessible name says which Category, then the same sentence.
        const label = (await hint.getAttribute('aria-label')) ?? '';
        const sentence = (await popover.innerText()).trim();
        expect(label.endsWith(`: ${sentence}`)).toBe(true);
        await page.keyboard.press('Escape');
        await expect(popover).toHaveCount(0);
        expect(approvalRequests.count).toBe(0);

        // A button without `type` submits too, so the DOM property is counted
        // next to the attribute.
        await expect(form.locator('button[type=submit]')).toHaveCount(1);
        expect(
            await form
                .locator('button')
                .evaluateAll(
                    (buttons: HTMLButtonElement[]) =>
                        buttons.filter((button) => button.type === 'submit')
                            .length,
                ),
        ).toBe(1);

        const answered = page.waitForResponse(
            '**/budgets/*/month-plans/*/approve',
        );
        await approve.click();
        await answered;

        expect(approvalRequests.count).toBe(1);
        expect(pageErrors).toEqual([]);
    },
);

test(
    'a month plan cannot be approved while another month is loading',
    { tag: '@gate' },
    async ({ page }) => {
        const pageErrors: Error[] = [];
        page.on('pageerror', (error) => pageErrors.push(error));

        const approvalRequests = await blockApproval(page);

        await openCurrentMonthPlan(page);

        // Held until the test lets it go: the strip already marks the clicked
        // month, while the form still approves the one on screen.
        let release = () => {};
        const held = new Promise<void>((resolve) => {
            release = resolve;
        });
        await page.route('**/month-plan?month=*', async (route) => {
            await held;
            await route.continue();
        });

        const approve = page.getByRole('button', {
            name: 'Zatwierdź',
            exact: true,
        });
        const strip = page.locator('[role="group"][aria-busy]');
        await strip.locator('button:not([aria-current])').first().click();

        await expect(strip).toHaveAttribute('aria-busy', 'true');
        await expect(approve).toBeDisabled();

        release();
        await expect(strip).toHaveAttribute('aria-busy', 'false');
        expect(approvalRequests.count).toBe(0);
        expect(pageErrors).toEqual([]);
    },
);
