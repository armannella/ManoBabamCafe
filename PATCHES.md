# تغییرات دستی (فایل‌هایی که در متن ارسالی قابل‌خواندن نبودند)

## 1) resources/views/layouts/admin.blade.php  ← در سایدبار اضافه کن
<a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-gear"></i> تنظیمات سایت</a>
<a href="{{ route('admin.qr') }}" class="{{ request()->routeIs('admin.qr') ? 'active' : '' }}"><i class="bi bi-qr-code"></i> QR Code میزها</a>

## 2) admin/items/form.blade.php ← حذف عکس (قبلاً لینک GET بود + فرم تودرتو)
داخل فرم اصلی، به‌جای <a ...حذف عکس>:
@if($item->exists && $item->image !== \App\Models\Item::DEFAULT_IMAGE)
  <button type="submit" form="delete-image-form" class="btn btn-danger btn-sm">حذف عکس</button>
@endif
و **بعد از </form> اصلی**:
@if($item->exists)
<form id="delete-image-form" method="POST" action="{{ route('admin.items.deleteImage', $item) }}" class="d-none">@csrf @method('DELETE')</form>
@endif
همچنین در input توضیحات، attribute «required» را حذف کن (در ItemRequest اختیاری است).

## 3) admin/phone-numbers.blade.php
colspan="3" → colspan="4"؛ آیکون دکمه اکسل: bi-plus-lg → bi-file-earmark-excel

## 4) admin/login.blade.php
type="username" نامعتبر است → type="text"؛ آیکون bi-envelope → bi-person

## 5) public/.htaccess (داخل IfModule mod_rewrite، کش تصاویر)
<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType image/jpeg "access plus 30 days"
  ExpiresByType image/png  "access plus 30 days"
  ExpiresByType image/webp "access plus 30 days"
</IfModule>

## 6) دستورات
php artisan migrate && php artisan storage:link
.env: APP_DEBUG=false در پروداکشن، ADMIN_PASSWORD=رمز-قوی ، و در config/app.php: 'timezone' => 'Asia/Tehran'
آیکون‌های public/icons/ نمونه‌اند؛ با لوگوی خودت (192 و 512 پیکسل) جایگزین کن.
