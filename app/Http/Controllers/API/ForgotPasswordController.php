<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ResetCodePassword;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendCodeResetPassword;
use App\Mail\SendCodeEmailCheck;
class ForgotPasswordController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/forgot-password",
     *     summary="Send reset password code",
     *     description="Send a reset password code to the user's email.",
     *     tags={"Password Reset"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email"},
     *             @OA\Property(property="email", type="string", format="email", description="The user's email address")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Reset password code sent successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Reset password link has been sent.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="errors", type="object",
     *                 @OA\Property(property="email", type="array",
     *                     @OA\Items(type="string", example="The selected email is invalid.")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users',
        ]);
        // Delete all old code that user send before.
        ResetCodePassword::where('email', $request->email)->delete();
        // Generate random code
        $data['code'] = mt_rand(100000, 999999);
        // Create a new code
        $codeData = ResetCodePassword::create($data);
        Mail::to($request->email)->send(new SendCodeResetPassword($codeData->code));
        return response()->json([
            'success' => true,
            'message' =>   trans('passwords.sent')
        ], 200);
    }
}
