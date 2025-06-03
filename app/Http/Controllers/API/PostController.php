<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\Post;
use Validator;
use App\Models\Like;
use App\Models\Comment;
use App\Notifications\PostRepostedNotification;

class PostController extends BaseController
{


    public function index(Request $request)
    {

        $authUserId =$request->user_id ?$request->user_id : null;

        $status =$request->status ?$request->status : null;

        $limit = $request->input('limit', 10);  // Default limit 10
        $offset = $request->input('offset', 0); // Default offset 0

        $post = Post::withCount(['likes', 'comments'])
            ->with(['user','repostedFrom.user']);
            // if ($authUserId!="" && $status=="") {
            // $post =$post->where('user_id', '!=', $authUserId); // <-- Exclude specific user's posts
            //  }
            if(isset($status) && $status!="") {
                $post =$post->where('user_id', '=', $authUserId); // <-- Exclude specific user's posts
             }
            $post =$post->skip($offset)
            ->take($limit)
            ->latest()
            ->get()
            ->each(function ($post) use ($authUserId) {
                $post->liked = $authUserId ? $post->likes->contains('user_id', $authUserId) : false;
            });
        //  $post=Post::withCount(['likes', 'comments'])->with('user')->get();
        return $this->sendResponse($post, 'Posts retrieved successfully.');
    }
    public function reload_data(Request $request)
    {
        $authUserId =$request->user_id ?$request->user_id : null;

        $status =$request->status ?$request->status : null;


        // $authUserId =$request->user_id ?$request->user_id : null;

        $post = Post::withCount(['likes', 'comments'])
            ->with([
                'user',
                'repostedFrom.user',
                'likes' => function ($query) {
                    $query->with('user');
                }
            ]);
            // if ($authUserId!="" && $status=="") {
            //     $post =$post->where('user_id', '!=', $authUserId); // <-- Exclude specific user's posts
            //      }
            if(isset($status) && $status!="") {
                    $post =$post->where('user_id', '=', $authUserId); // <-- Exclude specific user's posts
              }
             $post=$post->where('id', ">", $request->post_id)
            ->latest()
            ->get();
        //  $post=Post::withCount(['likes', 'comments'])->with('user')->get();
        return $this->sendResponse($post, 'Posts data retrieved successfully.');
    }
    /**

 * @OA\Post(
 *      path="/api/posts",
 *      operationId="createPost",
 *      tags={"Posts"},
 *      summary="Create a new post",
 *      security={{"sanctum": {}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",id
 *             @OA\Schema(
 *                 @OA\Property(
 *                     property="title",
 *                     type="string",
 *                 ),
 *                 @OA\Property(
 *                     property="content",
 *                     type="string",
 *                 ),
 *                 @OA\Property(
 *                     property="image",
 *                     type="string",
 *                     format="binary",
 *                 ),
 *             )
 *         )
 *     ),
*   @OA\Response(
     *      response=401,
     *       description="Unauthenticated"
     *   ),
     *   @OA\Response(
     *      response=400,
     *      description="Bad Request"
     *   ),
     *   @OA\Response(
     *      response=404,
     *      description="not found"
     *   ),
     *      @OA\Response(
     *          response=403,
     *          description="Forbidden"
     *      )
     *)
     **/
    public function store(Request $request)
    {
        // $input = $request->all();
        // $validator = Validator::make($input, [
        //     'title' => 'required|string|max:255',
        //     'content' => 'required|string',
        //     'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048' // Adjust file types and size as needed
        // ]);
        // if($validator->fails()){
        //     return $this->sendError('Validation Error.', $validator->errors());
        // }

        // if ($request->hasFile('image')) {
        //     $image = $request->file('image');
        //     $imageName = time() . '.' . $image->getClientOriginalExtension();
        //     $image->move(public_path('images'), $imageName);

        //     // Generate the full URL
        //     $imageUrl = url('images/' . $imageName);
        // } else {
        //     $imageUrl = null; // If no image is uploaded
        // }

                $input = $request->all();
//dd($input);
        // Define validation rules based on post_type
        $validationRules = [
            'title' => 'required|string|max:255',
         //   'content' => 'required|string',
        ];

        if ($input['post_type'] == 'video') {
            $validationRules['video'] = 'required|mimes:mp4,avi,flv|max:20480'; // Adjust file types and size as needed
        } else {
            $validationRules['image'] = 'image|mimes:jpeg,png,jpg,gif|max:2048'; // Adjust file types and size as needed
        }

        $validator = Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }
        $imageUrl="";
        $videoUrl="";
        if ($input['post_type'] == 'video' && $request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('videos'), $videoName);

