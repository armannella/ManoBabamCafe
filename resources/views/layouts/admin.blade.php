<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'پنل مدیریت')
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/admin.css') }}"
    >

</head>


<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="admin-layout">


    <!-- Sidebar -->

    <aside class="admin-sidebar">

        <div class="admin-brand">

            <div class="admin-brand-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </div>

            <div>
                <strong>کافه من و بابام</strong>
                <small>مدیریت کافه</small>
            </div>

        </div>


        <nav class="admin-nav">

            <a
                href="{{ route('admin.categories.index') }}"
                class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
            >
                <i class="bi bi-grid"></i>
                <span>دسته‌بندی‌ها</span>
            </a>


            <a
                href="{{ route('admin.items.index') }}"
                class="{{ request()->routeIs('admin.items.*') ? 'active' : '' }}"
            >
                <i class="bi bi-cup-hot"></i>
                <span>آیتم‌ها</span>
            </a>


            <a
                href="{{ route('admin.password.edit') }}"
                class="{{ request()->routeIs('admin.password.*') ? 'active' : '' }}"
            >
                <i class="bi bi-key"></i>
                <span>تغییر رمز</span>
            </a>

            <a
                href="{{ route('admin.phone.index') }}"
                class="{{ request()->routeIs('admin.phone.*') ? 'active' : '' }}"
            >
                <i class="bi bi-phone"></i>
                <span>شماره تلفن ها</span>
            </a>

        </nav>


        <div class="admin-sidebar-bottom">

            <a href="{{ route('menu.welcome') }}" target="_blank">
                <i class="bi bi-eye"></i>
                مشاهده منو
            </a>


            <form method="POST" action="{{ route('admin.logout') }}">

                @csrf

                <button type="submit">
                    <i class="bi bi-box-arrow-right"></i>
                    خروج
                </button>

            </form>

        </div>

    </aside>


    <!-- Main -->

    <main class="admin-main">

        <header class="admin-topbar">

            <button
                class="mobile-menu-button"
                id="mobileMenuButton"
            >
                <i class="bi bi-list"></i>
            </button>


            <div>

                <h1>
                    @yield('page-title', 'پنل مدیریت')
                </h1>

            </div>

        </header>


        <div class="admin-content">

            @if(session('success'))

                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ session('success') }}
                </div>

            @endif


            @if(session('error'))

                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>

            @endif


            @yield('content')

        </div>

    </main>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/admin.js') }}"></script>

</body>

</html>