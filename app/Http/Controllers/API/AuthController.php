<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Hash;
use App\Models\User;
use App\Models\Product;
use Validator;
use App\Helpers\Helper;
use App\Http\Resources\Product as ProductResource;
class AuthController extends Controller
{
        /**
     * @OA\Post(
     * path="/api/register",
     *   tags={"Register"},
     *   summary="Register",
     *   operationId="register",
     *
     *  @OA\Parameter(
     *      name="name",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *           type="string"
     *      )
     *   ),
     *  @OA\Parameter(
     *      name="email",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *           type="string"
     *      )
     *   ),

     *   @OA\Parameter(
     *      name="password",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *           type="string"
     *      )
     *   ),
     *      @OA\Parameter(
     *      name="password_confirmation",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *           type="string"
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
      public function register(Request $request)
      {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
        ]);
        if($validator->fails()){
           return  response()->json(['errors' => $validator->errors()], 422);
        }
        try {
            $data = $request->all();
            $data['password'] = Hash::make($data['password']);
            $user = User::create($data);
            $success['token'] =  $user->createToken('authToken')->accessToken;
            $success['user'] =  $user;

            return response()->json(['success' => $success]);
        } catch (\Exception $e) {
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                // Handle validation errors
                return response()->json(['errors' => $e->errors()], 422);
            }

            // Handle other unexpected errors
            return response()->json(['errors' => 'Something went wrong. Please try again later.'], 500);
        }
        }
       /**
     * @OA\Post(
     ** path="/api/login",
     *   tags={"Login"},
     *   summary="Login",
     *   operationId="login",
     *
     *   @OA\Parameter(
     *      name="email",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *           type="string"
     *      )
     *   ),
     *   @OA\Parameter(
     *      name="password",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *          type="string"
     *      )
     *   ),
     *   @OA\Response(
     *      response=200,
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

     public function login(Request $request)
     {
         // Validate the request inputs
         $validator = Validator::make($request->all(), [
             'email' => 'required|email|exists:users,email', // Proper email validation
             'password' => 'required',
         ], ['email.exists' => "Email is not registered!"]);

         // If validation fails, return error response
         if ($validator->fails()) {
             return response()->json(['errors' => $validator->errors()], 422);
         }

         // Attempt to log the user in with credentials
         $credentials = $request->only('email', 'password');  // Extract email and password
         if (!auth()->attempt($credentials)) {
             return response()->json([
                 'success' => false,
                 'errors' => 'Unauthorized. Invalid email or password.',
             ], 401);  // Return Unauthorized status
         }

         // If it's a web login and web access is restricted
         if (isset($request->is_web) && $request->is_web == 1 && auth()->user()->organization_id == null) {
             return response()->json([
                 'errors' => ["As an individual account holder, web access is currently unavailable. Please use our mobile application for all services."]
             ], 422);
         }

         // Generate access token upon successful login
         $success['token'] = auth()->user()->createToken('authToken')->accessToken;
         $success['organization'] = auth()->user()->organization ?? [];
         $success['user'] = auth()->user() ?? [];
         $success['user_id'] = auth()->user()->id ?? "";
         // Return success response
         return response()->json(['success' => $success], 200);
     }
      public function logout(Request $request)
     {
         $request->user()->tokens()->delete();

         return response()->json([
             'message' => 'Logged out successfully'
         ]);
     }
      public function profileedit(Request $request){
        //validator place
        $user = auth()->user();
        $users = user::find($user->id);
        // If the email has changed, check if it already exists in the database
        if ($request->email !== $user->email) {
            $emailExists = User::where('email', $request->email)
                ->where('id', '!=', $user->id)
                ->exists();

            if ($emailExists) {
                return response()->json([
                    'message' => 'The email address is already in use by another user.'
                ], 422);
            }else {
            $user->status =0;
            $user->email_verified_at=null;
            }
        }
        // Update the user's profile image if it has been uploaded
        $users->image = Helper::uploader($request,'image', 'uploaded/profile_image');
        // if ($request->hasFile('image')) {
        //     $image = $request->file('image');
        //     $imageName = time() . '.' . $image->getClientOriginalExtension();
        //     $image->move(public_path('images'), $imageName);

        //     // Generate the full URL
        //     $imageUrl = url('images/' . $imageName);
        //     $users->image = $imageUrl;
        // }
        $users->name = $request->name;
        $users->email = $request->email;
        $users->phone = $request->phone;
        $users->save();
        $responseData['success'] =
                [
                "user" => $users
                ];


        return response()->json($responseData);


      }


}
