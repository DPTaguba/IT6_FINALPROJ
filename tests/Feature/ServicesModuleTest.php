<?php

use App\Models\Service;
use App\Models\User;

it('renders the services index for authenticated users', function () {
    $user = User::factory()->create();
    Service::create([
        'name' => 'Brake Replacement',
        'description' => 'Replace worn brake pads.',
        'price' => 1500,
        'duration_minutes' => 90,
        'category' => 'Repair',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('services.index'));

    $response->assertOk();
    $response->assertSee('Brake Replacement');
});

it('stores a new service', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('services.store'), [
            'name' => 'Oil Change',
            'description' => 'Engine oil and filter replacement.',
            'price' => 850.50,
            'duration_minutes' => 45,
            'category' => 'Maintenance',
        ]);

    $response->assertRedirect(route('services.index'));

    $this->assertDatabaseHas('services', [
        'name' => 'Oil Change',
        'category' => 'Maintenance',
    ]);
});
