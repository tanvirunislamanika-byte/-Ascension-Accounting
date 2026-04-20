<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Media
{
    public static function url(?string $path): ?string
    {
        $path = $path !== null ? trim($path) : null;
        if ($path === null || $path === '') {
            return null;
        }

        if (preg_match('/^(https?:)?\\/\\//i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }

        // If it's already an absolute path on this host.
        if (str_starts_with($path, '/')) {
            return $path;
        }

        // Support legacy/public uploads (e.g. "uploads/..." stored directly under public/).
        $publicDirect = public_path($path);
        if (is_file($publicDirect)) {
            return asset($path);
        }

        // Support "public" disk paths (storage/app/public/*) exposed via public/storage symlink.
        $publicStorage = public_path('storage/' . $path);
        if (is_file($publicStorage)) {
            return asset('storage/' . $path);
        }

        // Default: assume it belongs to the "public" disk.
        return Storage::disk('public')->url($path);
    }
}

