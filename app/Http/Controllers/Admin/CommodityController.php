<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commodity;
use App\Support\ImageUploader;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommodityController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $commodities = Commodity::query()
            ->when($search !== '', fn ($q) => $q->where(function ($inner) use ($search) {
                $inner->whereLike('name', "%{$search}%")
                    ->orWhereLike('scientific_name', "%{$search}%");
            }))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.commodities.index', [
            'commodities' => $commodities,
            'search' => $search,
            'kpi' => [
                'total' => Commodity::count(),
                'panen' => Commodity::where('status', 'panen')->count(),
                'aktif' => Commodity::where('status', 'aktif')->count(),
                'uji_coba' => Commodity::where('status', 'uji_coba')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.commodities.form', [
            'commodity' => new Commodity(['status' => 'aktif']),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCommodity($request);
        $validated['slug'] = SlugGenerator::unique(Commodity::class, $validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['image_path'] = ImageUploader::upload($request->file('image'), 'commodities');

        Commodity::create($validated);

        return redirect()->route('admin.commodities.index')
            ->with('success', 'Komoditas berhasil ditambahkan.');
    }

    public function edit(Commodity $commodity): View
    {
        return view('admin.commodities.form', [
            'commodity' => $commodity,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Commodity $commodity): RedirectResponse
    {
        $validated = $this->validateCommodity($request);
        $validated['slug'] = SlugGenerator::unique(Commodity::class, $validated['name'], $commodity->id);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['image_path'] = ImageUploader::upload($request->file('image'), 'commodities', $commodity->image_path);

        $commodity->update($validated);

        return redirect()->route('admin.commodities.index')
            ->with('success', 'Komoditas berhasil diperbarui.');
    }

    public function destroy(Commodity $commodity): RedirectResponse
    {
        ImageUploader::delete($commodity->image_path);
        $commodity->delete();

        return redirect()->route('admin.commodities.index')
            ->with('success', 'Komoditas berhasil dihapus.');
    }

    private function validateCommodity(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'scientific_name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:Pangan,Hortikultura,Perkebunan,Tanaman Obat'],
            'plot_location' => ['required', 'string', 'max:150'],
            'harvest_season' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:aktif,panen,uji_coba'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
