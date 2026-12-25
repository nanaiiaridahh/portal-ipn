<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\ImageUploader;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('admin.news.index', [
            'newsList' => News::query()->with('author')->latest()->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', [
            'news' => new News(['published_at' => now()]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['required', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated['slug'] = SlugGenerator::unique(News::class, $validated['title']);
        $validated['published_at'] = $validated['published_at'] ?? now();
        $validated['user_id'] = $request->user()->id;
        $validated['image_path'] = ImageUploader::upload($request->file('image'), 'news');

        News::create($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diterbitkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', [
            'news' => $news,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['required', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated['slug'] = SlugGenerator::unique(News::class, $validated['title'], $news->id);
        $validated['published_at'] = $validated['published_at'] ?? $news->published_at ?? now();
        $validated['image_path'] = ImageUploader::upload($request->file('image'), 'news', $news->image_path);

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        ImageUploader::delete($news->image_path);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
