@extends('layouts.admin')

@section('title', $category->exists ? 'ویرایش دسته‌بندی' : 'دسته‌بندی جدید')

@section('page-title', $category->exists ? 'ویرایش دسته‌بندی' : 'دسته‌بندی جدید')


@section('content')

<div class="admin-card form-card">

    <div class="admin-card-header">

        <h2>
            {{ $category->exists ? 'ویرایش دسته‌بندی' : 'ساخت دسته‌بندی' }}
        </h2>

    </div>


    <div class="p-4">

        <form
            method="POST"
            action="{{ $category->exists
                ? route('admin.categories.update', $category)
                : route('admin.categories.store')
            }}"
        >

            @csrf

            @if($category->exists)
                @method('PUT')
            @endif


            <div class="mb-4">

                <label class="form-label">
                    نام دسته‌بندی
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $category->name) }}"
                    placeholder="مثلاً قهوه گرم"
                    required
                >

                @error('name')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <div class="d-flex gap-2">

                <button class="btn btn-wood">
                    <i class="bi bi-check-lg"></i>
                    ذخیره
                </button>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="btn btn-light"
                >
                    انصراف
                </a>

            </div>

        </form>

    </div>

</div>

@endsection