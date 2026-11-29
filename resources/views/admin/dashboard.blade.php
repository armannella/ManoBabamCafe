@extends('layouts.admin')

@section('title', 'داشبورد')
@section('page-title', 'داشبورد')

@section('content')
<div class="row g-3">
    @foreach([
        ['دسته‌بندی‌ها', $categoriesCount, ''],
        ['کل آیتم‌ها', $itemsCount, ''],
        ['آیتم‌های فعال', $activeItemsCount, 'text-success'],
        ['شماره‌های باشگاه', $phonesCount, ''],
    ] as [$label, $value, $cls])
        <div class="col-6 col-lg-3">
            <div class="admin-card p-4">
                <div class="text-muted small mb-2">{{ $label }}</div>
                <div class="fs-2 fw-bold {{ $cls }}">{{ $value }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mt-1">
    @foreach([
        ['admin.items.create', 'bi-plus-circle', 'افزودن آیتم'],
        ['admin.settings.edit', 'bi-gear', 'تنظیمات سایت و فوتر'],
        ['admin.qr', 'bi-qr-code', 'QR Code میزها'],
        ['admin.phone.index', 'bi-telephone', 'باشگاه مشتریان'],
    ] as [$r, $icon, $label])
        <div class="col-6 col-lg-3">
            <a href="{{ route($r) }}" class="admin-card p-3 d-flex align-items-center gap-2 text-decoration-none" style="color:inherit">
                <i class="bi {{ $icon }} fs-4"></i><span class="small fw-bold">{{ $label }}</span>
            </a>
        </div>
    @endforeach
</div>
@endsection
