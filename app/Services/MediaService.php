<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Upload a file, optionally resize if it's an image.
     */
    public function upload(UploadedFile $file, string $folder = 'general', ?int $maxWidth = 1920): Media
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename  = Str::uuid() . '.' . $extension;
        $path      = "uploads/{$folder}/{$filename}";
        $mimeType  = $file->getMimeType();
        $isImage   = str_starts_with($mimeType, 'image/');

        // Make sure the directory exists
        Storage::disk('public')->makeDirectory("uploads/{$folder}");

        $width  = null;
        $height = null;

        if ($isImage && $maxWidth) {
            // Try Intervention Image v3 first, then v2, then plain fallback
            $processed = $this->processImage($file, $path, $maxWidth);

            if ($processed) {
                [$width, $height] = $processed;
            } else {
                // Fallback: store as-is without resizing
                $file->storeAs("uploads/{$folder}", $filename, 'public');
            }
        } else {
            // Non-image file — store directly
            $file->storeAs("uploads/{$folder}", $filename, 'public');
        }

        // Get actual file size from storage
        $size = Storage::disk('public')->size($path);

        return Media::create([
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'disk'        => 'public',
            'mime_type'   => $mimeType,
            'size'        => $size,
            'width'       => $width,
            'height'      => $height,
            'uploaded_by' => auth()->id(),
        ]);
    }

    /**
     * Try to process/resize the image.
     * Supports Intervention Image v3 and v2.
     * Returns [width, height] on success, null on failure.
     */
    private function processImage(UploadedFile $file, string $path, int $maxWidth): ?array
    {
        // ── Intervention Image v3 ──────────────────────────────────
        if (class_exists(\Intervention\Image\ImageManager::class)) {
            try {
                // v3 requires a driver: gd or imagick
                $driver = extension_loaded('imagick')
                    ? new \Intervention\Image\Drivers\Imagick\Driver()
                    : new \Intervention\Image\Drivers\Gd\Driver();

                $manager = new \Intervention\Image\ImageManager($driver);
                $image   = $manager->read($file->getRealPath());

                // Auto-orient based on EXIF
                if (method_exists($image, 'orient')) {
                    $image->orient();
                }

                // Resize only if wider than maxWidth
                if ($image->width() > $maxWidth) {
                    $image->scaleDown(width: $maxWidth);
                }

                $width  = $image->width();
                $height = $image->height();

                // Encode and store
                Storage::disk('public')->put($path, $image->toJpeg(85));

                return [$width, $height];

            } catch (\Throwable $e) {
                Log::warning("Intervention v3 image processing failed: " . $e->getMessage());
            }
        }

        // ── Intervention Image v2 ──────────────────────────────────
        if (class_exists(\Intervention\Image\ImageManager::class) || class_exists(\Intervention\Image\Facades\Image::class)) {
            try {
                $image = \Intervention\Image\Facades\Image::make($file->getRealPath());
                $image->orientate();

                if ($image->width() > $maxWidth) {
                    $image->resize($maxWidth, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                }

                $width  = $image->width();
                $height = $image->height();

                Storage::disk('public')->put($path, $image->encode());

                return [$width, $height];

            } catch (\Throwable $e) {
                Log::warning("Intervention v2 image processing failed: " . $e->getMessage());
            }
        }

        // ── GD fallback (no Intervention) ─────────────────────────
        if (extension_loaded('gd')) {
            try {
                return $this->processWithGd($file, $path, $maxWidth);
            } catch (\Throwable $e) {
                Log::warning("GD image processing failed: " . $e->getMessage());
            }
        }

        return null;
    }

    /**
     * Pure GD fallback — no Intervention Image required.
     */
    private function processWithGd(UploadedFile $file, string $path, int $maxWidth): ?array
    {
        $realPath = $file->getRealPath();
        $mimeType = $file->getMimeType();

        $source = match($mimeType) {
            'image/jpeg' => imagecreatefromjpeg($realPath),
            'image/png'  => imagecreatefrompng($realPath),
            'image/gif'  => imagecreatefromgif($realPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($realPath) : null,
            default      => null,
        };

        if (!$source) return null;

        $origWidth  = imagesx($source);
        $origHeight = imagesy($source);

        // Resize if needed
        if ($origWidth > $maxWidth) {
            $ratio     = $maxWidth / $origWidth;
            $newWidth  = $maxWidth;
            $newHeight = (int) round($origHeight * $ratio);
            $resized   = imagecreatetruecolor($newWidth, $newHeight);

            // Preserve transparency for PNG
            if ($mimeType === 'image/png') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }

            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($source);
            $source = $resized;
        } else {
            $newWidth  = $origWidth;
            $newHeight = $origHeight;
        }

        // Capture output
        ob_start();
        match($mimeType) {
            'image/png'  => imagepng($source, null, 8),
            'image/gif'  => imagegif($source),
            'image/webp' => imagejpeg($source, null, 85), // save as jpeg
            default      => imagejpeg($source, null, 85),
        };
        $imageData = ob_get_clean();
        imagedestroy($source);

        Storage::disk('public')->put($path, $imageData);

        return [$newWidth, $newHeight];
    }

    /**
     * Delete a media record and its file from storage.
     */
    public function delete(Media $media): bool
    {
        if (Storage::disk($media->disk)->exists($media->file_path)) {
            Storage::disk($media->disk)->delete($media->file_path);
        }

        return $media->delete();
    }

    /**
     * Paginate the media library with optional mime-type filter.
     */
    public function paginate(int $perPage = 30, ?string $type = null)
    {
        return Media::when($type, fn($q) => $q->where('mime_type', 'like', "{$type}/%"))
            ->latest()
            ->paginate($perPage);
    }
}