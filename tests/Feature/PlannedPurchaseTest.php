<?php

use App\Enums\Rhythm;
use App\Models\Budget;
use App\Models\BudgetLine;
use App\Models\Category;
use App\Models\CategoryRhythm;
use App\Models\PlannedPurchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo('2026-12-03 10:00:00');
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function purchasePayload(Category $category, array $overrides = []): array
{
    return array_merge([
        'description' => 'Pralka',
        'year' => 2027,
        'month' => 6,
        'category_id' => $category->id,
        'amount_minor_units' => 250_000,
        'is_approximate' => true,
    ], $overrides);
}

function fixedChargeCategory(User $user): Category
{
    $category = Category::factory()->expense()->withoutRhythm()->create(['user_id' => $user->id]);
    CategoryRhythm::factory()->rhythm(Rhythm::FixedCharge)->starting(2026, 1)->create(['category_id' => $category->id]);

    return $category;
}

test('store creates a purchase and redirects to the Agenda with a toast', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('planned-purchases.store'), purchasePayload($category))
        ->assertRedirect(route('agenda'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Dodano zakup.']);

    $purchase = PlannedPurchase::query()->sole();
    expect($purchase->user_id)->toBe($user->id)
        ->and($purchase->description)->toBe('Pralka')
        ->and([$purchase->year, $purchase->month])->toBe([2027, 6])
        ->and($purchase->amount_minor_units)->toBe(250_000)
        ->and($purchase->is_approximate)->toBeTrue()
        ->and($purchase->category_id)->toBe($category->id)
        ->and($purchase->in_plan_year)->toBeNull()
        ->and($purchase->in_plan_amount_minor_units)->toBeNull()
        ->and($purchase->bought_on)->toBeNull()
        ->and($purchase->financial_operation_id)->toBeNull();
});

test('guests cannot store a purchase', function () {
    $this->post(route('planned-purchases.store'), [])->assertRedirect(route('login'));
});

test('the current month is accepted and the previous month is refused', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('planned-purchases.store'), purchasePayload($category, ['year' => 2026, 'month' => 12]))
        ->assertSessionHasNoErrors();

    $this->actingAs($user)
        ->post(route('planned-purchases.store'), purchasePayload($category, ['year' => 2026, 'month' => 11]))
        ->assertSessionHasErrors('month');

    expect(PlannedPurchase::query()->count())->toBe(1);
});

test('an income, a foreign, an archived and a Fixed Charge Category are each refused', function () {
    $user = User::factory()->create();
    $income = Category::factory()->income()->create(['user_id' => $user->id]);
    $foreign = Category::factory()->expense()->create();
    $archived = Category::factory()->expense()->archived()->create(['user_id' => $user->id]);
    $fixedCharge = fixedChargeCategory($user);

    foreach ([$income, $foreign, $archived, $fixedCharge] as $category) {
        $this->actingAs($user)
            ->post(route('planned-purchases.store'), purchasePayload($category))
            ->assertSessionHasErrors('category_id');
    }

    expect(PlannedPurchase::query()->count())->toBe(0);
});

test('a Fixed Charge Category is refused with the month plan hint', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('planned-purchases.store'), purchasePayload(fixedChargeCategory($user)))
        ->assertSessionHasErrors(['category_id' => 'Stała opłata nie przyjmuje zakupu — dopisz kwotę do planu miesiąca.']);
});

test('an amount of 0 is refused', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('planned-purchases.store'), purchasePayload($category, ['amount_minor_units' => 0]))
        ->assertSessionHasErrors('amount_minor_units');
});

test('an amount above the upper bound is refused', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('planned-purchases.store'), purchasePayload($category, ['amount_minor_units' => PlannedPurchase::MAX_AMOUNT_MINOR_UNITS + 1]))
        ->assertSessionHasErrors('amount_minor_units');
});

