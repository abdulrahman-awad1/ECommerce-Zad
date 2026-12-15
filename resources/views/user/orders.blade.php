@extends('layouts.master')

@php
    $labels = [
        'pending'    => 'قيد المراجعة',
        'processing' => 'جاري التجهيز',
        'delivering' => 'في الطريق إليك',
        'completed'  => 'تم التسليم',
        'cancelled'  => 'ملغي',
        'refunded'   => 'تم الاسترجاع',
    ];
    $flow = ['pending' => 'استلام الطلب', 'processing' => 'التجهيز', 'delivering' => 'الشحن', 'completed' => 'التسليم'];
    $flowKeys = array_keys($flow);
@endphp

@section('title', 'طلباتي')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="مسار الصفحة">
            <a href="{{ route('home') }}">الرئيسية</a><i class="fa-solid fa-chevron-left"></i><span>طلباتي</span>
        </nav>
        <h1>طلباتي</h1>
        <p>تابع حالة كل طلب من هنا.</p>
    </div>
</section>

<div class="container">
    @if($orders->isEmpty())
        <div class="empty-state" style="padding-block: 90px;">
            <span class="empty-state__icon"><i class="fa-solid fa-box-open"></i></span>
            <h3>لسه مفيش طلبات</h3>
            <p>أول ما تطلب حاجة هتلاقيها هنا وتقدر تتابعها.</p>
            <a href="{{ route('all_rooms') }}" class="btn btn--gold btn--lg">ابدأ التسوق</a>
        </div>
    @else
        <div class="orders">
            @foreach($orders as $order)
                @php
                    $status = $order->status ?: 'pending';
                    $stepIndex = array_search($status, $flowKeys, true);
                @endphp
                <article class="order" data-reveal>
                    <header class="order__head">
                        <div>
                            <div class="order__id">طلب #{{ $order->order_number ?? $order->id }}</div>
                            <div class="order__date"><i class="fa-regular fa-calendar"></i> {{ $order->created_at->format('Y-m-d') }} · {{ $order->created_at->diffForHumans() }}</div>
                        </div>
                        <span class="status status--{{ $status }}">{{ $labels[$status] ?? $status }}</span>
                    </header>

                    @if($stepIndex !== false)
                        <div class="track">
                            @foreach($flow as $key => $label)
                                <div class="track__step {{ $loop->index <= $stepIndex ? 'is-done' : '' }}">
                                    <span class="track__dot"></span>{{ $label }}
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="order__body">
                        @foreach($order->items as $item)
                            @php
                                $img = $item->room?->images?->first();
                                $src = $img ? asset('images/uploads/' . ltrim($img->image_path, '/')) : asset('images/logo-full.jpg');
                            @endphp
                            <div class="order__item">
                                <img src="{{ $src }}" alt="" loading="lazy">
                                <div>
                                    <strong style="display: block; font-weight: 600;">{{ $item->room_name ?? $item->room?->room_name }}</strong>
                                    <small style="color: var(--muted);">الكمية: {{ $item->quantity }}</small>
                                </div>
                                <span style="font-weight: 600; white-space: nowrap;">{{ number_format($item->price) }} ج.م</span>
                            </div>
                        @endforeach
                    </div>

                    <footer class="order__foot">
                        <div class="order__total"><span>الإجمالي</span><strong>{{ number_format($order->total_price) }} ج.م</strong></div>
                        @if($status === 'pending')
                            <form action="{{ route('user.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('متأكد إنك عايز تلغي الطلب ده؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--danger-soft btn--sm"><i class="fa-solid fa-xmark"></i> إلغاء الطلب</button>
                            </form>
                        @endif
                    </footer>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
