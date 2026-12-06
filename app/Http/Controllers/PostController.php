<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // ================= بخش عمومی (کاربران) =================

    public function publicIndex()
    {
        $posts = Post::where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('blog.index', compact('posts'));
    }

    public function publicShow(Post $post)
    {
        abort_unless($post->is_active, 404);

        $relatedPosts = Post::where('is_active', true)
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }

    // ================= بخش پنل ادمین =================

    public function index()
    {
        $posts = Post::latest()->paginate(20);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $post = new Post();
        return view('admin.posts.form', compact('post'));
    }

    public function store(PostRequest $request)
    {
        $slug = $this->generateUniqueSlug($request->slug ?: $request->title);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('Blog_images', 'public');
        }

        $sections = $this->processSections($request);

        $post = Post::create([
            'title' => $request->title,
            'slug' => $slug,
            'intro' => $request->intro,
            'meta_description' => $request->meta_description,
            'cover_image' => $coverPath,
            'sections' => $sections,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.posts.index')
            ->with('success', "مقاله «{$post->title}» با موفقیت منتشر شد.");
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(PostRequest $request, Post $post)
    {
        $slug = $request->filled('slug')
            ? $this->generateUniqueSlug($request->slug, $post->id)
            : $post->slug;

        $coverPath = $post->cover_image;
        if ($request->boolean('remove_cover_image') && $coverPath) {
            Storage::disk('public')->delete($coverPath);
            $coverPath = null;
        }
        if ($request->hasFile('cover_image')) {
            if ($coverPath && Storage::disk('public')->exists($coverPath)) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('Blog_images', 'public');
        }

        $oldImages = collect($post->sections ?? [])->pluck('image')->filter()->toArray();
        $sections = $this->processSections($request);
        $newImages = collect($sections)->pluck('image')->filter()->toArray();

        foreach (array_diff($oldImages, $newImages) as $orphanImage) {
            if (Storage::disk('public')->exists($orphanImage)) {
                Storage::disk('public')->delete($orphanImage);
            }
        }

        $post->update([
            'title' => $request->title,
            'slug' => $slug,
            'intro' => $request->intro,
            'meta_description' => $request->meta_description,
            'cover_image' => $coverPath,
            'sections' => $sections,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.posts.index')
            ->with('success', "مقاله «{$post->title}» با موفقیت ویرایش شد.");
    }

    public function destroy(Post $post)
    {
        $title = $post->title;

        if ($post->cover_image && Storage::disk('public')->exists($post->cover_image)) {
            Storage::disk('public')->delete($post->cover_image);
        }

        foreach ($post->sections ?? [] as $section) {
            if (!empty($section['image']) && Storage::disk('public')->exists($section['image'])) {
                Storage::disk('public')->delete($section['image']);
            }
        }

        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', "مقاله «{$title}» با موفقیت حذف شد.");
    }

    private function processSections(PostRequest $request): array
    {
        $rawSections = $request->input('sections', []);
        $processed = [];

        foreach ($rawSections as $index => $sec) {
            $heading = trim($sec['heading'] ?? '');
            $body = trim($sec['body'] ?? '');
            $imagePath = $sec['existing_image'] ?? null;

            if (!empty($sec['remove_image']) && $imagePath) {
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = null;
            }

            if ($request->hasFile("sections.{$index}.image")) {
                if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $request->file("sections.{$index}.image")->store('Blog_images', 'public');
            }

            if ($heading !== '' || $body !== '' || !empty($imagePath)) {
                $processed[] = [
                    'heading' => $heading,
                    'body' => $body,
                    'image' => $imagePath,
                ];
            }
        }

        return $processed;
    }

    private function generateUniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $slug = preg_replace('/\s+/u', '-', trim($text));
        $slug = preg_replace('/[^\p{L}\p{N}\-]+/u', '', $slug);
        $slug = trim($slug, '-');

        if ($slug === '') {
            $slug = 'post-' . time();
        }

        $original = $slug;
        $counter = 1;

        while (
            Post::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}