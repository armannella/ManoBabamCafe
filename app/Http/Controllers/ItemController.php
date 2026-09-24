<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $items = Item::with('category') 
        ->when($request->filled('search'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%'); 
        })
        ->when($request->filled('category'), function ($query) use ($request) {
            $query->where('category_id', $request->category); 
        }) 
        ->when( $request->input('is_active') !== null && $request->input('is_active') !== '', function ($query) use ($request) {
            $query->where('is_active', $request->boolean('is_active')); 
            }) 
        ->orderBy('sort_id' , 'asc')->paginate(50) ->withQueryString();

        $categories = Category::all();
        return view('admin.items.index' , compact('items' , 'categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $item = new Item();
        $categories = Category::all();
        return view('admin.items.form' , compact('item' , 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ItemRequest $itemRequest)
    {
        $path = 'Items_avatar/default.jpg';
        $category = Category::findOrFail($itemRequest->category_id);
        if($itemRequest->hasFile('image')){
            $file = $itemRequest->file('image');
            $path = $file->store('Items_avatar' , 'public');
        }
        $item = $category->items()->create(['name' => $itemRequest->name , 'price' => $itemRequest->price , 'image' => $path , 'is_active' => $itemRequest->boolean('is_active') , 'description' => $itemRequest->description]);
        return redirect()->route('admin.items.index')->with('success' , "آیتم {$item->name} با موفقیت ایجاد شد .");
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('admin.items.form' , compact('item' , 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ItemRequest $itemRequest, Item $item)
    {
        $path = 'Items_avatar/default.jpg';
        if($itemRequest->hasFile('image')){
            if($item->image != $path && Storage::disk('public')->exists($item->image)){
                Storage::disk('public')->delete($item->image);
            }
            $file = $itemRequest->file('image');
            $path = $file->store('Items_avatar' , 'public');
            $item->update(['image' => $path]);
        }
        $item->update(['name' => $itemRequest->name ,'category_id' => $itemRequest->category_id , 'price' => $itemRequest->price ,  'is_active' => $itemRequest->boolean('is_active'), 'description' => $itemRequest->description]);
        return redirect()->route('admin.items.index')->with('success' , "آیتم {$item->name} با موفقیت آپدیت شد .");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $name = $item->name;
        $path = 'Items_avatar/default.jpg';
        if($item->image != $path && Storage::disk('public')->exists($item->image)){
                Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('admin.items.index')->with('success' , "آیتم {$name} با موفقیت حذف شد");
    }

    public function deleteImage(Item $item){
        $path = 'Items_avatar/default.jpg';
        if($item->image != $path && Storage::disk('public')->exists($item->image)){
                Storage::disk('public')->delete($item->image);
                $item->update(['image' => $path]);
        }
        return redirect()->route('admin.items.edit' , $item)->with('success' , "تصویر آیتم {$item->name} با موفقیت حذف شد");

    }

    public function updateSort(Item $item, Request $request){
        $request->validate(['sort_id' => 'required|integer|between:1,100']);
        $item->update(['sort_id' => $request->sort_id]);
        return back()->with('success' , 'ترتیب با موفقیت تغییر کرد');
    }
}
