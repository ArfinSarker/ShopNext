<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ReviewReaction;
use App\Models\ReviewReply;
use App\Notifications\ReviewRepliedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewInteractionController extends Controller
{
    /**
     * Store a reply to any review (authenticated users: Customer, Seller, Admin).
     */
    public function storeReply(Request $request, Review $review)
    {
        $validated = $request->validate([
            'comment' => 'required|string|min:1|max:1000',
        ]);

        $user = Auth::user();
        $reply = ReviewReply::create([
            'review_id' => $review->id,
            'user_id' => $user->id,
            'comment' => trim($validated['comment']),
        ]);

        $review->loadMissing(['product', 'user']);
        $roleLabel = 'Customer';
        if ($user->isAdmin()) {
            $roleLabel = 'Admin';
        } elseif ($review->product && (int) $user->id === (int) $review->product->seller_id) {
            $roleLabel = 'Seller';
        }

        if ($review->user && (int) $review->user_id !== (int) $user->id) {
            $review->user->notify(new ReviewRepliedNotification($review, $reply, $user, $roleLabel));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'reply' => [
                    'id' => $reply->id,
                    'comment' => $reply->comment,
                    'user_name' => $user->name,
                    'user_initial' => strtoupper(substr($user->name ?? 'U', 0, 1)),
                    'role_label' => $roleLabel,
                    'created_at_human' => $reply->created_at->diffForHumans(),
                    'delete_url' => route('reviews.replies.destroy', $reply),
                ],
                'replies_count' => $review->replies()->count(),
            ]);
        }

        return back()->with('success', 'Reply posted successfully!');
    }

    /**
     * Delete a reply (only reply author or Admin).
     */
    public function destroyReply(Request $request, ReviewReply $reply)
    {
        $user = Auth::user();
        if ((int) $reply->user_id !== (int) $user->id && !$user->isAdmin()) {
            abort(403, 'Unauthorized to delete this reply.');
        }

        $review = $reply->review;
        $reply->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'replies_count' => $review ? $review->replies()->count() : 0,
            ]);
        }

        return back()->with('success', 'Reply removed.');
    }

    /**
     * Toggle or switch a reaction (like, love, helpful, wow) on a review.
     */
    public function toggleReaction(Request $request, Review $review)
    {
        $validated = $request->validate([
            'type' => 'required|in:like,love,helpful,wow',
        ]);

        $userId = Auth::id();
        $type = $validated['type'];

        $existing = ReviewReaction::where('review_id', $review->id)
            ->where('user_id', $userId)
            ->first();

        $userReaction = $type;
        if ($existing) {
            if ($existing->type === $type) {
                $existing->delete();
                $userReaction = null;
            } else {
                $existing->update(['type' => $type]);
            }
        } else {
            ReviewReaction::create([
                'review_id' => $review->id,
                'user_id' => $userId,
                'type' => $type,
            ]);
        }

        $counts = ReviewReaction::where('review_id', $review->id)
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();

        $totalReactions = array_sum($counts);

        return response()->json([
            'success' => true,
            'user_reaction' => $userReaction,
            'total_reactions' => $totalReactions,
            'counts' => $counts,
        ]);
    }
}
