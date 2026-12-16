@extends('layouts.master')

@section('title', 'تم استلام طلبك')

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>شكراً لثقتك</h1>
        @include('user.partials.checkout-steps', ['step' => 4])
    </div>
</section>

<div class="container">
    <div class="success">
        <div class="success__head">
            <div class="success__badge"><i class="fa-solid fa-check"></i></div>
            <h1>تم استلام طلبك بنجاح!</h1>
            <p>هنكلمك قريب على رقمك نأكد التفاصيل وميعاد التوصيل.</p>
            <span class="success__num">رقم الطلب #{{ $order->order_number ?? $order->id }}</span>
        </div>

        @if(session('show_registration') || !auth()->check())
            <div class="card">
                <h2 class="card__title"><i class="fa-solid fa-user-plus"></i> خطوة أخيرة (اختيارية)</h2>
                <p style="color: var(--muted); margin-bottom: 18px;">اعمل حساب عشان تتابع حالة طلبك وتوصلك تنبيهات أول بأول.</p>

                @if($errors->orderRegistrationBag->any() || $errors->any())
                    <div class="alert alert--error">
                        @foreach (($errors->orderRegistrationBag->any() ? $errors->orderRegistrationBag : $errors)->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                <form action="{{ route('order.registration', ['order' => $order->id]) }}" method="POST" class="form">
                    @csrf
                    <div class="form-row">
                        <label class="field"><span>الاسم الكامل</span>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="مثال: محمد أحمد" autocomplete="name">
                        </label>
                        <label class="field"><span>البريد الإلكتروني</span>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com" autocomplete="email">
                        </label>
                    </div>
                    <div class="form-row">
                        <label class="field"><span>كلمة المرور</span>
                            <input type="password" name="password" required minlength="8" autocomplete="new-password">
                        </label>
                        <label class="field"><span>تأكيد كلمة المرور</span>
                            <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
                        </label>
                    </div>
                    <button type="submit" class="btn btn--gold btn--block btn--lg">إنشاء حسابي ومتابعة الطلب</button>
                </form>
                <p style="text-align: center; margin-top: 16px;">
                    <a href="{{ route('home') }}" style="color: var(--muted); font-size: .9rem;">مش دلوقتي، ارجع للرئيسية</a>
                </p>
            </div>
        @else
            <div style="text-align: center;">
                <a href="{{ route('user.orders') }}" class="btn btn--gold btn--lg">تابع طلباتي <i class="fa-solid fa-arrow-left"></i></a>
            </div>
        @endif
    </div>
</div>
@endsection
