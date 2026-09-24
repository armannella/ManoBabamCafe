<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Exports\PhoneNumbersExport;
use Maatwebsite\Excel\Facades\Excel;

class AuthController extends Controller
{
    public function showLoginPage(){
        return view('admin.login');
    }

    public function loginAdmin(LoginRequest $request){
        if(Auth::attempt($request->validated())){
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success','خوش آمدید');
        }

        return back()->withErrors([
            'username' => 'یوزر نیم یا پسورد اشتباه است' 
        ])->onlyInput('username');
    }

    

    public function showAdminDashboard(){
        $categoriesCount= Category::count();
        $itemsCount = Item::count();
        $activeItemsCount = Item::query()->where('is_active' , true)->count();
        return view('admin.dashboard' , compact('categoriesCount' , 'itemsCount' , 'activeItemsCount'));
    }


    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success' , 'با موفقیت از حساب کاربری خود خارج شدید');
    }

    public function showPassword(){
        return view('admin.password');
    }
    
    public function changePassword(Request $request){
        $request->validate([
            'current_password' => ['required' , 'string'] ,
            'password' => ['required' , 'confirmed' , 'min:8' , 'string'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect!']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'پسورد با موفقیت تغییر پیدا کرد');
    }

    public function showPhoneNumbers(){
        $phones = DB::table('phone_numbers')->orderBy('created_at' , 'desc')->get();
        return view('admin.phone-numbers' , compact('phones'));
    }

    public function exportPhoneNumbers(){
        return Excel::download(
            new PhoneNumbersExport,
            'phone-numbers.xlsx'
        );
    }

    public function deletePhoneNumbers($id){
        DB::table('phone_numbers')
        ->where('id', $id)
        ->delete();

        return redirect()
        ->route('admin.phone.index')
        ->with('success', 'شماره با موفقیت حذف شد.');
    }
}
