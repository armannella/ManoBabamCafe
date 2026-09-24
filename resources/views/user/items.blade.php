@extends('layouts.menu')

@section('title', 'آیتم‌های منو')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-12 col-md-8 col-lg-6">
        
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('menu.categories') }}" class="text-decoration-none fs-2 me-3" style="color: var(--wood-dark); text-shadow: 1px 1px 2px rgba(0,0,0,0.1);">
                <i class="bi bi-arrow-right-circle btn-wood btn-wood-primary"></i>
            </a>
            
            <h2 class="h4 fw-bold mb-0 btn-wood btn-wood-primary w-100" style="">{{$category->name}}</h2>
        </div>

        <div class="d-flex flex-column gap-3">
            @foreach($items as $item)
                <div class="wood-item-card" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#itemModal{{ $item->id ?? $loop->index }}">
                    
                    <div class="wood-item-image-wrapper">
                        <img src="{{ asset('storage/' . $item->image) }}" 
                             alt="{{ $item->name }}" 
                             class="wood-item-image">
                    </div>
                    
                    <div class="wood-item-content">
                        <h3 class="wood-item-title">{{ $item->name }}</h3>
                        <div class="wood-item-price">
                            {{ number_format($item->price ?? 0) }} تومان
                        </div>
                    </div>
                    
                </div>

               
                <div class="modal fade" id="itemModal{{ $item->id ?? $loop->index }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content wood-modal-content border-0">
                            
                           
                            <div class="wood-modal-img-wrapper">
                                
                                <button type="button" class="wood-modal-close" data-bs-dismiss="modal">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                                
                                <img src="{{ asset('storage/' . $item->image) }}" 
                                     alt="{{ $item->name }}" 
                                     class="wood-modal-img">
                            </div>

                            
                            <div class="wood-modal-body">
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="wood-item-title mb-0 fs-4">{{ $item->name }}</h3>
                                    <div class="wood-item-price fs-6 px-3 py-2">
                                        {{ number_format($item->price ?? 0) }} تومان
                                    </div>
                                </div>

                                
                                <div class="wood-item-desc">
                                    <h6 class="fw-bold mb-2 text-white"><i class="bi bi-info-circle me-1"></i> ترکیبات و توضیحات:</h6>
                                    
                                    <p class="mb-0 text-justify">{{ $item->description ?? 'توضیحاتی برای این آیتم ثبت نشده است.' }}</p></p>
                                </div>

                                <div class="mt-4">
                                    <button type="button" class="btn-wood btn-wood-secondary w-100" data-bs-dismiss="modal">
                                        بازگشت به منو
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection