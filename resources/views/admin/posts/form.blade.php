@extends('layouts.admin')

@section('title', $post->exists ? 'ویرایش مقاله' : 'مقاله جدید')
@section('page-title', $post->exists ? 'ویرایش مقاله' : 'ساخت مقاله جدید')

@section('content')

<div class="admin-card" style="max-width: 820px;">

    <div class="admin-card-header">
        <h2>{{ $post->exists ? 'ویرایش مقاله' : 'مقاله جدید' }}</h2>
    </div>

    <div class="p-3 p-md-4">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
        >
            @csrf
            @if($post->exists)
                @method('PUT')
            @endif

            {{-- عنوان اصلی (H1) --}}
            <div class="mb-3">
                <label class="form-label">عنوان اصلی مقاله (H1) <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title', $post->title) }}"
                    placeholder="مثلاً: راهنمای کامل دم‌آوری قهوه V60 در خانه"
                    required
                >
            </div>

            {{-- مقدمه مقاله --}}
            <div class="mb-3">
                <label class="form-label">مقدمه مقاله <span class="text-danger">*</span></label>
                <textarea
                    name="intro"
                    rows="4"
                    class="form-control"
                    placeholder="مقدمه‌ای کوتاه و جذاب که بلافاصله زیر عنوان اصلی نمایش داده می‌شود..."
                    required
                >{{ old('intro', $post->intro) }}</textarea>
            </div>

            {{-- تصویر کاور و تنظیمات سئو (تاشو برای خلوت ماندن فرم در موبایل) --}}
            <div class="mb-4">
                <button
                    class="btn btn-sm btn-outline-secondary"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#seoAndCoverBox"
                >
                    <i class="bi bi-sliders"></i>
                    تصویر کاور لیست مقالات و تنظیمات سئو (اختیاری)
                </button>

                <div class="collapse mt-3 {{ ($post->cover_image || $post->meta_description || $post->slug) ? 'show' : '' }}" id="seoAndCoverBox">
                    <div class="p-3 rounded-3 border bg-light">
                        <div class="mb-3">
                            <label class="form-label">تصویر کاور (برای کارت مقاله و پیش‌نمایش شبکه‌های اجتماعی)</label>
                            <input type="file" name="cover_image" class="form-control" accept="image/*">
                            @if($post->cover_image)
                                <div class="mt-2 d-flex align-items-center gap-3">
                                    <img src="{{ asset('storage/' . $post->cover_image) }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 10px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_cover_image" value="1" id="removeCover">
                                        <label class="form-check-label text-danger small" for="removeCover">حذف تصویر کاور</label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">آدرس یکتا (Slug)</label>
                            <input
                                type="text"
                                name="slug"
                                class="form-control"
                                value="{{ old('slug', $post->slug) }}"
                                placeholder="در صورت خالی بودن، خودکار از روی عنوان ساخته می‌شود"
                            >
                        </div>

                        <div>
                            <label class="form-label">توضیحات متا گوگل (Meta Description)</label>
                            <textarea
                                name="meta_description"
                                rows="2"
                                maxlength="300"
                                class="form-control"
                                placeholder="اگر خالی باشد، ۱۵۵ کاراکتر اول مقدمه برای گوگل استفاده می‌شود."
                            >{{ old('meta_description', $post->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- راهنمای لینک‌دهی وسط متن --}}
            <div class="alert alert-warning py-2 px-3 small d-flex align-items-start gap-2 mb-3">
                <i class="bi bi-link-45deg fs-5"></i>
                <div>
                    <strong>راهنمای لینک‌دهی وسط متن:</strong>
                    برای تبدیل یک عبارت به لینک، آن را به شکل
                    <code dir="ltr">[متن لینک](https://example.com)</code>
                    یا برای صفحات داخلی سایت به شکل
                    <code dir="ltr">[مشاهده منو](/categories)</code>
                    بنویسید.
                </div>
            </div>

            {{-- بخش‌های محتوایی مقاله (Repeater) --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h6 fw-bold mb-0">بخش‌های مقاله (عنوان فرعی، متن، تصویر)</h3>
            </div>

            @php
                $sections = old('sections', $post->sections ?? [
                    ['heading' => '', 'body' => '', 'image' => null]
                ]);
            @endphp

            <div id="sections-container" class="d-flex flex-column gap-3 mb-3">
                @foreach($sections as $index => $sec)
                    <div class="section-block p-3 rounded-3 border bg-light position-relative">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <span class="fw-bold small text-muted section-number">بخش شماره {{ $loop->iteration }}</span>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-section-btn">
                                <i class="bi bi-trash"></i> حذف این بخش
                            </button>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">عنوان فرعی</label>
                            <input
                                type="text"
                                name="sections[{{ $index }}][heading]"
                                class="form-control"
                                value="{{ $sec['heading'] ?? '' }}"
                                placeholder="مثلاً: دمای مناسب آب برای عصاره‌گیری"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">متن بخش</label>
                            <textarea
                                name="sections[{{ $index }}][body]"
                                rows="4"
                                class="form-control"
                                placeholder="متن این بخش را بنویسید..."
                            >{{ $sec['body'] ?? '' }}</textarea>
                        </div>

                        <div>
                            <label class="form-label">تصویر بخش (اختیاری)</label>
                            <input
                                type="file"
                                name="sections[{{ $index }}][image]"
                                class="form-control"
                                accept="image/*"
                            >

                            @if(!empty($sec['image']))
                                <input type="hidden" name="sections[{{ $index }}][existing_image]" value="{{ $sec['image'] }}">
                                <div class="mt-2 d-flex align-items-center gap-3">
                                    <img
                                        src="{{ asset('storage/' . $sec['image']) }}"
                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px;"
                                    >
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="sections[{{ $index }}][remove_image]"
                                            value="1"
                                            id="remove_img_{{ $index }}"
                                        >
                                        <label class="form-check-label text-danger small" for="remove_img_{{ $index }}">
                                            حذف این تصویر
                                        </label>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- دکمه پلاس (+) برای افزودن بخش جدید --}}
            <button type="button" id="add-section-btn" class="btn btn-outline-dark w-100 py-2 mb-4 border-dashed">
                <i class="bi bi-plus-circle-fill me-1"></i>
                افزودن بخش جدید (عنوان فرعی + متن + عکس)
            </button>

            {{-- وضعیت انتشار --}}
            <div class="form-check form-switch mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    id="is_active"
                    @checked(old('is_active', $post->exists ? $post->is_active : true))
                >
                <label class="form-check-label" for="is_active">
                    انتشار مقاله در سایت
                </label>
            </div>

            {{-- دکمه‌های ذخیره و انصراف (موبایل‌محور) --}}
            <div class="d-flex flex-column flex-md-row gap-2">
                <button type="submit" class="btn btn-wood w-100">
                    <i class="bi bi-check-lg"></i>
                    ذخیره مقاله
                </button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-light w-100 text-center">
                    انصراف
                </a>
            </div>

        </form>
    </div>
</div>

{{-- اسکریپت مدیریت دکمه پلاس و حذف بخش‌ها --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('sections-container');
    const addBtn = document.getElementById('add-section-btn');
    let sectionIndex = {{ count($sections) }};

    function updateSectionNumbers() {
        container.querySelectorAll('.section-block').forEach((block, idx) => {
            const label = block.querySelector('.section-number');
            if (label) label.textContent = `بخش شماره ${idx + 1}`;
        });
    }

    addBtn.addEventListener('click', function () {
        const html = `
            <div class="section-block p-3 rounded-3 border bg-light position-relative">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <span class="fw-bold small text-muted section-number">بخش جدید</span>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-section-btn">
                        <i class="bi bi-trash"></i> حذف این بخش
                    </button>
                </div>

                <div class="mb-3">
                    <label class="form-label">عنوان فرعی</label>
                    <input
                        type="text"
                        name="sections[${sectionIndex}][heading]"
                        class="form-control"
                        placeholder="مثلاً: نکات کلیدی سرو قهوه"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">متن بخش</label>
                    <textarea
                        name="sections[${sectionIndex}][body]"
                        rows="4"
                        class="form-control"
                        placeholder="متن این بخش را بنویسید..."
                    ></textarea>
                </div>

                <div>
                    <label class="form-label">تصویر بخش (اختیاری)</label>
                    <input
                        type="file"
                        name="sections[${sectionIndex}][image]"
                        class="form-control"
                        accept="image/*"
                    >
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        sectionIndex++;
        updateSectionNumbers();
    });

    container.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.remove-section-btn');
        if (!removeBtn) return;

        const block = removeBtn.closest('.section-block');
        if (container.querySelectorAll('.section-block').length > 1) {
            block.remove();
            updateSectionNumbers();
        } else {
            // اگر فقط یک بخش باقی مانده، فیلدهایش را خالی کن
            block.querySelectorAll('input[type="text"], textarea, input[type="file"]').forEach(el => el.value = '');
        }
    });
});
</script>

@endsection