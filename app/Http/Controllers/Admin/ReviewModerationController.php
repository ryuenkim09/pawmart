<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ReviewModerationController extends Controller
{
    /**
     * Display all reviews for moderation.
     */
    public function index(Request $request)
    {
        $query = Review::with('user', 'product');

        // Filter by approval status based on filter parameter
        if ($request->filled('filter')) {
            if ($request->filter === 'pending') {
                $query->where('approved', false);
            } elseif ($request->filter === 'approved') {
                $query->where('approved', true);
            }
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $totalReviews = Review::count();
        $pendingCount = Review::where('approved', false)->count();
        $approvedCount = Review::where('approved', true)->count();

        return view('admin.reviews.index', compact('reviews', 'totalReviews', 'pendingCount', 'approvedCount'));
    }

    /**
     * Show a single review for detailed view.
     */
    public function show(Review $review)
    {
        $review->load('user', 'product.images', 'orderItem.order');
        return view('admin.reviews.show', compact('review'));
    }

    /**
     * Approve a review.
     */
    public function approve(Review $review): RedirectResponse
    {
        $review->update(['approved' => true]);
        return back()->with('status', 'Review approved successfully.');
    }

    /**
     * Reject a review (delete it).
     */
    public function reject(Review $review): RedirectResponse
    {
        $product = $review->product;
        $review->delete();
        
        return back()->with('status', 'Review rejected and deleted.');
    }

    /**
     * Toggle approval status.
     */
    public function toggle(Review $review): RedirectResponse
    {
        $review->update(['approved' => !$review->approved]);
        $status = $review->approved ? 'approved' : 'pending';
        
        return back()->with('status', "Review marked as {$status}.");
    }
}
