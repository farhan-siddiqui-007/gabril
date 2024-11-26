<?php

namespace App\Helpers;

use Carbon\Carbon;
use Google\Client as GoogleClient;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DynamicNotification;
use Illuminate\Support\Facades\Log;

class Helper
{
    public static function sendFcmNotification($userIds, $title, $description, $icon = null)
    {
        // Fetch users with valid FCM tokens
        $users = User::whereIn('id', $userIds)
            ->get();
        if ($users->isEmpty()) {
            return ['success' => false, 'message' => 'No users with valid FCM tokens'];
        }
        $desktop_fcm = $users->pluck('desktop_fcm')->toArray();
        $mobile_fcm = $users->pluck('mobile_fcm')->toArray();
        $fcmTokens =array_merge($desktop_fcm,$mobile_fcm);
        // Load FCM credentials
        $projectId = config('services.fcm.project_id');
        $credentialsFilePath =config('services.fcm.file');
        if (!file_exists($credentialsFilePath)) {
            return ['success' => false, 'message' => 'FCM credentials file not found'];
        }
        // Initialize Google Client
        $client = new GoogleClient();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->refreshTokenWithAssertion();
        $token = $client->getAccessToken();
        if (!isset($token['access_token'])) {
            return ['success' => false, 'message' => 'Unable to fetch access token'];
        }

        $accessToken = $token['access_token'];

        // FCM payload
        $headers = [
            "Authorization: Bearer $accessToken",
            'Content-Type: application/json',
        ];

        $data = [
            "message" => [
                "registration_ids" => $fcmTokens, // Multiple tokens
                "notification" => [
                    "title" => $title,
                    "body" => $description,
                    "icon" => $icon
                ]
                // ,
            //     "data" => [
            //         "click_action" => "FLUTTER_NOTIFICATION_CLICK",
            //         "title" => $title,
            //         "body" => $description,
            //         "icon" => $icon, // Include icon in custom data
            //     ],
            ]
        ];

        $payload = json_encode($data);

        // CURL request to FCM
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        // Handle FCM response
        if ($err) {
            return ['success' => false, 'message' => 'Curl Error: ' . $err];
        }

        $responseDecoded = json_decode($response, true);
        dd($users,$fcmTokens,$response);
        Log::info($fcmTokens);
        if (isset($responseDecoded['error'])) {
            return ['success' => false, 'message' => 'FCM Error', 'details' => $responseDecoded];
        }


        // Laravel Notifications
        Notification::send($users, new DynamicNotification($title, $description, $icon));

        // return ['success' => true, 'message' => 'Notifications sent successfully', 'response' => $responseDecoded];
    }

    public function sendFcmNotification1($users =[],$title,$description,$icon)
    {
        $user = \App\Models\User::find($request->user_id);
        $fcm = $user->fcm_token;

        if (!$fcm) {
            return response()->json(['message' => 'User does not have a device token'], 400);
        }

        $title = $request->title;
        $description = $request->body;
        $projectId = config('services.fcm.project_id');
        $credentialsFilePath = Storage::path('app/json/file.json');
        $client = new GoogleClient();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->refreshTokenWithAssertion();
        $token = $client->getAccessToken();

        $access_token = $token['access_token'];

        $headers = [
            "Authorization: Bearer $access_token",
            'Content-Type: application/json'
        ];

        $data = [
            "message" => [
                // "token" => $fcm,
                "registration_ids" => $firebaseToken,
                "notification" => [
                    "title" => $title,
                    "body" => $description,
                ],
            ]
        ];
        $payload = json_encode($data);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_VERBOSE, true); // Enable verbose output for debugging
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            return response()->json([
                'message' => 'Curl Error: ' . $err
            ], 500);
        } else {
            return response()->json([
                'message' => 'Notification has been sent',
                'response' => json_decode($response, true)
            ]);
        }
    }
    function uploader($request,$fieldName, $folder = 'uploaded/files')
    {
        ini_set('post_max_size', '20000M');
        ini_set('upload_max_filesize', '20000M');
        ini_set('max_execution_time', 20000); // in seconds
        if ($request->hasFile($fieldName)) {
            $uploaded = $request->file($fieldName);

            // Get the original filename
            $originalName = $uploaded->getClientOriginalName();

            // Remove spaces from the original filename
            $originalName = str_replace(' ', '_', $originalName); // Replace spaces with underscores


            // Get the file extension
            $extension = $uploaded->getClientOriginalExtension();

            // Create a new filename with a timestamp
            $timestamp = now()->format('YmdHis'); // Format: YYYYMMDDHHMMSS
            $newFileName = pathinfo($originalName, PATHINFO_FILENAME) . "_{$timestamp}." . $extension;

            // Store the uploaded in the public storage under the specified folder
            return $uploaded->storeAs($folder, $newFileName, 'public');
        }
        return null;
    }

}
