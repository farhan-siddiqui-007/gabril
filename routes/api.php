<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\PostController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\ReplyController;
use App\Http\Controllers\API\LikeController;
use App\Http\Controllers\API\ForgotPasswordController;
use App\Http\Controllers\API\CodeCheckController;
use App\Http\Controllers\API\ResetPasswordController;
use App\Http\Controllers\API\MarkerController;
use App\Http\Controllers\API\MarkerCommentController;
use App\Http\Controllers\API\MarkerTodoController;
use App\Http\Controllers\API\MarkerNoteController;
use App\Http\Controllers\API\MarkerLinkController;
use App\Http\Controllers\API\HazardController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\NotificationsApiController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('updateDevicetoken', [AuthController::class, 'updateDevicetoken']);


Route::post('/send-notification', [NotificationController::class, 'sendNotification']);


Route::get('/posts/{post}', [PostController::class, 'show']);
Route::get('/posts/reload/data', [PostController::class, 'reload_data']);
Route::post('/posts/{post}', [PostController::class, 'update']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('posts/{post}/comments',[CommentController::class,'index'])->name('comments.index');
Route::get('comments/{comment}/replies',[ReplyController::class,'index'])->name('replies.index');
Route::post('password/email',  ForgotPasswordController::class);
Route::post('password/code/check',CodeCheckController::class);
Route::post('password/reset', ResetPasswordController::class);

Route::middleware('auth:api')->group( function () {
    Route::apiResource('posts', PostController::class)->except(['show','index']);
    Route::post('posts/{post}/comments', [CommentController::class,'store'])->name('comments.store');
    Route::get('posts/{post}/comments/{comment}/edit', [CommentController::class,'edit'])->name('comments.edit');
    Route::put('posts/comments/{post}/{comment}', [CommentController::class,'update'])->name('comments.update');
    Route::delete('posts/comments/{post}/{comment}',[CommentController::class,'destroy'])->name('comments.destroy');

    Route::post('posts/{post}/repost', [PostController::class, 'repost']);

    Route::post('updateProfile', [AuthController::class, 'profileedit']);

        // Index (List all replies)
     //   Route::get('comments/{comment}/replies', [ReplyController::class, 'index']);

        // Create (Show form to create a reply)
        Route::get('comments/{comment}/replies/create', [ReplyController::class, 'create']);

        // Store (Save a new reply)
        Route::post('comments/replies/{comment}', [ReplyController::class, 'store']);

        // Edit (Show form to edit a reply)
      //  Route::get('comments/{comment}/replies/{reply}/edit', [ReplyController::class, 'edit']);

        // Update (Save changes to an existing reply)
       // Route::put('comments/{comment}/replies/{reply}', [ReplyController::class, 'update']);

        // Destroy (Delete a reply)
        Route::delete('comments/replies/{comment}/{reply}', [ReplyController::class, 'destroy']);



        //Like Routes

        Route::post('posts/like/{post}', [LikeController::class, 'likePost']);
        Route::delete('posts/like/{post}', [LikeController::class, 'unlikePost']);

    //Route::resource('posts.comments',CommentController::class)->except(['show','index']);
    //Route::resource('comments.replies', ReplyController::class)->except(['show']);;

    // Create a marker
    Route::post('markers', [MarkerController::class, 'store']);

    // Retrieve all markers
    Route::get('markerslist', [MarkerController::class, 'index']);

    // Retrieve a specific marker
    Route::get('markers/{id}', [MarkerController::class, 'show']);

    // Update a marker
    Route::put('markers/{marker}', [MarkerController::class, 'update']);

    // Delete a marker
    Route::delete('markers/{marker}', [MarkerController::class, 'destroy']);


    //Marker Comments
    Route::post('markers/comments/{markerid}', [MarkerCommentController::class, 'store']);
    Route::get('markers/{marker}/comments', [MarkerCommentController::class, 'showComments']);
    Route::post('markers/{marker}/comments/{comment}', [MarkerCommentController::class, 'update']);
    Route::delete('markers/{marker}/comments/{comment}', [MarkerCommentController::class, 'destroy']);


    //Marker Todo
    Route::post('/marker_todos', [MarkerTodoController::class, 'store']);
    //Marker Note
    Route::post('/marker_note', [MarkerNoteController::class, 'store']);
    //Marker Link
    Route::post('/marker_link', [MarkerLinkController::class, 'store']);

    //Marker hazards
    Route::post('/marker_hazards', [HazardController::class, 'saveHazard']);

    //hazards
    Route::post('/hazards', [HazardController::class, 'store']);

    Route::get('/hazards-list', [HazardController::class, 'index']);

    Route::post('hazards/{id}', [HazardController::class, 'update']);
    //Marker Todo
    Route::post('/saveoption', [MarkerController::class, 'saveoption']);

    Route::post('/getalloption', [MarkerController::class, 'getalloption']);

    Route::post('/updateoption', [MarkerController::class, 'updateoption']);


    //User List
    Route::get('users', [MarkerCommentController::class, 'users']);

    Route::prefix('connections')->group(function () {
        Route::post('/send/{receiver}', [ConnectionController::class, 'sendRequest']);
        Route::post('/accept/{id}', [ConnectionController::class, 'acceptRequest']);
        Route::delete('/cancel/{id}', [ConnectionController::class, 'cancelRequest']);
        Route::post('/reject/{id}', [ConnectionController::class, 'rejectRequest']);
        Route::get('/list', [ConnectionController::class, 'myConnections']);
        Route::get('/requests', [ConnectionController::class, 'connectionRequests']);
        Route::delete('/remove/{id}', [ConnectionController::class, 'removeConnection']);
    });

    Route::prefix('notifications')->group(function () {
        Route::get('/list', [NotificationsApiController::class, 'index']);
        Route::post('/mark-read', [NotificationsApiController::class, 'markAsRead']);
        Route::post('/mark-read/{id}', [NotificationsApiController::class, 'markSingle']);
        Route::delete('/remove/{id}', [NotificationsApiController::class, 'destroy']);
    });

    Route::get('/user-profile/{user}', [UserController::class, 'showProfile']);
    Route::get('/search-users', [UserController::class, 'search']);


});

Route::middleware('auth:api')->get('/user', function (Request $request) {
   // return $request->user();
   // $success['token'] = auth()->user()->createToken('authToken')->accessToken;
    $success['user'] =$request->user();
    return response()->json(['success' => $success])->setStatusCode(200);
});

Route::middleware('auth:api')->post('/logout', [AuthController::class, 'logout']);
