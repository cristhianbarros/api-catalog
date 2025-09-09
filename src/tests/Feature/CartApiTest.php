<?php

use App\Models\Product;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('adds an item to cart and decremnts stock', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 10, 'price_cents' => 1200]);

    actingAs($user)
        ->postJson(route('carts-items.add', ['product_id' => $product->id, 'qty' => 2]))
        ->assertCreated();

    $product->refresh();
    expect($product->stock)->toBe(8);
});

it('returns 409 when qty exceeds stock', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 1, 'price_cents' => 1200]);

    actingAs($user)
        ->postJson(route('carts-items.add', ['product_id' => $product->id, 'qty' => 3]))
        ->assertStatus(409);
});

it('removes an item  and restores stock', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 5, 'price_cents' => 1200]);

    // add 2 units
    actingAs($user)
        ->postJson(route('carts-items.add', ['product_id' => $product->id, 'qty' => 2]))
        ->assertCreated();

    // remove
    actingAs($user)
        ->deleteJson(route('carts-items.delete', ['product' => $product->id]))
        ->assertNoContent();

    $product->refresh();
    expect($product->stock)->toBe(5);
});
