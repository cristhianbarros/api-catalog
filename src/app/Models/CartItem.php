<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = ['cart_id', 'product_id', 'qty', 'unit_price_cents'];

    /**
     * @return BelongsTo<Product, CartItem>
     */
    public function product(): BelongsTo
    {
        /** @var BelongsTo<Product, CartItem> $relation */
        $relation = $this->belongsTo(Product::class);

        return $relation;
    }
}
