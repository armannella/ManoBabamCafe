@extends('layouts.menu')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">

        <div id="cafeGallery" class="carousel slide gallery-frame mb-4" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach([1,2,3] as $n)
                    <button type="button" data-bs-target="#cafeGallery" data-bs-slide-to="{{ $n-1 }}" @class(['active' => $n === 1]) aria-label="اسلاید {{ $n }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach([1,2,3] as $n)
                    <div @class(['carousel-item', 'active' => $n === 1]) data-bs-interval="3500">
                        <img src="{{ asset("storage/Gallery/gallery$n.jpg") }}" class="d-block w-100 gallery-img" alt="گالری کافه" @if($n > 1) loading="lazy" @endif decoding="async">
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#cafeGallery" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">قبلی</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#cafeGallery" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">بعدی</span>
            </button>
        </div>

        <div class="d-flex flex-column gap-4">
            <a href="{{ route('menu.categories') }}" class="btn-wood btn-wood-primary w-100 mb-card" style="--i:1">
                <i class="bi bi-cup-hot fs-5"></i> مشاهده منوی کافه
            </a>
            <a href="{{ route('blog.index') }}" class="btn-wood btn-wood-primary w-100 mb-card" style="--i:2">
                <i class="bi bi-journal-richtext fs-5"></i> بلاگ و مقالات
            </a>
            <a href="#" class="btn-wood btn-wood-primary w-100 mb-card" style="--i:3" data-bs-toggle="modal" data-bs-target="#phoneModal">
                <i class="bi bi-award fs-5"></i> باشگاه مشتریان
            </a>
            
            @include('partials.modal-phone')
        </div>
    </div>
</div>
@endsection
