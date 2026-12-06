<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#3a2114">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', ($s['cafe_name'] ?? 'کافه').' | منوی دیجیتال')</title>
    <meta name="description" content="@yield('meta_description', ($s['cafe_name'] ?? 'کافه') . ' - منوی دیجیتال و مجله کافه')">
    @stack('meta')
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <script>try{if(sessionStorage.getItem('mb_splash'))document.documentElement.classList.add('no-splash')}catch(e){}</script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.0.0/Vazirmatn-font-face.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/menu-plus.css') }}">
</head>
<body>
    <div id="splash" aria-hidden="true">
        <i class="bi bi-cup-hot-fill"></i>
        <strong>{{ $s['cafe_name'] ?? '' }}</strong>
        <span class="mb-dots"><i></i><i></i><i></i></span>
    </div>

    @include('partials.header')

    <main class="container pt-3 mb-5 flex-grow-1 ">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.cart')

    <div id="flash" hidden data-success="{{ session('success') }}" data-error="{{ $errors->first() }}"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/order.js') }}" defer></script>
    <script src="{{ asset('js/pwa.js') }}" defer></script>
    <script>
        (function(){var s=document.getElementById('splash');function h(){s&&s.classList.add('hide');try{sessionStorage.setItem('mb_splash','1')}catch(e){}}
        window.addEventListener('load',function(){setTimeout(h,400)});setTimeout(h,3000);})();
    </script>
    @stack('scripts')

    <script>
(() => {
  const map = {'0':'۰','1':'۱','2':'۲','3':'۳','4':'۴','5':'۵','6':'۶','7':'۷','8':'۸','9':'۹'};
  const toFa = s => s.replace(/[0-9]/g, d => map[d]);

  const walk = root => {
    const w = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    let n;
    while ((n = w.nextNode())) {
      const p = n.parentElement;
      if (!p || ['SCRIPT','STYLE','INPUT','TEXTAREA','SELECT','CODE','PRE'].includes(p.tagName)) continue;
      if (p.closest('[data-no-fa]')) continue;
      if (/[0-9]/.test(n.nodeValue)) n.nodeValue = toFa(n.nodeValue);
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    walk(document.body);
    new MutationObserver(ms => ms.forEach(m => m.addedNodes.forEach(node => {
      if (node.nodeType === 1) walk(node);
    }))).observe(document.body, { childList: true, subtree: true });
  });
})();
</script>
</body>
</html>
