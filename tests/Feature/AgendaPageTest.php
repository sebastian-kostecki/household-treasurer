<?php

use App\Enums\Rhythm;
use App\Models\Budget;
use App\Models\BudgetLine;
use App\Models\Category;
use App\Models\PlannedPurchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\DecemberFixedCharges;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo('2026-12-10 10:00:00');
});

test('guests are redirected from the Agenda to the login page', function () {
    $this->get(route('agenda'))->assertRedirect(route('login'));
});

test('the approved December has the hand-counted total of 1 337,87 in two groups', function () {
    [$user, , $lines] = DecemberFixedCharges::create();

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('year', 2026)
            ->where('month', 12)
            ->where('budget_phase', 'execution')
            ->where('agenda.state', 'approved')
            ->where('agenda.to_pay_minor_units', 133_787)
            ->where('agenda.to_pay', fn ($items) => collect($items)->pluck('name')->all() === [
                'Czynsz', 'Ubezpieczenia na życie', 'Zajęcia pozalekcyjne', 'Telefony', 'Internet', 'Streaming',
            ])
            ->where('agenda.paid', fn ($items) => collect($items)->pluck('name')->all() === ['Kredyt', 'Czesne'])
            ->has('agenda.paid.0', fn (Assert $item) => $item
                ->where('category_id', $lines['Kredyt']->category_id)
                ->where('name', 'Kredyt')
                ->where('icon', $lines['Kredyt']->category->icon)
                ->where('color', $lines['Kredyt']->category->color)
                ->where('is_archived', false)
                ->where('plan_minor_units', 155_966)
                ->where('paid_minor_units', 155_966)
                ->where('to_pay_minor_units', 0)
                ->where('has_operations', true)));
});

test('the groups keep the Month Plan order, not the order of creation, name or amount', function () {
    [$user, $budget, , $plan] = DecemberFixedCharges::create();
    $first = BudgetLine::factory()->for($budget)->fixedCharge()->create(['name' => 'Żłobek', 'sort_order' => 1]);
    DecemberFixedCharges::plan($plan, $first, 100);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('agenda.to_pay.0.name', 'Żłobek')
            ->where('agenda.to_pay.1.name', 'Czynsz'));
});

test('a partly paid Fixed Charge stays to pay with what is left', function () {
    [$user, $budget, $lines] = DecemberFixedCharges::create();
    DecemberFixedCharges::pay($user, $budget, $lines['Ubezpieczenia na życie'], '2026-12-05', 5_695);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('agenda.to_pay_minor_units', 128_092)
            ->where('agenda.to_pay.1.name', 'Ubezpieczenia na życie')
            ->where('agenda.to_pay.1.plan_minor_units', 13_514)
            ->where('agenda.to_pay.1.paid_minor_units', 5_695)
            ->where('agenda.to_pay.1.to_pay_minor_units', 7_819)
            ->where('agenda.to_pay.1.has_operations', true));
});

test('a month without an approved plan reads the lowered Proposal', function () {
    [$user, $budget, $lines] = DecemberFixedCharges::create();
    $budget->monthPlans()->where('month', 12)->sole()->delete();
    DecemberFixedCharges::pay($user, $budget, $lines['Ubezpieczenia na życie'], '2026-11-05', 5_695);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('agenda.state', 'proposal')
            ->where('agenda.to_pay_minor_units', 125_968)
            ->where('agenda.to_pay.1.name', 'Ubezpieczenia na życie')
            ->where('agenda.to_pay.1.plan_minor_units', 5_695)
            ->where('agenda.to_pay.1.to_pay_minor_units', 5_695));
});

test('the selected Budget year of the session does not change the Agenda', function () {
    [$user] = DecemberFixedCharges::create();
    Budget::factory()->for($user)->execution()->create(['year' => 2025]);

    $this->actingAs($user)
        ->withSession(['budget_year' => 2025])
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('year', 2026)
            ->where('agenda.to_pay_minor_units', 133_787));
});

test('the Agenda still reads December a second before the Polish midnight', function () {
    [$user] = DecemberFixedCharges::create();
    $this->travelTo('2026-12-31 22:59:59');

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('year', 2026)
            ->where('month', 12)
            ->where('agenda.to_pay_minor_units', 133_787));
});

test('from the Polish midnight the Agenda reads January of the next year', function () {
    [$user] = DecemberFixedCharges::create();
    $this->travelTo('2026-12-31 23:00:00');

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('year', 2027)
            ->where('month', 1)
            ->where('budget_phase', null)
            ->where('agenda', null));
});

