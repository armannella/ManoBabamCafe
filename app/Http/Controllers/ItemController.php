<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('is_active'), fn ($q) => $q->where('is_active', $request->boolean('is_active')))
            ->orderBy('sort_id')->orderBy('id')
            ->paginate(50)->withQueryString();

        return view('admin.items.index', ['items' => $items, 'categories' => Category::orderBy('sort_id')->get()]);
    }

    public function create()
    {
        return view('admin.items.form', ['item' => new Item, 'categories' => Category::orderBy('sort_id')->get()]);
    }

    public function store(ItemRequest $request)
    {
        $data = $request->safe()->except('image');
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $request->hasFile('image') ? $request->file('image')->store('Items_avatar', 'public') : Item::DEFAULT_IMAGE;

        $item = Item::create($data);

        return redirect()->route('admin.items.index')->with('success', "آیتم {$item->name} با موفقیت ایجاد شد.");
    }

    public function show(Item $item)
    {
        return redirect()->route('admin.items.edit', $item);
    }

    public function edit(Item $item)
    {
        return view('admin.items.form', ['item' => $item, 'categories' => Category::orderBy('sort_id')->get()]);
    }

    public function update(ItemRequest $request, Item $item)
    {
        $data = $request->safe()->except('image');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->removeImage($item);
            $data['image'] = $request->file('image')->store('Items_avatar', 'public');
        }

        $item->update($data);

        return redirect()->route('admin.items.index')->with('success', "آیتم {$item->name} با موفقیت آپدیت شد.");
    }

    public function destroy(Item $item)
    {
        $this->removeImage($item);
        $item->delete();

        return redirect()->route('admin.items.index')->with('success', "آیتم {$item->name} با موفقیت حذف شد");
    }

    public function deleteImage(Item $item)
    {
        $this->removeImage($item);
        $item->update(['image' => Item::DEFAULT_IMAGE]);

        return redirect()->route('admin.items.edit', $item)->with('success', 'تصویر آیتم حذف شد');
    }

    public function updateSort(Item $item, Request $request)
    {
        $request->validate(['sort_id' => 'required|integer|between:1,100']);
        $item->update(['sort_id' => $request->sort_id]);

        return back()->with('success', 'ترتیب با موفقیت تغییر کرد');
    }

    private function removeImage(Item $item): void
    {
        if ($item->image && $item->image !== Item::DEFAULT_IMAGE) {
            Storage::disk('public')->delete($item->image);
        }
    }
}
