<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Authenticatable // این و باید بزاری
{
<<<<<<< HEAD
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'address'];
=======
    use HasApiTokens , HasFactory , Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'address', 'role'];

    protected $hidden = ['password', 'remember_token']; // وقتی مدل به جیسون تبدیل شد رمز را نشان نده

    protected function casts()
    {
        return ['password' => 'hashed'];
    }
>>>>>>> database

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
<<<<<<< HEAD
=======

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
>>>>>>> database
}
