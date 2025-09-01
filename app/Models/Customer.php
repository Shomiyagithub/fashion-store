<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['user_id','contact_no','address','profile_photo','language'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}

