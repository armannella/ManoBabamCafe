@extends('layouts.admin')

@section('title', 'تنظیمات سایت')
@section('page-title', 'تنظیمات سایت')

@section('content')
@php
    $fields = [
        ['cafe_name', 'نام کافه', 'text', ''],
        ['address', 'آدرس', 'text', ''],
        ['map_url', 'لینک نقشه (گوگل‌مپ / نشان / بلد)', 'url', 'https://maps.app.goo.gl/...'],
        ['working_hours', 'ساعات کاری', 'text', 'همه روزه ۹ صبح تا ۱۱ شب'],
        ['phone', 'تلفن تماس', 'tel', '+989123456789'],
        ['instagram', 'لینک اینستاگرام', 'url', 'https://instagram.com/...'],
        ['telegram', 'لینک تلگرام', 'url', 'https://t.me/...'],
        ['whatsapp', 'لینک واتساپ', 'url', 'https://wa.me/989123456789'],
    ];
@endphp

<div class="admin-card form-card">
    <div class="admin-card-header"><h2>اطلاعات کافه و فوتر</h2></div>
    <div class="p-4">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            @foreach($fields as [$key, $label, $type, $ph])
                <div class="mb-3">
                    <label class="form-label" for="{{ $key }}">{{ $label }}</label>
                    <input id="{{ $key }}" type="{{ $type }}" name="{{ $key }}" class="form-control @error($key) is-invalid @enderror"
                           value="{{ old($key, $s[$key] ?? '') }}" placeholder="{{ $ph }}"
                           @if(in_array($type, ['url','tel'])) dir="ltr" @endif @required($key === 'cafe_name')>
                    @error($key)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            @endforeach

            <div class="form-text mb-3">فیلد خالی = نمایش داده نشدن آن بخش در فوتر.</div>

            <button class="btn btn-wood w-100"><i class="bi bi-check-lg"></i> ذخیره تنظیمات</button>
        </form>
    </div>
</div>
@endsection
