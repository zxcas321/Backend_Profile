<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaController extends Controller
{
    public function show(Request $request, Media $media)
    {
        return response()->json([
            'success' => true,
            'message' => 'Success get media',
            'data' => [
                'uuid' => $media->uuid,
                'file_name' => $media->file_name,
                'disk' => $media->disk,
                'content_type' => $media->mime_type,
                'presign_url' => $media->getTemporaryUrl(now()->addMinutes(5))
            ]
        ]);
    }
}
