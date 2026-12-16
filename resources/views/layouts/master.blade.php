@php
    $brand     = config('store.name_main') . ' ' . config('store.name_suffix');
    $waLink    = 'https://wa.me/' . config('store.whatsapp');
    $isActive  = fn (...$names) => request()->routeIs(...$names) ? 'is-active' : '';
    $roomImage = function ($room) {
        $img = $room?->images?->first();
        return $img ? asset('images/uploads/' . ltrim($img->image_path, '/')) : asset('images/logo-full.jpg');
    };
    $openAuth  = old('auth_form') ?: ($errors->hasAny(['email', 'password', 'name']) && ! request()->routeIs('checkout.*', 'order.*') ? 'login' : null);
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', $brand) | {{ $brand }}</title>
    <meta name="description" content="@yield('description', config('store.tagline'))">
    <meta name="theme-color" content="#101113">
    <meta property="og:title" content="@yield('title', $brand)">
    <meta property="og:description" content="@yield('description', config('store.tagline'))">
    <meta property="og:image" content="{{ asset('images/logo-full.jpg') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@500;600;700&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Marcellus&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/gt.css') }}?v={{ filemtime(public_path('css/gt.css')) }}">
    @stack('styles')
</head>
<body class="@yield('body_class')">

{{-- ============ شريط علوي ============ --}}
<div class="topbar">
    <div class="container topbar__inner">
        <span><i class="fa-solid fa-location-dot"></i> {{ config('store.address_short') }}</span>
        <span class="topbar__hide-sm"><i class="fa-regular fa-clock"></i> {{ config('store.working_hours') }}</span>
        <a href="tel:{{ config('store.phone_intl') }}" dir="ltr"><i class="fa-solid fa-phone"></i> {{ config('store.phone') }}</a>
    </div>
</div>

{{-- ============ الهيدر ============ --}}
<header class="site-header" id="siteHeader">
    <div class="container site-header__inner">
        <button class="icon-btn only-mobile" data-open="menuDrawer" aria-label="القائمة">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>

        <a href="{{ route('home') }}" class="brand" aria-label="{{ $brand }}">
            <img src="{{ asset('images/logo.png') }}" alt="" class="brand__mark">
            <span class="brand__text">
                <span class="brand__name">{{ config('store.name_main') }}</span>
                <span class="brand__sub">{{ config('store.name_suffix') }}</span>
            </span>
        </a>

        <nav class="main-nav only-desktop" aria-label="القائمة الرئيسية">
            <a href="{{ route('home') }}" class="{{ $isActive('home', 'user.home') }}">الرئيسية</a>
            <a href="{{ route('all_rooms') }}" class="{{ $isActive('all_rooms', 'show_room') }}">المعرض</a>
            <a href="{{ route('sections') }}" class="{{ $isActive('sections', 'categories.show') }}">الأقسام</a>
            <a href="{{ route('contact') }}" class="{{ $isActive('contact') }}">تواصل معنا</a>
        </nav>

        <div class="header-actions">
            <button class="icon-btn" data-open="searchPanel" aria-label="بحث">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            @auth
                <div class="dropdown" data-dropdown>
                    <button class="icon-btn" data-dropdown-toggle aria-label="التنبيهات">
                        <i class="fa-regular fa-bell"></i>
                        @if($unreadCount > 0)<span class="badge-dot">{{ $unreadCount }}</span>@endif
                    </button>
                    <div class="dropdown__panel dropdown__panel--wide">
                        <div class="dropdown__head">
                            <strong>التنبيهات</strong>
                            @if($unreadCount > 0)
                                <a href="{{ route('notifications.markAllRead') }}">تحديد الكل كمقروء</a>
                            @endif
                        </div>
                        <div class="notif-list">
                            @forelse(auth()->user()->unreadNotifications as $notification)
                                <a href="{{ route('notifications.read', $notification->id) }}" class="notif">
                                    <span class="notif__icon"><i class="fa-solid fa-box"></i></span>
                                    <span>
                                        <span class="notif__text">{{ $notification->data['message'] ?? 'تحديث على طلبك' }}</span>
                                        <small>{{ $notification->created_at->diffForHumans() }}</small>
                                    </span>
                                </a>
                            @empty
                                <p class="empty-mini"><i class="fa-regular fa-bell-slash"></i> لا توجد تنبيهات جديدة</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endauth

            <button class="icon-btn" data-open="cartDrawer" aria-label="السلة">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="badge-dot" data-cart-count @if(!$cartCount) hidden @endif>{{ $cartCount }}</span>
            </button>

            @auth
                <div class="dropdown only-desktop" data-dropdown>
                    <button class="account-btn" data-dropdown-toggle>
                        <span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <span class="account-btn__name">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="dropdown__panel">
                        <a href="{{ route('user.orders') }}" class="dropdown__item"><i class="fa-solid fa-box-open"></i> طلباتي</a>
                        <a href="{{ route('cart.index') }}" class="dropdown__item"><i class="fa-solid fa-bag-shopping"></i> السلة</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown__item dropdown__item--danger"><i class="fa-solid fa-arrow-right-from-bracket"></i> تسجيل الخروج</button>
                        </form>
                    </div>
                </div>
            @else
                <button class="btn btn--gold btn--sm only-desktop" data-open="authModal" data-auth-tab="login">
                    <i class="fa-regular fa-user"></i> دخول
                </button>
            @endauth
        </div>
    </div>
