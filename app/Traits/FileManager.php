<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait FileManager
{
    /**
     * @param UploadedFile|string $file
     * @param string $folder
     * @param string $disk
     * @return string
     */
    public function uploadFile($file, string $folder = 'uploads', string $disk = 'public'): string
    {
        if ($file instanceof UploadedFile) {
            return $file->store($folder, $disk);
        }
        return $file;
    }

    /**
     * @param string|null $path
     * @param string $disk
     * @return void
     */
    public function deleteFile(?string $path, string $disk = 'public'): void
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
