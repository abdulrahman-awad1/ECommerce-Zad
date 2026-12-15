@extends('layouts.master')

@section('title', 'سلة التسوق')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>سلة التسوق</h1>
        @include('user.partials.checkout-steps', ['step' => 1])
    </div>
</section>

<div class="container">
    @if($isEmpty)
        <div class="empty-state" style="padding-block: 90px;">
            <span class="empty-state__icon"><i class="fa-solid fa-bag-shopping"></i></span>
            <h3>سلتك فاضية</h3>
            <p>لسه مضفتش أي حاجة. تعالى اتفرج على التشكيلة.</p>
            <a href="{{ route('all_rooms') }}" class="btn btn--gold btn--lg">ابدأ التسوق <i class="fa-solid fa-arrow-left"></i></a>
        </div>
    @else
        <div class="cart-layout">
            <div class="card">
                <h2 class="card__title"><i class="fa-solid fa-bag-shopping"></i> المنتجات ({{ $items->sum('quantity') }})</h2>
                @foreach($items as $item)
                    @continue(!$item->room)
                    @php
                        $img = $item->room->images->first();
                        $src = $img ? asset('images/uploads/' . ltrim($img->image_path, '/')) : asset('images/logo-full.jpg');
                    @endphp
                    <div class="c-item">
                        <a href="{{ route('show_room', $item->room->id) }}" class="c-item__img"><img src="{{ $src }}" alt="{{ $item->room->room_name }}" loading="lazy"></a>
                        <div>
                            <a href="{{ route('show_room', $item->room->id) }}" class="c-item__name">{{ $item->room->room_name }}</a>
                            <div class="c-item__unit">{{ number_format($item->room->price) }} ج.م للقطعة</div>
                            <form action="{{ route('cart.update') }}" method="POST" data-autosubmit data-no-lock>
                                @csrf
                                <input type="hidden" name="cart_id" value="{{ $item->id }}">
                                <div class="qty qty--sm" aria-label="الكمية">
                                    <button type="button" data-qty="1" aria-label="زيادة">+</button>
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="20" readonly>
                                    <button type="button" data-qty="-1" aria-label="تقليل">−</button>
                                </div>
                            </form>
                        </div>
                        <div class="c-item__side">
                            <span class="c-item__total">{{ number_format($item->room->price * $item->quantity) }} <small style="font-size: .7em; color: var(--muted);">ج.م</small></span>
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="cart_id" value="{{ $item->id }}">
                                <button type="submit" class="btn btn--danger-soft btn--sm"><i class="fa-regular fa-trash-can"></i> حذف</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="card summary">
                <h2 class="card__title"><i class="fa-solid fa-receipt"></i> ملخص الطلب</h2>
                <div class="sum-row"><span>إجمالي المنتجات</span><strong>{{ number_format($total) }} ج.م</strong></div>
                <div class="sum-row"><span>الشحن</span><strong style="font-size: .85rem; color: var(--success);">يتحدد بعد التواصل</strong></div>
                <hr style="border: 0; border-top: 1px solid var(--line); margin: 10px 0;">
                <div class="sum-row sum-row--total"><span>الإجمالي</span><strong>{{ number_format($total) }} ج.م</strong></div>
                <a href="{{ route('checkout.index') }}" class="btn btn--gold btn--block btn--lg">إتمام الطلب <i class="fa-solid fa-arrow-left"></i></a>
                <a href="{{ route('all_rooms') }}" class="btn btn--ghost-dark btn--block" style="margin-top: 10px;">كمّل التسوق</a>
                <p class="summary__note"><i class="fa-solid fa-shield-halved" style="color: var(--gold-3);"></i> هنكلمك نأكد الطلب قبل الشحن</p>
            </aside>
        </div>
    @endif
</div>
@endsection
