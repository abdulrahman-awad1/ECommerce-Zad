<?php
namespace App\Services;

use App\Models\Category;
use App\Models\Room;

class RoomBrowseService
{
    private const NO_PRICE_LAST = 'CASE WHEN hide_price = 1 OR price IS NULL OR price = 0 THEN 1 ELSE 0 END';

    public function filter(array $filters)
    {
        $query = Room::where('is_published', true)
            ->with(['images','category']);

        if (!empty($filters['category'])) {
            $query->whereIn('category_id', $filters['category']);
        }

        if (isset($filters['is_featured'])) {
            $query->where('is_featured', true);
        }

        if (isset($filters['has_discount'])) {
            $query->where('discount', '>', 0)->withVisiblePrice();
        }

        match ($filters['sort'] ?? 'latest') {
            // المنتجات اللي من غير سعر بتيجي في الآخر
            'price_asc'  => $query->orderByRaw(self::NO_PRICE_LAST)->orderBy('price'),
            'price_desc' => $query->orderByRaw(self::NO_PRICE_LAST)->orderByDesc('price'),
            default      => $query->latest()
        };

        return $query->paginate((int) config('store.per_page', 24))->withQueryString();
    }

    public function categories()
    {
        return Category::all();
    }

    public function findById(int $id)
    {
    return \App\Models\Room::with(['images','category'])
        ->findOrFail($id);
    }
}
