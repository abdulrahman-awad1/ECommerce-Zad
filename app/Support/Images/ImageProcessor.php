<?php

namespace App\Support\Images;

use GdImage;
use RuntimeException;

/**
 * بيحوّل صورة أصلية (jpg / png / webp / gif) لنسختين مضغوطتين: large و thumb.
 *
 * - مبني على إضافة GD الموجودة في PHP، فمش محتاج أي package إضافي.
 * - بيعدل اتجاه صور الموبايل حسب بيانات EXIF (عشان الصورة ما تطلعش نايمة).
 * - عمره ما بيكبّر صورة صغيرة، بيصغّر بس.
 * - بيحفظ WebP، ولو السيرفر مش بيدعمه بيرجع لـ JPEG.
 */
class ImageProcessor
{
    private readonly array $config;

    public function __construct(?array $config = null)
    {
        $this->config = $config ?? config('images');
    }

    /**
     * @param string $sourcePath  مسار الصورة الأصلية على السيرفر
     * @param string $baseName    اسم الملف من غير امتداد (مثلاً uuid)
     */
    public function process(string $sourcePath, string $baseName): ProcessedImage
    {
        $this->ensureMemory();

        $source = $this->load($sourcePath);
        $source = $this->fixOrientation($source, $sourcePath);

        $ext       = $this->extension();
        $directory = public_path($this->config['directory']);

        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException("Cannot create image directory: {$directory}");
        }

        $largeName = "{$baseName}.{$ext}";
        $thumbName = "{$baseName}-sm.{$ext}";

        $large = $this->resize($source, $this->config['sizes']['large']);
        $this->encode($large, "{$directory}/{$largeName}", $this->config['sizes']['large']['quality']);
        [$width, $height] = [imagesx($large), imagesy($large)];

        $thumb = $this->resize($large, $this->config['sizes']['thumb']);
        $this->encode($thumb, "{$directory}/{$thumbName}", $this->config['sizes']['thumb']['quality']);

        $bytes = filesize("{$directory}/{$largeName}") + filesize("{$directory}/{$thumbName}");

        foreach (array_unique([$source, $large, $thumb], SORT_REGULAR) as $img) {
            imagedestroy($img);
        }

        return new ProcessedImage($largeName, $thumbName, $width, $height, $bytes);
    }

    /** الامتداد اللي هيتحفظ بيه (webp لو مدعوم). */
    public function extension(): string
    {
        return $this->supportsWebp() && $this->config['format'] === 'webp' ? 'webp' : 'jpg';
    }

    public function supportsWebp(): bool
    {
        return function_exists('imagewebp') && (imagetypes() & IMG_WEBP);
    }

    private function load(string $path): GdImage
    {
        $info = @getimagesize($path);
        if ($info === false) {
            throw new RuntimeException('الملف ده مش صورة صالحة.');
        }

        $image = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            IMAGETYPE_GIF  => @imagecreatefromgif($path),
            default        => false,
        };

        if (! $image instanceof GdImage) {
            throw new RuntimeException('نوع الصورة مش مدعوم.');
        }

        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        return $image;
    }

    /** صور الموبايل بتتسجل مقلوبة وبيتعدل اتجاهها بـ EXIF؛ بنطبّق الاتجاه فعلياً على البكسلز. */
    private function fixOrientation(GdImage $image, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = (int) ($exif['Orientation'] ?? 1);

        $rotated = match ($orientation) {
            3, 4    => imagerotate($image, 180, 0),
            5, 6    => imagerotate($image, -90, 0),
            7, 8    => imagerotate($image, 90, 0),
            default => $image,
        };

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($rotated, IMG_FLIP_HORIZONTAL);
        }

        if ($rotated !== $image) {
            imagedestroy($image);
        }

        return $rotated;
    }

    /** تصغير مع الحفاظ على النسبة، ومن غير تكبير أبداً. */
    private function resize(GdImage $image, array $box): GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $scale = min(1, $box['width'] / $w, $box['height'] / $h);

        if ($scale >= 1) {
            return $image;
        }

        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $canvas = imagecreatetruecolor($nw, $nh);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);

        return $canvas;
    }

    private function encode(GdImage $image, string $path, int $quality): void
    {
        $ok = $this->extension() === 'webp'
            ? imagewebp($image, $path, $quality)
            : imagejpeg($this->flattenOnWhite($image), $path, $quality);

        if (! $ok) {
            throw new RuntimeException("Failed to write image: {$path}");
        }
    }

    /** JPEG مش بيدعم الشفافية، فبنحط خلفية بيضا للصور الـ PNG الشفافة. */
    private function flattenOnWhite(GdImage $image): GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $canvas = imagecreatetruecolor($w, $h);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $image, 0, 0, 0, 0, $w, $h);

        return $canvas;
    }

    /** الصور الكبيرة (4000×3000) محتاجة ذاكرة؛ بنرفع الحد مؤقتاً لو كان قليل. */
    private function ensureMemory(): void
    {
        $limit = ini_get('memory_limit');
        if ($limit === '-1') {
            return;
        }

        $bytes = (int) $limit * match (strtolower(substr($limit, -1))) {
            'g' => 1024 ** 3,
            'm' => 1024 ** 2,
            'k' => 1024,
            default => 1,
        };

        if ($bytes < 512 * 1024 ** 2) {
            @ini_set('memory_limit', '512M');
        }
    }
}
