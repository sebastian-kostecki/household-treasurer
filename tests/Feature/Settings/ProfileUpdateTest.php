<?php

namespace Tests\Feature\Settings;

use App\Models\PlannedPurchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('profile.edit'));

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'))
            ->assertInertiaFlash('toast.message', 'Profil zapisany.');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'));

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete(route('profile.destroy'), [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    /**
     * The danger zone says all data goes with the login, while some foreign keys
     * between that data are restrictOnDelete.
     */
    public function test_deleting_the_user_removes_all_their_data()
    {
        $rowsPerTable = fn (): array => collect(Schema::getTableListing(schemaQualified: false))
            ->mapWithKeys(fn (string $table): array => [$table => DB::table($table)->count()])
            ->all();
        $before = $rowsPerTable();

        $user = User::factory()->create();
        $this->artisan('demo:seed-household', ['user' => $user->email])->assertSuccessful();

        foreach (['accounts', 'term_deposits', 'budgets', 'financial_operations', 'own_transfers', 'capital_movements'] as $table) {
            $this->assertDatabaseHas($table, ['user_id' => $user->id]);
        }

        PlannedPurchase::factory()->for($user)->create();

        $this->actingAs($user)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertSessionHasNoErrors();

        $this->assertSame($before, $rowsPerTable());
    }

    public function test_correct_password_must_be_provided_to_delete_account()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('profile.edit'))
            ->delete(route('profile.destroy'), [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrors(['password' => 'Podane hasło jest nieprawidłowe.'])
            ->assertRedirect(route('profile.edit'));

        $this->assertNotNull($user->fresh());
    }
}
