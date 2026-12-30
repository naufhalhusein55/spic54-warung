<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RawMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $query = RawMaterial::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('current_stock', '<=', 'min_stock');
        }

        $materials = $query->orderBy('name')->paginate(10)->withQueryString();

        $categories = RawMaterial::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('materials.index', compact('materials', 'categories'));
    }

    public function create(): View
    {
        return view('materials.create', [
            'material' => new RawMaterial(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:raw_materials,code'],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'unit' => ['required', 'string', 'max:30'],
            'storage_location' => ['nullable', 'string', 'max:80'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
        ]);

        RawMaterial::create($validated);

        return redirect()->route('materials.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function show(RawMaterial $material): View
    {
        return view('materials.show', compact('material'));
    }

    public function edit(RawMaterial $material): View
    {
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, RawMaterial $material): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('raw_materials', 'code')->ignore($material->id)],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'unit' => ['required', 'string', 'max:30'],
            'storage_location' => ['nullable', 'string', 'max:80'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
        ]);

        $material->update($validated);

        return redirect()->route('materials.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(RawMaterial $material): RedirectResponse
    {
        $material->delete();

        return redirect()->route('materials.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }
}