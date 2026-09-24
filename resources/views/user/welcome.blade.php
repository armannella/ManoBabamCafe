@extends('layouts.menu')


@section('content')
<div class="row justify-content-center">
    
    <div class="col-12 col-md-8 col-lg-5">
        
        <!-- 1. بخش گالری تصاویر کافه (Slider/Carousel) -->
        <div id="cafeGallery" class="carousel slide gallery-frame mb-4" data-bs-ride="carousel">
            
            <!-- خط‌های پایین اسلایدر -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#cafeGallery" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#cafeGallery" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#cafeGallery" data-bs-slide-to="2"></button>
            </div>
            
            <!-- عکس‌های اسلایدر -->
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="3000">
                    <img src="{{ asset('storage/Gallery/gallery1.jpg') }}" class="d-block w-100 gallery-img" alt="Gallery">
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="{{ asset('storage/Gallery/gallery2.jpg') }}" class="d-block w-100 gallery-img" alt="Gallery">
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="{{ asset('storage/Gallery/gallery3.jpg') }}" class="d-block w-100 gallery-img" alt="Gallery">
                </div>
            </div>
            
            <!-- دکمه‌های کنترل چپ و راست (در موبایل معمولاً لمسی سوایپ میشه ولی بودنشون هم خوبه) -->
            <button class="carousel-control-prev" type="button" data-bs-target="#cafeGallery" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">قبلی</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#cafeGallery" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">بعدی</span>
            </button>
        </div>

        <!-- 2. دکمه‌های اصلی (Call to Actions) -->
        <div class="d-flex flex-column gap-4">
            
            <!-- دکمه مشاهده منو -->
            <!-- لینک route رو بعدا با روت اصلی منوت جایگزین کن -->
            <a href="{{ route('menu.categories') }}" class="btn-wood btn-wood-primary w-100">
                <i class="bi bi-cup-hot fs-5"></i>
                مشاهده منوی کافه
            </a>
            
            <!-- دکمه باشگاه مشتریان -->
            <a href="#" class="btn-wood btn-wood-primary w-100" data-bs-toggle="modal" data-bs-target="#phoneModal">
                <i class="bi bi-award fs-5"></i>
                باشگاه مشتریان
            
            </a>

            @include('partials.modal-phone')

        </div>

    </div>
</div>
@endsection