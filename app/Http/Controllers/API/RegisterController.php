<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Validator;


/**
 * @OA\Tag(
 *     name="Authentication",
 *     description="API Endpoints for user authentication"
 * )
 */
class RegisterController extends BaseController
{
    // /**
    //  * @OA\Post(
    //  *      path="/api/register",
    //  *      operationId="registerUser",
    //  *      tags={"Authentication"},
    //  *      summary="Register a new user",
    //  *      @OA\RequestBody(
    //  *          required=true,
    //  *          @OA\MediaType(
    //  *              mediaType="application/json",
    //  *              @OA\Schema(
    //  *                  @OA\Property(
    //  *                      property="name",
    //  *                      type="string",
    //  *                      example="John Doe"
    //  *                  ),
    //  *                  @OA\Property(
    //  *                      property="email",
    //  *                      type="string",
    //  *                      example="johndoe@example.com"
    //  *                  ),
    //  *                  @OA\Property(
    //  *                      property="phone",
    //  *                      type="string",
    //  *                      example="+123456789"
    //  *                  ),
    //  *                  @OA\Property(
    //  *                      property="password",
    //  *                      type="string",
    //  *                      example="password123"
    //  *                  ),
    //  *                  @OA\Property(
    //  *                      property="c_password",
    //  *                      type="string",
    //  *                      example="password123"
    //  *                  )
    //  *              )
    //  *          )
    //  *      ),
    //  *      @OA\Response(
    //  *          response=201,
    //  *          description="User registered successfully.",
    //  *          @OA\JsonContent(
    //  *              @OA\Property(property="token", type="string", example="some_access_token"),
    //  *              @OA\Property(property="name", type="string", example="John Doe")
    //  *          )
    //  *      ),
    //  *      @OA\Response(
    //  *          response=400,
    //  *          description="Validation Error",
    //  *          @OA\JsonContent(
    //  *              @OA\Property(property="success", type="boolean", example=false),
    //  *              @OA\Property(property="message", type="string", example="Validation errors occurred."),
    //  *              @OA\Property(property="errors", type="object")
    //  *          )
    //  *      )
    //  * )
    //  */

    // public function register(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required',
    //         'email' => 'required|email',
    //         'phone' => 'required',
    //         'password' => 'required',
    //         'c_password' => 'required|same:password',
    //     ]);

    //     if($validator->fails()){
    //         return $this->sendError('Validation Error.', $validator->errors());
    //     }

    //     $input = $request->all();
    //     $input['password'] = bcrypt($input['password']);
    //     $user = User::create($input);
    //     $success['token'] =  $user->createToken('MyApp')->accessToken;
    //     $success['name'] =  $user->name;

    //     return $this->sendResponse($success, 'User register successfully.');
    // }

    // /**
    //  * @OA\Post(
    //  *      path="/api/login",
    //  *      operationId="loginUser",
    //  *      tags={"Authentication"},
    //  *      summary="Login a user",
    //  *      @OA\RequestBody(
    //  *          required=true,
    //  *          @OA\MediaType(
    //  *              mediaType="application/json",
    //  *              @OA\Schema(
    //  *                  @OA\Property(
    //  *                      property="email",
    //  *                      type="string",
    //  *                      example="johndoe@example.com"
    //  *                  ),
    //  *                  @OA\Property(
    //  *                      property="password",
    //  *                      type="string",
    //  *                      example="password123"
    //  *                  ),
    //  *              )
    //  *          )
    //  *      ),
    //  *      @OA\Response(
    //  *          response=200,
    //  *          description="User logged in successfully.",
    //  *          @OA\JsonContent(
    //  *              @OA\Property(
    //  *                  property="token",
    //  *                  type="string",
    //  *                  example="some_access_token"
    //  *              ),
    //  *              @OA\Property(
    //  *                  property="name",
    //  *                  type="string",
    //  *                  example="John Doe"
    //  *              )
    //  *          )
    //  *      ),
    //  *      @OA\Response(
    //  *          response=401,
    //  *          description="Unauthorized access",
    //  *          @OA\JsonContent(
    //  *              @OA\Property(property="success", type="boolean", example=false),
    //  *              @OA\Property(property="message", type="string", example="Unauthorized.")
    //  *          )
    //  *      )
    //  * )
    //  */

    // public function login(Request $request)
    // {
    //     if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
    //         $user = Auth::user();
    //         $success['token'] =  $user->createToken('MyApp')-> accessToken;
    //         $success['name'] =  $user->name;

    //         return $this->sendResponse($success, 'User login successfully.');
    //     }
    //     else{
    //         return $this->sendError('Unauthorised.', ['errors'=>'Unauthorised']);
    //     }
    // }
}
