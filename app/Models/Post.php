<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'intro',
        'cover_image',
        'meta_description',
        'sections',
        'is_active',
    ];

    protected $casts = [
        'sections' => 'array',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function formatRichText(?string $text): string
    {
        if (empty($text)) {
            return '';
        }

        $escaped = e($text);

        $linked = preg_replace_callback(
            '/\[([^\]]+)\]\((https?:\/\/[^\s\)]+|\/[^\s\)]+)\)/u',
            function ($matches) {
                $label = $matches[1];
                $url = $matches[2];
                $isExternal = Str::startsWith($url, ['http://', 'https://']) && !Str::contains($url, request()->getHost());
                $attrs = $isExternal ? ' target="_blank" rel="noopener noreferrer"' : '';
                return '<a href="' . $url . '" class="article-link"' . $attrs . '>' . $label . '</a>';
            },
            $escaped
        );
        return nl2br($linked);
    }

    public function getSeoDescriptionAttribute(): string
    {
        if (!empty($this->meta_description)) {
            return $this->meta_description;
        }

        return Str::limit(strip_tags($this->intro), 155);
    }
}