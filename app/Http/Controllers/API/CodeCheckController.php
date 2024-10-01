<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ResetCodePassword;
use App\Models\User;
use Hash;

class CodeCheckController extends Controller
{
     /**
     * @OA\Post(
     *     path="/api/v1/password/reset",
     *     summary="Reset user password using a verification code",
     *     description="Validates the provided code, checks if it has expired, and updates the user's password.",
     *     operationId="resetPasswordUsingCode",
     *     tags={"Password"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"code", "password", "password_confirmation"},
     *             @OA\Property(property="code", type="string", description="Reset code received via email"),
     *             @OA\Property(property="password", type="string", format="password", description="New password"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", description="Confirm new password")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Password successfully reset",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Password has been successfully reset")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Invalid code or password validation failed",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="errors", type="string", example="The provided code has expired.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="User not found.")
     *         )
     *     )
     * )
     */
    public function __invoke(Request $request)
    {

        $request->validate([
            'code' => 'required|string|exists:reset_code_passwords',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // find the code
        $passwordReset = ResetCodePassword::firstWhere('code', $request->code);

        // check if it does not expired: the time is one hour
        if ($passwordReset->created_at > now()->addHour()) {
            $passwordReset->delete();
            return response()->json([
                'success' => false,
                'errors' =>  trans('passwords.code_is_expire')
            ], 422);
           // return response(['message' => trans('passwords.code_is_expire')], 422);
        }

        // find user's email
        $user = User::firstWhere('email', $passwordReset->email);
        $data=$request->all();
        $password=$data['password'];
       // dd($password);

        // update user password
        $user->update(['password'=>Hash::make($password)]);

        // delete current code
        $passwordReset->delete();
        return response()->json([
            'success' => true,
            'message' =>  'password has been successfully reset'
        ], 200);
       // return response(['message' =>'password has been successfully reset'], 200);
    }
}
