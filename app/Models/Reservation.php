<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model {
    protected $fillable = [
        'user_id', 'branch_id', 'table_id', 'res_date', 'res_time', 'total_guests', 'status'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function table() { return $this->belongsTo(Table::class); }
}
