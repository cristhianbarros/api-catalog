<?php

use App\Models\User;
use function Pest\Laravel\actingAs;

it('applies rate limiting to checkout (429 after threshold)', function () {
    $user = User::factory()->create();

    // cinco intentos "permitidos" (aún si devuelven 422 por carrito vacío)
    for ($i = 0; $i < 5; $i++) {
        actingAs($user)->postJson(route('checkout'))->assertStatus(422);
    }

    // el sexto cae por throttle (429)
    actingAs($user)->postJson(route('checkout'))->assertStatus(429);
});
