<?php

use Illuminate\Support\Facades\Storage;

if (!function_exists('imageUrl')) {
    /**
     * Resolve an image value to a displayable URL.
     *
     * Handles, in order:
     *   - empty value            -> $fallback (or null)
     *   - absolute http(s) URL   -> returned as-is
     *   - "images/..."           -> static file in public/
     *   - "storage/..."          -> file behind the public/storage symlink
     *   - file on the local public disk (storage/app/public)
     *   - file on the default disk (Supabase/S3 in production)
     *   - file committed under public/
     *   - basename match in public/images/
     *
     * @param  string|null  $image     Stored image path or URL.
     * @param  string|null  $fallback  Relative public path used when missing.
     * @return string|null
     */
    function imageUrl($image, $fallback = null)
    {
        if ($image === null || $image === '') {
            return $fallback !== null ? asset(ltrim($fallback, '/')) : null;
        }

        $path = str_replace('\\', '/', trim((string) $image));

        // Already an absolute URL (external or Supabase public URL).
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        // Normalise leading slash and an optional "public/" prefix.
        $path = ltrim($path, '/');
        if (str_starts_with($path, 'public/')) {
            $path = substr($path, 7);
        }

        // Static files committed under public/images/.
        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        // Files served through the public/storage symlink.
        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        // 1) Existing images on the local public disk (also covers files baked
        //    into the Docker image so old uploads keep working).
        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        // 2) Default disk may be Supabase/S3 in production. Only treat the path
        //    as a cloud upload when it lives in a sub-folder (uploads are always
        //    stored as "folder/file.ext" by the controllers). Bare file names
        //    are static or legacy references and fall through below so the
        //    local/fallback resolution still applies.
        $default = config('filesystems.default', 'public');
        if ($default !== 'public' && str_contains($path, '/')) {
            return Storage::disk($default)->url($path);
        }

        // 3) File committed directly under public/.
        if (file_exists(public_path($path))) {
            return asset($path);
        }

        // 4) Common image folder under public/ (e.g. director-portrait.jpg).
        if (file_exists(public_path('images/' . basename($path)))) {
            return asset('images/' . basename($path));
        }

        // Nothing found.
        return $fallback !== null ? asset(ltrim($fallback, '/')) : null;
    }
}

if (!function_exists('getNewsImage')) {
    /**
     * Resolve a news image; returns $fallback (null by default) when empty so
     * callers can render their own placeholder.
     */
    function getNewsImage($image, $fallback = null)
    {
        if ($image === null || $image === '') {
            return $fallback !== null ? asset(ltrim($fallback, '/')) : null;
        }

        return imageUrl($image, $fallback);
    }
}

if (!function_exists('getBookImage')) {
    /**
     * Resolve a book cover; falls back to the book placeholder when empty
     * unless a custom $fallback is supplied.
     */
    function getBookImage($image, $fallback = null)
    {
        if ($image === null || $image === '') {
            return $fallback !== null
                ? asset(ltrim($fallback, '/'))
                : asset('images/book-placeholder.svg');
        }

        return imageUrl($image, $fallback);
    }
}

if (!function_exists('getAnnouncementImage')) {
    /**
     * Resolve an announcement image; returns $fallback (null by default).
     */
    function getAnnouncementImage($image, $fallback = null)
    {
        if ($image === null || $image === '') {
            return $fallback !== null ? asset(ltrim($fallback, '/')) : null;
        }

        return imageUrl($image, $fallback);
    }
}
