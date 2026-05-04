<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'mobile', 'address', 'profile_image', 'password', 'is_verified'
    ];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['is_verified' => 'boolean', 'password' => 'hashed'];

    // Relationships
    public function orders() { return $this->hasMany(Order::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function favourites() { return $this->belongsToMany(Product::class, 'favourites'); }
    public function reviews() { return $this->hasMany(Review::class); }
}
