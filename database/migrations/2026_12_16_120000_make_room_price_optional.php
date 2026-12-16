<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * السعر بقى اختياري:
 * - price ممكن يبقى فاضي (منتج من غير سعر).
 * - hide_price لإخفاء السعر عن العملاء مع الاحتفاظ بيه في لوحة التحكم.
 * في الحالتين المنتج بيظهر للعميل بـ "السعر عند الاستفسار".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->nullable()->default(null)->change();
            $table->boolean('hide_price')->default(false)->after('discount');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('hide_price');
        });

        \Illuminate\Support\Facades\DB::table('rooms')->whereNull('price')->update(['price' => 0]);

        Schema::table('rooms', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->default(0.00)->nullable(false)->change();
        });
    }
};
