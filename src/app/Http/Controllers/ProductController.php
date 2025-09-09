<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $cursor = $request->has('cursor') ? (string) $request->query('cursor') : null;
        $key = 'products:page'.($cursor ?? 'first');

        return Cache::tags(['products'])->remember($key, 60, function () use ($cursor) {
            $paginator = Product::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->cursorPaginate(15, ['*'], 'cursor', $cursor);

            return ProductResource::collection($paginator);
        });
    }
}
