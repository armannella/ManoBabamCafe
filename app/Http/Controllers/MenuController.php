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

    }

    public function showItemsMenu(Category $category){

    }
    public function showItem(Item $item){

    }
}
