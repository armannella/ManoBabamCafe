<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        User::create(['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => '12344321', 'role_id' => 1 , 'username'=> 'admin']);
        Category::factory()->count(6)->hasItems(8)->create();
    }
}
