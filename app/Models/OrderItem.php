<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'lens_type',
        'material',
        'lens_name',
        'order_number',
        'optician_ref_no',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(OrderItemPrescription::class);
    }

    public function feature()
    {
        return $this->hasOne(OrderItemFeature::class);
    }
}