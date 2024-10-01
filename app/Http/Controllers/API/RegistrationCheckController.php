<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ResetCodePassword;
use App\Models\User;
use Hash;
    /**
 * @OA\Tag(
 *     name="Password Reset",
 *     description="API Endpoints for password reset operations"
 * )
 */
class RegistrationCheckController extends Controller
{

 /**
     * @OA\Post(
     *      path="/api/registration-check",
     *      operationId="checkResetCode",
     *      tags={"Password Reset"},
     *      summary="Verify the reset code for password reset",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  @OA\Property(
     *                      property="code",
     *                      type="string",
     *                      example="123456"
     *                  )
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Email has been verified successfully.",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=true
     *              ),
     *              @OA\Property(
     *                  property="message",
     *                  type="string",
     *                  example="Email has been verified"
     *              )
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Code is expired or invalid",
     *          @OA\JsonContent(
     *              @OA\Property(
     *                  property="success",
     *                  type="boolean",
     *                  example=false
     *              ),
     *              @OA\Property(
     *                  property="errors",
     *                  type="string",
     *                  example="The reset code has expired."
     *              )
     *          )
     *      )
     * )
     */
    public function __invoke(Request $request)
    {

        $request->validate([
            'code' => 'required|exists:reset_code_passwords',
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
        }
        // delete current code
        $passwordReset->delete();
        return response()->json([
            'success' => true,
            'message' =>  'Email has been verified'
        ], 200);
       // return response(['message' =>'password has been successfully reset'], 200);
    }
}
