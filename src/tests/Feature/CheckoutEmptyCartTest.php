<?php

use App\Models\User;
use function Pest\Laravel\actingAs;

it('cannot checkout an empty cart(422)', function () {
    config(['queue.default' => 'sync']);
    $user = User::factory()->create();

    actingAs($user)
        ->postJson(route('checkout'))
        ->assertStatus(422)
        ->assertSee('Empty cart');
});
