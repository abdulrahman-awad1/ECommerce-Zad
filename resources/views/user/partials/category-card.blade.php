{{-- كارت قسم: بياخد صورة أول منتج منشور في القسم كخلفية --}}
@php
    $cover = \App\Models\Room::where('category_id', $category->id)
        ->where('is_published', true)
        ->whereHas('images')
        ->with('images')
        ->latest()
        ->first();
    $coverImg = $cover?->images->first();
    $roomsCount = \App\Models\Room::where('category_id', $category->id)->where('is_published', true)->count();
@endphp
<a href="{{ route('categories.show', $category->id) }}" class="cat-card {{ $coverImg ? '' : 'cat-card--placeholder' }}" data-reveal>
    @if($coverImg)
        <img src="{{ $coverImg->thumb_url }}"
             @if($coverImg->srcset) srcset="{{ $coverImg->srcset }}" sizes="(max-width: 640px) 50vw, 320px" @endif
             alt="{{ $category->name }}" loading="lazy" decoding="async">
    @else
        <img src="{{ asset('images/logo.png') }}" alt="" class="cat-card__mark">
    @endif
    <span class="cat-card__body">
        <span>
            <h3>{{ $category->name }}</h3>
            <small>{{ $roomsCount }} {{ $roomsCount > 10 || $roomsCount == 0 ? 'منتج' : ($roomsCount > 2 ? 'منتجات' : 'منتج') }}</small>
        </span>
        <span class="cat-card__go"><i class="fa-solid fa-arrow-left"></i></span>
    </span>
</a>
