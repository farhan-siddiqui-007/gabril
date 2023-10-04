<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Comment;
class CommentController extends Controller
{
    // Get all comments for a post
    public function index($post_id)
    {
        $comments = Comment::where('post_id', $post_id)->with('replies')->get();
        return response()->json(['comments' => $comments], 200);
    }

    // Create a new comment for a post
    public function store(Request $request, $post_id)
    {
        $request->validate([
            'body' => 'required|string|max:255'
        ]);

        $user = auth()->user(); // Assuming you're using authentication
        $comment = Comment::create([
            'post_id' => $post_id,
            'body' => $request->body,
            'user_id' => $user->id // Assign the authenticated user's id
        ]);
        return response()->json(['comment' => $comment], 201);
    }

    // Get a specific comment
    public function show($post_id, $comment_id)
    {
        $comment = Comment::where('id', $comment_id)->where('post_id', $post_id)->with('replies')->first();

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        return response()->json(['comment' => $comment], 200);
    }

    // Update a comment
    public function update(Request $request, $post_id, $comment_id)
    {

        $request->validate([
            'body' => 'required|string|max:255'
        ]);
        $comment = Comment::where('id', $comment_id)->where('post_id', $post_id)->first();

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        $comment->update(['body' => $request->body]);

        return response()->json(['message' => 'Comment updated successfully'], 200);
    }

    // Delete a comment
    public function destroy($post_id, $comment_id)
    {
        $comment = Comment::where('id', $comment_id)->where('post_id', $post_id)->first();

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully'], 200);
    }
}
