<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Accessory;
use Illuminate\Support\Facades\Storage;

class AccessoryController extends Controller
{
    public function index()
    {
        $accessories = Accessory::all()->map(function ($accessory) {
            return [
                'id' => $accessory->id,
                'name' => $accessory->name,
                'description' => $accessory->description,
                'price' => $accessory->price,
                'image_url' => $accessory->image ? asset('storage/' . $accessory->image) : null,
            ];
        });

        return response()->json($accessories);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('accessories', 'public');
            $validated['image'] = $path;
        }

        $accessory = Accessory::create($validated);

        return response()->json([
            'id' => $accessory->id,
            'name' => $accessory->name,
            'description' => $accessory->description,
            'price' => $accessory->price,
            'image_url' => $accessory->image ? asset('storage/' . $accessory->image) : null,
        ], 201);
    }

    public function show(Accessory $accessory)
    {
        return response()->json([
            'id' => $accessory->id,
            'name' => $accessory->name,
            'description' => $accessory->description,
            'price' => $accessory->price,
            'image_url' => $accessory->image ? asset('storage/' . $accessory->image) : null,
        ]);
    }

    public function update(Request $request, Accessory $accessory)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
    ]);

    
    if ($request->hasFile('image')) {
        if ($accessory->image && Storage::disk('public')->exists($accessory->image)) {
            Storage::disk('public')->delete($accessory->image);
        }

        $path = $request->file('image')->store('accessories', 'public');
        $validated['image'] = $path;
    }

    $accessory->update($validated);

    return response()->json([
        'id' => $accessory->id,
        'name' => $accessory->name,
        'description' => $accessory->description,
        'price' => $accessory->price,
        'image_url' => $accessory->image ? asset('storage/' . $accessory->image) : null,
    ]);
}

    public function destroy(Accessory $accessory)
    {
        if ($accessory->image && Storage::disk('public')->exists($accessory->image)) {
            Storage::disk('public')->delete($accessory->image);
        }

        $accessory->delete();
        return response()->noContent();
    }
}
