<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class AdminReviewController extends Controller
{
 public function index()
{
    $reviews = Review::with(['user', 'reviewable'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(fn($r) => [
            'id' => $r->id,
            'customer_name' => $r->user->name ?? 'Unknown',
            'product_name' => $r->reviewable?->name
                ?? $r->reviewable?->title
                ?? class_basename($r->reviewable_type) . ' #' . $r->reviewable_id,
            'rating' => $r->rating,
            'comment' => $r->comment,
            'status' => $r->status,
            'created_at' => $r->created_at,
        ]);

    return response()->json($reviews);
}


    public function approve($id)
    {
        $review = Review::findOrFail($id);
        $review->status = 'Approved';
        $review->save();

        return response()->json(['message' => 'Review approved']);
    }

    public function reject($id)
    {
        $review = Review::findOrFail($id);
        $review->status = 'Rejected';
        $review->save();

        return response()->json(['message' => 'Review rejected']);
    }

    public function destroy($id)
    {
        Review::destroy($id);
        return response()->json(['message' => 'Review deleted']);
    }
}
