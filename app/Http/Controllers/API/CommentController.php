<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Validator;
class CommentController extends BaseController
{
  /**
 * @OA\Get(
 *     path="/api/posts/{post_id}/comments",
 *     summary="Get all comments for a post",
 *     description="Retrieve all comments for a specific post, including user and replies.",
 *     tags={"Comments"},
 *     @OA\Parameter(
 *         name="post_id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer"),
 *         description="ID of the post to get comments from"
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Comments retrieved successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="data", type="array",
 *                 @OA\Items(type="object")
 *             ),
 *             @OA\Property(property="message", type="string", example="Comments retrieved successfully.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Post not found",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="Post not found.")
 *         )
 *     )
 * )
 */
    // Get all comments for a post
    public function index($post_id)
    {
        $comments = Comment::where('post_id', $post_id)->with('replies.user','user')->get();
        return $this->sendResponse($comments, 'Comments retrieved successfully.');
    }
 /**
 * @OA\Post(
 *     path="/api/posts/{post_id}/comments",
 *     summary="Create a new comment for a post",
 *     description="Create a new comment for a specific post.",
 *     tags={"Comments"},
 *     @OA\Parameter(
 *         name="post_id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer"),
 *         description="ID of the post to comment on"
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"body"},
 *             @OA\Property(property="body", type="string", description="The body of the comment")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Comment created successfully.",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="data",type="array",
 *                 @OA\Items(type="object")
 *             ),
 *             @OA\Property(property="message", type="string", example="Comment created successfully.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="errors", type="object",
 *                 @OA\Property(property="body", type="array",
 *                     @OA\Items(type="string", example="The body field is required.")
 *                 )
 *             )
 *         )
 *     )
 * )
 */

    // Create a new comment for a post
    public function store(Request $request, $post_id)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'body' => 'required|string|max:255'
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
        $user = auth()->user(); // Assuming you're using authentication
        $comment = Comment::create([
            'post_id' => $post_id,
            'body' => $request->body,
            'user_id' => $user->id // Assign the authenticated user's id
        ]);
        return $this->sendResponse($comment, 'Comment created successfully.');
    }

    /**
     * @OA\Get(
     *     path="/api/posts/{post_id}/comments/{comment_id}",
     *     summary="Get a specific comment",
     *     description="Retrieve a specific comment for a post.",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="post_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the post"
     *     ),
     *     @OA\Parameter(
     *         name="comment_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the comment"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment retrieved successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data",type="object"),
     *             @OA\Property(property="message", type="string", example="Comment retrieved successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Comment not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Comment not found.")
     *         )
     *     )
     * )
     */
    // Get a specific comment
    public function show($post_id, $comment_id)
    {
        $comment = Comment::where('id', $comment_id)->where('post_id', $post_id)->with('replies.user','user')->first();


        if (is_null($comment)) {
            return $this->sendError('Comment not found.');
        }

        return $this->sendResponse($comment, 'Comment retrieved successfully.');
    }
/**
     * @OA\Put(
     *     path="/api/posts/{post_id}/comments/{comment_id}",
     *     summary="Update a comment",
     *     description="Update a specific comment for a post.",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="post_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the post"
     *     ),
     *     @OA\Parameter(
     *         name="comment_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the comment to update"
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"body"},
     *             @OA\Property(property="body", type="string", description="Updated body of the comment")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment updated successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data",type="object"),
     *             @OA\Property(property="message", type="string", example="Comment updated successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Comment not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Comment not found.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="errors", type="object",
     *                 @OA\Property(property="body", type="array",
     *                     @OA\Items(type="string", example="The body field is required.")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    // Update a comment
    public function update(Request $request, $post_id, $comment_id)
    {

        $input = $request->all();
        $validator = Validator::make($input, [
            'body' => 'required|string|max:255'
        ]);
        $comment = Comment::where('id', $comment_id)->where('post_id', $post_id)->first();

        if (!$comment) {
            return $this->sendError('Comment not found.');
        }

        $comment->update(['body' => $input['body']]);

        return $this->sendResponse($comment, 'Comment updated successfully.');

    }

    /**
     * @OA\Delete(
     *     path="/api/posts/{post_id}/comments/{comment_id}",
     *     summary="Delete a comment",
     *     description="Delete a specific comment for a post.",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="post_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the post"
     *     ),
     *     @OA\Parameter(
     *         name="comment_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the comment to delete"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment deleted successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Comment deleted successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Comment not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Comment not found.")
     *         )
     *     )
     * )
     */
    // Delete a comment
    public function destroy($post_id, $comment_id)
    {
        $comment = Comment::where('id', $comment_id)->where('post_id', $post_id)->first();

        if (!$comment) {
            return $this->sendError('Comment not found.');
        }

        $comment->delete();

        return $this->sendResponse([], 'Comment deleted successfully.');
    }
}
