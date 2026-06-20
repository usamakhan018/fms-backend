<?php

use Illuminate\Http\UploadedFile;
use Spatie\Permission\Models\Permission;

function helper()
{
    return "I am helper";
}

function sendResponse($message, $data, $errors = [], $status = 200)
{
    return response()->json(
        [
            'message' => $message,
            'data' => $data,
            'errors' => $errors
        ],
        $status
    );
}


function uploadFile(UploadedFile $file = null, $path = 'uploads')
{
    $fileName = null;
    if ($file) {
        $fileName = $path . '/' . time() . '_' . $file->getClientOriginalName();
        $file->move(public_path($path), $fileName);
    }
    return $fileName;
}
