<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Comment;
use App\Models\Reply;
class ReplyController extends Controller
{
    // Get all replies for a comment
    public function index($comment_id)
    {
        $replies = Reply::where('comment_id', $comment_id)->get();
        return response()->json(['replies' => $replies], 200);
    }

    // Create a new reply for a comment
    public function store(Request $request, $comment_id)
    {
       
        $request->validate([
            'body' => 'required|string|max:255'
        ]);

        $user = auth()->user(); // Assuming you're using authentication
        $comment = Comment::find($comment_id);

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        $reply = Reply::create([
            'comment_id' => $comment_id,
            'body' => $request->body,
            'user_id' => $user->id // Assign the authenticated user's id
        ]);
        return response()->json(['reply' => $reply], 201);
    }

    // Get a specific reply
    public function show($comment_id, $reply_id)
    {
        $reply = Reply::where('id', $reply_id)->where('comment_id', $comment_id)->first();

        if (!$reply) {
            return response()->json(['message' => 'Reply not found'], 404);
        }

        return response()->json(['reply' => $reply], 200);
    }

    // Update a reply
    public function update(Request $request, $comment_id, $reply_id)
    {
        $request->validate([
            'body' => 'required|string|max:255'
        ]);

        $reply = Reply::where('id', $reply_id)->where('comment_id', $comment_id)->first();

        if (!$reply) {
            return response()->json(['message' => 'Reply not found'], 404);
        }

        $reply->update(['body' => $request->body]);

        return response()->json(['message' => 'Reply updated successfully'], 200);
    }

    // Delete a reply
    public function destroy($comment_id, $reply_id)
    {
        $reply = Reply::where('id', $reply_id)->where('comment_id', $comment_id)->first();

        if (!$reply) {
            return response()->json(['message' => 'Reply not found'], 404);
        }

        $reply->delete();

        return response()->json(['message' => 'Reply deleted successfully'], 200);
    }
}
