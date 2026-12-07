<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'book_id', 'item_type', 'price', 'qty', 'subtotal',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function stationery(): BelongsTo
    {
        return $this->belongsTo(Stationery::class, 'book_id');
    }

    public function getProductAttribute(): Book|Stationery|null
    {
        return $this->item_type === 'stationery' ? $this->stationery : $this->book;
    }
}