test('a year with a Budget in execution gets the missing line at plan 0 and a draft year gets none', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);
    $execution = Budget::factory()->execution()->create(['user_id' => $user->id, 'year' => 2027]);
    $draft = Budget::factory()->create(['user_id' => $user->id, 'year' => 2028]);

    $this->actingAs($user)
        ->post(route('planned-purchases.store'), purchasePayload($category, ['year' => 2028]))
        ->assertSessionHasNoErrors();

    expect(BudgetLine::query()->where('budget_id', $draft->id)->count())->toBe(0);

    $this->actingAs($user)
        ->post(route('planned-purchases.store'), purchasePayload($category, ['year' => 2027]))
        ->assertSessionHasNoErrors();

    $line = BudgetLine::query()->where('budget_id', $execution->id)->sole();
    expect($line->category_id)->toBe($category->id)
        ->and($line->planned_amount_minor_units)->toBe(0);
});

test('update moves an overdue purchase to January and refuses the unchanged December month with a new one in the past', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);
    $purchase = PlannedPurchase::factory()->inMonth(2026, 12)->create(['user_id' => $user->id, 'category_id' => $category->id]);

    $this->travelTo('2027-01-02 10:00:00');

    $this->actingAs($user)
        ->put(route('planned-purchases.update', $purchase), purchasePayload($category, ['year' => 2027, 'month' => 1, 'description' => 'Lodówka']))
        ->assertRedirect(route('agenda'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Zapisano zakup.']);

    expect($purchase->fresh())->year->toBe(2027)->month->toBe(1)->description->toBe('Lodówka');

    $this->actingAs($user)
        ->put(route('planned-purchases.update', $purchase), purchasePayload($category, ['year' => 2026, 'month' => 12]))
        ->assertSessionHasErrors('month');
});

test('update accepts the unchanged month of an overdue purchase', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);
    $purchase = PlannedPurchase::factory()->inMonth(2026, 12)->create(['user_id' => $user->id, 'category_id' => $category->id]);

    $this->travelTo('2027-01-02 10:00:00');

    $this->actingAs($user)
        ->put(route('planned-purchases.update', $purchase), purchasePayload($category, ['year' => 2026, 'month' => 12, 'amount_minor_units' => 99_900]))
        ->assertSessionHasNoErrors();

    expect($purchase->fresh()->amount_minor_units)->toBe(99_900);
});

test('update keeps an unchanged archived Category', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);
    $purchase = PlannedPurchase::factory()->inMonth(2027, 6)->create(['user_id' => $user->id, 'category_id' => $category->id]);
    $category->update(['archived_at' => now()]);

    $this->actingAs($user)
        ->put(route('planned-purchases.update', $purchase), purchasePayload($category, ['description' => 'Suszarka']))
        ->assertSessionHasNoErrors();

    expect($purchase->fresh()->description)->toBe('Suszarka');
});

test('update refuses another archived Category', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);
    $archived = Category::factory()->expense()->archived()->create(['user_id' => $user->id]);
    $purchase = PlannedPurchase::factory()->inMonth(2027, 6)->create(['user_id' => $user->id, 'category_id' => $category->id]);

    $this->actingAs($user)
        ->put(route('planned-purchases.update', $purchase), purchasePayload($archived))
        ->assertSessionHasErrors('category_id');
});

test('update refuses an unchanged Category that became a Fixed Charge', function () {
    $user = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $user->id]);
    $purchase = PlannedPurchase::factory()->inMonth(2027, 6)->create(['user_id' => $user->id, 'category_id' => $category->id]);
    CategoryRhythm::query()->where('category_id', $category->id)->delete();
    CategoryRhythm::factory()->rhythm(Rhythm::FixedCharge)->starting(2026, 12)->create(['category_id' => $category->id]);

    $this->actingAs($user)
        ->put(route('planned-purchases.update', $purchase), purchasePayload($category))
        ->assertSessionHasErrors('category_id');
});

test('delete removes the purchase', function () {
    $user = User::factory()->create();
    $purchase = PlannedPurchase::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->delete(route('planned-purchases.destroy', $purchase))
        ->assertRedirect(route('agenda'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Usunięto zakup.']);

    expect(PlannedPurchase::query()->count())->toBe(0);
});

test('another User gets 403 on update and delete', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $category = Category::factory()->expense()->create(['user_id' => $other->id]);
    $purchase = PlannedPurchase::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($other)
        ->put(route('planned-purchases.update', $purchase), purchasePayload($category))
        ->assertForbidden();

    $this->actingAs($other)
        ->delete(route('planned-purchases.destroy', $purchase))
        ->assertForbidden();

    expect($purchase->fresh())->not->toBeNull();
});
