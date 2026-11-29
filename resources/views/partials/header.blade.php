<header class="navbar sticky-top wood-header shadow-sm py-2">
    <a href="{{ route('menu.welcome') }}" class="stretched-link" aria-label="صفحه اصلی"></a>
    <div class="container d-flex justify-content-center align-items-center gap-3">
        <img src="{{ asset('storage/Gallery/logo.png') }}" alt="لوگو" width="70" height="70" class="rounded-circle cafe-logo">
        <h1 class="cafe-name mb-0">{{ $s['cafe_name'] ?? 'کافه' }}</h1>
    </div>
</header>
