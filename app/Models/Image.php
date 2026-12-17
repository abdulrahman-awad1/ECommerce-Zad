<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Image extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_main' => 'boolean',
        'width'   => 'integer',
        'height'  => 'integer',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /** رابط النسخة الكبيرة (صفحة المنتج). */
    protected function url(): Attribute
    {
        return Attribute::get(fn () => self::publicUrl($this->image_path));
    }

    /** رابط النسخة الصغيرة (الكروت والقوايم). الصور القديمة اللي لسه ما اتضغطتش بترجع للنسخة الكبيرة. */
    protected function thumbUrl(): Attribute
    {
        return Attribute::get(fn () => self::publicUrl($this->thumb_path ?: $this->image_path));
    }

    /** srcset جاهز للـ <img>: المتصفح بيختار النسخة المناسبة لحجم الشاشة. */
    protected function srcset(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->thumb_path) {
                return null;
            }

            $thumbWidth = (int) config('images.sizes.thumb.width');
            $largeWidth = $this->width ?: (int) config('images.sizes.large.width');

            return "{$this->thumb_url} {$thumbWidth}w, {$this->url} {$largeWidth}w";
        });
    }

    /** المسارات الكاملة على السيرفر للملفات اللي تخص الصورة دي. */
    public function absolutePaths(): array
    {
        return collect([$this->image_path, $this->thumb_path])
            ->filter()
            ->unique()
            ->map(fn ($path) => public_path(config('images.directory') . '/' . ltrim($path, '/')))
            ->all();
    }

    public static function publicUrl(?string $path): string
    {
        if (! $path) {
            return self::placeholderUrl();
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(config('images.directory') . '/' . ltrim($path, '/'));
    }

    public static function placeholderUrl(): string
    {
        return asset(config('images.placeholder'));
    }
}
