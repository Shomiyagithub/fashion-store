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
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('bags', 'public');
            $validated['image'] = $path;
        }

        $bag = Bag::create($validated);

        return response()->json([
            'id' => $bag->id,
            'name' => $bag->name,
            'description' => $bag->description,
            'price' => $bag->price,
            'image_url' => $bag->image ? asset('storage/' . $bag->image) : null,
        ], 201);
    }

    public function show(Bag $bag)
    {
        return response()->json([
            'id' => $bag->id,
            'name' => $bag->name,
            'description' => $bag->description,
            'price' => $bag->price,
            'image_url' => $bag->image ? asset('storage/' . $bag->image) : null,
        ]);
    }

    public function update(Request $request, Bag $bag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($bag->image && Storage::disk('public')->exists($bag->image)) {
                Storage::disk('public')->delete($bag->image);
            }
            $path = $request->file('image')->store('bags', 'public');
            $validated['image'] = $path;
        }

        $bag->update($validated);

        return response()->json([
            'id' => $bag->id,
            'name' => $bag->name,
            'description' => $bag->description,
            'price' => $bag->price,
            'image_url' => $bag->image ? asset('storage/' . $bag->image) : null,
        ]);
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
