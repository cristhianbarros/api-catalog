<?php

use App\Mail\OrderConfirmationMail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use function Pest\Laravel\actingAs;

it('send the order confimation email on checkout', function () {
    config([
        'queue.default' => 'sync',
        'queue.connections.redis.driver' => 'sync',
    ]);
    Mail::fake();

    $user = User::factory()->create();
    $product = Product::factory()
        ->create([
            'stock' => 3,
            'price_cents' => 1500,
        ]);

    actingAs($user)
    ->postJson(route('carts-items.add'), ['product_id' => $product->id, 'qty' => 2])
    ->assertCreated();

    actingAs($user)
    ->postJson(route('checkout'))
    ->assertCreated();

    Mail::assertSent(OrderConfirmationMail::class, 1);
});
