<?php

namespace App\Support\Images;

/**
 * نتيجة معالجة صورة واحدة: مسارات النسختين (نسبةً لفولدر الصور) وأبعاد النسخة الكبيرة.
 */
final class ProcessedImage
{
    public function __construct(
        public readonly string $largePath,
        public readonly string $thumbPath,
        public readonly int $width,
        public readonly int $height,
        public readonly int $bytes,
    ) {}
}
