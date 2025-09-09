<?php

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;

it('compute totalCents in Cart from items', function () {
    $user = User::factory()->create();
    $cart = Cart::create(['user_id' => (int) $user->id, 'status' => 'open']);

    $p1 = Product::factory()->create(['price_cents' => 1000, 'stock' => 10]);
    $p2 = Product::factory()->create(['price_cents' => 2500, 'stock' => 10]);

    $cart->items()->create(['product_id' => $p1->id, 'qty' => 2, 'unit_price_cents' => 1000]);
    $cart->items()->create(['product_id' => $p2->id, 'qty' => 1, 'unit_price_cents' => 2500]);

    expect($cart->totalCents())->toBe(4500);
});

it('persists order with items and exposes relation', function () {
    $user = User::factory()->create();
    $order = Order::create([
        'user_id' => $user->id,
        'number' => Str::ulid(),
        'total_cents' => 3000,
        'currency' => 'USD',
    ]);

    $p = Product::factory()->create(['price_cents' => 1500, 'stock' => 5]);
    $order->items()->create(['product_id' => $p->id, 'qty' => 2, 'unit_price_cents' => 1500]);

    $item = $order->items()->firstOrFail();
    $this->assertSame($item->product_id, $p->id);
});
