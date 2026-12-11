<?php
namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageStore
{
    /** Random name; extension from the detected MIME type, never the client's filename. */
    public static function store(UploadedFile $f, string $dir): string
    {
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$f->getMimeType()] ?? abort(422);
        return $f->storeAs($dir, Str::uuid() . '.' . $ext, 'public');
    }
}
