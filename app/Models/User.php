<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasRoles, Notifiable;


    protected $guard_name = 'sanctum';

    protected $fillable = ['name','email','password'];
    protected $hidden = ['password','remember_token'];

    public function customer() {
        return $this->hasOne(Customer::class);
    }
    
}
