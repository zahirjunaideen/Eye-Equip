<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItemPrescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_item_id',
        'side',
        'sph',
        'cyl',
        'axis',
        'add_value',
        'prism',
        'qty',
        'stock',
        'pd',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}