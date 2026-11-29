@php
    $tel = preg_replace('/[^0-9+]/', '', $s['phone'] ?? '');
@endphp
<footer class="wood-footer py-4 mt-auto">
    <div class="container">
        <div class="row gy-3">
            @if(!empty($s['address']))
            <div class="col-12 col-md-6 d-flex align-items-start gap-2">
                <i class="bi bi-geo-alt-fill footer-icon mt-1"></i>
                <div>
                    <h6 class="fw-bold mb-1">آدرس ما</h6>
                    <p class="small mb-1">{{ $s['address'] }}</p>
                    @if(!empty($s['map_url']))
                        <a href="{{ $s['map_url'] }}" target="_blank" rel="noopener noreferrer" class="small text-decoration-underline">مشاهده روی نقشه</a>
                    @endif
                </div>
            </div>
            @endif

            @if(!empty($s['working_hours']))
            <div class="col-12 col-md-3 d-flex align-items-start gap-2">
                <i class="bi bi-clock-fill footer-icon mt-1"></i>
                <div>
                    <h6 class="fw-bold mb-1">ساعت کاری</h6>
                    <p class="small mb-0">{{ $s['working_hours'] }}</p>
                </div>
            </div>
            @endif

            <div class="col-12 col-md-3 d-flex align-items-start gap-2">
                <i class="bi bi-megaphone-fill footer-icon mt-1"></i>
                <div>
                    <h6 class="fw-bold mb-1">فضای مجازی</h6>
                    <div class="d-flex gap-3 mt-2">
                        @if(!empty($s['instagram']))<a href="{{ $s['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="اینستاگرام"><i class="bi bi-instagram fs-4"></i></a>@endif
                        @if(!empty($s['telegram']))<a href="{{ $s['telegram'] }}" target="_blank" rel="noopener noreferrer" aria-label="تلگرام"><i class="bi bi-telegram fs-4"></i></a>@endif
                        @if(!empty($s['whatsapp']))<a href="{{ $s['whatsapp'] }}" target="_blank" rel="noopener noreferrer" aria-label="واتساپ"><i class="bi bi-whatsapp fs-4"></i></a>@endif
                        @if($tel)<a href="tel:{{ $tel }}" aria-label="تماس"><i class="bi bi-telephone-fill fs-4"></i></a>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