</header>

{{-- ============ تنبيهات ============ --}}
<div class="toasts" aria-live="polite">
    @if(session('success'))
        <div class="toast toast--success" data-toast><i class="fa-solid fa-circle-check"></i><span>{{ session('success') }}</span><button data-toast-close aria-label="إغلاق">&times;</button></div>
    @endif
    @if(session('error'))
        <div class="toast toast--error" data-toast><i class="fa-solid fa-circle-exclamation"></i><span>{{ session('error') }}</span><button data-toast-close aria-label="إغلاق">&times;</button></div>
    @endif
</div>

<main id="main">
    @yield('content')
</main>

{{-- ============ الفوتر ============ --}}
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="brand brand--footer">
                <img src="{{ asset('images/logo.png') }}" alt="" class="brand__mark">
                <span class="brand__text">
                    <span class="brand__name">{{ config('store.name_main') }}</span>
                    <span class="brand__sub">{{ config('store.name_suffix') }}</span>
                </span>
            </a>
            <p>{{ config('store.tagline') }}</p>
            <div class="socials">
                <a href="{{ config('store.facebook') }}" target="_blank" rel="noopener" aria-label="فيسبوك"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="{{ config('store.tiktok') }}" target="_blank" rel="noopener" aria-label="تيك توك"><i class="fa-brands fa-tiktok"></i></a>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" aria-label="واتساب"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>
        <div>
            <h4>تسوّق</h4>
            <ul>
                <li><a href="{{ route('all_rooms') }}">كل المنتجات</a></li>
                <li><a href="{{ route('all_rooms', ['has_discount' => 1]) }}">العروض والخصومات</a></li>
                <li><a href="{{ route('all_rooms', ['is_featured' => 1]) }}">المنتجات المميزة</a></li>
                <li><a href="{{ route('sections') }}">الأقسام</a></li>
            </ul>
        </div>
        <div>
            <h4>حسابك</h4>
            <ul>
                <li><a href="{{ route('cart.index') }}">السلة</a></li>
                @auth
                    <li><a href="{{ route('user.orders') }}">طلباتي</a></li>
                @else
                    <li><a href="#" data-open="authModal" data-auth-tab="login">تسجيل الدخول</a></li>
                    <li><a href="#" data-open="authModal" data-auth-tab="register">إنشاء حساب</a></li>
                @endauth
                <li><a href="{{ route('contact') }}">تواصل معنا</a></li>
            </ul>
        </div>
        <div>
            <h4>زورنا</h4>
            <ul class="footer-contact">
                <li><i class="fa-solid fa-location-dot"></i> <a href="{{ config('store.map_link') }}" target="_blank" rel="noopener">{{ config('store.address') }}</a></li>
                <li><i class="fa-solid fa-phone"></i> <a href="tel:{{ config('store.phone_intl') }}" dir="ltr">{{ config('store.phone') }}</a></li>
                <li><i class="fa-regular fa-clock"></i> {{ config('store.working_hours') }}</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">© {{ date('Y') }} {{ $brand }} — جميع الحقوق محفوظة.</div>
    </div>
