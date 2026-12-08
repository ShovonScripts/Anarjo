<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    public function image(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $file = $request->file('image');
        $path = $file->store('blog-images', 'public');
        if (! $path) {
            return response()->json(['error' => 'Failed to store image.'], 500);
        }

        $name = $file->getClientOriginalName() ?: basename($path);
        $mime = $file->getMimeType() ?: ($file->getClientMimeType() ?: 'application/octet-stream');
        $size = $file->getSize();

        Media::create([
            'name' => Str::limit($name, 255, ''),
            'path' => $path,
            'type' => Str::limit($mime, 255, ''),
            'size' => is_int($size) && $size >= 0 ? $size : 0,
            'disk' => 'public',
        ]);

        return response()->json([
            'location' => asset('storage/'.$path),
        ]);
    }
}
