<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;

trait HandlesFileUpload
{
    /**
     * Handle a file upload and return its metadata.
     *
     * @param UploadedFile|null $file
     * @param string $path
     * @param string $disk
     * @return array
     */
    public function handleFileUpload(?UploadedFile $file, string $path = 'uploads', string $disk = 'public'): array
    {
        if (!$file) {
            return [
                'file_name' => null,
                'file_path' => null,
                'file_mime' => null,
                'file_size' => null,
            ];
        }

        return [
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $file->store($path, $disk),
            'file_mime' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ];
    }
}
