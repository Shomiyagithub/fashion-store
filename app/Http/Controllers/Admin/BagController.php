<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bag;
use Illuminate\Support\Facades\Storage;

class BagController extends Controller
{
    public function index()
    {
        $bags = Bag::all()->map(function ($bag) {
            return [
                'id' => $bag->id,
                'name' => $bag->name,
                'description' => $bag->description,
                'price' => $bag->price,
                'sale' => $bag->sale,
                'image_url' => $bag->image ? asset('storage/' . $bag->image) : null,
            ];
        });
        return response()->json($bags);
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
            $validated['image'] = $request->file('image')->store('bags', 'public');
        }

        $bag = Bag::create($validated);
        $bag->image_url = $bag->image ? asset('storage/' . $bag->image) : null;
        return response()->json($bag, 201);
    }

    public function show(Bag $bag)
    {
        $bag->image_url = $bag->image ? asset('storage/' . $bag->image) : null;
        return response()->json($bag);
    }

    public function update(Request $request, Bag $bag)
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
            if ($bag->image && Storage::disk('public')->exists($bag->image)) {
                Storage::disk('public')->delete($bag->image);
            }
            $validated['image'] = $request->file('image')->store('bags', 'public');
        }

        $bag->update($validated);
        $bag->image_url = $bag->image ? asset('storage/' . $bag->image) : null;
        return response()->json($bag);
    }

    public function destroy(Bag $bag)
    {
        if ($bag->image && Storage::disk('public')->exists($bag->image)) {
            Storage::disk('public')->delete($bag->image);
        }
        $bag->delete();
        return response()->noContent();
    }

  
}
