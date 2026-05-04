<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Table extends Model {
    protected $fillable = ['branch_id', 'table_number', 'capacity', 'type'];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
}
