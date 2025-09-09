<?php

namespace App\Http\Controllers;

use App\Events\OrderPlaced;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $cart = Cart::where('user_id', $request->user()?->id)
            ->where('status', 'open')
            ->with('items')
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            // Carrito inexistente o vacío => no se puede hacer checkout
            abort(422, 'Empty cart');
        }

        $order = DB::transaction(function () use ($cart): Order {
            $order = Order::create([
                'user_id' => $cart->user_id,
                'number' => Str::ulid(),
                'total_cents' => $cart->totalCents(),
                'currency' => 'USD',
            ]);

            foreach ($cart->items as $i) {
                $order->items()->create([
                    'product_id' => $i->product_id,
                    'qty' => $i->qty,
                    'unit_price_cents' => $i->unit_price_cents,
                ]);
            }

            $cart->update(['status' => 'checked_out']);

            return $order;
        });

        OrderPlaced::dispatch($order);

        return response()->json(['order_number' => $order->number], 201);
    }
}
