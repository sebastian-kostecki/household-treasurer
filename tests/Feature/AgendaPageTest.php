<?php

use App\Models\Budget;
use App\Models\BudgetLine;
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
