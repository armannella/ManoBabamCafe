@extends('layouts.admin')

@section('title', 'داشبورد')

@section('page-title', 'داشبورد')


@section('content')

<div class="row g-3">

    <div class="col-6 col-lg-4">

        <div class="admin-card p-4">

            <div class="text-muted small mb-2">
                دسته‌بندی‌ها
            </div>

            <div class="fs-2 fw-bold">
                {{ $categoriesCount ?? 0}}
            </div>

        </div>

    </div>


    <div class="col-6 col-lg-4">

        <div class="admin-card p-4">

            <div class="text-muted small mb-2">
                کل آیتم‌ها
            </div>

            <div class="fs-2 fw-bold">
                {{ $itemsCount ?? 0}}
            </div>

        </div>

    </div>


    <div class="col-6 col-lg-4">

        <div class="admin-card p-4">

            <div class="text-muted small mb-2">
                آیتم‌های فعال
            </div>

            <div class="fs-2 fw-bold text-success">
                {{ $activeItemsCount ?? 0}}
            </div>

        </div>

    </div>

</div>

@endsection