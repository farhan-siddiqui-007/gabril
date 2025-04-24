<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging;
use App\Models\User;
use Kreait\Firebase\Factory;

class NotificationController extends BaseController
{
    public function sendNotification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'title'   => 'required|string|max:255',
            'body'    => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Get user FCM token
       $token = User::where('id', $request->user_id)->value('device_token');
      //  $token="esljj9Gr3U9Nu41Y9381dh:APA91bGOtxH_MAIBJ3jqUpTwSc6EOAN17zLV3UMfO8UcCllTB21ydUJtyFZ6EqNhK7_G57yu3v8Y_TROZa_9k8kILaKnxugJUoJAoJUeY31EyKrKv_EceI0";

        if (!empty($token)) {
          //  return response()->json(['error' => 'No FCM token found for this user'], 404);


        try {
              // Firebase Factory setup
        $factory = (new Factory)->withServiceAccount(config('firebase.credentials'));
        $messaging = $factory->createMessaging();

            $message = CloudMessage::withTarget('token', $token)
                ->withNotification(Notification::create($request->title, $request->body));

            $messaging->send($message);

            return response()->json(['success' => 'Notification sent successfully']);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to send notification',
                'details' => $e->getMessage()
            ], 500);
        }
      }
    }
}
