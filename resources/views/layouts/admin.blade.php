<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'پنل مدیریت')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="admin-layout">

    <aside class="admin-sidebar">
        <div class="admin-brand">
            <div class="admin-brand-icon"><i class="bi bi-cup-hot-fill"></i></div>
            <div>
                <strong>کافه من و بابام</strong>
                <small>مدیریت کافه</small>
            </div>
        </div>

        <nav class="admin-nav">
            @php
                $links = [
                    ['admin.dashboard',     'admin.dashboard',    'bi-speedometer2', 'داشبورد'],
                    ['admin.categories.index', 'admin.categories.*', 'bi-grid',       'دسته‌بندی‌ها'],
                    ['admin.items.index',   'admin.items.*',      'bi-cup-hot',      'آیتم‌ها'],
                    ['admin.posts.index',      'admin.posts.*',      'bi-journal-richtext',  'مقالات و بلاگ'],
                    ['admin.phone.index',   'admin.phone.*',      'bi-phone',        'شماره تلفن‌ها'],
                    ['admin.qr',            'admin.qr',           'bi-qr-code',      'QR Code میزها'],
                    ['admin.settings.edit', 'admin.settings.*',   'bi-gear',         'تنظیمات سایت'],
                    ['admin.password.edit', 'admin.password.*',   'bi-key',          'تغییر رمز'],
                ];
            @endphp

            @foreach($links as [$route, $pattern, $icon, $label])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                    <i class="bi {{ $icon }}"></i>
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>

        <div class="admin-sidebar-bottom">
            <a href="{{ route('menu.welcome') }}" target="_blank" rel="noopener">
                <i class="bi bi-eye"></i> مشاهده منو
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"><i class="bi bi-box-arrow-right"></i> خروج</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <button class="mobile-menu-button" id="mobileMenuButton" type="button" aria-label="منو">
                <i class="bi bi-list"></i>
            </button>
            <h1>@yield('page-title', 'پنل مدیریت')</h1>
        </header>

        <div class="admin-content">
            @if(session('success'))
                <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- خطاهای اعتبارسنجی فرم‌هایی که زیر فیلد خطا ندارند (مثل ذخیره ترتیب) --}}
            @if($errors->has("sort_id"))
                <div class="alert alert-danger">{{ $errors->first('sort_id') }}</div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
