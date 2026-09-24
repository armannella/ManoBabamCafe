@extends('layouts.admin')

@section('title', 'مدیریت دسته‌بندی‌ها')

@section('page-title', 'دسته‌بندی‌ها')


@section('content')

<div class="admin-card">

    <div class="admin-card-header">

        <div>
            <h2>لیست دسته‌بندی‌ها</h2>
        </div>

        <a
            href="{{ route('admin.categories.create') }}"
            class="btn btn-wood"
        >
            <i class="bi bi-plus-lg"></i>
            دسته‌بندی جدید
        </a>

    </div>


    <div class="table-responsive">

        <table class="table admin-table">

            <thead>

                <tr>

                    <th>#</th>
                    <th>آیکون</th>
                    <th>نام دسته‌بندی</th>
                    <th>ترتیب</th>
                    <th class="text-end">عملیات</th>

                </tr>

            </thead>


            <tbody>

            @forelse($categories as $category)

                <tr>

                    <td>
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        <div>
                                <i class="bi {{ $category->icon }} fs-6"></i>
                        </div>
                    </td>
                    

                    <td>
                        <strong>
                            {{ $category->name }}
                        </strong>
                    </td>

                    <td class="text-nowrap">
                        <form
                            action="{{ route('admin.categories.update-sort', $category) }}"
                            method="POST"
                            class="d-flex gap-2"
                        >
                            @csrf
                            @method('PATCH')

                                <input
                                type="number"
                                name="sort_id"
                                value="{{ $category->sort_id }}"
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
                    <td>

                        <div class="d-flex justify-content-end gap-1">

                            <a
                                href="{{ route('admin.categories.edit', $category) }}"
                                class="btn btn-sm btn-outline-secondary"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>


                            <form
                                method="POST"
                                action="{{ route('admin.categories.destroy', $category) }}"
                                class="delete-form"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="3" class="text-center py-5">

                        <i class="bi bi-folder2-open fs-2"></i>

                        <div class="mt-2">
                            هنوز دسته‌بندی‌ای ایجاد نشده.
                        </div>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection