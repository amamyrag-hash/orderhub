<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use HasFactory;
    protected $fillable = ['name' , 'email' , 'phone' , 'address'];

    protected $hidden = ['password' , 'remember_token'];// وقتی مدل به جیسون تبدیل شد رمز را نشان نده

    protected function casts(){
        return ['password'=>'hashed'];
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isAdmin():bool
    {
        return $this->role === 'admin';
    }
    
}
