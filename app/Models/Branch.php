<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model {
    protected $fillable = ['name', 'address', 'image'];

    public function tables() { return $this->hasMany(Table::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
}