test('a draft Budget has no Agenda reading', function () {
    $user = User::factory()->create();
    Budget::factory()->for($user)->create(['year' => 2026]);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('budget_phase', 'draft')
            ->where('agenda', null));
});

test('a year without a Budget has no Agenda reading', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('budget_phase', null)
            ->where('agenda', null));
});

test('the Fixed Charges of another user are never listed', function () {
    // The other Budget is created first, so a lookup by year alone would find it.
    [, $otherBudget] = DecemberFixedCharges::create();
    $otherLine = BudgetLine::factory()->for($otherBudget)->fixedCharge()->create(['name' => 'Cudza opłata']);
    DecemberFixedCharges::plan($otherBudget->monthPlans()->sole(), $otherLine, 9_900);
    [$user] = DecemberFixedCharges::create();

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Agenda')
            ->where('agenda.to_pay_minor_units', 133_787)
            ->has('agenda.to_pay', 6)
            ->has('agenda.paid', 2));
});

function purchaseOf(User $user, string $description, int $amount, int $year, int $month, array $attributes = []): PlannedPurchase
{
    return PlannedPurchase::factory()->inMonth($year, $month)->create([
        'user_id' => $user->id,
        'category_id' => Category::factory()->expense()->create(['user_id' => $user->id])->id,
        'description' => $description,
        'amount_minor_units' => $amount,
        ...$attributes,
    ]);
}

test('an approximate purchase sits beside the Fixed Charges and makes the total approximate', function () {
    [$user] = DecemberFixedCharges::create();
    $grill = purchaseOf($user, 'Grill', 60_000, 2026, 12, ['is_approximate' => true]);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('agenda.to_pay_minor_units', 133_787)
            ->where('purchases.total_minor_units', 60_000)
            ->where('purchases.total_is_approximate', true)
            ->where('purchases.current_budget_missing', false)
            ->where('purchases.overdue', [])
            ->where('purchases.later', [])
            ->has('purchases.current', 1)
            ->has('purchases.current.0', fn (Assert $item) => $item
                ->where('id', $grill->id)
                ->where('description', 'Grill')
                ->where('year', 2026)
                ->where('month', 12)
                ->where('category_id', $grill->category_id)
                ->where('name', $grill->category->name)
                ->where('icon', $grill->category->icon)
                ->where('color', $grill->category->color)
                ->where('is_archived', false)
                ->where('amount_minor_units', 60_000)
                ->where('is_approximate', true)
                ->where('needs_other_category', false)));
});

test('an exact purchase alone gives an exact total', function () {
    $user = User::factory()->create();
    purchaseOf($user, 'Pralka', 250_000, 2026, 12);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('purchases.total_minor_units', 250_000)
            ->where('purchases.total_is_approximate', false));
});

test('the current month sums only its purchases and orders them by creation then id', function () {
    $user = User::factory()->create();
    $second = purchaseOf($user, 'Drugi', 10_000, 2026, 12, ['created_at' => '2026-12-02 10:00:00']);
    $firstA = purchaseOf($user, 'Pierwszy A', 20_000, 2026, 12, ['created_at' => '2026-12-01 10:00:00']);
    $firstB = purchaseOf($user, 'Pierwszy B', 5_000, 2026, 12, ['created_at' => '2026-12-01 10:00:00']);
    purchaseOf($user, 'Styczeń', 99_900, 2027, 1);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('purchases.current', fn ($items) => collect($items)->pluck('id')->all() === [$firstA->id, $firstB->id, $second->id])
            ->where('purchases.total_minor_units', 35_000));
});

test('a bought purchase is left out', function () {
    $user = User::factory()->create();
    purchaseOf($user, 'Kupione', 12_300, 2026, 12, ['bought_on' => '2026-12-05']);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('purchases.current', [])
            ->where('purchases.total_minor_units', 0));
});

test('a later month is missing its budget while the year is a draft and not once it is in execution', function () {
    $user = User::factory()->create();
    Budget::factory()->for($user)->execution()->create(['year' => 2026]);
    Budget::factory()->for($user)->create(['year' => 2027]);
    purchaseOf($user, 'Pralka', 250_000, 2027, 6);
    purchaseOf($user, 'Lodówka', 300_000, 2027, 3);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('purchases.total_minor_units', 0)
            ->has('purchases.later', 2)
            ->where('purchases.later.0.month', 3)
            ->where('purchases.later.0.budget_missing', true)
            ->where('purchases.later.1.year', 2027)
            ->where('purchases.later.1.month', 6)
            ->where('purchases.later.1.budget_missing', true)
            ->where('purchases.later.1.items.0.description', 'Pralka'));

    Budget::query()->where('user_id', $user->id)->where('year', 2027)->update(['phase' => 'execution']);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('purchases.later.0.budget_missing', false)
            ->where('purchases.later.1.budget_missing', false));
});

