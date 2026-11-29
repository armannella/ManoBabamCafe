@extends('layouts.admin')

@section('title', 'مدیریت شماره تلفن ها')

@section('page-title', 'باشگاه مشتریان')


@section('content')

<div class="admin-card">

    <div class="admin-card-header">

        <div>
            <h2>لیست شماره ها</h2>
        </div>

        <a
            href="{{ route('admin.phone.export') }}"
            class="btn btn-wood"
        >
            <i class="bi bi-file-earmark-excel"></i>
            خروجی اکسل
        </a>

    </div>


    <div class="table-responsive">

        <table class="table admin-table">

            <thead>

                <tr>

                    <th>#</th>
                    <th>شماره تلفن</th>
                    <th>زمان ثبت</th>
                    <th class="text-end">عملیات</th>

                </tr>

            </thead>


            <tbody>

            @forelse($phones as $phone)

                <tr>

                    <td>
                        {{ $loop->iteration }}
                    </td>

                    

                    <td>
                        <strong>
                            {{ $phone->phone }}
                        </strong>
                    </td>
                    <td> 
                        {{ \Carbon\Carbon::parse($phone->created_at)->format('Y/m/d H:i') }} </td>
                    <td>

                        <div class="d-flex justify-content-end gap-1">

                            <form
                                method="POST"
                                action="{{ route('admin.phone.destroy', $phone->id) }}"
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

                    <td colspan="4" class="text-center py-5">

                        <i class="bi bi-folder2-open fs-2"></i>

                        <div class="mt-2">
                            هنوز شماره موبایلی ثبت نشده.
                        </div>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection