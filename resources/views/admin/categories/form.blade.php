@extends('layouts.admin')

@section('title', $category->exists ? 'ویرایش دسته‌بندی' : 'دسته‌بندی جدید')
@section('page-title', $category->exists ? 'ویرایش دسته‌بندی' : 'دسته‌بندی جدید')

@section('content')
@php
    // مقدار قدیمی دیتابیس ممکن است "bi bi-cup" باشد؛ فقط بخش آخر را می‌گیریم
    $current = old('icon', \Illuminate\Support\Str::afterLast($category->icon ?: \App\Models\Category::DEFAULT_ICON, ' '));
@endphp

<div class="admin-card form-card">
    <div class="admin-card-header">
        <h2>{{ $category->exists ? 'ویرایش دسته‌بندی' : 'ساخت دسته‌بندی' }}</h2>
    </div>

    <div class="p-4">
        <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if($category->exists) @method('PUT') @endif

            <div class="mb-4">
                <label class="form-label">نام دسته‌بندی</label>
                <input type="text" name="name" class="form-control" maxlength="60"
                       value="{{ old('name', $category->name) }}" placeholder="مثلاً قهوه گرم" required>
                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">انتخاب آیکون دسته‌بندی</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(\App\Models\Category::ICONS as $icon)
                        <input type="radio" class="btn-check" name="icon" id="icon_{{ $icon }}" value="{{ $icon }}" @checked($current === $icon)>
                        <label class="btn btn-outline-secondary d-flex align-items-center justify-content-center"
                               for="icon_{{ $icon }}" style="width:50px;height:50px;">
                            <i class="bi {{ $icon }} fs-3"></i>
                        </label>
                    @endforeach
                </div>
                @error('icon')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-wood w-100"><i class="bi bi-check-lg"></i> ذخیره</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light w-100">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
