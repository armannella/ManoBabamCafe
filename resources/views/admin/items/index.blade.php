@extends('layouts.admin')

@section('title', 'مدیریت آیتم‌ها')

@section('page-title', 'آیتم‌های منو')

@section('content')

<div class="admin-card">

    {{-- Header --}}
    <div class="admin-card-header">

        <div>
            <h2>لیست آیتم‌ها</h2>
            <small class="text-muted">
                تعداد: {{ $items->total() }} آیتم
            </small>
        </div>

        <a
            href="{{ route('admin.items.create') }}"
            class="btn btn-wood"
        >
            <i class="bi bi-plus-lg"></i>
            آیتم جدید
        </a>

    </div>


    {{-- Filters --}}
    <div class="p-3 border-bottom">

        <form
            action="{{ route('admin.items.index') }}"
            method="GET"
        >

            <div class="row g-2">

                {{-- Search --}}
                <div class="col-12 col-md-5">

                    <label
                        for="search"
                        class="form-label"
                    >
                        جستجو
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="نام آیتم..."
                            value="{{ request('search') }}"
                        >

                    </div>

                </div>


                {{-- Category --}}
                <div class="col-12 col-md-3">

                    <label
                        for="category"
                        class="form-label"
                    >
                        دسته‌بندی
                    </label>

                    <select
                        name="category"
                        id="category"
                        class="form-select"
                    >

                        <option value="">
                            همه دسته‌بندی‌ها
                        </option>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                @selected(request('category') == $category->id)
                            >
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Status --}}
                <div class="col-12 col-md-2">

                    <label
                        for="is_active"
                        class="form-label"
                    >
                        وضعیت
                    </label>

                    <select
                        name="is_active"
                        id="is_active"
                        class="form-select"
                    >

                        <option value="">
                            همه
                        </option>

                        <option
                            value="1"
                            @selected(request('is_active') === '1')
                        >
                            فعال
                        </option>

                        <option
                            value="0"
                            @selected(request('is_active') === '0')
                        >
                            غیرفعال
                        </option>

                    </select>

                </div>


                {{-- Buttons --}}
                <div class="col-12 col-md-2 d-flex align-items-end gap-2">

                    <button
                        type="submit"
                        class="btn btn-wood flex-grow-1"
                    >
                        <i class="bi bi-funnel"></i>
                        فیلتر
                    </button>

                    <a
                        href="{{ route('admin.items.index') }}"
                        class="btn btn-outline-secondary"
                        title="پاک کردن فیلترها"
                    >
                        <i class="bi bi-x-lg"></i>
                    </a>

                </div>

            </div>

        </form>

    </div>


    {{-- Table --}}
    <div class="table-responsive">

        <table class="table admin-table">

            <thead>

                <tr>

                    <th>تصویر</th>
                    <th>نام</th>
                    <th>دسته‌بندی</th>
                    <th>قیمت</th>
                    <th>ترتیب</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>

                </tr>

            </thead>


            <tbody>

            @forelse($items as $item)

                <tr>

                    {{-- Image --}}
                    <td>

                        @if($item->image)

                            <img
                                class="item-thumbnail"
                                src="{{ asset('storage/' . $item->image) }}"
                                alt="{{ $item->name }}"
                            >

                        @else

                            <div class="no-thumbnail">
                                <i class="bi bi-cup-hot"></i>
                            </div>

                        @endif

                    </td>


                    {{-- Name --}}
                    <td>
                        <strong>
                            {{ $item->name }}
                        </strong>
                    </td>


                    {{-- Category --}}
                    <td>
                        {{ $item->category->name ?? '-' }}
                    </td>


                    {{-- Price --}}
                    <td>
                        {{ number_format($item->price) }}
                        تومان
                    </td>

                    <td>
                        <form
                            action="{{ route('admin.items.update-sort', $item) }}"
                            method="POST"
                            class="d-flex gap-2 align-items-center"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="number"
                                name="sort_id"
                                value="{{ $item->sort_id }}"
                                min="1"
                                max="100"
                                class="form-control form-control-sm"
                                style="width: 80px;"
                            >

                            <button type="submit" class="btn btn-sm btn-primary">
                                ذخیره
                            </button>
                        </form>
                    </td>
                    {{-- Status --}}
                    <td>

                        @if($item->is_active)

                            <span class="badge text-bg-success">
                                فعال
                            </span>

                        @else

                            <span class="badge text-bg-danger">
                                غیرفعال
                            </span>

                        @endif

                    </td>


                    {{-- Actions --}}
                    <td class="text-nowrap">

                        <div class="d-flex gap-1">

                            <a
                                href="{{ route('admin.items.edit', $item) }}"
                                class="btn btn btn-outline-secondary"
                                title="ویرایش"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>


                            <form
                                method="POST"
                                action="{{ route('admin.items.destroy', $item) }}"
                                class="delete-form"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-outline-danger"
                                    title="حذف"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="6"
                        class="text-center py-5"
                    >

                        <div class="text-muted">

                            <i
                                class="bi bi-inbox fs-1 d-block mb-2"
                            ></i>

                            <div>
                                آیتمی با این مشخصات پیدا نشد.
                            </div>

                            @if(request()->hasAny(['search', 'category', 'is_active']))

                                <a
                                    href="{{ route('admin.items.index') }}"
                                    class="btn btn-sm btn-outline-secondary mt-3"
                                >
                                    پاک کردن فیلترها
                                </a>

                            @endif

                        </div>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>


    {{-- Pagination --}}
    @if($items->hasPages())

        <div class="p-3 border-top">

            {{ $items->links() }}

        </div>

    @endif

</div>

@endsection
