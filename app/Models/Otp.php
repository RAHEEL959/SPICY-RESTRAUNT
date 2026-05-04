<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Otp extends Model {
    public $timestamps = false; // Using custom created_at in migration
    protected $fillable = ['email', 'otp_code', 'created_at'];
}
