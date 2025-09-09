<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bag;
use App\Models\Shoe;
use App\Models\Dress;
use App\Models\Accessory;

class SaleController extends Controller
{
    public function index()
    {

        $bags = Bag::where('sale', true)->get()->map(fn($item) => [
            'id' => $item->id,
            'name' => $item->name,
            'price' => $item->price,
            'sale' => $item->sale,
            'image_url' => $item->image ? asset('storage/' . $item->image) : null,
        ]);

        $shoes = Shoe::where('sale', true)->get()->map(fn($item) => [
            'id' => $item->id,
            'name' => $item->name,
            'price' => $item->price,
            'sale' => $item->sale,
            'image_url' => $item->image ? asset('storage/' . $item->image) : null,
        ]);

        $dresses = Dress::where('sale', true)->get()->map(fn($item) => [
            'id' => $item->id,
            'name' => $item->name,
            'price' => $item->price,
            'sale' => $item->sale,
            'image_url' => $item->image ? asset('storage/' . $item->image) : null,
        ]);

        $accessories = Accessory::where('sale', true)->get()->map(fn($item) => [
            'id' => $item->id,
            'name' => $item->name,
            'price' => $item->price,
            'sale' => $item->sale,
            'image_url' => $item->image ? asset('storage/' . $item->image) : null,
        ]);

        $data = [];
        $data['bags'] = $bags;
        $data['shoes'] = $shoes;
        $data['dresses'] = $dresses;
        $data['accessories'] = $accessories;

        return response()->json($data);
    }
}
