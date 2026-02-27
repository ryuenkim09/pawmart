<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Validate input
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        // Check if user has purchased this product (from completed orders only)
        $hasPurchased = OrderItem::whereHas('order', function ($query) {
            $query->where('user_id', Auth::id())
                  ->where('status', 'Completed');
        })
        ->where('product_id', $product->id)
        ->exists();

        if (!$hasPurchased) {
            return back()->with('error', 'You can only review products you have purchased and received.');
        }

        // Check if review already exists
        $existingReview = Review::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        // Get the first completed order item for this product
        $orderItem = OrderItem::whereHas('order', function ($query) {
            $query->where('user_id', Auth::id())
                  ->where('status', 'Completed');
        })
        ->where('product_id', $product->id)
        ->first();

        // Create review
        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'order_item_id' => $orderItem->id,
            'rating' => $data['rating'],
            'review' => $data['review'],
        ]);

        return back()->with('status', 'Thank you! Your review has been posted.');
    }

    /**
     * Update the specified review in storage.
     */
    public function update(Request $request, Review $review): RedirectResponse
    {
        // Check authorization
        if ($review->user_id !== Auth::id()) {
            abort(403);
        }

        // Validate input
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $review->update($data);
        $review->refresh(); // Refresh the model from database

        return back()->with('status', 'Your review has been updated.');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy(Review $review): RedirectResponse
    {
        // Check authorization
        if ($review->user_id !== Auth::id()) {
            abort(403);
        }

        $productId = $review->product_id;
        $review->delete();

        return back()->with('status', 'Your review has been deleted.');
    }
}
