<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('settings overview page is displayed', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('settings/index'),
        );
});

test('users cannot open another users settings resource', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings.profile.edit', $otherUser))
        ->assertNotFound();
});
