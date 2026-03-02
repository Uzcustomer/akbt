<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

trait HandlesFiles
{
    /**
     * Upload image or file and return saved path
     */
    public function uploadFile($file, $folder)
    {
        if (!$file) {
            return null;
        }

        $fileName = Auth::id() . '_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        $file->storeAs($folder, $fileName, 'public');

        return $folder . '/' . $fileName;
    }

    /**
     * Delete old file if exists
     */
    public function deleteFile($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

}
