<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shoe;
use Illuminate\Support\Facades\Storage;

class ShoeController extends Controller
{
    public function index()
    {
        $shoes = Shoe::all()->map(function ($shoe) {
            return [
                'id' => $shoe->id,
                'name' => $shoe->name,
                'description' => $shoe->description,
                'price' => $shoe->price,
                'image_url' => $shoe->image ? asset('storage/' . $shoe->image) : null,
            ];
        });

        return response()->json($shoes);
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
            $path = $request->file('image')->store('shoes', 'public');
            $validated['image'] = $path;
        }

        $shoe = Shoe::create($validated);

        return response()->json([
            'id' => $shoe->id,
            'name' => $shoe->name,
            'description' => $shoe->description,
            'price' => $shoe->price,
            'image_url' => $shoe->image ? asset('storage/' . $shoe->image) : null,
        ], 201);
    }

    public function show(Shoe $shoe)
    {
        return response()->json([
            'id' => $shoe->id,
            'name' => $shoe->name,
            'description' => $shoe->description,
            'price' => $shoe->price,
            'image_url' => $shoe->image ? asset('storage/' . $shoe->image) : null,
        ]);
    }

    public function update(Request $request, Shoe $shoe)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($shoe->image && Storage::disk('public')->exists($shoe->image)) {
                Storage::disk('public')->delete($shoe->image);
            }
            $path = $request->file('image')->store('shoes', 'public');
            $validated['image'] = $path;
        }

        $shoe->update($validated);

        return response()->json([
            'id' => $shoe->id,
            'name' => $shoe->name,
            'description' => $shoe->description,
            'price' => $shoe->price,
            'image_url' => $shoe->image ? asset('storage/' . $shoe->image) : null,
        ]);
    }

    public function destroy(Shoe $shoe)
    {
        if ($shoe->image && Storage::disk('public')->exists($shoe->image)) {
            Storage::disk('public')->delete($shoe->image);
        }
        $shoe->delete();
        return response()->noContent();
    }
}
