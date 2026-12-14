<?php

use App\Models\MonthPlanItem;
use App\Models\PlannedPurchase;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * planned-purchase-list migration (ADR-0118). PostgreSQL only, as the CHECK constraints
 * and the refusing `down()` are what is under test (.ai/rules/migrations.md). Only this
 * migration is rolled back.
 */
uses(RefreshDatabase::class);

beforeEach(function (): void {
    if (DB::getDriverName() !== 'pgsql') {
        $this->markTestSkipped('The planned_purchases migration is tested on PostgreSQL only.');
    }
});

function plannedPurchaseMigrationArtisan(string $command): void
{
    Artisan::call($command, [
        '--path' => [database_path('migrations/2026_12_14_120000_add_planned_purchases.php')],
        '--realpath' => true,
        '--force' => true,
    ]);
}

it('refuses to roll back while a purchase exists and changes nothing', function (): void {
    $purchase = PlannedPurchase::factory()->create();
    $item = MonthPlanItem::factory()->create(['purchase_part_minor_units' => 600]);

    expect(fn () => plannedPurchaseMigrationArtisan('migrate:rollback'))
        ->toThrow(RuntimeException::class, '1 Planned Purchase(s) exist');

    expect(Schema::hasTable('planned_purchases'))->toBeTrue()
        ->and(PlannedPurchase::query()->whereKey($purchase->id)->exists())->toBeTrue()
        ->and(Schema::hasColumn('month_plan_items', 'purchase_part_minor_units'))->toBeTrue()
        ->and($item->fresh()->purchase_part_minor_units)->toBe(600);
});

it('drops the table and the part column without a purchase, keeps the item amounts and runs up again', function (): void {
    $item = MonthPlanItem::factory()->create([
        'approved_amount_minor_units' => 100_000,
        'current_amount_minor_units' => 90_000,
        'purchase_part_minor_units' => 600,
    ]);

    plannedPurchaseMigrationArtisan('migrate:rollback');

    $row = DB::table('month_plan_items')->where('id', $item->id)->first();

    expect(Schema::hasTable('planned_purchases'))->toBeFalse()
        ->and(Schema::hasColumn('month_plan_items', 'purchase_part_minor_units'))->toBeFalse()
        ->and($row->approved_amount_minor_units)->toBe(100_000)
        ->and($row->current_amount_minor_units)->toBe(90_000);

    plannedPurchaseMigrationArtisan('migrate');

    expect(Schema::hasTable('planned_purchases'))->toBeTrue()
        ->and($item->fresh()->purchase_part_minor_units)->toBe(0);
});

it('rejects a row that breaks a check constraint', function (array $invalid, string $constraint): void {
    $purchase = PlannedPurchase::factory()->create();

    expect(fn () => DB::table('planned_purchases')->where('id', $purchase->id)->update($invalid))
        ->toThrow(QueryException::class, $constraint);
})->with([
    'amount 0' => [['amount_minor_units' => 0], 'planned_purchases_amount_check'],
    'month 13' => [['month' => 13], 'planned_purchases_month_check'],
    'half-set in-plan fields' => [['in_plan_year' => 2027, 'in_plan_month' => 6], 'planned_purchases_in_plan_check'],
]);
