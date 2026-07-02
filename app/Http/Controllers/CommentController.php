<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    /**
     * Store a new comment
     */
    public function store(Request $request): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to post a comment'
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'comment_text' => 'required|string|min:3|max:1000',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        // Check if replying to a comment, make sure parent comment exists and belongs to same product
        if ($request->parent_id) {
            $parentComment = Comment::where('id', $request->parent_id)
                ->where('product_id', $request->product_id)
                ->first();
            
            if (!$parentComment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid parent comment'
                ], 400);
            }
        }

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'parent_id' => $request->parent_id,
            'comment_text' => $request->comment_text,
            'is_approved' => true, // Auto-approve comments for now
            'approved_at' => now()
        ]);

        // Load the comment with user relationship
        $comment->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Comment posted successfully!',
            'comment' => [
                'id' => $comment->id,
                'user_name' => $comment->user->full_name,
                'comment_text' => $comment->comment_text,
                'created_at' => $comment->created_at->diffForHumans(),
                'is_reply' => !is_null($comment->parent_id)
            ]
        ]);
    }

    /**
     * Get comments for a product
     */
    public function getComments(Request $request, $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);
        
        $comments = Comment::with(['user', 'replies.user'])
            ->where('product_id', $productId)
            ->whereNull('parent_id') // Only top-level comments
            ->approved()
            ->latest()
            ->paginate(10);

        $commentsData = $comments->map(function($comment) {
            return [
                'id' => $comment->id,
                'user_name' => $comment->user->full_name,
                'comment_text' => $comment->comment_text,
                'created_at' => $comment->created_at->diffForHumans(),
                'replies' => $comment->replies->where('is_approved', true)->map(function($reply) {
                    return [
                        'id' => $reply->id,
                        'user_name' => $reply->user->full_name,
                        'comment_text' => $reply->comment_text,
                        'created_at' => $reply->created_at->diffForHumans()
                    ];
                })->values()
            ];
        });

        return response()->json([
            'success' => true,
            'comments' => $commentsData,
            'pagination' => [
                'current_page' => $comments->currentPage(),
                'last_page' => $comments->lastPage(),
                'total' => $comments->total()
            ]
        ]);
    }
}