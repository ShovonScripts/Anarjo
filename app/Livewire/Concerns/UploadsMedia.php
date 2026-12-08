<?php

namespace App\Livewire\Concerns;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

trait UploadsMedia
{
    protected function storeMedia(UploadedFile $file, string $folder, string $disk = 'public'): string
    {
        $path = $file->store($folder, $disk);
        if (! $path) {
            throw new RuntimeException('Failed to store uploaded file.');
        }

        $name = $file->getClientOriginalName() ?: basename($path);
        $mime = $file->getMimeType() ?: ($file->getClientMimeType() ?: 'application/octet-stream');
        $size = $file->getSize();

        Media::create([
            'name' => Str::limit($name, 255, ''),
            'path' => $path,
            'type' => Str::limit($mime, 255, ''),
            'size' => is_int($size) && $size >= 0 ? $size : 0,
            'disk' => $disk,
        ]);

        return $path;
    }
}
