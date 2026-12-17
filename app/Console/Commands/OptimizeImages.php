<?php

namespace App\Console\Commands;

use App\Models\Image;
use App\Services\ImageService;
use Illuminate\Console\Command;
use Throwable;

/**
 * بيضغط الصور اللي اترفعت قبل نظام النسختين (large + thumb).
 *
 *   php artisan images:optimize                     // معاينة: بيعرض اللي هيتعمل من غير تغيير
 *   php artisan images:optimize --force             // تنفيذ، والأصلية بتتنقل لـ storage/app/original-images
 *   php artisan images:optimize --force --delete-originals
 */
class OptimizeImages extends Command
{
    protected $signature = 'images:optimize
                            {--force : تنفيذ الضغط فعلياً (من غيرها الأمر بيعرض معاينة بس)}
                            {--delete-originals : حذف الصورة الأصلية بعد ما النسختين يتعملوا بنجاح}';

    protected $description = 'ضغط صور المنتجات القديمة وعمل نسختين WebP (كبيرة وصغيرة) لكل صورة';

    public function handle(ImageService $images): int
    {
        $pending = Image::whereNull('thumb_path')->orderBy('id');
        $count = (clone $pending)->count();

        if ($count === 0) {
            $this->info('كل الصور متضغطة بالفعل. مفيش حاجة تتعمل.');
            return self::SUCCESS;
        }

        if (! $this->option('force')) {
            $bytes = (clone $pending)->get()->sum(function (Image $image) {
                $path = public_path(config('images.directory') . '/' . $image->image_path);
                return is_file($path) ? filesize($path) : 0;
            });

            $this->info("فيه {$count} صورة محتاجة ضغط، حجمها الحالي " . $this->human($bytes) . '.');
            $this->line('شغّل الأمر بـ --force عشان تنفّذ. ضيف --delete-originals لو عايز تمسح الأصلية بعد الضغط.');
            return self::SUCCESS;
        }

        $deleteOriginals = (bool) $this->option('delete-originals');
        $before = $after = 0;
        $done = $missing = $failed = 0;

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        $pending->chunkById(25, function ($chunk) use ($images, $deleteOriginals, &$before, &$after, &$done, &$missing, &$failed, $bar) {
            foreach ($chunk as $image) {
                // ممكن يكون اتضغط مع سطر تاني بيشاور على نفس الملف
                if ($image->refresh()->thumb_path) {
                    $done++;
                    $bar->advance();
                    continue;
                }

                try {
                    $result = $images->optimizeExisting($image, $deleteOriginals);

                    if ($result === null) {
                        $missing++;
                    } else {
                        $before += $result['before'];
                        $after += $result['after'];
                        $done++;
                    }
                } catch (Throwable $e) {
                    $failed++;
                    $this->newLine();
                    $this->warn("صورة #{$image->id} ({$image->image_path}): {$e->getMessage()}");
                }

                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine(2);

        // العدد الفعلي من قاعدة البيانات (بيشمل الصور اللي كانت بتشاور على نفس الملف)
        $optimized = $count - Image::whereNull('thumb_path')->count();

        $this->table(['', ''], [
            ['اتضغطت', $optimized],
            ['الملف الأصلي مش موجود', $missing],
            ['فشلت', $failed],
            ['الحجم قبل', $this->human($before)],
            ['الحجم بعد (النسختين)', $this->human($after)],
            ['الأصلية', $deleteOriginals ? 'اتمسحت' : 'اتنقلت لـ storage/app/original-images (امسح الفولدر ده لما تتأكد إن كله تمام)'],
        ]);

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function human(int $bytes): string
    {
        return $bytes >= 1024 ** 2
            ? round($bytes / 1024 ** 2, 1) . ' MB'
            : round($bytes / 1024) . ' KB';
    }
}
