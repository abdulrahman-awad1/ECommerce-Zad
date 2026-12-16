<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'hide_price' => 'boolean',
    ];

    /**
     * هل السعر ظاهر للعميل؟
     * لأ لو السعر فاضي/صفر أو لو الأدمن مفعّل "إخفاء السعر".
     * المنتج اللي سعره مش ظاهر مينفعش يتضاف للسلة، والعميل بيستفسر عنه على واتساب.
     */
    protected function hasPrice(): Attribute
    {
        return Attribute::get(fn () => ! $this->hide_price && $this->price !== null && (float) $this->price > 0);
    }

    /** المنتجات اللي سعرها ظاهر بس */
    public function scopeWithVisiblePrice($query)
    {
        return $query->where('hide_price', false)->whereNotNull('price')->where('price', '>', 0);
    }

    
    public function category(): BelongsTo
    {
        
        return $this->belongsTo(Category::class); 
    }

    
    public function images(): HasMany
    {
       
        return $this->hasMany(Image::class); 
    }
    
    

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}