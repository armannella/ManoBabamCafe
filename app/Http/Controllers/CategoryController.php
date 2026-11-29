<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()->withCount('items')->orderBy('sort_id')->orderBy('id')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category]);
    }

    public function store(CategoryRequest $request)
    {
        $category = Category::create([
            'name' => $request->name,
            'icon' => $request->icon ?: Category::DEFAULT_ICON,
        ]);

        return redirect()->route('admin.categories.index')->with('success', "دسته‌بندی {$category->name} با موفقیت اضافه شد");
    }

    public function show(Category $category)
    {
        return redirect()->route('admin.categories.edit', $category);
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update([
            'name' => $request->name,
            'icon' => $request->icon ?: $category->icon, // اگر آیکونی انتخاب نشد، قبلی بماند
        ]);

        return redirect()->route('admin.categories.index')->with('success', "دسته‌بندی {$category->name} با موفقیت ویرایش شد");
    }

    public function destroy(Category $category)
    {
        $name = $category->name;

        // آیتم‌ها با cascade حذف می‌شوند ولی فایل عکسشان روی دیسک می‌ماند؛ اینجا پاک می‌کنیم
        $images = $category->items()->where('image', '!=', Item::DEFAULT_IMAGE)->pluck('image')->all();
        Storage::disk('public')->delete($images);

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "دسته‌بندی {$name} با موفقیت حذف شد");
    }

    public function updateSort(Category $category, Request $request)
    {
        $request->validate(['sort_id' => 'required|integer|between:1,100']);
        $category->update(['sort_id' => $request->sort_id]);

        return redirect()->route('admin.categories.index')->with('success', 'ترتیب با موفقیت تغییر کرد');
    }
}
