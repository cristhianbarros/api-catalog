<?php

use App\Events\OrderPlaced;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use function Pest\Laravel\actingAs;

it('dispatches OrderPlaced on successful checkout', function () {
    Event::fake();

    $user = User::factory()->create();
    $product = Product::factory()
        ->create([
            'stock' => 3,
            'price_cents' => 1500,
        ]);

    // add 2 units (payload en el cuerpo, no en la url)
    actingAs($user)
        ->postJson(route('carts-items.add'), ['product_id' => $product->id, 'qty' => 2])
        ->assertCreated();

    // checkout OK
    actingAs($user)
        ->postJson(route('checkout'))
        ->assertCreated();

    // assert del evento
    Event::assertDispatched(OrderPlaced::class, function (OrderPlaced $e) use ($user) {
        return $e->order->user_id === $user->id
        && $e->order->items()->count() === 1
        && $e->order->total_cents > 0;
    });

});
