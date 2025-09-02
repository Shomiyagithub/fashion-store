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
                'sale' => $accessory->sale,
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
            'sale' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);
        $validated['sale'] = $request->boolean('sale');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('accessories', 'public');
        }

        $accessory = Accessory::create($validated);
        $accessory->image_url = $accessory->image ? asset('storage/' . $accessory->image) : null;
        return response()->json($accessory, 201);
    }

    public function show(Accessory $accessory)
    {
        $accessory->image_url = $accessory->image ? asset('storage/' . $accessory->image) : null;
        return response()->json($accessory);
    }

    public function update(Request $request, Accessory $accessory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'sale' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);
        $validated['sale'] = $request->boolean('sale');

        if ($request->hasFile('image')) {
            if ($accessory->image && Storage::disk('public')->exists($accessory->image)) {
                Storage::disk('public')->delete($accessory->image);
            }
            $validated['image'] = $request->file('image')->store('accessories', 'public');
        }

        $accessory->update($validated);
        $accessory->image_url = $accessory->image ? asset('storage/' . $accessory->image) : null;
        return response()->json($accessory);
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
