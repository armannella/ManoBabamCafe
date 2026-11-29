<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\PhoneNumber;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function showWelcomeMenu()
    {
        return view('user.welcome');
    }

    public function showCategoriesMenu()
    {
        // فقط دسته‌هایی که حداقل یک آیتم فعال دارند
        $categories = Category::query()
            ->whereHas('items', fn ($q) => $q->active())
            ->orderBy('sort_id')->orderBy('id')
            ->get();

        return view('user.categories', compact('categories'));
    }

    public function showItemsMenu(Category $category)
    {
        $items = $category->items()->active()->orderBy('sort_id')->orderBy('id')->get();

        return view('user.items', compact('items', 'category'));
    }

    public function clientPhone(Request $request)
    {
        // اعداد فارسی/عربی → انگلیسی
        $digits = ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
                   '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9'];
        $request->merge(['phone' => strtr(trim((string) $request->input('phone')), $digits)]);

        $request->validate(
            ['phone' => ['required', 'regex:/^09\d{9}$/']],
            ['phone.required' => 'شماره موبایل را وارد کنید', 'phone.regex' => 'شماره معتبر نیست (مثال: 09123456789)']
        );

        // ستون phone یکتاست؛ شماره تکراری خطای ۵۰۰ نمی‌دهد و created_at هم درست پر می‌شود
        $row = PhoneNumber::firstOrCreate(['phone' => $request->phone]);

        return back()->with('success', $row->wasRecentlyCreated ? 'شماره شما با موفقیت ثبت شد' : 'این شماره قبلاً ثبت شده است');
    }
}
