<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use App\Models\Shoe;
use App\Models\Bag;
use App\Models\Dress;
use App\Models\Accessory;

class ReviewController extends Controller
{
    private function getModelClass($type)
    {
        return match($type) {
            'shoe' => Shoe::class,
            'bag' => Bag::class,
            'dress' => Dress::class,
            'accessory' => Accessory::class,
            default => abort(404),
        };
    }

    public function index($type, $id)
    {
        $modelClass = $this->getModelClass($type);

        $reviews = Review::with('user')
            ->where('reviewable_type', $modelClass)
            ->where('reviewable_id', $id)
            ->where('status', 'Approved')
            ->get()
            ->map(fn($r) => [
                'id' => $r->id,
                'user_name' => $r->user->name,
                'rating' => $r->rating,
                'comment' => $r->comment,
                'status' => $r->status,
                'created_at' => $r->created_at->format('d M Y'),
            ]);

        return response()->json($reviews);
    }

    public function store(Request $request, $type, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $modelClass = $this->getModelClass($type);

        $review = Review::create([
            'reviewable_type' => $modelClass,
            'reviewable_id' => $id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 'Pending',
        ]);

        return response()->json([
            'id' => $review->id,
            'user_name' => $review->user->name,
            'rating' => $review->rating,
            'comment' => $review->comment,
            'status' => $review->status,
            'created_at' => $review->created_at->format('d M Y'),
            'reviewable_type' => $type,
            'reviewable_id' => $id
        ], 201);
    }
}
