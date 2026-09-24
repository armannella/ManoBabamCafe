@extends('layouts.admin')

@section('title', $category->exists ? 'ویرایش دسته‌بندی' : 'دسته‌بندی جدید')

@section('page-title', $category->exists ? 'ویرایش دسته‌بندی' : 'دسته‌بندی جدید')


@section('content')

<div class="admin-card form-card">

    <div class="admin-card-header">

        <h2>
            {{ $category->exists ? 'ویرایش دسته‌بندی' : 'ساخت دسته‌بندی' }}
        </h2>

    </div>


    <div class="p-4">

        <form
            method="POST"
            action="{{ $category->exists
                ? route('admin.categories.update', $category)
                : route('admin.categories.store')
            }}"
        >

            @csrf

            @if($category->exists)
                @method('PUT')
            @endif


            <div class="mb-4">

                <label class="form-label">
                    نام دسته‌بندی
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $category->name) }}"
                    placeholder="مثلاً قهوه گرم"
                    required
                >

                @error('name')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">انتخاب آیکون دسته‌بندی</label>
                
                
                @php
                    $cafeIcons = [
                        'bi-cup-hot',       
                        'bi-cup-hot-fill',   
                        'bi-cup',                                  
                        'bi-cup-straw', 'bi-snow',
                        'bi-cake2','bi-cake2-fill','bi-egg-fried', 
                        'bi-droplet', 
                        'bi-droplet-half','bi-fire',
                        'bi-stars',      
                        'bi-heart-fill', 
                        'bi-award',
                        'bi-lightning-charge',
                        'bi-flower1',
                        'bi-brightness-high',
                        'bi-moon-stars',                              
                        'bi-shop','bi-box-seam',
                        'bi-grid-fill', 
                    ];
                @endphp

                <div class="d-flex flex-wrap gap-2">
                    @foreach($cafeIcons as $icon)
                        <input type="radio" class="btn-check" name="icon" id="icon_{{ $icon }}" value="bi {{ $icon }}" 
                            {{ (isset($category) && $category->icon == "bi $icon") ? 'checked' : '' }}>
                        
                        <label class="btn btn-outline-secondary d-flex align-items-center justify-content-center" 
                            for="icon_{{ $icon }}" style="width: 50px; height: 50px;">
                            <i class="bi {{ $icon }} fs-3"></i>
                        </label>
                    @endforeach
                </div>
            </div>


            <div class="d-flex gap-2">

                <button class="btn btn-wood w-100">
                    <i class="bi bi-check-lg"></i>
                    ذخیره
                </button>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="btn btn-light w-100"
                >
                    انصراف
                </a>

            </div>

        </form>

    </div>

</div>

@endsection