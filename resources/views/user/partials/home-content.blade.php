@php
    $waLink = 'https://wa.me/' . config('store.whatsapp');
    $title  = config('store.hero_title');
    // نلوّن آخر كلمتين في العنوان بالذهبي
    $words  = preg_split('/\s+/u', trim($title));
    $tail   = implode(' ', array_splice($words, -2));
    $head   = implode(' ', $words);
@endphp

{{-- ============ الهيرو ============ --}}
<section class="hero">
    <div class="hero__bg">
        {{-- 35KB بدل 1.2MB (PNG الأصلي) --}}
        <img src="{{ asset('images/hero.webp') }}" alt="" fetchpriority="high" decoding="async" width="1024" height="1024">
    </div>
    <div class="container">
        <div class="hero__content">
            <span class="hero__kicker" data-reveal>
                <img src="{{ asset('images/logo.png') }}" alt="">
                معرض {{ config('store.name_main') }} — {{ config('store.address_short') }}
            </span>
            <h1 data-reveal>{{ $head }} <span class="gold-text">{{ $tail }}</span></h1>
            <p data-reveal>{{ config('store.hero_subtitle') }}</p>
            <div class="hero__actions" data-reveal>
                <a href="{{ route('all_rooms') }}" class="btn btn--gold btn--lg">تسوّق التشكيلة <i class="fa-solid fa-arrow-left"></i></a>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn--outline btn--lg"><i class="fa-brands fa-whatsapp"></i> اسأل على واتساب</a>
            </div>
        </div>
    </div>
</section>

{{-- ============ المميزات ============ --}}
@if(count(config('store.features', [])))
<section class="features">
    <div class="container">
        <div class="features__grid">
            @foreach(config('store.features') as $feature)
                <div class="feature" data-reveal>
                    <span class="feature__icon"><i class="fa-solid {{ $feature['icon'] }}"></i></span>
                    <div>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ الأقسام ============ --}}
@if($categories->count())
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">تسوّق حسب القسم</span>
                <h2 class="section-title">كل ركن في بيتك له مكان عندنا</h2>
            </div>
            <a href="{{ route('sections') }}" class="link-arrow">كل الأقسام <i class="fa-solid fa-arrow-left"></i></a>
        </div>
        <div class="cats">
            @foreach($categories->take(4) as $category)
                @include('user.partials.category-card', ['category' => $category])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ أحدث المنتجات ============ --}}
<section class="section section--paper">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">وصل حديثاً</span>
                <h2 class="section-title">أحدث التشكيلات</h2>
                <p class="section-sub">آخر الموديلات اللي نزلت المعرض، اختار اللي يناسب ذوقك.</p>
            </div>
            <a href="{{ route('all_rooms') }}" class="link-arrow">شوف المعرض كله <i class="fa-solid fa-arrow-left"></i></a>
        </div>
        @if($latestRooms->count())
            <div class="grid-products">
                @foreach($latestRooms as $room)
                    @include('user.partials.room-card', ['room' => $room])
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <span class="empty-state__icon"><i class="fa-solid fa-couch"></i></span>
                <h3>التشكيلة الجديدة جاية قريب</h3>
                <p>تابعنا على السوشيال عشان تعرف أول بأول.</p>
            </div>
        @endif
    </div>
</section>

{{-- ============ عن المعرض ============ --}}
<section class="section section--dark">
    <div class="container story">
        <div class="story__visual" data-reveal>
            <img src="{{ asset('images/logo-full.jpg') }}" alt="{{ config('store.name_main') }} {{ config('store.name_suffix') }}" loading="lazy">
        </div>
        <div data-reveal>
            <span class="eyebrow">عن المعرض</span>
            <h2><span style="color: var(--gold)">لمسة ذهبية</span> في كل قطعة</h2>
            <p>{{ config('store.tagline') }} زورنا في المعرض وشوف الخامات والتشطيب بنفسك، أو كلمنا ونساعدك تختار.</p>
            <ul class="story__list">
                <li><i class="fa-solid fa-location-dot"></i> <a href="{{ config('store.map_link') }}" target="_blank" rel="noopener">{{ config('store.address') }}</a></li>
                <li><i class="fa-regular fa-clock"></i> {{ config('store.working_hours') }}</li>
                <li><i class="fa-solid fa-phone"></i> <a href="tel:{{ config('store.phone_intl') }}" dir="ltr">{{ config('store.phone') }}</a></li>
            </ul>
            <div class="hero__actions">
                <a href="{{ config('store.map_link') }}" target="_blank" rel="noopener" class="btn btn--gold"><i class="fa-solid fa-map-location-dot"></i> اتجاهات المعرض</a>
                <a href="{{ route('contact') }}" class="btn btn--outline">تواصل معنا</a>
            </div>
        </div>
    </div>
</section>

{{-- ============ المميزة ============ --}}
@if($featuredRooms->count())
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">اختيارات المعرض</span>
                <h2 class="section-title">قطع مميزة</h2>
            </div>
            <a href="{{ route('all_rooms', ['is_featured' => 1]) }}" class="link-arrow">كل المميز <i class="fa-solid fa-arrow-left"></i></a>
        </div>
        <div class="grid-products">
            @foreach($featuredRooms as $room)
                @include('user.partials.room-card', ['room' => $room])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ CTA ============ --}}
<section class="section section--tight">
    <div class="container">
        <div class="cta-band" data-reveal>
            <div>
                <h2>محتار تختار إيه؟</h2>
                <p>ابعتلنا مقاسات أوضتك على واتساب ونرشحلك الأنسب.</p>
            </div>
            <a href="{{ $waLink }}?text={{ urlencode('مرحباً، محتاج مساعدة في اختيار أثاث') }}" target="_blank" rel="noopener" class="btn btn--dark btn--lg"><i class="fa-brands fa-whatsapp"></i> كلمنا دلوقتي</a>
        </div>
    </div>
</section>
