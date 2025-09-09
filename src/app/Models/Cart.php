<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, CartItem> $items
 */
class Cart extends Model
{
    protected $fillable = ['user_id', 'status'];

    /**
     * @return HasMany<CartItem, Cart>
     */
    public function items(): HasMany
    {
        /** @var HasMany<CartItem, Cart> $relation */
        $relation = $this->hasMany(CartItem::class);

        return $relation;
    }

    public function totalCents(): int
    {
        return (int) $this->items->sum(
            fn (CartItem $i): int => (int) ($i->qty * $i->unit_price_cents)
        );

    }
}
