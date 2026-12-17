<?php

namespace App\Services\Presenters;
use App\Services\RoomPricingService;


class RoomPresenter
{
    private RoomPricingService $pricingService;

    public function __construct(RoomPricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }
    
    public function present($room): object
    {
        $pricing = $this->pricingService->format($room);
        return (object) [
            'id' => $room->id,
            'room_name' => $room->room_name,
            'description' => $room->description,
            'is_featured' => $room->is_featured,
            'category_id' => $room->category_id,
            'category_name' => $room->category->name ?? null,
            'images' => $room->images, 
            'image_url' => $this->mainImage($room),
            'thumb_url' => $room->images->first()?->thumb_url ?? \App\Models\Image::placeholderUrl(),
            'has_price' => $pricing['has_price'],
            'formatted_price' => $pricing['price'],
            'old_price' => $pricing['old_price'],
            'is_discounted' => $pricing['is_discounted'],
            'discount_percent' => $pricing['discount_percent'],
        ];
    }

    public function mainImage($room): string
    {
        return $room->images->first()?->url ?? \App\Models\Image::placeholderUrl();
    }

}
