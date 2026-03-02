<?php

namespace App\Services;

use App\Traits\HandlesFiles;

class BookUploadService
{
    use HandlesFiles;

    /**
     * Handle book face image upload
     */
    public function uploadImage($request, $oldPath = null)
    {
        if ($request->hasFile('file')) {
            // eski faylni o'chiramiz
            $this->deleteFile($oldPath);

            // yangi faylni yuklaymiz
            return $this->uploadFile($request->file('file'), 'books/face/images');
        }

        return $oldPath;
    }

    /**
     * Handle full_text file upload
     */
    public function uploadFullText($request, $oldPath = null)
    {
        if ($request->hasFile('full_text')) {
            // eski faylni o'chiramiz
            $this->deleteFile($oldPath);

            $file = $request->file('full_text');
            $path = $this->uploadFile($file, 'books/fulltext');

            return [
                'path'   => $path,
                'format' => $file->getClientOriginalExtension(),
                'mime'   => $file->getMimeType(),
                'size'   => $file->getSize(),
            ];
        }

        // agar fayl yangilanmasa — eski ma'lumot qaytariladi
        return [
            'path'   => $oldPath,
            'format' => $request->input('file_format'),
            'mime'   => $request->input('file_format_type'),
            'size'   => $request->input('file_size'),
        ];
    }
}