</footer>

{{-- ============ شريط الموبايل السفلي ============ --}}
<nav class="tabbar" aria-label="تنقل سريع">
    <a href="{{ route('home') }}" class="{{ $isActive('home', 'user.home') }}"><i class="fa-solid fa-house"></i><span>الرئيسية</span></a>
    <a href="{{ route('all_rooms') }}" class="{{ $isActive('all_rooms', 'show_room', 'categories.show', 'sections') }}"><i class="fa-solid fa-couch"></i><span>المعرض</span></a>
    <button type="button" data-open="cartDrawer"><i class="fa-solid fa-bag-shopping"></i><span>السلة</span>
        <span class="badge-dot" data-cart-count @if(!$cartCount) hidden @endif>{{ $cartCount }}</span>
    </button>
    @auth
        <a href="{{ route('user.orders') }}" class="{{ $isActive('user.orders') }}"><i class="fa-solid fa-box-open"></i><span>طلباتي</span></a>
    @else
        <button type="button" data-open="authModal" data-auth-tab="login"><i class="fa-regular fa-user"></i><span>حسابي</span></button>
    @endauth
</nav>

<a href="{{ $waLink }}" class="wa-float" target="_blank" rel="noopener" aria-label="تواصل عبر واتساب">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<div class="scrim" data-scrim></div>

{{-- ============ قائمة الموبايل ============ --}}
<aside class="drawer drawer--right" id="menuDrawer" aria-hidden="true">
    <div class="drawer__head">
        <a href="{{ route('home') }}" class="brand brand--sm">
            <img src="{{ asset('images/logo.png') }}" alt="" class="brand__mark">
            <span class="brand__text"><span class="brand__name">{{ config('store.name_main') }}</span><span class="brand__sub">{{ config('store.name_suffix') }}</span></span>
        </a>
        <button class="icon-btn icon-btn--dark" data-close aria-label="إغلاق"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <nav class="drawer__nav">
        <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> الرئيسية</a>
        <a href="{{ route('all_rooms') }}"><i class="fa-solid fa-couch"></i> المعرض</a>
        <a href="{{ route('sections') }}"><i class="fa-solid fa-layer-group"></i> الأقسام</a>
        <a href="{{ route('all_rooms', ['has_discount' => 1]) }}"><i class="fa-solid fa-tags"></i> العروض</a>
        <a href="{{ route('contact') }}"><i class="fa-solid fa-headset"></i> تواصل معنا</a>
        @auth
            <a href="{{ route('user.orders') }}"><i class="fa-solid fa-box-open"></i> طلباتي</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="drawer__danger"><i class="fa-solid fa-arrow-right-from-bracket"></i> تسجيل الخروج</button>
            </form>
        @else
            <button type="button" data-open="authModal" data-auth-tab="login"><i class="fa-regular fa-user"></i> تسجيل الدخول / حساب جديد</button>
        @endauth
    </nav>
    <div class="drawer__foot">
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn--wa btn--block"><i class="fa-brands fa-whatsapp"></i> كلمنا واتساب</a>
        <a href="tel:{{ config('store.phone_intl') }}" class="btn btn--ghost-dark btn--block" dir="ltr"><i class="fa-solid fa-phone"></i> {{ config('store.phone') }}</a>
    </div>
</aside>

