<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploader
{
    public static function disk(): string
    {
        return config('filesystems.default') === 's3' ? 's3' : 'public';
    }

    public static function upload(?UploadedFile $file, string $directory, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $disk = self::disk();

        if ($oldPath && Storage::disk($disk)->exists($oldPath)) {
            Storage::disk($disk)->delete($oldPath);
        }

        return $file->storePublicly($directory, $disk);
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = self::disk();

        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $disk = self::disk();

        if ($disk === 's3' && ! config('filesystems.disks.s3.url')) {
            $endpoint = rtrim((string) config('filesystems.disks.s3.endpoint'), '/');
            $bucket = (string) config('filesystems.disks.s3.bucket');
            if ($endpoint !== '' && $bucket !== '' && str_ends_with($endpoint, '/storage/v1/s3')) {
                $base = substr($endpoint, 0, -strlen('/storage/v1/s3'));
                return "{$base}/storage/v1/object/public/{$bucket}/" . ltrim($path, '/');
            }
        }

        return Storage::disk($disk)->url($path);
    }
}
