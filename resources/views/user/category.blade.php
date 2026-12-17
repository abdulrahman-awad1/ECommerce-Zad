@extends('layouts.master')

@section('title', $category_name)

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="مسار الصفحة">
            <a href="{{ route('home') }}">الرئيسية</a><i class="fa-solid fa-chevron-left"></i>
            <a href="{{ route('sections') }}">الأقسام</a><i class="fa-solid fa-chevron-left"></i>
            <span>{{ $category_name }}</span>
        </nav>
        <h1>{{ $category_name }}</h1>
        <p>{{ $rooms->total() }} منتج في القسم ده</p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        @if($rooms->count())
            <div class="grid-products" data-products-grid>
                @foreach($rooms as $room)
                    @include('user.partials.room-card', ['room' => $room])
                @endforeach
            </div>
            @include('user.partials.pagination', ['paginator' => $rooms])
        @else
            <div class="empty-state">
                <span class="empty-state__icon"><i class="fa-solid fa-couch"></i></span>
                <h3>القسم ده لسه فاضي</h3>
                <p>تصفح باقي الأقسام أو كلمنا على واتساب نشوف المتاح.</p>
                <a href="{{ route('all_rooms') }}" class="btn btn--gold">تصفح المعرض</a>
            </div>
        @endif
    </div>
</section>
@endsection
