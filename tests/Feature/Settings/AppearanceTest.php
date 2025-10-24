<?php

declare(strict_types=1);

use App\Models\User;

test('appearance page is displayed', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->get('/settings/appearance');

    $response->assertOk();
    $response->assertSeeLivewire('settings.appearance');
});

test('appearance page shows theme options', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->get('/settings/appearance');

    $response->assertSee(__('Light'));
    $response->assertSee(__('Dark'));
    $response->assertSee(__('System'));
});

test('appearance page requires authentication', function () {
    $response = $this->get('/settings/appearance');

    $response->assertRedirect(route('login'));
});

test('appearance component renders correctly', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->get('/settings/appearance');

    $response->assertOk();
    $response->assertSee('Appearance');
    $response->assertSee('Update the appearance settings for your account');
});
