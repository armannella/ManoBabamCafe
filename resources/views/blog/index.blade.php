@extends('layouts.menu')

@section('title', 'مجله و مقالات | کافه من و بابام')
@section('meta_description', 'مقالات، راهنماهای دم‌آوری قهوه و دانستنی‌های دنیای کافه در کافه من و بابام')

@section('content')
<div class="container py-4">

    <div class="text-center mb-4">
        <h1 class="h3 fw-bold" style="color: var(--wood-dark);">مجله و مقالات کافه</h1>
        <p class="text-muted small mb-0">راهنماها، داستان‌ها و نکات دنیای قهوه و کافه‌گردی</p>
    </div>

    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('blog.show', $post) }}" class="blog-card">
                    <div class="blog-card-img-wrapper">
                        @if($post->cover_image)
                            <img
                                src="{{ asset('storage/' . $post->cover_image) }}"
                                alt="{{ $post->title }}"
                                class="blog-card-img"
                                loading="lazy"
                            >
                        @else
                            <div class="blog-card-placeholder">
                                <i class="bi bi-cup-hot"></i>
                            </div>
                        @endif
                    </div>

                    <div class="blog-card-body">
                        <h2 class="blog-card-title">{{ $post->title }}</h2>
                        <p class="blog-card-intro">{{ $post->intro }}</p>
                        <span class="blog-card-cta">
                            مطالعه مقاله
                            <i class="bi bi-arrow-left"></i>
                        </span>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-journal-text fs-1 d-block mb-2"></i>
                    <div>در حال حاضر مقاله‌ای منتشر نشده است.</div>
                </div>
            </div>
        @endforelse
    </div>

    @if($posts->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $posts->links() }}
        </div>
    @endif

</div>
@endsection