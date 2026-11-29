<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\PhoneNumber;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'categoriesCount'  => Category::count(),
            'itemsCount'       => Item::count(),
            'activeItemsCount' => Item::active()->count(),
            'phonesCount'      => PhoneNumber::count(),
        ]);
    }
}
