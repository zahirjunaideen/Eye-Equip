<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItemFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_item_id',
        'coating',
        'tint_color',
        'additional_info',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}