{{-- ============ السلة الجانبية ============ --}}
<aside class="drawer drawer--left" id="cartDrawer" aria-hidden="true">
    <div class="drawer__head">
        <h3>سلة المشتريات <small>({{ $cartCount }})</small></h3>
        <button class="icon-btn icon-btn--dark" data-close aria-label="إغلاق"><i class="fa-solid fa-xmark"></i></button>
    </div>
    @if($cartItems->isEmpty())
        <div class="empty-state empty-state--drawer">
            <span class="empty-state__icon"><i class="fa-solid fa-bag-shopping"></i></span>
            <h4>سلتك فاضية</h4>
            <p>ابدأ تصفح التشكيلة وضيف اللي يعجبك.</p>
            <a href="{{ route('all_rooms') }}" class="btn btn--gold">تصفح المعرض</a>
        </div>
    @else
        <div class="drawer__body">
            @foreach($cartItems as $item)
                @continue(!$item->room)
                <div class="mini-item">
                    <a href="{{ route('show_room', $item->room->id) }}" class="mini-item__img"><img src="{{ $roomImage($item->room) }}" alt="{{ $item->room->room_name }}" loading="lazy"></a>
                    <div class="mini-item__info">
                        <a href="{{ route('show_room', $item->room->id) }}" class="mini-item__name">{{ $item->room->room_name }}</a>
                        <span class="mini-item__meta">{{ $item->quantity }} × {{ number_format($item->room->price) }} ج.م</span>
                    </div>
                    <form action="{{ route('cart.remove') }}" method="POST">
                        @csrf
                        <input type="hidden" name="cart_id" value="{{ $item->id }}">
                        <button type="submit" class="icon-btn icon-btn--soft" aria-label="حذف"><i class="fa-regular fa-trash-can"></i></button>
                    </form>
                </div>
            @endforeach
        </div>
        <div class="drawer__foot">
            <div class="sum-row sum-row--total"><span>الإجمالي</span><strong>{{ number_format($cartTotal) }} ج.م</strong></div>
            <a href="{{ route('checkout.index') }}" class="btn btn--gold btn--block btn--lg">إتمام الطلب <i class="fa-solid fa-arrow-left"></i></a>
            <a href="{{ route('cart.index') }}" class="btn btn--ghost-dark btn--block">عرض السلة</a>
        </div>
    @endif
</aside>

{{-- ============ البحث ============ --}}
<div class="search-panel" id="searchPanel" aria-hidden="true" role="dialog" aria-label="بحث">
    <div class="container">
        <div class="search-panel__bar">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" id="searchInput" placeholder="ابحث عن غرفة نوم، سفرة، أنتريه..." autocomplete="off" data-search-url="{{ route('rooms.ajax.search') }}">
            <button class="icon-btn" data-close aria-label="إغلاق"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="search-panel__results" id="searchResults">
            <p class="search-panel__hint">اكتب حرفين على الأقل للبحث</p>
        </div>
    </div>
</div>

{{-- ============ تسجيل الدخول / حساب جديد ============ --}}
@guest
@php
    $authTab = old('auth_form', $openAuth ?: 'login');
    $authErr = fn ($field) => old('auth_form') ? $errors->first($field) : null;
