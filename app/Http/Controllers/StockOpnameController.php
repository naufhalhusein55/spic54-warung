<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\StockOpname;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockOpname::with(['rawMaterial', 'auditor']);

        if ($request->filled('opname_date')) {
            $query->whereDate('opname_date', $request->date('opname_date')->toDateString());
        }

        if ($request->filled('raw_material_id')) {
            $query->where('raw_material_id', $request->integer('raw_material_id'));
        }

        $opnames = $query->latest('opname_date')->latest('id')->paginate(12)->withQueryString();
        $materials = RawMaterial::orderBy('name')->get();

        return view('stock_opnames.index', compact('opnames', 'materials'));
    }

    public function create(): View
    {
        return view('stock_opnames.create', [
            'opname' => new StockOpname([
                'code' => 'OPN-' . now()->format('YmdHis'),
                'opname_date' => now()->toDateString(),
                'adjust_stock' => true,
            ]),
            'materials' => RawMaterial::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:stock_opnames,code'],
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'opname_date' => ['required', 'date'],
            'physical_stock' => ['required', 'numeric', 'min:0'],
            'adjust_stock' => ['nullable', 'boolean'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $material = RawMaterial::whereKey($validated['raw_material_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $systemStock = round((float) $material->current_stock, 2);
            $physicalStock = round((float) $validated['physical_stock'], 2);
            $variance = round($physicalStock - $systemStock, 2);
            $adjustStock = $request->boolean('adjust_stock');

            StockOpname::create([
                'code' => $validated['code'],
                'raw_material_id' => $material->id,
                'audited_by' => $request->user()->id,
                'opname_date' => $validated['opname_date'],
                'system_stock' => $systemStock,
                'physical_stock' => $physicalStock,
                'variance' => $variance,
                'adjust_stock' => $adjustStock,
                'note' => $validated['note'] ?? null,
            ]);

            if ($adjustStock) {
                $material->update(['current_stock' => $physicalStock]);
            }
        });

        return redirect()->route('stock-opnames.index')
            ->with('success', 'Data stock opname berhasil disimpan.');
    }

    public function show(StockOpname $stockOpname): View
    {
        $stockOpname->load(['rawMaterial', 'auditor']);
        return view('stock_opnames.show', ['opname' => $stockOpname]);
    }

    public function edit(StockOpname $stockOpname): View
    {
        return view('stock_opnames.edit', [
            'opname' => $stockOpname,
            'materials' => RawMaterial::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('stock_opnames', 'code')->ignore($stockOpname->id)],
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'opname_date' => ['required', 'date'],
            'physical_stock' => ['required', 'numeric', 'min:0'],
            'adjust_stock' => ['nullable', 'boolean'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $validated, $stockOpname) {
            if ($stockOpname->adjust_stock) {
                $oldMaterial = RawMaterial::whereKey($stockOpname->raw_material_id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $oldMaterial->update(['current_stock' => (float) $stockOpname->system_stock]);
            }

            $newMaterial = RawMaterial::whereKey($validated['raw_material_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $systemStock = round((float) $newMaterial->current_stock, 2);
            $physicalStock = round((float) $validated['physical_stock'], 2);
            $variance = round($physicalStock - $systemStock, 2);
            $adjustStock = $request->boolean('adjust_stock');

            $stockOpname->update([
                'code' => $validated['code'],
                'raw_material_id' => $newMaterial->id,
                'opname_date' => $validated['opname_date'],
                'system_stock' => $systemStock,
                'physical_stock' => $physicalStock,
                'variance' => $variance,
                'adjust_stock' => $adjustStock,
                'note' => $validated['note'] ?? null,
            ]);

            if ($adjustStock) {
                $newMaterial->update(['current_stock' => $physicalStock]);
            }
        });

        return redirect()->route('stock-opnames.index')
            ->with('success', 'Data stock opname berhasil diperbarui.');
    }

    public function destroy(StockOpname $stockOpname): RedirectResponse
    {
        DB::transaction(function () use ($stockOpname) {
            if ($stockOpname->adjust_stock) {
                $material = RawMaterial::whereKey($stockOpname->raw_material_id)
                    ->lockForUpdate()
                    ->first();
                if ($material) {
                    $material->update(['current_stock' => (float) $stockOpname->system_stock]);
                }
            }

            $stockOpname->delete();
        });

        return redirect()->route('stock-opnames.index')
            ->with('success', 'Data stock opname berhasil dihapus.');
    }
}