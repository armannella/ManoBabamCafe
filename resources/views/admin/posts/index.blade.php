@extends('layouts.admin')

@section('title', 'مدیریت مقالات')
@section('page-title', 'مقالات و بلاگ')

@section('content')

<div class="admin-card">

    {{-- Header --}}
    <div class="admin-card-header">
        <div>
            <h2>لیست مقالات</h2>
            <small class="text-muted">تعداد: {{ $posts->total() }} مقاله</small>
        </div>

        <a href="{{ route('admin.posts.create') }}" class="btn btn-wood">
            <i class="bi bi-plus-lg"></i>
            مقاله جدید
        </a>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table admin-table">
            <thead>
                <tr>
                    <th>تصویر کاور</th>
                    <th>عنوان مقاله</th>
                    <th>تعداد بخش‌ها</th>
                    <th>وضعیت</th>
                    <th class="text-end">عملیات</th>
                </tr>
            </thead>

            <tbody>
            @forelse($posts as $post)
                <tr>
                    {{-- Cover Image --}}
                    <td>
                        @if($post->cover_image)
                            <img
                                class="item-thumbnail"
                                src="{{ asset('storage/' . $post->cover_image) }}"
                                alt="{{ $post->title }}"
                            >
                        @else
                            <div class="no-thumbnail">
                                <i class="bi bi-journal-text"></i>
                            </div>
                        @endif
                    </td>

                    {{-- Title --}}
                    <td>
                        <strong>{{ $post->title }}</strong>
                        <div class="text-muted small text-truncate" style="max-width: 240px;">
                            {{ $post->intro }}
                        </div>
                    </td>

                    {{-- Sections Count --}}
                    <td>
                        <span class="badge text-bg-light border">
                            {{ count($post->sections ?? []) }} بخش
                        </span>
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($post->is_active)
                            <span class="badge text-bg-success">منتشر شده</span>
                        @else
                            <span class="badge text-bg-secondary">پیش‌نویس</span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="text-nowrap">
                        <div class="d-flex justify-content-end gap-1">
                            @if($post->is_active)
                                <a
                                    href="{{ route('blog.show', $post) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-outline-primary"
                                    title="مشاهده در سایت"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>
                            @endif

                            <a
                                href="{{ route('admin.posts.edit', $post) }}"
                                class="btn btn-sm btn-outline-secondary"
                                title="ویرایش"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.posts.destroy', $post) }}"
                                class="delete-form d-inline"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-sm btn-outline-danger"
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
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                        <div>هنوز مقاله‌ای ثبت نشده است.</div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($posts->hasPages())
        <div class="p-3 border-top">
            {{ $posts->links() }}
        </div>
    @endif

</div>

@endsection