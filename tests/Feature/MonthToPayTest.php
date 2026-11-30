<?php

use App\Models\Budget;
use App\Models\BudgetLine;
use App\Support\AppDay;
use App\Support\MonthToPay;
use App\Support\MonthToSpend;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DecemberFixedCharges;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo('2026-12-10 10:00:00');
});

function monthToPayOf(Budget $budget, int $month = 12): ?MonthToPay
{
    return MonthToPay::of(MonthToSpend::forMonth($budget->fresh(), $month, AppDay::today()));
}

/**
 * @return array<string, array{plan: int, paid: int, to_pay: int, is_paid: bool, has_operations: bool}> by Category name, in order
 */
function toPayRows(MonthToPay $monthToPay): array
{
    $rows = [];

    foreach ($monthToPay->items() as $item) {
        $rows[$item['line']->category->name] = [
            'plan' => $item['plan_minor_units'],
            'paid' => $item['paid_minor_units'],
            'to_pay' => $item['to_pay_minor_units'],
            'is_paid' => $item['is_paid'],
            'has_operations' => $item['has_operations'],
        ];
    }

    return $rows;
}

test('the December Fixed Charges have the hand-counted total of 1 337,87', function () {
    [, $budget] = DecemberFixedCharges::create();

    $monthToPay = monthToPayOf($budget);
    $rows = toPayRows($monthToPay);

    expect($monthToPay->state)->toBe('approved')
        ->and($monthToPay->totalMinorUnits())->toBe(133_787)
        ->and(array_keys($rows))->toBe([
            'Kredyt', 'Czesne', 'Czynsz', 'Ubezpieczenia na życie', 'Zajęcia pozalekcyjne', 'Telefony', 'Internet', 'Streaming',
        ])
        ->and($rows['Kredyt'])->toBe(['plan' => 155_966, 'paid' => 155_966, 'to_pay' => 0, 'is_paid' => true, 'has_operations' => true])
        ->and($rows['Czynsz'])->toBe(['plan' => 92_307, 'paid' => 0, 'to_pay' => 92_307, 'is_paid' => false, 'has_operations' => false]);
});

test('a partly paid Fixed Charge lowers the total by what was paid', function () {
    [$user, $budget, $lines] = DecemberFixedCharges::create();
    DecemberFixedCharges::pay($user, $budget, $lines['Ubezpieczenia na życie'], '2026-12-05', 5_695);

    $monthToPay = monthToPayOf($budget);

    expect($monthToPay->totalMinorUnits())->toBe(128_092)
        ->and(toPayRows($monthToPay)['Ubezpieczenia na życie'])
        ->toBe(['plan' => 13_514, 'paid' => 5_695, 'to_pay' => 7_819, 'is_paid' => false, 'has_operations' => true]);
});

test('a charge refunded to zero has operations although nothing is paid', function () {
    [$user, $budget, $lines] = DecemberFixedCharges::create();
    DecemberFixedCharges::pay($user, $budget, $lines['Czynsz'], '2026-12-03', 92_307);
    DecemberFixedCharges::pay($user, $budget, $lines['Czynsz'], '2026-12-04', -92_307);

    expect(toPayRows(monthToPayOf($budget))['Czynsz'])
        ->toBe(['plan' => 92_307, 'paid' => 0, 'to_pay' => 92_307, 'is_paid' => false, 'has_operations' => true]);
});

test('a lowered Proposal reads a payment of the previous amount as paid', function () {
    [$user, $budget, $lines] = DecemberFixedCharges::create();
    $budget->monthPlans()->where('month', 12)->sole()->delete();
    DecemberFixedCharges::pay($user, $budget, $lines['Ubezpieczenia na życie'], '2026-11-05', 5_695);
    DecemberFixedCharges::pay($user, $budget, $lines['Ubezpieczenia na życie'], '2026-12-05', 5_695);

    $monthToPay = monthToPayOf($budget);

    expect($monthToPay->state)->toBe('proposal')
        ->and(toPayRows($monthToPay)['Ubezpieczenia na życie'])
        ->toBe(['plan' => 5_695, 'paid' => 5_695, 'to_pay' => 0, 'is_paid' => true, 'has_operations' => true]);
});

test('an archived Fixed Charge with operations in the month is listed', function () {
    [$user, $budget] = DecemberFixedCharges::create();
    $archived = BudgetLine::factory()->for($budget)->fixedCharge()->create([
        'name' => 'Stary abonament', 'sort_order' => 20, 'planned_amount_minor_units' => 0, 'archived_at' => '2026-05-01',
    ]);
    DecemberFixedCharges::pay($user, $budget, $archived, '2026-12-03', 2_000);

    $monthToPay = monthToPayOf($budget);

    expect(toPayRows($monthToPay)['Stary abonament'])
        ->toBe(['plan' => 0, 'paid' => 2_000, 'to_pay' => 0, 'is_paid' => true, 'has_operations' => true])
        ->and($monthToPay->totalMinorUnits())->toBe(133_787);
});

test('income, Running expenses and charges without a state are not listed', function () {
    [$user, $budget, , $plan] = DecemberFixedCharges::create();
    $salary = BudgetLine::factory()->for($budget)->income()->create(['name' => 'Pensja']);
    $food = BudgetLine::factory()->for($budget)->expense()->create(['name' => 'Jedzenie']);
    $unused = BudgetLine::factory()->for($budget)->fixedCharge()->create(['name' => 'Bez planu']);
    $refunded = BudgetLine::factory()->for($budget)->fixedCharge()->create(['name' => 'Tylko zwrot']);
    DecemberFixedCharges::plan($plan, $salary, 800_000);
    DecemberFixedCharges::plan($plan, $food, 150_000);
    DecemberFixedCharges::plan($plan, $unused, 0);
    DecemberFixedCharges::plan($plan, $refunded, 0);
    DecemberFixedCharges::pay($user, $budget, $refunded, '2026-12-03', -1_000);

    $monthToPay = monthToPayOf($budget);

    expect($monthToPay->items())->toHaveCount(8)
        ->and(toPayRows($monthToPay))->not->toHaveKey('Pensja')
        ->not->toHaveKey('Jedzenie')
        ->not->toHaveKey('Bez planu')
        ->not->toHaveKey('Tylko zwrot')
        ->and($monthToPay->totalMinorUnits())->toBe(133_787);
});

test('a past month without an approved plan has no reading', function () {
    [, $budget] = DecemberFixedCharges::create();

    expect(monthToPayOf($budget, 3))->toBeNull();
});
