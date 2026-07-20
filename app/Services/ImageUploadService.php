<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageUploadService
{
    /**
     * Determine the filesystem root where upload directories live.
     *
     * On production (document root = project root), directories like profile/
     * sit directly under base_path(). On local dev (standard Laravel), they
     * sit under public_path(). We auto-detect by checking which path has
     * the target subdirectory.
     */
    protected static function uploadRoot(string $subdirectory = ''): string
    {
        $sub = trim($subdirectory, '/\\');
        if ($sub !== '' && is_dir(base_path($sub))) {
            $root = base_path();
        } else {
            $root = public_path();
        }
        return $sub !== '' ? $root . DIRECTORY_SEPARATOR . $sub : $root;
    }

    /**
     * Locate a file by checking both possible roots.
     * Returns [fullPath => true if found] or null.
     */
    protected static function locateFile(string $cleaned): ?string
    {
        // Remove storage/ prefix if it exists
        if (Str::startsWith($cleaned, 'storage/')) {
            $cleaned = substr($cleaned, 8);
        }

        $candidates = [
            public_path($cleaned),
            base_path($cleaned),
        ];

        foreach ($candidates as $fullPath) {
            if (File::exists($fullPath) && !File::isDirectory($fullPath)) {
                return $fullPath;
            }
        }

        return null;
    }

    /**
     * Upload an image to a directory.
     *
     * @param UploadedFile $file
     * @param string $subdirectory e.g. 'profile'
     * @param string|null $oldPath Optional old path to delete
     * @return string Relative path of the uploaded file
     */
    public static function upload(UploadedFile $file, string $subdirectory, ?string $oldPath = null): string
    {
        if ($oldPath) {
            self::delete($oldPath);
        }

        $subdirectory = trim($subdirectory, '/\\');

        $extension = $file->getClientOriginalExtension();
        if (!$extension) {
            $extension = 'jpg';
        }
        $filename = Str::uuid() . '.' . $extension;

        $targetDir = self::uploadRoot($subdirectory);
        if (!File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true, true);
        }

        $file->move($targetDir, $filename);

        return $subdirectory . '/' . $filename;
    }

    /**
     * Delete an uploaded file.
     *
     * @param string|null $path
     * @return bool
     */
    public static function delete(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $cleaned = self::cleanPublicPrefix($path);
        $fullPath = self::locateFile($cleaned);

        if ($fullPath !== null) {
            return File::delete($fullPath);
        }

        return false;
    }

    /**
     * Resolve the URL of an uploaded image.
     *
     * @param string|null $path
     * @param string $fallback
     * @return string
     */
    public static function resolveUrl(?string $path, string $fallback = 'assets/user/media/user-placeholder.png'): string
    {
        if (!$path) {
            return self::fallbackUrl($fallback);
        }

        $cleaned = self::cleanPublicPrefix($path);

        if (self::locateFile($cleaned) !== null) {
           return asset('public/' . ltrim($cleaned, '/'));        }

        return self::fallbackUrl($fallback);
    }

    /**
     * Remove the "public/" prefix before resolving or deleting.
     *
     * @param string|null $path
     * @return string|null
     */
    protected static function cleanPublicPrefix(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $path = ltrim($path, '/\\');

        if (Str::startsWith($path, 'public/')) {
            return substr($path, 7);
        }

        if (Str::startsWith($path, 'public\\')) {
            return substr($path, 7);
        }

        return $path;
    }

    /**
     * Generate fallback URL.
     *
     * @param string $fallback
     * @return string
     */
    protected static function fallbackUrl(string $fallback): string
    {
        return asset($fallback);
    }

    /**
     * Clone/copy an existing image to a unique filename.
     *
     * @param string $sourcePath Relative path or prefix-based path
     * @param string $subdirectory Target directory
     * @return string|null New relative path of the cloned file, or null on failure
     */
    public static function clone(string $sourcePath, string $subdirectory): ?string
    {
        $cleaned = self::cleanPublicPrefix($sourcePath);

        $fullSource = self::locateFile($cleaned);
        if ($fullSource === null) {
            return null;
        }

        $subdirectory = trim($subdirectory, '/\\');
        $extension = pathinfo($fullSource, PATHINFO_EXTENSION) ?: 'jpg';
        $filename = Str::uuid() . '.' . $extension;

        $targetDir = self::uploadRoot($subdirectory);
        if (!File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true, true);
        }

        if (File::copy($fullSource, $targetDir . '/' . $filename)) {
            return $subdirectory . '/' . $filename;
        }

        return null;
    }
}

