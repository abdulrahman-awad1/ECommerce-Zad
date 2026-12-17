{{--
    كارت منتج موحّد.
    بيقبل الغرفة سواء جاية Model من Room (الرئيسية) أو object من RoomPresenter (المعرض والأقسام).
--}}
@php
    $images   = collect($room->images ?? []);
    $img1     = $images->get(0);
    $img2     = $images->get(1);
    // الكارت صغير، فبنعرض النسخة الصغيرة. srcset بيسيب للمتصفح يختار الكبيرة لو الشاشة محتاجة.
    $sizes    = '(max-width: 640px) 50vw, (max-width: 1100px) 33vw, 300px';

    $hasPrice = (bool) ($room->has_price ?? true);

    if (! $hasPrice) {
        $price = $oldPrice = $percent = null;
    } elseif (isset($room->formatted_price)) {
        $price    = $room->formatted_price;
        $oldPrice = $room->old_price;
        $percent  = $room->discount_percent;
    } else {
        $hasDisc  = ($room->discount ?? 0) > 0;
        $price    = number_format($room->price);
        $oldPrice = $hasDisc ? number_format($room->price + $room->discount) : null;
        $percent  = $hasDisc ? round(($room->discount / ($room->price + $room->discount)) * 100) : null;
    }
    $catName  = $room->category_name ?? ($room->category->name ?? null);
    $url      = route('show_room', $room->id);
@endphp
<article class="p-card" data-reveal>
  <div class="p-card__frame">
    <a href="{{ $url }}" class="p-card__media" aria-label="{{ $room->room_name }}">
        <img src="{{ $img1?->thumb_url ?? \App\Models\Image::placeholderUrl() }}"
             @if($img1?->srcset) srcset="{{ $img1->srcset }}" sizes="{{ $sizes }}" @endif
             alt="{{ $room->room_name }}" loading="lazy" decoding="async" class="p-card__img">
        @if($img2)
            <img src="{{ $img2->thumb_url }}"
                 @if($img2->srcset) srcset="{{ $img2->srcset }}" sizes="{{ $sizes }}" @endif
                 alt="" loading="lazy" decoding="async" class="p-card__img p-card__img--alt">
        @endif
        <span class="p-card__badges">
            @if($percent)<span class="tag tag--gold">-{{ $percent }}%</span>@endif
            @if($room->is_featured)<span class="tag tag--dark"><i class="fa-solid fa-star"></i> مميز</span>@endif
        </span>
    </a>
    @if($hasPrice)
        <form action="{{ route('cart.add') }}" method="POST" class="p-card__quick">
            @csrf
            <input type="hidden" name="room_id" value="{{ $room->id }}">
            <button type="submit" class="p-card__add" aria-label="أضف {{ $room->room_name }} للسلة">
                <i class="fa-solid fa-bag-shopping"></i><span>أضف للسلة</span>
            </button>
        </form>
    @else
        <div class="p-card__quick">
            <a href="https://wa.me/{{ config('store.whatsapp') }}?text={{ urlencode('مرحباً، أستفسر عن سعر: ' . $room->room_name . ' — ' . $url) }}"
               target="_blank" rel="noopener" class="p-card__add p-card__add--wa" aria-label="استفسر عن سعر {{ $room->room_name }} على واتساب">
                <i class="fa-brands fa-whatsapp"></i><span>اسأل عن السعر</span>
            </a>
        </div>
    @endif
  </div>
    <div class="p-card__body">
        @if($catName)<span class="p-card__cat">{{ $catName }}</span>@endif
        <h3 class="p-card__title"><a href="{{ $url }}">{{ $room->room_name }}</a></h3>
        @if($hasPrice)
            <div class="price">
                <span class="price__now">{{ $price }} <small>ج.م</small></span>
                @if($oldPrice)<span class="price__old">{{ $oldPrice }}</span>@endif
            </div>
        @else
            <div class="price price--ask"><i class="fa-regular fa-comment-dots"></i> السعر عند الاستفسار</div>
        @endif
    </div>
</article>
