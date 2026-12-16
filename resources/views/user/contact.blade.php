@extends('layouts.master')

@php $waLink = 'https://wa.me/' . config('store.whatsapp'); @endphp

@section('title', 'تواصل معنا')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="مسار الصفحة">
            <a href="{{ route('home') }}">الرئيسية</a><i class="fa-solid fa-chevron-left"></i><span>تواصل معنا</span>
        </nav>
        <h1>يسعدنا نسمع منك</h1>
        <p>عندك سؤال عن منتج، مقاس، أو طلب؟ إحنا موجودين.</p>
    </div>
</section>

<div class="container">
    <div class="contact-grid">
        <div class="contact-cards">
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="c-card" data-reveal>
                <span class="c-card__icon c-card__icon--wa"><i class="fa-brands fa-whatsapp"></i></span>
                <span><h3>واتساب</h3><p>أسرع طريقة للرد — ابعت سؤالك وهنرد عليك</p></span>
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <a href="tel:{{ config('store.phone_intl') }}" class="c-card" data-reveal>
                <span class="c-card__icon"><i class="fa-solid fa-phone"></i></span>
                <span><h3>اتصل بينا</h3><p dir="ltr" style="text-align: right;">{{ config('store.phone') }}</p></span>
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <a href="{{ config('store.map_link') }}" target="_blank" rel="noopener" class="c-card" data-reveal>
                <span class="c-card__icon"><i class="fa-solid fa-location-dot"></i></span>
                <span><h3>المعرض</h3><p>{{ config('store.address') }}</p></span>
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div class="c-card" data-reveal>
                <span class="c-card__icon"><i class="fa-regular fa-clock"></i></span>
                <span><h3>مواعيد العمل</h3><p>{{ config('store.working_hours') }}</p></span>
            </div>
            <div class="socials-row" data-reveal>
                <a href="{{ config('store.facebook') }}" target="_blank" rel="noopener" class="c-card" style="justify-content: center;">
                    <span class="c-card__icon c-card__icon--fb" style="width: 40px; height: 40px;"><i class="fa-brands fa-facebook-f"></i></span><h3>فيسبوك</h3>
                </a>
                <a href="{{ config('store.tiktok') }}" target="_blank" rel="noopener" class="c-card" style="justify-content: center;">
                    <span class="c-card__icon c-card__icon--tt" style="width: 40px; height: 40px;"><i class="fa-brands fa-tiktok"></i></span><h3>تيك توك</h3>
                </a>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="c-card" style="justify-content: center;">
                    <span class="c-card__icon c-card__icon--wa" style="width: 40px; height: 40px;"><i class="fa-brands fa-whatsapp"></i></span><h3>واتساب</h3>
                </a>
            </div>
        </div>
        <div class="map" data-reveal>
            <iframe src="{{ config('store.map_embed') }}" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" title="موقع المعرض على الخريطة"></iframe>
        </div>
    </div>
</div>
@endsection
