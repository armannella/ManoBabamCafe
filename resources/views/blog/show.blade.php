@extends('layouts.menu')

@section('title', $post->title . ' | کافه من و بابام')
@section('meta_description', $post->seo_description)

@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ $post->seo_description }}">
    @if($post->cover_image)
        <meta property="og:image" content="{{ asset('storage/' . $post->cover_image) }}">
    @endif
@endpush

@section('content')
<div class="container py-4">

    <div class="mb-3">
        <a href="{{ route('blog.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-right"></i>
            همه مقالات
        </a>
    </div>

    <article class="article-container">

        {{-- ۱. عنوان اصلی مقاله (H1) وسط‌چین در ابتدای صفحه --}}
        <h1 class="article-title">{{ $post->title }}</h1>

        {{-- ۲. مقدمه مقاله بعد از عنوان اصلی --}}
        <div class="article-intro">
            {!! \App\Models\Post::formatRichText($post->intro) !!}
        </div>

        {{-- ۳. بخش‌های تکرارشونده: عنوان فرعی راست‌چین، متن Justify، تصویر وسط‌چین --}}
        @foreach($post->sections ?? [] as $section)
            <section class="article-section">
                @if(!empty($section['heading']))
                    <h2 class="article-subheading">{{ $section['heading'] }}</h2>
                @endif

                @if(!empty($section['body']))
                    <div class="article-body">
                        {!! \App\Models\Post::formatRichText($section['body']) !!}
                    </div>
                @endif

                @if(!empty($section['image']))
                    <div class="article-image-wrapper">
                        <img
                            src="{{ asset('storage/' . $section['image']) }}"
                            alt="{{ !empty($section['heading']) ? $section['heading'] : $post->title }}"
                            class="article-image"
                            loading="lazy"
                        >
                    </div>
                @endif
            </section>
        @endforeach

        {{-- باکس لینک‌دهی داخلی به منوی کافه برای سئو و تجربه کاربری --}}
        <div class="article-menu-box d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
            <div>
                <div class="fw-bold fs-6 mb-1">هوس یک نوشیدنی یا میان‌وعده خوشمزه کرده‌اید؟</div>
                <div class="small opacity-75">منوی کامل کافه من و بابام را همین حالا ببینید.</div>
            </div>
            <a href="{{ route('menu.categories') }}" class="btn btn-light fw-bold px-4">
                مشاهده منوی کافه
            </a>
        </div>

    </article>

    {{-- مقالات مرتبط --}}
    @if($relatedPosts->isNotEmpty())
        <section class="mt-5">
            <h2 class="h5 fw-bold mb-3" style="color: var(--wood-dark);">مطالب مرتبط دیگر</h2>
            <div class="row g-3">
                @foreach($relatedPosts as $related)
                    <div class="col-12 col-md-4">
                        <a href="{{ route('blog.show', $related) }}" class="blog-card">
                            <div class="blog-card-body">
                                <h3 class="blog-card-title mb-2">{{ $related->title }}</h3>
                                <span class="blog-card-cta mt-auto">
                                    ادامه مطلب
                                    <i class="bi bi-arrow-left"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection