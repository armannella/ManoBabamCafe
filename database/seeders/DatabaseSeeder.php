<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'admin']);

        // رمز ثابت و عمومی داخل کد نگذار: از ADMIN_PASSWORD در .env می‌خوانیم، وگرنه رمز تصادفی ساخته و چاپ می‌شود
        $password = env('ADMIN_PASSWORD') ?: Str::password(14, symbols: false);

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            ['name' => 'Admin', 'email' => 'akbari.z1002@gmail.com', 'password' => $password, 'role_id' => $role->id]
        );

        if ($admin->wasRecentlyCreated && ! env('ADMIN_PASSWORD')) {
            $this->command?->warn("رمز ادمین: {$password}  (بعد از ورود تغییرش بده)");
        }

    }
}
