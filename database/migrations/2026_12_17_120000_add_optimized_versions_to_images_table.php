<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * كل صورة بقى ليها نسختين:
 * - image_path: النسخة الكبيرة (صفحة المنتج).
 * - thumb_path: النسخة الصغيرة (الكروت والقوايم).
 * width / height: أبعاد النسخة الكبيرة.
 * الصور القديمة thumb_path بتاعها null لحد ما يتشغّل الأمر images:optimize.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->string('thumb_path')->nullable()->after('image_path');
            $table->unsignedSmallInteger('width')->nullable()->after('thumb_path');
            $table->unsignedSmallInteger('height')->nullable()->after('width');
        });
    }

    public function down(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn(['thumb_path', 'width', 'height']);
        });
    }
};
