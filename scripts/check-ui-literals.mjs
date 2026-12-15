#!/usr/bin/env node
// Skan literałów UI w oczyszczonych plikach widoku (kontrakt 10x-ui).
// Kolejne przebiegi 10x-ui rozszerzają listę FILES o nowe oczyszczone widoki.
// Argumenty CLI zastępują listę: node scripts/check-ui-literals.mjs <plik>...
import { readFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const FILES = [
    'resources/js/pages/Dashboard.vue',
    'resources/js/components/DashboardHoldings.vue',
    'resources/js/components/DashboardStatPanel.vue',
    'resources/js/components/DashboardNotices.vue',
    'resources/js/components/DashboardNoticeCardBody.vue',
    'resources/js/components/DashboardExecutionPanel.vue',
    'resources/js/components/DashboardBudgetBlock.vue',
    'resources/js/components/IndexEmptyState.vue',
    'resources/js/components/BudgetPlanSummaryStrip.vue',
    'resources/js/components/CategoryMeterRow.vue',
    'resources/js/components/CreateBudgetDialog.vue',
    'resources/js/pages/dev/DashboardKitchenSink.vue',
    'resources/js/components/AppSidebar.vue',
    'resources/js/components/BudgetYearSwitcher.vue',
    'resources/js/components/NavMain.vue',
    'resources/js/components/NavUser.vue',
    'resources/js/components/UserInfo.vue',
    'resources/js/components/UserMenuContent.vue',
    'resources/js/components/AppLogo.vue',
    'resources/js/components/BrandMark.vue',
    'resources/js/layouts/auth/AuthCardLayout.vue',
    'resources/js/layouts/AuthLayout.vue',
    'resources/js/components/AuthCardFooter.vue',
    'resources/js/components/PasskeyVerify.vue',
    'resources/js/pages/auth/ConfirmPassword.vue',
    'resources/js/pages/auth/ForgotPassword.vue',
    'resources/js/pages/auth/Login.vue',
    'resources/js/pages/auth/OAuthAuthorize.vue',
    'resources/js/pages/auth/Register.vue',
    'resources/js/pages/auth/ResetPassword.vue',
    'resources/js/pages/auth/TwoFactorChallenge.vue',
    'resources/js/pages/auth/VerifyEmail.vue',
    'resources/js/pages/dev/AuthKitchenSink.vue',
    'resources/js/pages/Welcome.vue',
    'resources/js/components/LandingAppPreview.vue',
    'resources/js/components/TextLink.vue',
    'resources/js/components/PasswordInput.vue',
    'resources/js/components/AppMobileBar.vue',
    'resources/js/components/CommandPalette.vue',
    'resources/js/layouts/app/AppSidebarLayout.vue',
    'resources/js/pages/dev/SidebarKitchenSink.vue',
    'resources/js/pages/Accounts.vue',
    'resources/js/components/AccountFormDialog.vue',
    'resources/js/components/BalanceReconciliationDialog.vue',
    'resources/js/components/BalanceReconciliationReading.vue',
    'resources/js/components/AccountBankSelect.vue',
    'resources/js/components/AccountAvatar.vue',
    'resources/js/components/ConfirmActionDialog.vue',
    'resources/js/components/SettingsPanel.vue',
    'resources/js/pages/dev/AccountsKitchenSink.vue',
    'resources/js/layouts/settings/Layout.vue',
    'resources/js/pages/settings/Profile.vue',
    'resources/js/pages/settings/Security.vue',
    'resources/js/pages/settings/Appearance.vue',
    'resources/js/pages/settings/MonthPlan.vue',
    'resources/js/components/DeleteUser.vue',
    'resources/js/components/AppearanceTabs.vue',
    'resources/js/components/ManageTwoFactor.vue',
    'resources/js/components/TwoFactorSetupModal.vue',
    'resources/js/components/TwoFactorRecoveryCodes.vue',
    'resources/js/components/ManagePasskeys.vue',
    'resources/js/components/PasskeyItem.vue',
    'resources/js/components/PasskeyRegister.vue',
    'resources/js/pages/dev/SettingsKitchenSink.vue',
    'resources/js/pages/TermDeposits.vue',
    'resources/js/components/TermDepositFormDialog.vue',
    'resources/js/pages/dev/TermDepositsKitchenSink.vue',
    'resources/js/pages/Operations.vue',
    'resources/js/components/FinancialOperationRow.vue',
    'resources/js/components/OwnTransferRow.vue',
    'resources/js/components/CapitalMovementRow.vue',
    'resources/js/components/OperationsPageActions.vue',
    'resources/js/components/OperationsDayRow.vue',
    'resources/js/components/OperationsListPanel.vue',
    'resources/js/components/OperationsFilters.vue',
    'resources/js/components/OperationsActiveFilterChips.vue',
    'resources/js/components/OperationDescriptionCell.vue',
    'resources/js/components/FinancialOperationActions.vue',
    'resources/js/components/OperationRowMenu.vue',
    'resources/js/components/OwnTransferActions.vue',
    'resources/js/components/CapitalMovementActions.vue',
    'resources/js/components/PaginationLinks.vue',
    'resources/js/pages/dev/OperationsSink.vue',
    'resources/js/pages/OperationsImportPreview.vue',
    'resources/js/components/ImportPreviewRow.vue',
    'resources/js/components/ImportPreviewSubmitBar.vue',
    'resources/js/components/ImportPreviewDuplicateAcknowledgement.vue',
    'resources/js/pages/OperationsImport.vue',
    'resources/js/components/ImportRecognizedFields.vue',
    'resources/js/components/ImportColumnMapping.vue',
    'resources/js/pages/dev/ImportStartKitchenSink.vue',
    'resources/js/pages/dev/import-start-fixtures.ts',
    'resources/js/components/CategorySelect.vue',
    'resources/js/components/AccountSelect.vue',
    'resources/js/pages/dev/ImportPreviewSink.vue',
    'resources/js/lib/import-preview-fixtures.ts',
    'resources/js/pages/Categories.vue',
    'resources/js/components/CategoryListRow.vue',
    'resources/js/components/CategoryYearsStrip.vue',
    'resources/js/components/CategoryListRowActions.vue',
    'resources/js/components/CategoryListFormDialog.vue',
    'resources/js/components/CategoryAppearanceFields.vue',
    'resources/js/components/CategoryGroupRow.vue',
    'resources/js/components/CategoryGroupAssignDialog.vue',
    'resources/js/components/CategoryGroupFormDialog.vue',
    'resources/js/components/CategoryMergeDialog.vue',
    'resources/js/components/CategoryMergePreview.vue',
    'resources/js/lib/category-merge.ts',
    'resources/js/pages/dev/CategoriesKitchenSink.vue',
    'resources/js/lib/categories-fixtures.ts',
    'resources/js/pages/Budget.vue',
    'resources/js/pages/dev/BudgetKitchenSink.vue',
    'resources/js/components/BudgetCategoryList.vue',
    'resources/js/components/BudgetCategoryHeaderRow.vue',
    'resources/js/components/BudgetCategoryRow.vue',
    'resources/js/components/BudgetCategoryGroupRow.vue',
    'resources/js/components/BudgetAmountCell.vue',
    'resources/js/components/BudgetEmptyState.vue',
    'resources/js/components/BudgetCategoryRowActions.vue',
    'resources/js/components/BudgetMonthPicker.vue',
    'resources/js/pages/Reports.vue',
    'resources/js/pages/dev/ReportsKitchenSink.vue',
    'resources/js/lib/reports-fixtures.ts',
    'resources/js/components/ReportStatPanel.vue',
    'resources/js/components/ReportRanking.vue',
    'resources/js/components/ReportRankingRow.vue',
    'resources/js/components/ReportRankingGroupRow.vue',
    'resources/js/components/ReportShareBar.vue',
    'resources/js/components/ReportCategoryPanel.vue',
    'resources/js/components/ReportMonthBars.vue',
    'resources/js/components/ReportYearBars.vue',
    'resources/js/components/ReportTrendRow.vue',
    'resources/js/components/ReportTrendSummary.vue',
    'resources/js/components/ReportTrendTable.vue',
    'resources/js/components/ReportTrendChart.vue',
    'resources/js/components/ReportChartLegend.vue',
    'resources/js/components/ReportTrendChartPlaceholder.vue',
    'resources/js/components/ReportEmptyState.vue',
    'resources/js/components/ReportCoverageNote.vue',
    'resources/js/components/ReportYearsView.vue',
    'resources/js/components/ReportYearsStatPanel.vue',
    'resources/js/components/ReportYearsTable.vue',
    'resources/js/components/ReportYearsRow.vue',
    'resources/js/components/ReportYearsSpark.vue',
    'resources/js/pages/Agenda.vue',
    'resources/js/pages/dev/AgendaKitchenSink.vue',
    'resources/js/lib/agenda-fixtures.ts',
    'resources/js/components/AgendaRow.vue',
    'resources/js/components/AgendaPurchaseRow.vue',
    'resources/js/components/PlannedPurchaseFormDialog.vue',
    'resources/js/pages/MonthPlan.vue',
    'resources/js/pages/dev/MonthPlanSink.vue',
    'resources/js/components/MonthPlanItemRow.vue',
    'resources/js/components/CategoryChip.vue',
    'resources/js/components/PlanChangeArrow.vue',
    'resources/js/components/MonthPlanMatchActual.vue',
    'resources/js/components/MonthPlanTable.vue',
    'resources/js/components/MonthPlanGroupRow.vue',
    'resources/js/components/MonthPlanTitleRow.vue',
    'resources/js/components/MonthPlanStatPanel.vue',
    'resources/js/components/MonthPlanEditBar.vue',
    'resources/js/components/MonthPlanProposalSource.vue',
    'resources/js/components/MonthSummaryCard.vue',
    'resources/js/components/MonthYearSummary.vue',
    'resources/js/components/ColumnHeaderHint.vue',
    'resources/js/components/StatPanel.vue',
    'resources/js/components/ExecutionMeter.vue',
    'resources/js/components/OperationTypeTile.vue',
    'resources/js/components/CompactAccountIdentity.vue',
    'resources/js/components/SegmentedControl.vue',
    'resources/js/components/CategoryFormDialog.vue',
    'resources/js/components/FormField.vue',
    'resources/js/components/CategoryColorPicker.vue',
    'resources/js/components/CategoryIconPicker.vue',
    'resources/js/components/InputError.vue',
    'resources/js/pages/dev/DialogsKitchenSink.vue',
    'resources/js/components/ExpenseFormDialog.vue',
    'resources/js/components/OperationCategoryDialog.vue',
    'resources/js/components/IncomeFormDialog.vue',
    'resources/js/components/OwnTransferFormDialog.vue',
    'resources/js/components/CapitalMovementFormDialog.vue',
    'resources/js/components/FormPreview.vue',
    'resources/js/components/ui/dialog/Dialog.vue',
    'resources/js/components/ui/dialog/DialogClose.vue',
    'resources/js/components/ui/dialog/DialogContent.vue',
    'resources/js/components/ui/dialog/DialogDescription.vue',
    'resources/js/components/ui/dialog/DialogFooter.vue',
    'resources/js/components/ui/dialog/DialogHeader.vue',
    'resources/js/components/ui/dialog/DialogOverlay.vue',
    'resources/js/components/ui/dialog/DialogTitle.vue',
    'resources/js/components/ui/dialog/DialogTrigger.vue',
];

const PALETTE =
    'red|amber|green|blue|slate|gray|zinc|neutral|stone|orange|yellow|lime|emerald|teal|cyan|sky|indigo|violet|purple|fuchsia|pink|rose';
const PREFIXES =
    'bg|text|border(?:-[trblxyse])?|ring|fill|stroke|from|to|via|divide|shadow|outline|decoration|accent|caret|placeholder';
// Hex colour: not an HTML entity (&#128;), not part of a word, not an anchor (href="#add").
const PATTERN = new RegExp(
    String.raw`(?<![&\w])(?<!href=["'])#[0-9a-f]{3,8}\b|(?:rgb|rgba|hsl|hsla|oklch)\(|-\[[0-9.]+(?:px|rem)\]|\/\[0?\.[0-9]+\]|\b(?:${PREFIXES})-(?:${PALETTE})-[0-9]+|\b(?:${PREFIXES})-(?:white|black)\b|\bdark:`,
    'gi',
);

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const args = process.argv.slice(2);
const files = args.length > 0 ? args : FILES;
let hits = 0;

for (const file of files) {
    let source;
    try {
        source = readFileSync(resolve(root, file), 'utf8');
    } catch {
        console.error(`Brak pliku: ${file}`);
        process.exit(2);
    }
    const lines = source.split('\n');
    lines.forEach((line, index) => {
        for (const match of line.matchAll(PATTERN)) {
            hits += 1;
            // Pokaż całą klasę/token zawierający trafienie (np. text-[11px]).
            const start = line.lastIndexOf(' ', match.index) + 1;
            const end = line.indexOf(' ', match.index + match[0].length);
            const token = line
                .slice(start, end === -1 ? undefined : end)
                .replace(/^["'`]|["'`>]+$/g, '');
            console.log(`${file}:${index + 1}: ${token}`);
        }
    });
}

if (hits > 0) {
    console.log(
        `\nZnaleziono literały (${hits}): użyj tokenu z resources/css/app.css lub klasy komponentu — zob. context/foundation/design-system.md.`,
    );
    process.exit(1);
}
