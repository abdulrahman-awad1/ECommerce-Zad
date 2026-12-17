@extends('layouts.master')

@php
    $selectedCats = array_map('intval', (array) ($filters['category'] ?? []));
    $activeCount  = count($selectedCats) + (isset($filters['is_featured']) ? 1 : 0) + (isset($filters['has_discount']) ? 1 : 0);
    $pageTitle    = isset($filters['has_discount']) ? 'العروض والخصومات' : (isset($filters['is_featured']) ? 'المنتجات المميزة' : 'المعرض');
@endphp

@section('title', $pageTitle)

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="مسار الصفحة">
            <a href="{{ route('home') }}">الرئيسية</a><i class="fa-solid fa-chevron-left"></i><span>{{ $pageTitle }}</span>
        </nav>
        <h1>{{ $pageTitle }}</h1>
        <p>تصفّح تشكيلتنا كاملة واستخدم الفلاتر توصل للي في بالك أسرع.</p>
    </div>
</section>

<div class="container" style="padding-block: 36px 90px;">
    {{-- شريط الأقسام السريع --}}
    @if($categories->count())
        <div class="cats-strip" style="margin-bottom: 26px;">
            <a href="{{ route('all_rooms') }}" class="chip {{ !$selectedCats ? 'is-active' : '' }}">الكل</a>
            @foreach($categories as $category)
                <a href="{{ route('all_rooms', array_merge(request()->except('category'), ['category' => [$category->id]])) }}"
                   class="chip {{ $selectedCats === [$category->id] ? 'is-active' : '' }}">{{ $category->name }}</a>
            @endforeach
        </div>
    @endif

    <div class="shop">
        {{-- الفلاتر --}}
        <aside class="filters" id="filters" aria-label="الفلاتر">
          <form action="{{ url()->current() }}" method="GET" id="shopForm" data-no-lock>
            <div class="filters__head">
                <h3><i class="fa-solid fa-sliders" style="color: var(--gold-3); font-size: .9em;"></i> الفلاتر</h3>
                @if($activeCount)
                    <a href="{{ route('all_rooms') }}" class="filters__reset">مسح الكل</a>
                @endif
            </div>

            <div class="f-group">
                <h4>الأقسام</h4>
                <div class="f-options">
                    @foreach($categories as $category)
                        <label class="check">
                            <input type="checkbox" name="category[]" value="{{ $category->id }}" @checked(in_array($category->id, $selectedCats))>
                            <span>{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="f-group">
                <h4>تصفية سريعة</h4>
                <div class="f-options">
                    <label class="check">
                        <input type="checkbox" name="is_featured" value="1" @checked(isset($filters['is_featured']))>
                        <span>منتجات مميزة</span>
                    </label>
                    <label class="check">
                        <input type="checkbox" name="has_discount" value="1" @checked(isset($filters['has_discount']))>
                        <span>عروض وخصومات</span>
                    </label>
                </div>
            </div>

            <div style="display: grid; gap: 10px; margin-top: 18px;">
                <button type="submit" class="btn btn--gold btn--block">تطبيق الفلاتر</button>
                <button type="button" class="btn btn--ghost-dark btn--block only-mobile" data-close>إغلاق</button>
            </div>
          </form>
        </aside>

        {{-- المنتجات --}}
        <div>
            <div class="toolbar">
                <span class="toolbar__count"><strong>{{ $rooms->total() }}</strong> منتج</span>
                <div class="toolbar__right">
                    <button type="button" class="btn btn--ghost-dark btn--sm filters-toggle" data-open="filters">
                        <i class="fa-solid fa-sliders"></i> فلترة @if($activeCount)<span class="tag tag--gold" style="padding: 1px 8px;">{{ $activeCount }}</span>@endif
                    </button>
                    <label class="sr-only" for="sortSelect">ترتيب حسب</label>
                    <select name="sort" id="sortSelect" class="select-pill" form="shopForm" data-autosort>
                        <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>الأحدث أولاً</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>السعر: من الأقل</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>السعر: من الأعلى</option>
                    </select>
                </div>
            </div>

            @if($rooms->count())
                <div class="grid-products" data-products-grid>
                    @foreach($rooms as $room)
                        @include('user.partials.room-card', ['room' => $room])
                    @endforeach
                </div>
                @include('user.partials.pagination', ['paginator' => $rooms])
            @else
                <div class="empty-state">
                    <span class="empty-state__icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <h3>مفيش منتجات بالفلاتر دي</h3>
                    <p>جرّب تشيل بعض الفلاتر أو تتصفح كل المعرض.</p>
                    <a href="{{ route('all_rooms') }}" class="btn btn--gold">عرض كل المنتجات</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
