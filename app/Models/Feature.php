<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'coating',
        'tint_color',
        'additional_info'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}