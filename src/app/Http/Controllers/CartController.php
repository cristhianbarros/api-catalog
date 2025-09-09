<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Request $request): JsonResponse
    {
        /** @var array{product_id:int, qty:int} $data */
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $user_id = $request->user()?->id;
        $cart = Cart::firstOrCreate([
            'user_id' => $user_id,
            'status' => 'open',
        ]);

        DB::transaction(function () use ($cart, $data): void {
            $product = Product::query()
                ->whereKey($data['product_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            $qty = (int) $data['qty'];
            if ($product->stock < $qty) {
                abort(409, 'Insufficient stock');
            }

            $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
            $item->qty = ($item->exists ? (int) $item->qty : 0) + $qty;
            $item->unit_price_cents = $product->price_cents;
            $item->save();

            $product->decrement('stock', $data['qty']);
        });

        Cache::tags(['products'])->flush();

        return response()->json(['ok' => true, 'message' => 'product add successfully'], 201);
    }

    public function remove(Request $request, Product $product): Response
    {
        $cart = Cart::where('user_id', $request->user()?->id)
            ->where('status', 'open')
            ->first();

        if (! $cart) {
            abort(404, 'No open cart');
        }

        $item = $cart->items()->where('product_id', $product->id)->first();

        if (! $item) {
            // Item no estaba en el carrito: puedes crearlo como idempotentey responder 204
            return response()->noContent();
        }

        DB::transaction(function () use ($item, $product): void {
            $qty = (int) $item->qty;
            $item->delete();
            $product->increment('stock', $qty);
        });

        return response()->noContent();
    }
}