test('an unbought purchase of an earlier month is overdue', function () {
    $user = User::factory()->create();
    purchaseOf($user, 'Grudzień', 40_000, 2026, 12);
    purchaseOf($user, 'Listopad', 15_000, 2026, 11);
    $this->travelTo('2027-01-02 10:00:00');

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('year', 2027)
            ->where('month', 1)
            ->where('purchases.overdue', fn ($items) => collect($items)->pluck('description')->all() === ['Listopad', 'Grudzień'])
            ->where('purchases.current', [])
            ->where('purchases.total_minor_units', 0));
});

test('a purchase whose Category became a Fixed Charge needs another Category and stays out of the total', function () {
    $user = User::factory()->create();
    $kept = purchaseOf($user, 'Grill', 60_000, 2026, 12);
    $fixed = purchaseOf($user, 'Abonament', 30_000, 2026, 12, ['is_approximate' => true]);
    $fixed->category->rhythms()->delete();
    $fixed->category->rhythms()->create(['start_year' => 2026, 'start_month' => 1, 'rhythm' => Rhythm::FixedCharge]);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('purchases.current', 2)
            ->where('purchases.current', fn ($items) => collect($items)->pluck('needs_other_category', 'id')->all() === [
                $kept->id => false,
                $fixed->id => true,
            ])
            ->where('purchases.total_minor_units', 60_000)
            ->where('purchases.total_is_approximate', false));
});

test('Irregular and archived Category purchases are listed and summed', function () {
    $user = User::factory()->create();
    $irregular = purchaseOf($user, 'Nieregularny', 10_000, 2026, 12);
    $irregular->category->rhythms()->delete();
    $irregular->category->rhythms()->create(['start_year' => 2026, 'start_month' => 1, 'rhythm' => Rhythm::Irregular]);
    $archived = purchaseOf($user, 'Zarchiwizowany', 5_500, 2026, 12);
    $archived->category->update(['archived_at' => now()]);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('purchases.current', 2)
            ->where('purchases.current.0.needs_other_category', false)
            ->where('purchases.current.1.is_archived', true)
            ->where('purchases.current.1.needs_other_category', false)
            ->where('purchases.total_minor_units', 15_500));
});

test('without a Budget in execution the agenda is null and the purchases still list', function () {
    $user = User::factory()->create();
    Budget::factory()->for($user)->create(['year' => 2026]);
    purchaseOf($user, 'Grill', 60_000, 2026, 12);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('agenda', null)
            ->where('purchases.current_budget_missing', true)
            ->has('purchases.current', 1)
            ->where('purchases.total_minor_units', 60_000));
});

test('the purchases of another user never appear', function () {
    $other = User::factory()->create();
    purchaseOf($other, 'Cudzy', 77_700, 2026, 12);
    purchaseOf($other, 'Cudzy później', 11_100, 2027, 5);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('purchases.overdue', [])
            ->where('purchases.current', [])
            ->where('purchases.later', [])
            ->where('purchases.total_minor_units', 0)
            ->where('purchase_categories', []));
});

test('the purchase categories are the active expense Categories without Fixed Charges in list order', function () {
    $user = User::factory()->create();
    $second = Category::factory()->expense()->create(['user_id' => $user->id, 'name' => 'Elektronika', 'sort_order' => 2]);
    $first = Category::factory()->expense()->create(['user_id' => $user->id, 'name' => 'Prezenty', 'sort_order' => 1]);
    $fixed = Category::factory()->expense()->create(['user_id' => $user->id, 'name' => 'Czynsz', 'sort_order' => 0]);
    $fixed->rhythms()->delete();
    $fixed->rhythms()->create(['start_year' => 2026, 'start_month' => 1, 'rhythm' => Rhythm::FixedCharge]);
    Category::factory()->income()->create(['user_id' => $user->id, 'name' => 'Pensja', 'sort_order' => 0]);
    Category::factory()->expense()->archived()->create(['user_id' => $user->id, 'name' => 'Stara', 'sort_order' => 0]);

    $this->actingAs($user)
        ->get(route('agenda'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('purchase_categories', 2)
            ->has('purchase_categories.0', fn (Assert $option) => $option
                ->where('id', $first->id)
                ->where('name', 'Prezenty')
                ->where('icon', $first->icon)
                ->where('color', $first->color)
                ->where('group', null))
            ->where('purchase_categories.1.id', $second->id));
});
