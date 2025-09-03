<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bag;
use App\Models\Dress;
use App\Models\Shoe;
use App\Models\Accessory;

class NewArrivalController extends Controller
{
    public function index()
    {
        $bags = Bag::orderBy('created_at', 'desc')->take(5)->get()->map(function ($bag) {
            return [
                'id' => $bag->id,
                'name' => $bag->name,
                'description' => $bag->description,
                'price' => $bag->price,
                'image_url' => $bag->image ? asset('storage/' . $bag->image) : null,
                'category' => 'Bag',
                'created_at' => $bag->created_at,
            ];
        });

        $dresses = Dress::orderBy('created_at', 'desc')->take(5)->get()->map(function ($dress) {
            return [
                'id' => $dress->id,
                'name' => $dress->name,
                'description' => $dress->description,
                'price' => $dress->price,
                'image_url' => $dress->image ? asset('storage/' . $dress->image) : null,
                'category' => 'Dress',
                'created_at' => $dress->created_at,
            ];
        });

        $shoes = Shoe::orderBy('created_at', 'desc')->take(5)->get()->map(function ($shoe) {
            return [
                'id' => $shoe->id,
                'name' => $shoe->name,
                'description' => $shoe->description,
                'price' => $shoe->price,
                'image_url' => $shoe->image ? asset('storage/' . $shoe->image) : null,
                'category' => 'Shoe',
                'created_at' => $shoe->created_at,
            ];
        });

        $accessories = Accessory::orderBy('created_at', 'desc')->take(5)->get()->map(function ($accessory) {
            return [
                'id' => $accessory->id,
                'name' => $accessory->name,
                'description' => $accessory->description,
                'price' => $accessory->price,
                'image_url' => $accessory->image ? asset('storage/' . $accessory->image) : null,
                'category' => 'Accessory',
                'created_at' => $accessory->created_at,
            ];
        });


        $all = $bags->merge($dresses)->merge($shoes)->merge($accessories);
        $sorted = $all->sortByDesc('created_at')->values();

        return response()->json($sorted);
    }
}
