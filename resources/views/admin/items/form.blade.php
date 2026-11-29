@extends('layouts.admin')

@section('title', $item->exists ? 'ویرایش آیتم' : 'آیتم جدید')

@section(
    'page-title',
    $item->exists ? 'ویرایش آیتم' : 'آیتم جدید'
)


@section('content')

<div class="admin-card form-card">

    <div class="admin-card-header">

        <h2>
            {{ $item->exists ? 'ویرایش آیتم' : 'ساخت آیتم جدید' }}
        </h2>

    </div>


    <div class="p-4">

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $item->exists
                ? route('admin.items.update', $item)
                : route('admin.items.store')
            }}"
        >

            @csrf

            @if($item->exists)
                @method('PUT')
            @endif


            <!-- Name -->

            <div class="mb-3">

                <label class="form-label">
                    نام آیتم
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $item->name) }}"
                    placeholder="مثلاً لاته"
                    required
                >

                @error('name')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- Category -->

            <div class="mb-3">

                <label class="form-label">
                    دسته‌بندی
                </label>

                <select
                    name="category_id"
                    class="form-select"
                    required
                >

                    <option value="">
                        انتخاب دسته‌بندی
                    </option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected(
                                old(
                                    'category_id',
                                    $item->category_id
                                ) == $category->id
                            )
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <!-- Price -->

            <div class="mb-3">

                <label class="form-label">
                    قیمت
                </label>

                <input
                    type="number"
                    name="price"
                    class="form-control"
                    value="{{ old('price', $item->price) }}"
                    placeholder="150000"
                    min="0"
                    required
                >

                <div class="form-text">
                    قیمت را به تومان وارد کنید.
                </div>

                @error('price')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- Description -->

            <div class="mb-3">

                <label class="form-label">
                    توضیحات
                </label>

                <input
                    type="text"
                    name="description"
                    class="form-control"
                    value="{{ old('description', $item->description) }}"
                    placeholder="مثلاً از چه مواد اولیه ای استفاده شده در تولید این آیتم"
                >

                @error('description')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <!-- Image -->

            <div class="mb-3">

                <label class="form-label">
                    تصویر
                </label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept="image/*"
                >

                @error('image')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            @if($item->image)

                <div class="mb-3">

                    <img
                        src="{{ asset('storage/' . $item->image) }}"
                        style="
                            width:100px;
                            height:100px;
                            object-fit:cover;
                            border-radius:12px;
                        "
                    >

                    @if($item->exists && $item->image !== \App\Models\Item::DEFAULT_IMAGE)
                        <button type="submit" form="delete-image-form" class="btn btn-danger btn-sm">حذف عکس</button>
                    @endif



                </div>

            @endif

            
            


            <!-- Active -->

            <div class="form-check form-switch mb-4">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    id="is_active"
                    @checked(
                        old(
                            'is_active',
                            $item->exists
                                ? $item->is_active
                                : true
                        )
                    )
                >

                <label
                    class="form-check-label"
                    for="is_active"
                >
                    این آیتم در منو نمایش داده شود
                </label>

            </div>


            <div class="d-flex gap-2">

                <button class="btn btn-wood w-100">

                    <i class="bi bi-check-lg"></i>

                    ذخیره آیتم

                </button>


                <a
                    href="{{ route('admin.items.index') }}"
                    class="btn btn-light w-100"
                >
                    انصراف
                </a>

            </div>

        </form>
        @if($item->exists)
            <form id="delete-image-form" method="POST" action="{{ route('admin.items.deleteImage', $item) }}" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @endif

    </div>

</div>

@endsection