<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'optical_name',
        'branch',
        'order_date',
        'order_number',
        'optical_ref_no',
        'patient_name',
        'balance_lab',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lensInfo()
    {
        return $this->hasOne(LensInfo::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function feature()
    {
        return $this->hasOne(Feature::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}