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
                'sale' => $shoe->sale,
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
            'sale' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);
        $validated['sale'] = $request->boolean('sale');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('shoes', 'public');
        }

        $shoe = Shoe::create($validated);
        $shoe->image_url = $shoe->image ? asset('storage/' . $shoe->image) : null;
        return response()->json($shoe, 201);
    }

    public function show(Shoe $shoe)
    {
        $shoe->image_url = $shoe->image ? asset('storage/' . $shoe->image) : null;
        return response()->json($shoe);
    }

    public function update(Request $request, Shoe $shoe)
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
            if ($shoe->image && Storage::disk('public')->exists($shoe->image)) {
                Storage::disk('public')->delete($shoe->image);
            }
            $validated['image'] = $request->file('image')->store('shoes', 'public');
        }

        $shoe->update($validated);
        $shoe->image_url = $shoe->image ? asset('storage/' . $shoe->image) : null;
        return response()->json($shoe);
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
