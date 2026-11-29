<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['s' => Setting::allCached()]);
    }

    public function update(Request $request)
    {
        // url:http,https جلوی لینک‌های خطرناک مثل javascript: را می‌گیرد
        $data = $request->validate([
            'cafe_name'     => ['required', 'string', 'max:60'],
            'address'       => ['nullable', 'string', 'max:255'],
            'map_url'       => ['nullable', 'url:http,https', 'max:500'],
            'working_hours' => ['nullable', 'string', 'max:120'],
            'phone'         => ['nullable', 'regex:/^[0-9+\-\s]{5,20}$/'],
            'instagram'     => ['nullable', 'url:http,https', 'max:300'],
            'telegram'      => ['nullable', 'url:http,https', 'max:300'],
            'whatsapp'      => ['nullable', 'url:http,https', 'max:300'],
        ], [
            'url'         => 'آدرس باید با http:// یا https:// شروع شود',
            'phone.regex' => 'شماره تلفن معتبر نیست',
        ]);

        Setting::setMany($data);

        return back()->with('success', 'تنظیمات ذخیره شد');
    }
}
