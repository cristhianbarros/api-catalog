<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['user_id', 'number', 'total_cents', 'currency'];

    /**
     * @return HasMany<OrderItem, Order>
     */
    public function items(): HasMany
    {
        /** @var HasMany<OrderItem, Order> $relation */
        $relation = $this->hasMany(OrderItem::class);

        return $relation;
    }
}
