<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DressController extends Controller
{
    public function index()
    {
        $dresses = Dress::all()->map(function ($dress) {
            return [
                'id' => $dress->id,
                'name' => $dress->name,
                'description' => $dress->description,
                'price' => $dress->price,
                'size' => $dress->size,
                'color' => $dress->color,
                'sale' => $dress->sale,
                'image_url' => $dress->image ? asset('storage/' . $dress->image) : null,
            ];
        });
        return response()->json($dresses);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'size' => 'required|string',
            'color' => 'required|string',
            'sale' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);
        $validated['sale'] = $request->boolean('sale');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('dresses', 'public');
        }

        $dress = Dress::create($validated);
        $dress->image_url = $dress->image ? asset('storage/' . $dress->image) : null;
        return response()->json($dress, 201);
    }

    public function show(Dress $dress)
    {
        $dress->image_url = $dress->image ? asset('storage/' . $dress->image) : null;
        return response()->json($dress);
    }

    public function update(Request $request, Dress $dress)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'size' => 'required|string',
            'color' => 'required|string',
            'sale' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);
        $validated['sale'] = $request->boolean('sale');

        if ($request->hasFile('image')) {
            if ($dress->image && Storage::disk('public')->exists($dress->image)) {
                Storage::disk('public')->delete($dress->image);
            }
            $validated['image'] = $request->file('image')->store('dresses', 'public');
        }

        $dress->update($validated);
        $dress->image_url = $dress->image ? asset('storage/' . $dress->image) : null;
        return response()->json($dress);
    }

    public function destroy(Dress $dress)
    {
        if ($dress->image && Storage::disk('public')->exists($dress->image)) {
            Storage::disk('public')->delete($dress->image);
        }
        $dress->delete();
        return response()->noContent();
    }

  
}
