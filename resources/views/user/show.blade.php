@extends('layouts.master')

@php
    $images = collect($room->images ?? [])->values();
    $first  = $images->first();
    $mainSrc = $first?->url ?? \App\Models\Image::placeholderUrl();
    $hasPrice = (bool) $room->has_price;
    $waText = ($hasPrice ? 'مرحباً، أستفسر عن: ' : 'مرحباً، أستفسر عن سعر: ') . $room->room_name . ' — ' . route('show_room', $room->id);
    $waLink = 'https://wa.me/' . config('store.whatsapp') . '?text=' . urlencode($waText);
    $saving = $room->is_discounted
        ? number_format((float) str_replace(',', '', $room->old_price) - (float) str_replace(',', '', $room->formatted_price))
        : null;
@endphp

@section('title', $room->room_name)
@section('description', \Illuminate\Support\Str::limit($room->description ?: config('store.tagline'), 155))

@section('content')
<div class="container">
    <nav class="crumbs crumbs--light" style="padding-top: 22px;" aria-label="مسار الصفحة">
        <a href="{{ route('home') }}">الرئيسية</a><i class="fa-solid fa-chevron-left"></i>
        <a href="{{ route('all_rooms') }}">المعرض</a><i class="fa-solid fa-chevron-left"></i>
        @if($room->category_name)
            <a href="{{ route('categories.show', $room->category_id) }}">{{ $room->category_name }}</a><i class="fa-solid fa-chevron-left"></i>
        @endif
        <span>{{ $room->room_name }}</span>
    </nav>

    <div class="product">
        {{-- الصور --}}
        <div class="gallery" data-gallery>
            <div class="gallery__main">
                <img src="{{ $mainSrc }}" alt="{{ $room->room_name }}" id="mainRoomImage" fetchpriority="high" decoding="async"
                     @if($first?->width) width="{{ $first->width }}" height="{{ $first->height }}" @endif>
                @if($images->count() > 1)
                    <button type="button" class="gallery__nav gallery__nav--prev" aria-label="الصورة السابقة"><i class="fa-solid fa-chevron-right"></i></button>
                    <button type="button" class="gallery__nav gallery__nav--next" aria-label="الصورة التالية"><i class="fa-solid fa-chevron-left"></i></button>
                    <span class="gallery__count" dir="ltr">1 / {{ $images->count() }}</span>
                @endif
            </div>
            @if($images->count() > 1)
                <div class="gallery__thumbs">
                    @foreach($images as $i => $img)
                        <button type="button" class="gallery__thumb {{ $i === 0 ? 'is-active' : '' }}" data-src="{{ $img->url }}" aria-label="صورة {{ $i + 1 }}">
                            <img src="{{ $img->thumb_url }}" alt="" loading="lazy" decoding="async">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- التفاصيل --}}
        <div class="pinfo">
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                @if($room->category_name)<span class="tag tag--soft">{{ $room->category_name }}</span>@endif
                @if($room->is_featured)<span class="tag tag--dark"><i class="fa-solid fa-star"></i> مميز</span>@endif
                @if($room->is_discounted)<span class="tag tag--gold">خصم {{ $room->discount_percent }}%</span>@endif
            </div>

            <h1>{{ $room->room_name }}</h1>

            @if($hasPrice)
                <div class="price">
                    <span class="price__now">{{ $room->formatted_price }} <small>ج.م</small></span>
                    @if($room->is_discounted)<span class="price__old">{{ $room->old_price }} ج.م</span>@endif
                </div>
            @else
                <div class="ask-price">
                    <span class="ask-price__icon"><i class="fa-regular fa-comment-dots"></i></span>
                    <span>
                        <strong>السعر عند الاستفسار</strong>
                        <small>كلمنا على واتساب أو اتصل بينا وهنبلغك بالسعر والتفاصيل.</small>
                    </span>
                </div>
            @endif
            @if($saving)
                <span class="pinfo__save"><i class="fa-solid fa-tag"></i> هتوفر {{ $saving }} ج.م</span>
            @endif

            @if($room->description)
                <div class="pinfo__desc">{{ $room->description }}</div>
            @else
                <div style="height: 20px;"></div>
            @endif

            @if($hasPrice)
            <form action="{{ route('cart.add') }}" method="POST" id="buyForm">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room->id }}">
                <div class="buy">
                    <div class="qty" aria-label="الكمية">
                        <button type="button" data-qty="1" aria-label="زيادة">+</button>
                        <input type="number" name="qty" id="qty" value="1" min="1" max="20" readonly>
                        <button type="button" data-qty="-1" aria-label="تقليل">−</button>
                    </div>
                    <button type="submit" class="btn btn--gold btn--lg btn--block"><i class="fa-solid fa-bag-shopping"></i> أضف إلى السلة</button>
                </div>
            </form>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn--wa btn--lg btn--block">
                <i class="fa-brands fa-whatsapp"></i> اسأل عن المنتج على واتساب
            </a>
            @else
            <div id="buyForm" style="display: grid; gap: 12px;">
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn--wa btn--lg btn--block">
                    <i class="fa-brands fa-whatsapp"></i> اسأل عن السعر على واتساب
                </a>
                <a href="tel:{{ config('store.phone_intl') }}" class="btn btn--ghost-dark btn--lg btn--block">
                    <i class="fa-solid fa-phone"></i> اتصل بينا <span dir="ltr">{{ config('store.phone') }}</span>
                </a>
            </div>
            @endif

            <div class="pinfo__perks">
                <div class="perk"><i class="fa-solid fa-store"></i><span>عاينه بنفسك في المعرض — {{ config('store.address_short') }}</span></div>
                <div class="perk"><i class="fa-solid fa-truck-fast"></i><span>الشحن بيتحدد مع خدمة العملاء بعد الطلب</span></div>
                <div class="perk"><i class="fa-solid fa-money-bill-wave"></i><span>متاح الدفع كاش</span></div>
                <div class="perk"><i class="fa-solid fa-headset"></i><span>متابعة مباشرة على <span dir="ltr">{{ config('store.phone') }}</span></span></div>
            </div>
        </div>
    </div>
</div>

{{-- زرار الشراء الثابت (موبايل) --}}
<div class="sticky-buy" data-sticky-buy>
    <div>
        <div style="font-size: .8rem; color: var(--muted); max-width: 46vw; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $room->room_name }}</div>
        @if($hasPrice)
            <span class="price__now">{{ $room->formatted_price }} <small>ج.م</small></span>
        @else
            <strong style="font-size: .95rem;">السعر عند الاستفسار</strong>
        @endif
    </div>
    @if($hasPrice)
        <button type="submit" form="buyForm" class="btn btn--gold"><i class="fa-solid fa-bag-shopping"></i> أضف للسلة</button>
    @else
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn--wa"><i class="fa-brands fa-whatsapp"></i> اسأل عن السعر</a>
    @endif
</div>
@endsection
