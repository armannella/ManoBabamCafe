@extends('layouts.menu')

@section('title', $category->name.' | '.($s['cafe_name'] ?? 'منو'))

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="d-flex align-items-center gap-2 mb-3">
            <a href="{{ route('menu.categories') }}" class="text-decoration-none fs-2" aria-label="بازگشت">
                <i class="bi bi-arrow-right-circle btn-wood btn-wood-primary"></i>
            </a>
            <h2 class="h4 fw-bold mb-0 btn-wood btn-wood-primary w-100">{{ $category->name }}</h2>
        </div>

        <label class="mb-search">
            <i class="bi bi-search"></i>
            <input type="search" id="itemSearch" placeholder="جستجو در {{ $category->name }}…" autocomplete="off">
        </label>

        <div class="d-flex flex-column gap-3" id="itemsList">
            @forelse($items as $item)
                @php $img = asset('storage/'.$item->image); @endphp
                <div class="wood-item-card mb-card" style="--i:{{ $loop->index }}" role="button" tabindex="0"
                     data-open-item data-search="{{ $item->name }}"
                     data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ number_format($item->price) }}"
                     data-desc="{{ $item->description }}" data-img="{{ $img }}">

                    <div class="wood-item-image-wrapper">
                        <img src="{{ $img }}" alt="{{ $item->name }}" class="wood-item-image" width="120" height="120" loading="lazy" decoding="async">
                    </div>

                    <div class="wood-item-content">
                        <h3 class="wood-item-title">{{ $item->name }}</h3>
                        <div class="wood-item-price">{{ number_format($item->price) }} تومان</div>
                        <button type="button" class="mb-add-btn mt-2" data-add-to-cart
                                data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->price }}">
                            <i class="bi bi-plus-lg"></i><span class="mb-add-label">اضافه به سفارش</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="mb-empty"><i class="bi bi-cup-hot"></i><p class="mb-0">آیتمی در این دسته وجود ندارد</p></div>
            @endforelse
            <div id="noResult" class="mb-empty" hidden><i class="bi bi-search"></i><p class="mb-0">موردی پیدا نشد</p></div>
        </div>
    </div>
</div>

{{-- یک مودال مشترک برای همه آیتم‌ها (به‌جای یک مودال برای هر آیتم) --}}
<div class="modal fade" id="itemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content wood-modal-content border-0">
            <div class="wood-modal-img-wrapper">
                <button type="button" class="wood-modal-close" data-bs-dismiss="modal" aria-label="بستن"><i class="bi bi-x-lg"></i></button>
                <img id="imImg" src="" alt="" class="wood-modal-img">
            </div>
            <div class="wood-modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                    <h3 id="imName" class="wood-item-title mb-0 fs-4"></h3>
                    <div id="imPrice" class="wood-item-price fs-6 px-3 py-2"></div>
                </div>
                <div class="wood-item-desc">
                    <h6 class="fw-bold mb-2 text-white"><i class="bi bi-info-circle me-1"></i> ترکیبات و توضیحات:</h6>
                    <p id="imDesc" class="mb-0"></p>
                </div>
                <div class="mt-4 d-flex flex-column gap-2">
                    <button type="button" id="imAdd" class="mb-add-btn justify-content-center" data-add-to-cart data-id="" data-name="" data-price="">
                        <i class="bi bi-plus-lg"></i><span class="mb-add-label">اضافه به سفارش</span>
                    </button>
                    <button type="button" class="mb-add-btn justify-content-center w-100" data-bs-dismiss="modal">بازگشت به منو</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
