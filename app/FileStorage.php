<?php

namespace App;

use Illuminate\Support\Facades\Log;
use Nette\Utils\Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

trait FileStorage
{


    public function manageAttachment($file, $folder)
    {
        $fileName = Str::random(16) . time() . '.' . $file->getClientOriginalExtension();

        $folderPath = $folder . '/';
        $folderPath .= now()->format('Y') . '/';
        $folderPath .= now()->format('F') . '/';
        $folderPath .= now()->format('d') . '/';
        $folderPath .= $fileName;

        $this->saveAttachment($folderPath, $file);

        return [
            'path' => $folderPath,
            'new_name' => $fileName
        ];
    }

    public function manageImage($image, $folder)
    {
        $fileName = Str::random(16) . time() . '.' . $image->getClientOriginalExtension();

        $folderPath = $folder . '/';
        $folderPath .= now()->format('Y') . '/';
        $folderPath .= now()->format('F') . '/';
        $folderPath .= now()->format('d');

        $initImage = Image::make($image)->orientate();

        // Saves compress size
        $compressPath = $folderPath . '/compress/' . $fileName;
        $compressImage = $initImage->encode('jpg', 50);

        $this->saveFile(
            $compressPath,
            $compressImage,
            true
        );

        // Saves thumbnail size
        $thumbPath = $folderPath . '/thumbnail/' . $fileName;
        $thumbImage = $initImage->fit(100, 100)->encode('jpg', 75);

        $this->saveFile(
            $thumbPath,
            $thumbImage,
            true
        );

        return [
            'compress_path' => $compressPath,
            'thumbnail_path' => $thumbPath,
            'new_name' => $fileName
        ];
    }

    public function saveFile($barangay, $path, $file, $isBase64 = false)
    {
        $diskPath = config('filesystems.disks.spaces.directory_env', '');
        $disk = 'spaces';
        if (env('APP_ENV') === 'local') {
            $disk = 'public';
        }

        // Build full path, handling empty diskPath
        $fullPath = $diskPath ? "{$diskPath}/{$barangay}/{$path}" : "{$barangay}/{$path}";
        $contents = !$isBase64 ? fopen($file, 'r') : $file;

        $success = Storage::disk($disk)->put($fullPath, $contents, 'public');

        Log::info("Saving file to Spaces", [
            'path' => $fullPath,
            'success' => $success,
        ]);

        return $success ? $fullPath : null;
    }

    public function savePDF($path, $file)
    {
        if (env('APP_ENV') == 'production'):
            return Storage::disk('s3')->put(
                'storage/' . $path,
                $file
            );
        else:
            return Storage::disk('public')->put(
                $path,
                $file
            );
        endif;
    }

    public function saveAttachment($path, $file)
    {
        if (env('APP_ENV') == 'production'):
            return Storage::disk('s3')->put(
                'storage/' . $path,
                file_get_contents($file)
            );
        else:
            return Storage::disk('public')->put(
                $path,
                file_get_contents($file)
            );
        endif;
    }

    public function deleteFile($path)
    {
        if (env('APP_ENV') == 'production'):
            if (!Storage::disk('s3')->exists($path))
                return false;

            return Storage::disk('s3')->delete(
                'storage/' . $path
            );
        else:
            if (!Storage::disk('public')->exists($path))
                return false;

            return Storage::disk('public')->delete(
                $path
            );
        endif;
    }

    public static function base64ToFile($base64File)
    {
        list($type, $file) = explode(';', $base64File);
        list(, $file) = explode(',', $file);
        return base64_decode($file);
    }

    public function saveFileAndPhoto($folderName, $request, $fieldName = 'photo')
    {
        if ($request->hasFile($fieldName)) {
            $file = $request->file($fieldName);
            $extension = $file->getClientOriginalExtension();

            Log::info("File info", [
                'original_name' => $file->getClientOriginalName(),
                'path' => $file->getPathname(),
                'is_valid' => $file->isValid(),
                'mime_type' => $file->getMimeType(),
                'size_kb' => $file->getSize() / 1024,
            ]);

            // Add extension that acceptable in here
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'xls', 'xlsx', 'pdf'];

            if (!in_array(strtolower($extension), $allowedExtensions)) {
                Log::warning("Unsupported file extension: $extension");
                return '';
            }

            $fileName = Str::random(16) . time() . '.' . $extension;
            $filePath = $folderName . now()->format('Y/m/d') . '/' . $fileName;

            return $this->saveFile(tenant('barangay_id'), $filePath, $file->getPathname(), false);
        }
        Log::info($request);
        return '';
    }

    public function updateFileAndPhoto($request, $existingPhotoPath = null, $folderName, $fieldName = 'photo')
    {
        if ($request->hasFile($fieldName)) {

            if ($existingPhotoPath) {
                Log::info("Deleting path {$existingPhotoPath}");
                Storage::disk('spaces')->delete($existingPhotoPath);
            }

            $file = $request->file($fieldName);
            $file = $request->file($fieldName);
            $fileName = Str::random(16) . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $folderName . now()->format('Y/m/d') . '/' . $fileName;


            return $this->saveFile(tenant('barangay_id'), $filePath, $file->getPathname(), false);
        }

        return $existingPhotoPath;
    }

    public function deleteFileAndPhoto($path)
    {
        $disk = 'public';
        
        if(app()->environment('production')) {
            $disk = 'spaces';
        }

        if ($path == null || $path == '')
            return false;
        if (!Storage::disk($disk)->exists($path))
            return false;

        if (!$path) {
            Log::warning('deleteFileAndPhoto called with null path');
            return false;
        }
        if (Storage::disk($disk)->exists($path))
            return Storage::disk($disk)->delete(
                $path
            );
        return false;
    }
}
