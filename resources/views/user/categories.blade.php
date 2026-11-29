@extends('layouts.menu')

@section('title', 'دسته‌بندی‌ها | '.($s['cafe_name'] ?? 'منو'))

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <h2 class="h5 fw-bold text-center mb-4 btn-wood btn-wood-primary">دسته‌بندی‌ها</h2>
        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-6 col-sm-4">
                    <a href="{{ route('menu.items', $category) }}" class="category-tile mb-card" style="--i:{{ $loop->index }}">
                        <i class="bi {{ $category->icon }} category-icon"></i>
                        <span class="category-name">{{ $category->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
