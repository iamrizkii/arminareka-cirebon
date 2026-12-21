<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Handles direct file uploads under public/uploads for shared-hosting compatibility.
 */
class PublicUpload
{
    public static function store(UploadedFile $file, string $subdir, ?string $prefix = null): string
    {
        $cleanSubdir = trim(str_replace(['..', '\\'], ['', '/'], $subdir), '/');
        $targetDir = public_path('uploads/'.$cleanSubdir);

        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slug = Str::slug($prefix ? "{$prefix}-{$baseName}" : $baseName);
        $slug = $slug !== '' ? Str::limit($slug, 60, '') : 'file';
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');

        $filename = $slug.'-'.Str::lower(Str::random(6)).'.'.$extension;
        $file->move($targetDir, $filename);

        return 'uploads/'.$cleanSubdir.'/'.$filename;
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (! Str::startsWith($normalized, 'uploads/')) {
            return;
        }

        $fullPath = public_path($normalized);
        if (File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
