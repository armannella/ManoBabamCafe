<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::query()->orderBy('sort_id' , 'asc')->get();
        return view('admin.categories.index' , compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = new Category();
        return view('admin.categories.form' , compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string' , 'icon' => 'required|string']);
        $category = Category::create(['name' => $request->name  , 'icon' => $request->icon]);
        return redirect()->route('admin.categories.index')->with('success' , "دسته بندی {$category->name} با موفقیت اضافه شد");
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.form' , compact('category'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string' , 'icon' => 'required|string']);

        $category->update(['name' => $request->name , 'icon' => $request->icon]);
        return redirect()->route('admin.categories.index')->with('success' , "دسته بندی {$category->name} با موفقیت ادیت شد");



    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $name = $category->name;
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success' , "دسته بندی {$name} با موفقیت حدف شد");

    }

    public function updateSort(Category $category , Request $request){
        $request->validate(['sort_id' => 'required|integer|between:1,100']);
        $category->update(['sort_id' => $request->sort_id]);
        return redirect()->route('admin.categories.index')->with('success' , 'ترتیب با موفقیت تغییر کرد');
    }
}
