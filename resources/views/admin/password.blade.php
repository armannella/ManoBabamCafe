@extends('layouts.admin')

@section('title', 'تغییر رمز')

@section('page-title', 'تغییر رمز عبور')


@section('content')

<div class="admin-card form-card">

    <div class="admin-card-header">

        <h2>
            تغییر رمز عبور
        </h2>

    </div>


    <div class="p-4">

        <form
            method="POST"
            action="{{ route('admin.password.update') }}"
        >

            @csrf

            @method('PUT')


            <div class="mb-3">

                <label class="form-label">
                    رمز فعلی
                </label>

                <input
                    type="password"
                    name="current_password"
                    class="form-control"
                    autocomplete="current-password"
                    required
                >

                @error('current_password')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <div class="mb-3">

                <label class="form-label">
                    رمز جدید
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    autocomplete="new-password"
                    required
                >

                @error('password')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <div class="mb-4">

                <label class="form-label">
                    تکرار رمز جدید
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    autocomplete="new-password"
                    required
                >

            </div>


            <button class="btn btn-wood">

                <i class="bi bi-shield-lock"></i>

                تغییر رمز

            </button>

        </form>

    </div>

</div>

@endsection