@endphp
<div class="modal" id="authModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="authTitle" @if($openAuth) data-autopen="{{ $authTab }}" @endif>
    <div class="modal__card" tabindex="-1">
        <button class="icon-btn modal__close" data-close aria-label="إغلاق"><i class="fa-solid fa-xmark"></i></button>

        <div class="modal__brand">
            <img src="{{ asset('images/logo.png') }}" alt="">
            <h3 id="authTitle">أهلاً بيك في <bdi>{{ config('store.name_main') }}</bdi></h3>
            <p>سجّل دخولك عشان تتابع طلباتك وتوصلك التنبيهات</p>
        </div>

        <div class="modal__body">
            <div class="tabs" role="tablist">
                <button type="button" class="tabs__btn {{ $authTab === 'login' ? 'is-active' : '' }}" data-auth-switch="login" role="tab">تسجيل الدخول</button>
                <button type="button" class="tabs__btn {{ $authTab === 'register' ? 'is-active' : '' }}" data-auth-switch="register" role="tab">حساب جديد</button>
            </div>

            {{-- الدخول --}}
            <form class="auth-pane {{ $authTab === 'login' ? 'is-active' : '' }}" data-auth-pane="login" action="{{ route('login') }}" method="POST">
                @csrf
                <input type="hidden" name="auth_form" value="login">
                @if(old('auth_form') === 'login' && $errors->any())
                    <div class="alert alert--error" style="margin: 0;"><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}</div>
                @endif
                <label class="field"><span>البريد الإلكتروني</span>
                    <span class="input-icon"><i class="fa-regular fa-envelope"></i>
                        <input type="email" name="email" value="{{ old('auth_form') === 'login' ? old('email') : '' }}" placeholder="name@example.com" required autocomplete="email" dir="ltr" style="text-align: right;">
                    </span>
                </label>
                <label class="field"><span>كلمة المرور</span>
                    <span class="input-icon"><i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" class="pw-toggle" data-pw-toggle aria-label="إظهار كلمة المرور"><i class="fa-regular fa-eye"></i></button>
                    </span>
                </label>
                <label class="check"><input type="checkbox" name="remember" value="1"> <span>تذكرني على الجهاز ده</span></label>
                <button type="submit" class="btn btn--gold btn--block btn--lg">دخول <i class="fa-solid fa-arrow-left"></i></button>
                <p class="auth-pane__switch">معندكش حساب؟ <button type="button" data-auth-switch="register">اعمل حساب جديد</button></p>
            </form>

            {{-- حساب جديد --}}
            <form class="auth-pane {{ $authTab === 'register' ? 'is-active' : '' }}" data-auth-pane="register" action="{{ route('register') }}" method="POST">
                @csrf
                <input type="hidden" name="auth_form" value="register">
                <label class="field {{ $authErr('name') && old('auth_form') === 'register' ? 'has-error' : '' }}"><span>الاسم</span>
                    <span class="input-icon"><i class="fa-regular fa-user"></i>
                        <input type="text" name="name" value="{{ old('auth_form') === 'register' ? old('name') : '' }}" placeholder="اسمك بالكامل" required autocomplete="name">
                    </span>
                    @if(old('auth_form') === 'register' && $errors->has('name'))<small class="field__error">{{ $errors->first('name') }}</small>@endif
                </label>
                <label class="field {{ old('auth_form') === 'register' && $errors->has('email') ? 'has-error' : '' }}"><span>البريد الإلكتروني</span>
                    <span class="input-icon"><i class="fa-regular fa-envelope"></i>
                        <input type="email" name="email" value="{{ old('auth_form') === 'register' ? old('email') : '' }}" placeholder="name@example.com" required autocomplete="email" dir="ltr" style="text-align: right;">
                    </span>
                    @if(old('auth_form') === 'register' && $errors->has('email'))<small class="field__error">{{ $errors->first('email') }}</small>@endif
                </label>
                <label class="field {{ old('auth_form') === 'register' && $errors->has('password') ? 'has-error' : '' }}"><span>كلمة المرور</span>
                    <span class="input-icon"><i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" placeholder="8 حروف أو أرقام على الأقل" required minlength="8" autocomplete="new-password">
                        <button type="button" class="pw-toggle" data-pw-toggle aria-label="إظهار كلمة المرور"><i class="fa-regular fa-eye"></i></button>
                    </span>
                    @if(old('auth_form') === 'register' && $errors->has('password'))<small class="field__error">{{ $errors->first('password') }}</small>@endif
                </label>
                <label class="field"><span>تأكيد كلمة المرور</span>
                    <span class="input-icon"><i class="fa-solid fa-lock"></i>
                        <input type="password" name="password_confirmation" placeholder="اكتبها تاني" required minlength="8" autocomplete="new-password">
                    </span>
                </label>
                <button type="submit" class="btn btn--gold btn--block btn--lg">إنشاء الحساب <i class="fa-solid fa-arrow-left"></i></button>
                <p class="auth-pane__switch">عندك حساب؟ <button type="button" data-auth-switch="login">سجّل دخول</button></p>
            </form>
        </div>
    </div>
</div>
@endguest

<script src="{{ asset('js/gt.js') }}?v={{ filemtime(public_path('js/gt.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
