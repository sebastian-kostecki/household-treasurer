// E2E test: Enter in the Month Plan (S-50, ADR-0116).
// Risk it protects: Enter in an amount field approves the Proposal through the
// browser's implicit form submission, and approval cannot be undone. HTTP and
// Vitest tests cannot see it, because only a real browser submits a form on
// Enter.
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

async function openCurrentMonthPlan(page: Page) {
    await page.goto('/month-plan');
    const year = await newestExecutionBudgetYear(page);
    await selectBudgetYear(page, year);
    await expectSelectedBudgetYear(page, year);
    await page.goto('/month-plan');
}

test(
    'Enter in a month plan amount field moves to the next one and never approves',
    { tag: '@gate' },
    async ({ page }) => {
        const pageErrors: Error[] = [];
        page.on('pageerror', (error) => pageErrors.push(error));

        // Answered, not aborted: an aborted Inertia visit raises a pageerror.
        let approvalRequests = 0;
        await page.route(
            '**/budgets/*/month-plans/*/approve',
            async (route) => {
                approvalRequests++;
                await route.fulfill({
                    status: 409,
                    body: 'Approval blocked by the E2E test.',
                });
            },
        );

        await openCurrentMonthPlan(page);

        const alreadyApproved =
            'the current month of the e2e user is already approved; reseed the e2e database';
        await expect(
            page.getByText('Niezatwierdzony', { exact: true }),
            alreadyApproved,
        ).toBeVisible();
        await expect(
            page.getByRole('button', { name: 'Zatwierdź', exact: true }),
            alreadyApproved,
        ).toBeEnabled();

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
        expect(approvalRequests).toBe(0);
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
        expect(approvalRequests).toBe(0);
        await expect(submitted).toHaveCount(0);
        await expect(
            page.getByText('Niezatwierdzony', { exact: true }),
        ).toBeVisible();

        expect(pageErrors).toEqual([]);
    },
);
