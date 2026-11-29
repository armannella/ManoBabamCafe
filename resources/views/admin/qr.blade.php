@extends('layouts.admin')

@section('title', 'QR Code میزها')
@section('page-title', 'QR Code میزها')

@section('content')
<style>
    .qr-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:16px}
    .qr-card{background:#f7f0e4;border:3px solid #6b3f24;border-radius:16px;padding:14px;text-align:center;
        box-shadow:inset 0 0 0 2px #c89755;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    .qr-card .qr-box{background:#fff;border-radius:10px;padding:8px;display:inline-block}
    .qr-card h3{font-size:15px;margin:0 0 8px;color:#3a2114}
    .qr-card .num{font-size:22px;font-weight:800;color:#6b3f24;margin-top:8px}
    @media print{
        .admin-sidebar,.admin-topbar,.no-print,.sidebar-overlay{display:none!important}
        .admin-content{padding:0!important}.admin-card{border:0;box-shadow:none}
        .qr-grid{grid-template-columns:repeat(2,1fr)}.qr-card{break-inside:avoid}
    }
</style>

<div class="admin-card no-print mb-3">
    <div class="p-4">
        <div class="row g-3 align-items-end">
            <div class="col-6 col-md-2"><label class="form-label">از میز</label><input id="qFrom" type="number" min="1" max="500" value="1" class="form-control"></div>
            <div class="col-6 col-md-2"><label class="form-label">تا میز</label><input id="qTo" type="number" min="1" max="500" value="10" class="form-control"></div>
            <div class="col-12 col-md-5"><label class="form-label">آدرس سایت</label><input id="qBase" type="url" dir="ltr" class="form-control" value="{{ url('/') }}"></div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button id="qGen" class="btn btn-wood flex-fill"><i class="bi bi-qr-code"></i> ساخت</button>
                <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i></button>
            </div>
        </div>
        <div class="form-text mt-2">مشتری با اسکن QR مستقیم منو را باز می‌کند و شماره میز خودکار در لیست سفارش او ثبت می‌شود. حداکثر ۶۰ میز در هر بار.</div>
    </div>
</div>

<div id="qrGrid" class="qr-grid"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    const grid = document.getElementById('qrGrid');
    const name = @json(\App\Models\Setting::allCached()['cafe_name'] ?? '');
    function gen() {
        const from = Math.max(1, +document.getElementById('qFrom').value || 1);
        const to = Math.min(from + 59, +document.getElementById('qTo').value || from);
        let base = document.getElementById('qBase').value.trim().replace(/\/+$/, '');
        grid.innerHTML = '';
        for (let n = from; n <= to; n++) {
            const card = document.createElement('div'); card.className = 'qr-card';
            card.innerHTML = '<h3></h3><div class="qr-box"></div><div class="num"></div><small class="text-muted">برای دیدن منو اسکن کنید</small>';
            card.querySelector('h3').textContent = name;
            card.querySelector('.num').textContent = 'میز ' + n.toLocaleString('fa-IR');
            grid.appendChild(card);
            new QRCode(card.querySelector('.qr-box'), { text: base + '/?table=' + n, width: 160, height: 160, colorDark: '#3a2114', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
        }
    }
    document.getElementById('qGen').addEventListener('click', gen);
    gen();
})();
</script>
@endsection
