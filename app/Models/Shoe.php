<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shoe extends Model
{
    use HasFactory;

    protected $fillable =  ['name', 'description', 'price', 'sale', 'image'];

     protected $casts = [
        'sale' => 'boolean',
    ];

    public function reviews()  {
        return $this->morphMany(Review::class, 'reviewable');
    }
}
