<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class LikeController extends BaseController
{
    /**
     * @OA\Post(
     *     path="/api/posts/{post}/like",
     *     summary="Like a post",
     *     description="Allows a user to like a specific post.",
     *     tags={"Likes"},
     *     @OA\Parameter(
     *         name="post",
     *         in="path",
     *         required=true,
     *         description="ID of the post to be liked",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Post liked successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Post liked.")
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
    public function likePost(Request $request, Post $post)
{
    $user = Auth::user();

    $like = Like::where('user_id', $user->id)
                    ->where('post_id', $post->id)
                    ->first();
    if (!$like) {
        $like = new Like();
        $like->user_id = $user->id;
        $like->post_id = $post->id;
        $like->save();
    }
    return $this->sendResponse($like, 'Post liked.');

}
/**
 * @OA\Delete(
 *     path="/api/posts/{post}/like",
 *     summary="Unlike a post",
 *     description="Allows a user to remove their like from a specific post.",
 *     tags={"Likes"},
 *     @OA\Parameter(
 *         name="post",
 *         in="path",
 *         required=true,
 *         description="ID of the post to be unliked",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Post unliked successfully.",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="data"),
 *             @OA\Property(property="message", type="string", example="Post unliked.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Post not found",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="Post not found.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Unable to unlike post",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="You have not liked this post.")
 *         )
 *     )
 * )
 */
public function unlikePost(Request $request, Post $post)
{
    $user = auth()->user();

    $like = Like::where('user_id', $user->id)
                    ->where('post_id', $post->id)
                    ->first();

    if ($like) {
        $like->delete();
    }
    return $this->sendResponse([], 'Post unliked.');

}
}
