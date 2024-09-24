<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ResetCodePassword;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendCodeResetPassword;
use App\Mail\SendCodeEmailCheck;
class EmailCheckController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|unique:users,email',
        ]);

        // Delete all old code that user send before.
        ResetCodePassword::where('email', $request->email)->delete();

        // Generate random code
        $data['code'] = mt_rand(100000, 999999);

        // Create a new code
        $codeData = ResetCodePassword::create($data);
        // Send email to user
        // Mail::to($request->email)->send(new SendCodeEmailCheck($codeData->code));
        return response()->json([
            'success' => true,
            "code" => $codeData->code,
            'message' =>   trans('passwords.otp')
        ], 200);

        //return response(['message' => trans('passwords.sent')], 200);
    }
}
