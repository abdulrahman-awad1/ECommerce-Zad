@extends('layouts.master')

@section('title', 'الأقسام')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="مسار الصفحة">
            <a href="{{ route('home') }}">الرئيسية</a><i class="fa-solid fa-chevron-left"></i><span>الأقسام</span>
        </nav>
        <h1>أقسام المعرض</h1>
        <p>اختار القسم وابدأ تتفرج على التشكيلة.</p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        @if($categories->count())
            <div class="cats">
                @foreach($categories as $category)
                    @include('user.partials.category-card', ['category' => $category])
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <span class="empty-state__icon"><i class="fa-solid fa-layer-group"></i></span>
                <h3>لا توجد أقسام حالياً</h3>
                <p>هنضيف الأقسام قريب.</p>
            </div>
        @endif
    </div>
</section>
@endsection
