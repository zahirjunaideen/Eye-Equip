<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PasswordChangeOtp extends Model
{
    protected $fillable = ['user_id', 'otp', 'new_password', 'expires_at'];
    protected $dates = ['expires_at'];
}