@extends('layouts.menu')

@section('title', 'منوی کافه م')

@section('content')

<div class="container menu-container">

    <!-- معرفی -->
    <section class="welcome-section">

        <div class="coffee-decoration">
            <i class="bi bi-cup-hot-fill"></i>
        </div>

        <h2>منوی کافه</h2>

        <p>
            با عشق آماده می‌کنیم،
            با لبخند تقدیمتون می‌کنیم ❤️
        </p>

    </section>


    <!-- دسته بندی ها -->
    <div class="category-wrapper">

        <div class="category-scroll">

            <button
                class="category-btn active"
                data-category="all"
            >
                همه
            </button>

            @foreach($categories as $category)

                <button
                    class="category-btn"
                    data-category="{{ $category->id }}"
                >
                    {{ $category->name }}
                </button>

            @endforeach

        </div>

    </div>


    <!-- آیتم ها -->
    <section class="menu-items">

        <div class="row g-3">

            @forelse($items as $item)

                @if($item->is_active)

                    <div
                        class="col-6 col-lg-4 menu-item-wrapper"
                        data-category="{{ $item->category_id }}"
                    >

                        <article class="menu-card">

                            <div class="menu-image">

                                @if($item->image)

                                    <img
                                        src="{{ asset('storage/' . $item->image) }}"
                                        alt="{{ $item->name }}"
                                    >

                                @else

                                    <div class="no-image">
                                        <i class="bi bi-cup-hot"></i>
                                    </div>

                                @endif

                            </div>


                            <div class="menu-card-body">

                                <h3>
                                    {{ $item->name }}
                                </h3>

                                <div class="price">
                                    {{ number_format($item->price) }}

                                    <span>
                                        تومان
                                    </span>
                                </div>

                            </div>

                        </article>

                    </div>

                @endif

            @empty

                <div class="empty-menu">

                    <i class="bi bi-emoji-frown"></i>

                    <p>
                        فعلاً آیتمی برای نمایش وجود نداره.
                    </p>

                </div>

            @endforelse

        </div>

    </section>


    <footer class="menu-footer">

        <div>
            <i class="bi bi-heart-fill"></i>
            ساخته شده با عشق در کافه من و بابام
        </div>

    </footer>

</div>

@endsection