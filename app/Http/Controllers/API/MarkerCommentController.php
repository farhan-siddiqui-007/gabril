<?php

// app/Http/Controllers/MarkerCommentController.php


namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;

use App\Models\Marker;
use App\Models\User;
use App\Models\MarkerComment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Validator;

class MarkerCommentController extends BaseController
{
    /**
     * @OA\Post(
     *     path="/api/markers/{markerId}/comments",
     *     summary="Create a new comment for a marker",
     *     description="Allows a user to create a comment on a specific marker.",
     *     tags={"MarkerComments"},
     *     @OA\Parameter(
     *         name="markerId",
     *         in="path",
     *         required=true,
     *         description="ID of the marker to add a comment to",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id", "comment"},
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="comment", type="string", example="This is a comment.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment saved successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Marker Comment Saved")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation Error."),
     *             @OA\Property(property="data", type="object", additionalProperties={"type": "string"})
     *         )
     *     )
     * )
     */
    // Create a new comment for a marker
    public function store(Request $request, $markerId)
    {
        $input = $request->all();
        $validator = Validator::make($input,[
            'user_id' => 'required|exists:users,id',
            'comment' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }


        $marker = Marker::findOrFail($markerId);

        $comment = $marker->comments()->create([
            'user_id' =>$input['user_id'],
            'comment' => $input['comment'],
            'marker_id'=>$markerId
        ]);

        return $this->sendResponse($comment,'Marker  Comment Saved');
    }


    /**
     * @OA\Get(
     *     path="/api/markers/{markerId}/comments",
     *     summary="Retrieve comments for a marker",
     *     description="Fetches all comments associated with a specific marker.",
     *     tags={"MarkerComments"},
     *     @OA\Parameter(
     *         name="markerId",
     *         in="path",
     *         required=true,
     *         description="ID of the marker to retrieve comments for",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comments retrieved successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Marker Comment retrieved successfully")
     *         )
     *     )
     * )
     */
    public function showComments($markerId)
    {
        // Find the marker with the given ID
      //  $marker = Marker::findOrFail($markerId);
      $comments =  MarkerComment::with('user')->get();

        // Retrieve comments for the marker along with user information
       // $comments = $marker->comments()->with('user')->get();

        // Return a JSON response with the comments and HTTP status code 200 (OK)
        return $this->sendResponse($comments,'Marker  Comment retrieved successfully');
    }

    /**
     * @OA\Put(
     *     path="/api/markers/{markerId}/comments/{commentId}",
     *     summary="Update a comment for a marker",
     *     description="Allows a user to update an existing comment on a specific marker.",
     *     tags={"MarkerComments"},
     *     @OA\Parameter(
     *         name="markerId",
     *         in="path",
     *         required=true,
     *         description="ID of the marker containing the comment",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="commentId",
     *         in="path",
     *         required=true,
     *         description="ID of the comment to update",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"comment"},
     *             @OA\Property(property="comment", type="string", example="Updated comment text.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment updated successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Marker Comment Update successfully")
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
    // Update a comment for a marker
    public function update(Request $request, $markerId, $commentId)
    {
        $input = $request->all();
       // dd( $input );
        $validator = Validator::make($input,[
           // 'user_id' => 'required',
            'comment' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
        $marker = Marker::findOrFail($markerId);
        $comment = $marker->comments()->findOrFail($commentId);

        $comment->update([
            'comment' => $request->comment,
        ]);

        return $this->sendResponse($comment,'Marker  Comment Update successfully');
    }
/**
 * @OA\Delete(
 *     path="/api/markers/{markerId}/comments/{commentId}",
 *     summary="Delete a comment for a marker",
 *     description="Allows a user to delete a specific comment from a marker.",
 *     tags={"MarkerComments"},
 *     @OA\Parameter(
 *         name="markerId",
 *         in="path",
 *         required=true,
 *         description="ID of the marker containing the comment",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Parameter(
 *         name="commentId",
 *         in="path",
 *         required=true,
 *         description="ID of the comment to delete",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Comment removed successfully.",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="data", type="string", example="", description="Empty string as no data is returned"),
 *             @OA\Property(property="message", type="string", example="Marker Comment removed successfully.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Comment not found",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="Comment not found.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=403,
 *         description="Forbidden: You do not have permission to delete this comment.",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="You do not have permission to delete this comment.")
 *         )
 *     )
 * )
 */

    // Delete a comment for a marker
    public function destroy($markerId, $commentId)
    {

        $marker = Marker::findOrFail($markerId);
         $getcomment=MarkerComment::where('id',$commentId)->first();
             if($getcomment==""){
                return $this->sendResponse("",'Comment Not Found');

            }
        $comment = $marker->comments()->findOrFail($commentId);


        $comment->delete();

        return $this->sendResponse("",'Marker  Comment Remove successfully');
    }
        /**
     * @OA\Get(
     *     path="/api/users",
     *     summary="Retrieve all users",
     *     description="Fetches all users in the system.",
     *     tags={"Users"},
     *     @OA\Response(
     *         response=200,
     *         description="Users retrieved successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Users retrieved successfully")
     *         )
     *     )
     * )
     */
    public function users()
    {
        $users= User::get();
        return $this->sendResponse($users,'users retrieved successfully');
    }
}
