<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;
    protected $fillable = ['name' , 'price' , 'category_id' , 'image' , 'is_active' , 'sort_id' , 'description'];
    public function category() {
        return $this->belongsTo(Category::class);
    }
}
