<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginPage()
    {
        return view('admin.login');
    }

    public function loginAdmin(LoginRequest $request)
    {
        if (Auth::attempt($request->validated())) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))->with('success', 'خوش آمدید');
        }

        return back()->withErrors(['username' => 'نام کاربری یا رمز عبور اشتباه است'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.showLogin')->with('success', 'با موفقیت خارج شدید');
    }

    public function showPassword()
    {
        return view('admin.password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'رمز فعلی اشتباه است',
            'password.confirmed'                => 'تکرار رمز جدید مطابقت ندارد',
            'password.min'                      => 'رمز جدید حداقل ۸ کاراکتر باشد',
        ]);

        $request->user()->update(['password' => $request->password]); // cast "hashed" خودش هش می‌کند

        return back()->with('success', 'رمز عبور با موفقیت تغییر کرد');
    }
}
