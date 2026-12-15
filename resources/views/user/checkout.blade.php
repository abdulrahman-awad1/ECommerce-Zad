@extends('layouts.master')

@php
    $user = auth()->user();
    $f = fn ($name, $default = '') => old($name, $default);
@endphp

@section('title', 'إتمام الطلب')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>إتمام الطلب</h1>
        @include('user.partials.checkout-steps', ['step' => 2])
    </div>
</section>

<div class="container">
    <form action="{{ route('checkout.store') }}" method="POST" class="cart-layout">
        @csrf
        <div style="display: grid; gap: 22px;">
            @if($errors->any())
                <div class="alert alert--error" style="margin: 0;">
                    <strong>راجع البيانات دي من فضلك:</strong>
                    @foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
                </div>
            @endif

            <div class="card">
                <h2 class="card__title"><i class="fa-solid fa-user"></i> بياناتك</h2>
                <div class="form">
                    <div class="form-row">
                        <label class="field @error('full_name') has-error @enderror"><span>الاسم الكامل <em>*</em></span>
                            <input type="text" name="full_name" value="{{ $f('full_name', $user?->name) }}" placeholder="الاسم بالكامل" required autocomplete="name">
                            @error('full_name')<small class="field__error">{{ $message }}</small>@enderror
                        </label>
                        <label class="field @error('phone') has-error @enderror"><span>رقم الموبايل <em>*</em></span>
                            <input type="tel" name="phone" value="{{ $f('phone') }}" placeholder="01XXXXXXXXX" required inputmode="tel" autocomplete="tel" dir="ltr" style="text-align: right;">
                            @error('phone')<small class="field__error">{{ $message }}</small>@enderror
                        </label>
                    </div>
                    <label class="field @error('email') has-error @enderror"><span>البريد الإلكتروني <em>*</em></span>
                        <input type="email" name="email" value="{{ $user ? $user->email : $f('email') }}" placeholder="example@mail.com" required autocomplete="email" @if($user) readonly @endif>
                        @if($user)<small class="field__hint"><i class="fa-solid fa-link"></i> الطلب هيتربط بحسابك</small>@endif
                        @error('email')<small class="field__error">{{ $message }}</small>@enderror
                    </label>
                </div>
            </div>

            <div class="card">
                <h2 class="card__title"><i class="fa-solid fa-truck-fast"></i> عنوان التوصيل</h2>
                <div class="form">
                    <div class="form-row">
                        <label class="field @error('country') has-error @enderror"><span>الدولة <em>*</em></span>
                            <input type="text" name="country" value="{{ $f('country', 'مصر') }}" required autocomplete="country-name">
                            @error('country')<small class="field__error">{{ $message }}</small>@enderror
                        </label>
                        <label class="field @error('city') has-error @enderror"><span>المحافظة / المدينة <em>*</em></span>
                            <input type="text" name="city" value="{{ $f('city') }}" placeholder="مثلاً: دمياط" required autocomplete="address-level1">
                            @error('city')<small class="field__error">{{ $message }}</small>@enderror
                        </label>
                    </div>
                    <label class="field @error('street') has-error @enderror"><span>العنوان بالتفصيل <em>*</em></span>
                        <textarea name="street" rows="3" placeholder="الشارع، رقم العمارة، الدور، علامة مميزة" required autocomplete="street-address">{{ $f('street') }}</textarea>
                        @error('street')<small class="field__error">{{ $message }}</small>@enderror
                    </label>
                </div>
            </div>

            <div class="card">
                <h2 class="card__title"><i class="fa-solid fa-wallet"></i> طريقة الدفع</h2>
                <div class="pay-options">
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="cash" @checked($f('payment_method', 'cash') === 'cash')>
                        <i class="fa-solid fa-money-bill-wave"></i>
                        <span><strong>كاش</strong><small>حسب الشروط المتفق عليها</small></span>
                    </label>
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="online" @checked($f('payment_method') === 'online')>
                        <i class="fa-regular fa-credit-card"></i>
                        <span><strong>دفع إلكتروني</strong><small>هنتواصل معاك بالتفاصيل</small></span>
                    </label>
                </div>
                @error('payment_method')<small class="field__error">{{ $message }}</small>@enderror
            </div>
        </div>

        <aside class="card summary">
            <h2 class="card__title"><i class="fa-solid fa-receipt"></i> ملخص طلبك</h2>
            <div class="s-items">
                @foreach($items as $item)
                    @continue(!$item->room)
                    @php
                        $img = $item->room->images->first();
                        $src = $img ? asset('images/uploads/' . ltrim($img->image_path, '/')) : asset('images/logo-full.jpg');
                    @endphp
                    <div class="s-item">
                        <span class="s-item__img"><img src="{{ $src }}" alt="" loading="lazy"><span class="s-item__qty">{{ $item->quantity }}</span></span>
                        <span class="s-item__name">{{ $item->room->room_name }}</span>
                        <span class="s-item__price">{{ number_format($item->room->price * $item->quantity) }} ج.م</span>
                    </div>
                @endforeach
            </div>
            <div class="sum-row"><span>إجمالي المنتجات</span><strong>{{ number_format($total) }} ج.م</strong></div>
            <div class="sum-row"><span>الشحن</span><strong style="font-size: .85rem; color: var(--success);">يتحدد بعد التواصل</strong></div>
            <hr style="border: 0; border-top: 1px solid var(--line); margin: 10px 0;">
            <div class="sum-row sum-row--total"><span>الإجمالي</span><strong>{{ number_format($total) }} ج.م</strong></div>
            <div class="alert alert--info" style="margin: 14px 0 0;"><i class="fa-solid fa-circle-info" style="margin-top: 4px;"></i><span>خدمة العملاء هتكلمك تأكد تكلفة الشحن وميعاد الوصول.</span></div>
            <button type="submit" class="btn btn--gold btn--block btn--lg">تأكيد الطلب <i class="fa-solid fa-check"></i></button>
            <a href="{{ route('cart.index') }}" class="summary__note" style="text-decoration: underline;"><i class="fa-solid fa-pen"></i> تعديل السلة</a>
        </aside>
    </form>
</div>
@endsection
