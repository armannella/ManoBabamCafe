<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** مقادیر پیش‌فرض (همان اطلاعات فعلی فوتر) */
    public const DEFAULTS = [
        'cafe_name'     => 'کافه من و بابام',
        'address'       => 'تهران، خ دماوند، بلال حبشی، بین مولوی و سعدی، پلاک 129',
        'map_url'       => 'https://nshn.ir/a8_bvHVKVxp-J3',
        'working_hours' => 'همه روزه 9 صبح تا 11 شب',
        'phone'         => '+989301313110',
        'instagram'     => 'https://www.instagram.com/cafemanobabam/',
        'telegram'      => 'https://t.me/CafeManoBabam5',
        'whatsapp'      => '',
    ];

    public static function allCached(): array
    {
        try {
            return Cache::rememberForever('settings.all', fn () => array_merge(
                self::DEFAULTS,
                self::query()->pluck('value', 'key')->map(fn ($v) => (string) $v)->all()
            ));
        } catch (\Throwable) {
            return self::DEFAULTS; // قبل از اجرای migrate
        }
    }

    public static function setMany(array $data): void
    {
        foreach (array_intersect_key($data, self::DEFAULTS) as $key => $value) {
            self::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }
        Cache::forget('settings.all');
    }
}
