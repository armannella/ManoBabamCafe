<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $posts = Post::where('is_active', true)->latest('updated_at')->get();
        $categories = Category::all();

        $content = view('sitemap', compact('posts', 'categories'));

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}