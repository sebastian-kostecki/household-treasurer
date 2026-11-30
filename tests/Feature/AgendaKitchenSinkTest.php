<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('guests are redirected to the login page', function () {
    $this->get(route('dev.ui.agenda'))->assertRedirect(route('login'));
});

test('the Agenda kitchen sink is not found outside the local environment', function () {
    $this->app['env'] = 'production';

    $this->actingAs(User::factory()->create())
        ->get(route('dev.ui.agenda'))
        ->assertNotFound();
});

test('the Agenda kitchen sink renders locally', function () {
    $this->app['env'] = 'local';

    $this->actingAs(User::factory()->create())
        ->get(route('dev.ui.agenda'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('dev/AgendaKitchenSink'));
});
