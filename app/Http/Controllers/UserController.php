<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Connection;
use App\Models\Post;

use App\Http\Controllers\API\BaseController as BaseController;

use Illuminate\Http\Request;

class UserController extends BaseController
{
    public function showProfile(Request $request, User $user)
    {
        $connectionCount = Connection::where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                ->orWhere('receiver_id', $user->id);
            })
            ->where('status', 'accepted')
            ->count();

        $limit = $request->input('limit', 10);
        $offset = $request->input('offset', 0);

        $latestPosts = Post::withCount(['likes', 'comments'])
            ->where('user_id', $user->id)
            ->with(['user','repostedFrom.user'])
            ->skip($offset)
            ->take($limit)
            ->latest()
            ->get()
            ->each(function ($post) use ($user) {
                $post->liked = $user->id ? $post->likes->contains('user_id', $user->id) : false;
            });

        $response = [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'image' => $user->image,
                'device_token' => $user->device_token
            ],
            'connection_count' => $connectionCount,
            'latest_posts' => $latestPosts,
        ];

        return $this->sendResponse($response, 'User profile fetched successfully.');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        $limit = (int) request('limit', 10);

        if (!$query) {
            return $this->sendError('Search query is required', [], 422);
        }
        $users = User::filter($query)
            ->select('id', 'name', 'email','image')
            ->paginate($limit)
            ->appends(request()->query());

        return $this->sendResponse($users, 'User Search results.');

    }
}
