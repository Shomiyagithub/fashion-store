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
                'image_url' => $dress->image ? asset('storage/' . $dress->image) : null,
            ];
        });

        return response()->json($dresses);
    }

    // Store new dress
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'size' => 'required|string',
            'color' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('dresses', 'public');
            $validated['image'] = $path;
        }

        $dress = Dress::create($validated);

        return response()->json([
            'id' => $dress->id,
            'name' => $dress->name,
            'description' => $dress->description,
            'price' => $dress->price,
            'size' => $dress->size,
            'color' => $dress->color,
            'image_url' => $dress->image ? asset('storage/' . $dress->image) : null,
        ], 201);
    }

    // Show single dress
    public function show(Dress $dress)
    {
        return response()->json([
            'id' => $dress->id,
            'name' => $dress->name,
            'description' => $dress->description,
            'price' => $dress->price,
            'size' => $dress->size,
            'color' => $dress->color,
            'image_url' => $dress->image ? asset('storage/' . $dress->image) : null,
        ]);
    }

    // Update dress
    public function update(Request $request, Dress $dress)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'size' => 'required|string',
            'color' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($dress->image && Storage::disk('public')->exists($dress->image)) {
                Storage::disk('public')->delete($dress->image);
            }

            $path = $request->file('image')->store('dresses', 'public');
            $validated['image'] = $path;
        }

        $dress->update($validated);

        return response()->json([
            'id' => $dress->id,
            'name' => $dress->name,
            'description' => $dress->description,
            'price' => $dress->price,
            'size' => $dress->size,
            'color' => $dress->color,
            'image_url' => $dress->image ? asset('storage/' . $dress->image) : null,
        ]);
    }

    // Delete dress
    public function destroy(Dress $dress)
    {
        if ($dress->image && Storage::disk('public')->exists($dress->image)) {
            Storage::disk('public')->delete($dress->image);
        }

        $dress->delete();
        return response()->noContent();
    }
}
