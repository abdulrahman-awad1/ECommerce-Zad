{{-- كارت قسم: بياخد صورة أول منتج منشور في القسم كخلفية --}}
@php
    $cover = \App\Models\Room::where('category_id', $category->id)
        ->where('is_published', true)
        ->whereHas('images')
        ->with('images')
        ->latest()
        ->first();
    $coverSrc = $cover ? asset('images/uploads/' . ltrim($cover->images->first()->image_path, '/')) : null;
    $roomsCount = \App\Models\Room::where('category_id', $category->id)->where('is_published', true)->count();
@endphp
<a href="{{ route('categories.show', $category->id) }}" class="cat-card {{ $coverSrc ? '' : 'cat-card--placeholder' }}" data-reveal>
    @if($coverSrc)
        <img src="{{ $coverSrc }}" alt="{{ $category->name }}" loading="lazy">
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