            // Generate the full URL
            $videoUrl = url('videos/' . $videoName);
        } elseif ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);

            // Generate the full URL
            $imageUrl = url('images/' . $imageName);
        } else {
            $videoUrl = $imageUrl = null; // If no video or image is uploaded
        }
        $user = Auth::user();
       $post_Data = Post::create([
            'content' => $request->content,
            'title' => $request->title,
            'user_id' => $user->id,
            'image' => $imageUrl, // Add this line to include the image filename in the database
            'video_url'=>  $videoUrl,
            'post_type'=>$request->post_type,
        ]);
        $post = Post::withCount(['likes', 'comments'])
        ->with([
            'user',
            'repostedFrom.user',
            'likes' => function ($query) {
                $query->with('user');
            }
        ])->where('id', $post_Data->id)
            ->first();
        return $this->sendResponse($post, 'Post created successfully.');
    }
     /**
    * @OA\Get(
        *      path="/api/posts/{post}",
        *      operationId="ShowPost",
        *      tags={"Posts"},
        *      summary="post Detail",
        *      security={{"sanctum": {}}},
        *
            *   *  @OA\Parameter(
                *      name="post",
                *      in="path",
                *      required=true,
                *      @OA\Schema(
                *           type="integer"
                *      )
                *   ),
             *   @OA\Response(
            *      response=201,
            *       description="Success",
            *      @OA\MediaType(
            *           mediaType="application/json",
            *      )
            *   ),
       *   @OA\Response(
            *      response=401,
            *       description="Unauthenticated"
            *   ),
            *   @OA\Response(
            *      response=400,
            *      description="Bad Request"
            *   ),
            *   @OA\Response(
            *      response=404,
            *      description="not found"
            *   ),
            *      @OA\Response(
            *          response=403,
            *          description="Forbidden"
            *      )
            *)
            **/
    public function show(Request $request,$id)
    {
        $authUserId =$request->user_id ?$request->user_id : null;
        $Post = Post::withCount(['likes', 'comments'])
            ->with(['user','repostedFrom.user'])
            ->find($id);

        $Post['liked'] = $authUserId && $Post ? $Post->likes->contains('user_id', $authUserId) : false;

        if (is_null($Post)) {
            return $this->sendError('Post not found.');
        }
      //  $Post['likescount'] = Like::where('post_id', $id)->count();
       // $Post['commentscount']  = Comment::where('post_id', $id)->count();
        return $this->sendResponse($Post, 'Post retrieved successfully.');
    }
/**
    * @OA\Put(
        *      path="/api/posts/{post}",
        *      operationId="Update Post",
        *      tags={"Posts"},
        *      summary="Update post",
        *      security={{"sanctum": {}}},
           *      @OA\Parameter(
 *          name="post",
 *          in="path",
 *          description="ID of the post",
 *          required=true,
 *          @OA\Schema(
 *              type="integer"
 *          )
 *      ),
                 *      @OA\Parameter(
 *          name="post",
 *          in="path",
 *          description="ID of the post",
 *          required=true,
 *          @OA\Schema(
 *              type="integer"
 *          )
 *      ),

           *      @OA\Parameter(
 *          name="post",
 *          in="path",
 *          description="ID of the post",
 *          required=true,
 *          @OA\Schema(
 *              type="integer"
 *          )
 *      ),

           *      @OA\Parameter(
 *          name="post",
 *          in="path",
 *          description="ID of the post",
 *          required=true,
 *          @OA\Schema(
 *              type="integer"
 *          )
 *      ),

       *   @OA\Response(
            *      response=401,
            *       description="Unauthenticated"
            *   ),
            *   @OA\Response(
            *      response=400,
            *      description="Bad Request"
            *   ),
            *   @OA\Response(
            *      response=404,
            *      description="not found"
            *   ),
            *      @OA\Response(
            *          response=403,
            *          description="Forbidden"
            *      )
            *)
            **/
    public function update(Request $request,$id)
    {
        //dd($id);
        $input = $request->all();
                // Define validation rules based on post_type
        $validationRules = [
            'title' => 'required|string|max:255',
           // 'content' => 'required|string',
        ];

        if ($input['post_type'] == 'video') {
            $validationRules['video'] = 'nullable|mimes:mp4,avi,flv|max:20480'; // Adjust file types and size as needed
        } else {
            $validationRules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'; // Adjust file types and size as needed
        }

        $validator = Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // dd( $input );
        // $validator = Validator::make($input, [
        //     'title' => 'required|string|max:255',
        //     'content' => 'required|string',
        //     'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048' // Add image validation rule
        // ]);

        // if($validator->fails()){
        //     return $this->sendError('Validation Error.', $validator->errors());
        // }
        // if ($request->hasFile('image')) {
        //     $image = $request->file('image');
        //     $imageName = time() . '.' . $image->getClientOriginalExtension();
        //     $image->move(public_path('images'), $imageName);
        //     $imageUrl = url('images/' . $imageName);
        //     $post->image = $imageUrl;
        // }
        $post = Post::findOrFail($id); // Assuming $id contains the ID of the post to be updated
        if ($input['post_type'] == 'video' && $request->hasFile('video')) {
            // Delete old image if any
            if ($post->image_url) {
                Storage::delete($post->image_url);
            }

            $video = $request->file('video');
            $videoName = time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('videos'), $videoName);

            // Generate the full URL
            $videoUrl = url('videos/' . $videoName);
            $post->video_url = $videoUrl;


        }else if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);

            // Generate the full URL
            $imageUrl = url('images/' . $imageName);
            $post->image = $imageUrl;
          }
        $post->post_type =  $request->post_type;
        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();

        return $this->sendResponse($post, 'Post updated successfully.');

    }

    public function destroy(Post $post)
    {
        $post->delete();

        return $this->sendResponse([], 'Post deleted successfully.');
    }


    public function repost(Request $request, Post $post)
    {
        $user = auth()->user();

        // Prevent reposting own post
        if ($post->user_id == $user->id) {
            return $this->sendError('You cannot repost your own post',[],403);
        }

        // Prevent duplicate repost
        $alreadyReposted = Post::where('user_id', $user->id)
            ->where('repost_post_id', $post->id)
            ->exists();

        if ($alreadyReposted) {
            return $this->sendError('You already reposted this post',[],409);
        }

        $repost = Post::create([
            'user_id' => $user->id,
            'repost_post_id' => $post->id,
            'title' => $post->title,
            'content' => $request->input('content', null),
        ]);

        // Notify original poster
        if ($post->user_id !== $user->id) {
            $post->user->notify(new PostRepostedNotification($user, $post));
        }
        $repost->load(['user', 'repostedFrom.user']);
        return $this->sendResponse($repost, 'Post reposted successfully.');
    }

}
