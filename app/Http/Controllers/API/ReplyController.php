<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Comment;
use App\Models\Reply;
use Validator;
/**
 * @OA\Tag(
 *     name="Replies",
 *     description="API Endpoints for managing replies to comments"
 * )
 */
class ReplyController extends BaseController
{
     /**
     * @OA\Get(
     *      path="/api/comments/{comment_id}/replies",
     *      operationId="getReplies",
     *      tags={"Replies"},
     *      summary="Get all replies for a comment",
     *      @OA\Parameter(
     *          name="comment_id",
     *          in="path",
     *          required=true,
     *          description="ID of the comment",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Replies retrieved successfully.",
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Comment not found",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=false
     *              ),
     *              @OA\Property(
     *                  property="message",
     *                  type="string",
     *                  example="Comment not found."
     *              )
     *          )
     *      )
     * )
     */
    // Get all replies for a comment
    public function index($comment_id)
    {
        $replies = Reply::where('comment_id', $comment_id)->with('user')->get();
        return $this->sendResponse($replies, 'Replies retrieved successfully.');
    }
 /**
     * @OA\Post(
     *      path="/api/comments/{comment_id}/replies",
     *      operationId="createReply",
     *      tags={"Replies"},
     *      summary="Create a new reply for a comment",
     *      @OA\Parameter(
     *          name="comment_id",
     *          in="path",
     *          required=true,
     *          description="ID of the comment",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  @OA\Property(
     *                      property="body",
     *                      type="string",
     *                      example="This is a reply."
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Reply created successfully.",
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation Error.",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=false
     *              ),
     *              @OA\Property(
     *                  property="errors",
     *                  type="object",
     *                  additionalProperties={"type":"string"}
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Comment not found.",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=false
     *              ),
     *              @OA\Property(
     *                  property="message",
     *                  type="string",
     *                  example="Comment not found."
     *              )
     *          )
     *      )
     * )
     */
    // Create a new reply for a comment
    public function store(Request $request, $comment_id)
    {

        $input = $request->all();
        $validator = Validator::make($input, [
            'body' => 'required|string|max:255'
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
        $user = auth()->user(); // Assuming you're using authentication
        $comment = Comment::find($comment_id);

        if (!$comment) {
            return $this->sendError('Comment not found.');
        }

        $reply = Reply::create([
            'comment_id' => $comment_id,
            'body' => $request->body,
            'user_id' => $user->id // Assign the authenticated user's id
        ]);
      //  return response()->json(['reply' => $reply], 201);
        return $this->sendResponse($reply, 'Reply created successfully.');
    }
 /**
     * @OA\Get(
     *      path="/api/comments/{comment_id}/replies/{reply_id}",
     *      operationId="getReply",
     *      tags={"Replies"},
     *      summary="Get a specific reply",
     *      @OA\Parameter(
     *          name="comment_id",
     *          in="path",
     *          required=true,
     *          description="ID of the comment",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="reply_id",
     *          in="path",
     *          required=true,
     *          description="ID of the reply",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Reply retrieved successfully.",
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Reply not found.",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=false
     *              ),
     *              @OA\Property(
     *                  property="message",
     *                  type="string",
     *                  example="Reply not found."
     *              )
     *          )
     *      )
     * )
     */
    // Get a specific reply
    public function show($comment_id, $reply_id)
    {
        $reply = Reply::where('id', $reply_id)->where('comment_id', $comment_id)->with('user')->first();

        if (is_null($reply)) {
            return $this->sendError('Reply not found.');
        }

        return $this->sendResponse($reply, 'Reply retrieved successfully.');
    }
 /**
     * @OA\Put(
     *      path="/api/comments/{comment_id}/replies/{reply_id}",
     *      operationId="updateReply",
     *      tags={"Replies"},
     *      summary="Update a reply",
     *      @OA\Parameter(
     *          name="comment_id",
     *          in="path",
     *          required=true,
     *          description="ID of the comment",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="reply_id",
     *          in="path",
     *          required=true,
     *          description="ID of the reply",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  @OA\Property(
     *                      property="body",
     *                      type="string",
     *                      example="This is an updated reply."
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Reply updated successfully.",
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Reply not found.",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=false
     *              ),
     *              @OA\Property(
     *                  property="message",
     *                  type="string",
     *                  example="Reply not found."
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation Error.",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=false
     *              ),
     *              @OA\Property(
     *                  property="errors",
     *                  type="object",
     *                  additionalProperties={"type":"string"}
     *              )
     *          )
     *      )
     * )
     */
    // Update a reply
    public function update(Request $request, $comment_id, $reply_id)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'body' => 'required|string|max:255'
        ]);

        $reply = Reply::where('id', $reply_id)->where('comment_id', $comment_id)->first();

        if (is_null($reply)) {
            return $this->sendError('Reply not found.');
        }

        $reply->update(['body' => $request->body]);

        return $this->sendResponse($reply, 'Reply updated successfully.');
    }

    /**
     * @OA\Delete(
     *      path="/api/comments/{comment_id}/replies/{reply_id}",
     *      operationId="deleteReply",
     *      tags={"Replies"},
     *      summary="Delete a reply",
     *      @OA\Parameter(
     *          name="comment_id",
     *          in="path",
     *          required=true,
     *          description="ID of the comment",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Parameter(
     *          name="reply_id",
     *          in="path",
     *          required=true,
     *          description="ID of the reply",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Reply deleted successfully.",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=true
     *              ),
     *              @OA\Property(
     *                  property="message",
     *                  type="string",
     *                  example="Reply deleted successfully."
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Reply not found.",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=false
     *              ),
     *              @OA\Property(
     *                  property="message",
     *                  type="string",
     *                  example="Reply not found."
     *              )
     *          )
     *      )
     * )
     */
    // Delete a reply
    public function destroy($comment_id, $reply_id)
    {
        $reply = Reply::where('id', $reply_id)->where('comment_id', $comment_id)->first();

        if (!$reply) {
            return $this->sendError('Comment not found.');
        }

        $reply->delete();

        return $this->sendResponse([], 'Reply deleted successfully.');
    }
}
