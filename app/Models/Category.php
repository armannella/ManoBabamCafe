<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    public const DEFAULT_ICON = 'bi-cup-hot-fill';

    /** آیکون‌های مجاز (هم فرم و هم اعتبارسنجی از همین لیست استفاده می‌کنند) */
    public const ICONS = [
        'bi-cup-hot', 'bi-cup-hot-fill', 'bi-cup', 'bi-cup-straw', 'bi-snow',
        'bi-cake2', 'bi-cake2-fill', 'bi-egg-fried', 'bi-droplet', 'bi-droplet-half', 'bi-fire',
        'bi-stars', 'bi-heart-fill', 'bi-award', 'bi-lightning-charge', 'bi-flower1',
        'bi-brightness-high', 'bi-moon-stars', 'bi-shop', 'bi-box-seam', 'bi-grid-fill',
    ];

    protected $fillable = ['name', 'sort_id', 'icon'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
