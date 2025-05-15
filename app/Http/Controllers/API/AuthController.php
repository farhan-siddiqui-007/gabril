<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Hash;
use App\Models\User;
use App\Models\Product;
use Validator;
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
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
            // 'mobile_number' => 'required',
        ]);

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
          $validator = $request->validate([
              'email' => 'email|required',
              'password' => 'required'
          ]);
          if (!auth()->attempt($validator)) {
            return response()->json([
                'success' => false,
                'errors' => 'Unauthorised'
            ], 401); // 401 is the status code for Unauthorized
          } else {
              $success['token'] = auth()->user()->createToken('authToken')->accessToken;
              $success['user'] = auth()->user();
              return response()->json(['success' => $success])->setStatusCode(200);
          }
      }

      public function profileedit(Request $request){

        //validator place
        $user = auth()->user();

        $users = user::find($user->id);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);

            // Generate the full URL
            $imageUrl = url('images/' . $imageName);
            $users->image = $imageUrl;
        }
        $users->name = $request->name;
        $users->save();
        $responseData['success'] =
                [
                "user" => $users
                ];


        return response()->json($responseData);


      }
      public function updateDevicetoken(Request $request)
      {
          $request->validate([
              'mobile_fcm' => 'required|string',
              'user_id'    =>'required'
          ]);

          $user = User::find($request->user_id);
          $user->device_token = $request->mobile_fcm;
          $user->save();

          return response()->json([
              'message' => 'FCM token updated successfully',
          ]);
      }


    public function logout(Request $request)
    {
        $user = $request->user();
        $user->token()->revoke();

        $user->device_token = null;
        $user->save();

        // Step 3: Return response
        return response()->json([
            'message' => 'Logout successful. Token revoked and FCM token removed.'
        ], 200);
    }

}
