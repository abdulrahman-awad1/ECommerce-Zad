<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('store.name_main').' '.config('store.name_suffix'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&family=Marcellus&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta name="theme-color" content="#101113">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    
    <style>

    </style>

    @stack('styles')
</head>
<body>

    <header class="main-header">
        <div class="header-content container">
        <div class="logo">
    <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit;">
        <img src="{{ asset('images/logo.png') }}" alt="لوجو {{ config('store.name_main') }} {{ config('store.name_suffix') }}" class="logo-img">
        
        <div class="logo-text">
            <span class="brand-name">{{ config('store.name_main') }}</span>
            <span class="brand-sub">{{ config('store.name_suffix') }}</span>
        </div>
    </a>
</div>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="{{route('home')}}">الرئيسية</a></li>
                    <li><a href="{{route('sections')}}"> الأقسام</a></li>
                    <li><a href="{{route('contact')}}">التواصل</a></li>
                </ul>
            </nav>

            <div class="header-icons">
                <div class="search-container">
                    <input type="text" id="searchInput" placeholder="ابحث عن غرفة..." autocomplete="off">
                </div>
                
                @auth
<div class="notifications-wrapper" id="notifWrapper">
    <button type="button" class="notif-btn" id="notifBtn">
        <i class="far fa-bell"></i>
        @php $uCount = auth()->user()->unreadNotifications->count(); @endphp
        @if($uCount > 0)
            <span class="notif-count">{{ $uCount }}</span>
        @endif
    </button>
    
    <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-header">
            <span>التنبيهات</span>
            @if($uCount > 0)
                <a href="{{ route('notifications.markAllRead') }}" class="mark-all">تحديد الكل كمقروء</a>
            @endif
        </div>
        <div class="notif-list">
            @forelse(auth()->user()->unreadNotifications as $notification)
                <a href="{{ route('notifications.read', $notification->id) }}" class="notif-item">
                
                    <div class="notif-icon-circle">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="notif-content-text">
                        <p>{{ $notification->data['message'] }}</p>
                        <small><i class="far fa-clock"></i> {{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                </a>
                <a href="{{route('contact')}}">التواصل</a>
            @empty
                <div class="empty-notif">لا توجد تنبيهات جديدة</div>
            @endforelse
          
            
        </div>
    </div>
</div>
<div class="header-icons">
    <a href="{{ route('user.orders') }}" class="icon-link orders-link" title="طلباتي">
        <i class="fas fa-box-open"></i> <span class="icon-label">طلباتي</span>
    </a>
</div>
@endauth

                <div class="cart-wrapper">
                    <button id="cartToggle" class="cart-btn">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count">{{ $cartCount }}</span>
                    </button>

                    <div id="cartDropdown" class="cart-dropdown">
                        @if($cartItems->isEmpty())
                            <div class="empty-cart-wrapper">
                                <i class="fas fa-shopping-basket"></i>
                                <p>السلة فارغة حالياً</p>
                            </div>
                        @else
                            <div class="cart-items-container">
                                @foreach($cartItems as $item)
                                    <div class="cart-item" id="cart-item-{{ $item->id }}">
                                        <div class="cart-item-img">
                                        <img src="{{ $item->room->images->first()->image_path
    ? asset('images/uploads/' . $item->room->images->first()->image_path)
    : asset('images/no-image.jpg') }}">

                                        </div>
                                        <div class="cart-item-info">
                                            <strong>{{ $item->room->room_name }}</strong>
                                            <div class="cart-item-details">
                                                <span class="qty">{{ $item->quantity }} ×</span>
                                                <span class="price">{{ number_format($item->room->price) }} ج.م</span>
                                            </div>
                                        </div>
                                        <form action="{{ route('cart.remove') }}" method="POST" class="remove-item-form">
                                            @csrf
                                            <input type="hidden" name="cart_id" value="{{ $item->id }}">
                                            <button type="submit" class="remove-btn-icon" title="حذف">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                            <div class="cart-footer">
                                <div class="cart-total">
                                    <span>الإجمالي:</span>
                                    <span class="total-amount">{{ number_format($cartTotal) }} ج.م</span>
                                </div>
                                <div class="cart-actions">
                                    <a href="{{ route('cart.index') }}" class="btn-view-cart">السلة</a>
                                    <a href="{{ route('checkout.index') }}" class="btn-checkout-head">إتمام الطلب</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                @guest
                    <button id="auth-btn" class="cta-btn" style="padding: 5px 15px; font-size: 0.9em; display: flex; align-items: center; gap: 5px;">
                        <i class="fas fa-user-circle"></i> دخول
                    </button>
                @endguest

                @auth
                    <div class="user-menu-wrapper" style="display: flex; align-items: center; gap: 15px;">
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="logout-btn" style="background: none; border: none; color: #e74c3c; cursor: pointer; font-size: 0.9em; display: flex; align-items: center; gap: 5px;">
                                <i class="fas fa-sign-out-alt"></i> خروج
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <div id="searchOverlay">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>نتائج البحث</h2>
                <span onclick="closeSearch()" style="cursor: pointer; color: #999;"><i class="fas fa-times"></i> إغلاق</span>
            </div>
            <div id="searchResultsGrid" class="results-grid"></div>
        </div>
    </div>
    
    @if(session('success'))
<div class="custom-alert success-alert" id="successAlert">
    <div class="alert-content">
        <div class="alert-icon"><i class="fas fa-check-circle"></i></div>
        <div class="alert-text"><span>{{ session('success') }}</span></div>
        <button class="close-alert" onclick="this.parentElement.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
@endif


    <main>
        @yield('content')
    </main>

    <footer class="main-footer">
    <div class="container">
        <div class="footer-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; text-align: right; padding-bottom: 30px;">
            
            <div class="footer-about">
                <img src="{{ asset('images/logo.png') }}" alt="" class="footer-brand-logo">
                <h3 style="color: var(--color-primary); margin-bottom: 15px;">{{ config('store.name_main') }} {{ config('store.name_suffix') }}</h3>
                <p style="line-height: 1.6; color: #ccc;">{{ config('store.tagline') }}</p>
            </div>

            <div class="footer-links">
                <h3 style="margin-bottom: 15px;">روابط سريعة</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 8px;"><a href="{{route('home')}}" style="color: #ccc; text-decoration: none;">الرئيسية</a></li>
                    <li style="margin-bottom: 8px;"><a href="{{route('sections')}}" style="color: #ccc; text-decoration: none;">الأقسام</a></li>
                    <li style="margin-bottom: 8px;"><a href="{{route('contact')}}" style="color: #ccc; text-decoration: none;">تواصل معنا</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h3 style="margin-bottom: 15px;">تواصل معنا</h3>
                <p style="color: #ccc; margin-bottom: 8px;"><i class="fas fa-map-marker-alt" style="margin-left: 10px;"></i> {{ config('store.address_short') }}</p>
                <p style="color: #ccc; margin-bottom: 8px;"><i class="fas fa-phone" style="margin-left: 10px;"></i> <a href="tel:{{ config('store.phone_intl') }}" style="color: #ccc; direction: ltr; display: inline-block;">{{ config('store.phone') }}</a></p>
                <p style="color: #ccc; margin-bottom: 8px;"><i class="fab fa-whatsapp" style="margin-left: 10px;"></i> <a href="https://wa.me/{{ config('store.whatsapp') }}" target="_blank" rel="noopener" style="color: #ccc;">تواصل عبر الواتساب</a></p>
                <p style="display: flex; gap: 15px; font-size: 1.2em;"><a href="{{ config('store.facebook') }}" target="_blank" rel="noopener" style="color: #ccc;" title="فيسبوك"><i class="fab fa-facebook-f"></i></a><a href="{{ config('store.tiktok') }}" target="_blank" rel="noopener" style="color: #ccc;" title="تيك توك"><i class="fab fa-tiktok"></i></a></p>
            </div>

        </div>

        <hr style="border: 0; border-top: 1px solid #333; margin-bottom: 20px;">

        <div class="footer-bottom" style="text-align: center; color: #888; font-size: 0.9em;">
            <p>&copy; {{ date('Y') }} {{ config('store.name_main') }} {{ config('store.name_suffix') }}. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</footer>

    <div id="auth-modal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header"><h3>تسجيل الدخول</h3></div>

        {{-- إضافة عرض الأخطاء هنا --}}
        @if ($errors->any())
            <div class="auth-errors-alert" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.85em;">
                <ul style="margin: 0; padding-right: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="tab-buttons">
            <button id="login-tab-btn" class="active">تسجيل الدخول</button>
            <button id="register-tab-btn">تسجيل جديد</button>
        </div>

        {{-- نموذج الدخول --}}
        <form id="login-form" class="auth-form" action="{{ route('login') }}" method="POST">
            @csrf
            <div class="auth-form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="auth-form-group">
                <label>كلمة المرور</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="cta-btn" style="width: 100%;">دخول</button>
        </form>

        {{-- نموذج التسجيل --}}
        <form id="register-form" class="auth-form" action="{{ route('register') }}" method="POST" style="display: none;">
            @csrf
            <div class="auth-form-group"><label>الاسم</label><input type="text" name="name" value="{{ old('name') }}" required></div>
            <div class="auth-form-group"><label>الإيميل</label><input type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="auth-form-group"><label>كلمة المرور</label><input type="password" name="password" required></div>
            <div class="auth-form-group"><label>تأكيد المرور</label><input type="password" name="password_confirmation" required></div>
            <button type="submit" class="cta-btn" style="width: 100%;">تسجيل</button>
        </form>
    </div>
</div>
    <a href="https://wa.me/{{ config('store.whatsapp') }}" class="whatsapp-float" target="_blank" rel="noopener noreferrer" title="تواصل معنا عبر واتساب">
    <i class="fab fa-whatsapp"></i>
</a>

    <script src="{{ asset('js/auth-modal.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/cart.js') }}"></script>
    @stack('scripts')

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // إذا كان هناك أخطاء في الجلسة، قم بفتح المودال تلقائياً
        @if ($errors->any())
            const modal = document.getElementById('auth-modal');
            if (modal) {
                modal.classList.add('active'); // أو الطريقة التي تستخدمها لإظهار المودال في CSS
                modal.style.display = 'flex'; 
            }
        @endif
    });
</script>
</body>
</html>