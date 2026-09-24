@extends('layouts.menu')

@section('title', 'منوی کافه | دسته‌بندی‌ها')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-12 col-md-8 col-lg-6">
        
        <h2 class="h5 fw-bold text-center mb-4 btn-wood btn-wood-primary" style="">دسته بندی ها</h2>

        
        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-6 col-sm-4">     
                    <a href="{{ route('menu.items', $category->id) }}" class="category-tile">
                        <i class="bi {{ $category->icon }} category-icon"></i>
                        <span class="category-name">{{ $category->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection