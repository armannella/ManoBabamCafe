<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;

    public const DEFAULT_IMAGE = 'Items_avatar/default.jpg';

    protected $fillable = ['name', 'price', 'category_id', 'image', 'is_active', 'sort_id', 'description'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'price' => 'integer'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
