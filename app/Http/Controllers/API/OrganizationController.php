<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class OrganizationController extends BaseController
{
    public function registration(Request $request)
    {
        
        return $this->sendResponse($like, 'Post liked.');
    }

}
