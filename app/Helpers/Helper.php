<?php

namespace App\Helpers;

use Carbon\Carbon;

class Helper
{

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
