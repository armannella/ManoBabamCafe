<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>ورود به پنل | کافه من و بابام</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/login.css') }}"
    >

</head>


<body>

<div class="login-page">

    <div class="login-card">

        <!-- Logo -->

        <div class="login-logo">

            <div class="login-logo-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </div>

            <h1>
             کافه من و بابام
            </h1>

            <p>
                ورود به پنل مدیریت
            </p>

        </div>


        <!-- Errors -->

        @if($errors->any())

            <div class="alert alert-danger login-alert">

                <i class="bi bi-exclamation-circle"></i>

                <span>
                    {{ $errors->first() }}
                </span>

            </div>

        @endif


        <!-- Login Form -->

        <form
            method="POST"
            action="{{ route('login') }}"
        >

            @csrf


            <!-- username -->

            <div class="login-field">

                <label for="username">
                    نام کاربری
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-envelope"></i>

                    <input
                        type="username"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="admin"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>

            </div>


            <!-- Password -->

            <div class="login-field">

                <label for="password">
                    رمز عبور
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="رمز عبور"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="passwordToggle"
                    >
                        <i class="bi bi-eye"></i>
                    </button>

                </div>

            </div>


            


            <!-- Submit -->

            <button
                type="submit"
                class="login-button"
            >

                <i class="bi bi-box-arrow-in-left"></i>

                ورود به پنل

            </button>

        </form>


        <div class="login-footer">

            <a href="{{ route('menu.welcome') }}">
                <i class="bi bi-arrow-right"></i>
                برگشت به منوی کافه
            </a>

        </div>

    </div>

</div>

<script>

    const passwordInput =
        document.getElementById('password');

    const passwordToggle =
        document.getElementById('passwordToggle');


    passwordToggle.addEventListener('click', function () {

        const isPassword =
            passwordInput.type === 'password';

        passwordInput.type =
            isPassword ? 'text' : 'password';


        this.innerHTML = isPassword
            ? '<i class="bi bi-eye-slash"></i>'
            : '<i class="bi bi-eye"></i>';

    });

</script>

</body>

</html>