<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function showWelcomeMenu(){
        return view('user.welcome');
    }

    public function showCategoriesMenu(){
        $categories = Category::query()->orderBy('sort_id' , 'asc')->get();
        return view('user.categories' , compact('categories'));
    }

    public function showItemsMenu(Category $category){
        $items = Item::query()->where('category_id' , $category->id)->where('is_active',true)->orderBy('sort_id')->get();
        return view('user.items' , compact('items' , 'category'));
    }
}
