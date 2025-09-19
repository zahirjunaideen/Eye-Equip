<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LensInfo extends Model
{
    use HasFactory;

    // 🔧 THIS IS THE FIX 👇
    protected $table = 'lens_info';

    protected $fillable = [
        'order_id',
        'material',
        'lens_type',
        'lens_name'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}