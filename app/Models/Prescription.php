<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'side',
        'sph',
        'cyl',
        'axis',
        'add_value',
        'prism',
        'qty',
        'stock'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}