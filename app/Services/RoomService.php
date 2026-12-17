<?php
namespace App\Services;

use App\Queries\RoomQuery;
use Illuminate\Support\Collection;
use App\Models\Category;
use App\Models\Room;



class RoomService
{
    public function __construct(
        private RoomQuery $query,
        private ImageService $images,
    ) {}

    public function homeData(): array
    {
        // بنجيب اللي هيتعرض بس، مش كل المنتجات
        $latest = $this->query
            ->withRelations($this->query->published())
            ->latest()
            ->limit(8)
            ->get();

        $featured = $this->query
            ->withRelations($this->query->published())
            ->where('is_featured', true)
            ->latest()
            ->limit(4)
            ->get();

        return [
            'latestRooms'   => $this->present($latest),
            'featuredRooms' => $this->present($featured),
            'categories'    => Category::all(),
        ];
    }

    private function present(Collection $rooms): Collection
    {
        return $rooms->map(function ($room) {
            $room->main_image = $this->mainImage($room);
            $room->price_text = $room->has_price ? number_format((float) $room->price) . ' ج.م' : 'السعر عند الاستفسار';
            return $room;
        });
    }

    public function mainImage($room): string
    {
        return $room->images->first()?->thumb_url ?? \App\Models\Image::placeholderUrl();
    }

    public function create(array $data): Room
    {
        return Room::create([
            'room_name' => $data['room_name'],
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'sku' => $data['sku'] ?? null,
            'price' => $data['price'] ?? null,
            'discount' => ($data['price'] ?? null) ? ($data['discount'] ?? 0) : 0,
            'hide_price' => ! empty($data['hide_price']),
            'is_published' => isset($data['is_published']),
            'is_featured' => isset($data['is_featured']),
        ]);
    }

    public function update(Room $room, array $data): void
    {
        $room->update([
            'room_name' => $data['room_name'],
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'sku' => $data['sku'] ?? null,
            'price' => $data['price'] ?? null,
            'discount' => ($data['price'] ?? null) ? ($data['discount'] ?? 0) : 0,
            'hide_price' => (bool) ($data['hide_price'] ?? false),
            'is_published' => (bool) ($data['is_published'] ?? false),
            'is_featured'  => (bool) ($data['is_featured'] ?? false),
        ]);
    }

    public function delete(Room $room): void
    {
        // بنمسح ملفات الصور من السيرفر كمان، مش بس السطور من قاعدة البيانات
        foreach ($room->images as $image) {
            $this->images->delete($image);
        }

        $room->delete();
    }
}


