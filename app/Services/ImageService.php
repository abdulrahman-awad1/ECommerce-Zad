<?php

namespace App\Services;

use App\Models\Image;
use App\Support\Images\ImageProcessor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * حفظ وحذف صور المنتجات.
 * كل صورة بتترفع بتتحول لنسختين مضغوطتين (انظر config/images.php).
 */
class ImageService
{
    public function __construct(private readonly ImageProcessor $processor)
    {
    }

    /** @param UploadedFile[] $files */
    public function storeMany(array $files, int $roomId): void
    {
        foreach ($files as $file) {
            $this->store($file, $roomId);
        }
    }

    public function store(UploadedFile $file, int $roomId): Image
    {
        try {
            $result = $this->processor->process($file->getRealPath(), (string) Str::uuid());

            return Image::create([
                'room_id'    => $roomId,
                'image_path' => $result->largePath,
                'thumb_path' => $result->thumbPath,
                'width'      => $result->width,
                'height'     => $result->height,
            ]);
        } catch (Throwable $e) {
            // لو المعالجة فشلت لأي سبب، الصورة بتتحفظ زي ما هي عشان الأدمن ما يخسرش اللي رفعه.
            Log::warning('Image optimization failed, storing original.', ['error' => $e->getMessage()]);

            $fileName = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $file->move(public_path(config('images.directory')), $fileName);

            return Image::create([
                'room_id'    => $roomId,
                'image_path' => $fileName,
            ]);
        }
    }

    /**
     * ضغط صورة قديمة (اترفعت قبل نظام النسختين).
     * الأصلية بتتنقل لـ storage/app/original-images كنسخة احتياطية (برا public، مش متاحة على النت)،
     * أو بتتمسح لو $deleteOriginal = true.
     * بيرجع عدد البايتات قبل وبعد، أو null لو الملف الأصلي مش موجود.
     */
    public function optimizeExisting(Image $image, bool $deleteOriginal = false): ?array
    {
        $original = public_path(config('images.directory') . '/' . ltrim($image->image_path, '/'));

        if (! is_file($original)) {
            return null;
        }

        $before = filesize($original);
        $result = $this->processor->process($original, pathinfo($image->image_path, PATHINFO_FILENAME) . '-' . Str::random(6));

        // لو أكتر من سطر بيشاور على نفس الملف، كلهم بياخدوا النسخ الجديدة
        Image::where('image_path', $image->image_path)
            ->whereNull('thumb_path')
            ->update([
                'image_path' => $result->largePath,
                'thumb_path' => $result->thumbPath,
                'width'      => $result->width,
                'height'     => $result->height,
            ]);
        $image->refresh();

        if ($deleteOriginal) {
            @unlink($original);
        } else {
            $backupDir = storage_path('app/original-images');
            if (! is_dir($backupDir)) {
                @mkdir($backupDir, 0755, true);
            }
            @rename($original, $backupDir . '/' . basename($original));
        }

        return ['before' => $before, 'after' => $result->bytes, 'original' => $original];
    }

    public function delete(Image $image): void
    {
        foreach ($image->absolutePaths() as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $image->delete();
    }
}
