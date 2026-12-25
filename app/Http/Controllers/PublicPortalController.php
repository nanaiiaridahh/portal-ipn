<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'studyPrograms' => StudyProgram::query()->latest()->take(4)->get(),
            'facilities' => Facility::query()->latest()->take(4)->get(),
            'commodities' => Commodity::query()
                ->orderByDesc('is_featured')
                ->latest()
                ->take(3)
                ->get(),
            'newsList' => News::query()->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::query()->latest('published_at')->take(3)->get(),
        ]);
    }

    public function studyPrograms(): View
    {
        return view('public.study-programs.index', [
            'studyPrograms' => StudyProgram::query()->latest()->paginate(6),
        ]);
    }

    public function studyProgramShow(string $slug): View
    {
        $program = StudyProgram::query()->where('slug', $slug)->firstOrFail();

        return view('public.study-programs.show', [
            'program' => $program,
        ]);
    }

    public function facilities(Request $request): View
    {
        $category = $request->string('category')->toString();

        $facilities = Facility::query()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $categories = Facility::query()->distinct()->pluck('category');

        return view('public.facilities.index', [
            'facilities' => $facilities,
            'categories' => $categories,
            'selectedCategory' => $category,
        ]);
    }

    public function news(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $newsList = News::query()
            ->with('author')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('public.news.index', [
            'newsList' => $newsList,
            'search' => $search,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $news = News::query()->with('author')->where('slug', $slug)->firstOrFail();

        return view('public.news.show', [
            'news' => $news,
        ]);
    }

    public function announcements(): View
    {
        return view('public.announcements.index', [
            'announcements' => Announcement::query()->with('author')->latest('published_at')->paginate(6),
        ]);
    }

    public function announcementShow(string $slug): View
    {
        $announcement = Announcement::query()->with('author')->where('slug', $slug)->firstOrFail();

        return view('public.announcements.show', [
            'announcement' => $announcement,
        ]);
    }

    public function commodities(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $category = $request->string('category')->trim()->toString();

        $commodities = Commodity::query()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('scientific_name', 'like', "%{$search}%")
                        ->orWhere('plot_location', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('public.commodities.index', [
            'commodities' => $commodities,
            'search' => $search,
            'selectedCategory' => $category,
            'categories' => ['Pangan', 'Hortikultura', 'Perkebunan', 'Tanaman Obat'],
        ]);
    }

    public function commodityShow(string $slug): View
    {
        $commodity = Commodity::query()->where('slug', $slug)->firstOrFail();

        $related = Commodity::query()
            ->where('id', '!=', $commodity->id)
            ->where('category', $commodity->category)
            ->take(3)
            ->get();

        return view('public.commodities.show', [
            'commodity' => $commodity,
            'related' => $related,
        ]);
    }
}
