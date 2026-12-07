<?php

namespace App\Http\Controllers;

use App\Models\WasteCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WasteCategoryController extends Controller
{
    /** Warga: melihat daftar harga & poin. Admin: tabel kelola. */
    public function index()
    {
        $query = WasteCategory::query()->withCount('deposits')->orderBy('name');

        if (! auth()->user()->isAdmin()) {
            $query->active();
        }

        return view('waste-categories.index', ['categories' => $query->paginate(10)]);
    }

    public function create()
    {
        return view('waste-categories.create', ['category' => new WasteCategory(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        WasteCategory::create($data);

        return redirect()->route('waste-categories.index')->with('success', 'Kategori sampah berhasil ditambahkan.');
    }

    public function edit(WasteCategory $wasteCategory)
    {
        return view('waste-categories.edit', ['category' => $wasteCategory]);
    }

    public function update(Request $request, WasteCategory $wasteCategory)
    {
        $data = $this->validated($request, $wasteCategory);
        $data['slug'] = $this->uniqueSlug($data['name'], $wasteCategory->id);

        $wasteCategory->update($data);

        return redirect()->route('waste-categories.index')->with('success', 'Kategori sampah berhasil diperbarui.');
    }

    public function destroy(WasteCategory $wasteCategory)
    {
        if ($wasteCategory->deposits()->exists()) {
            return back()->withErrors(['delete' => 'Kategori sudah dipakai pada transaksi setoran. Nonaktifkan saja, jangan dihapus.']);
        }

        $wasteCategory->delete();

        return back()->with('success', 'Kategori sampah dihapus.');
    }

    private function validated(Request $request, ?WasteCategory $ignore = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('waste_categories', 'name')->ignore($ignore?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'price_per_kg' => ['required', 'integer', 'min:0', 'max:1000000'],
            'points_per_kg' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;
        while (WasteCategory::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
