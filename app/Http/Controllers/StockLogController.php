<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\StockLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockLog::with(['rawMaterial', 'product', 'recorder']);

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->filled('raw_material_id')) {
            $query->where('raw_material_id', $request->integer('raw_material_id'));
        }

        $logs = $query->latest('log_date')->latest('id')->paginate(12)->withQueryString();
        $materials = RawMaterial::orderBy('name')->get();

        return view('stock_logs.index', compact('logs', 'materials'));
    }

    public function create(Request $request): View
    {
        $defaultType = $request->string('type')->toString();
        if (! in_array($defaultType, ['production_usage', 'leftover', 'waste', 'internal_consumption'], true)) {
            $defaultType = 'production_usage';
        }

        return view('stock_logs.create', [
            'log' => new StockLog([
                'code' => 'LOG-' . now()->format('YmdHis'),
                'log_date' => now()->toDateString(),
                'type' => $defaultType,
            ]),
            'materials' => RawMaterial::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:stock_logs,code'],
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'product_id' => ['nullable', 'exists:products,id'],
            'log_date' => ['required', 'date'],
            'type' => ['required', Rule::in(['production_usage', 'leftover', 'waste', 'internal_consumption'])],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $material = RawMaterial::whereKey($validated['raw_material_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $before = (float) $material->current_stock;
            $qty = (float) $validated['quantity'];
            $after = $this->calculateAfterStock($before, $qty, $validated['type'], $material->name);

            $material->update(['current_stock' => $after]);

            StockLog::create([
                'code' => $validated['code'],
                'raw_material_id' => $material->id,
                'product_id' => $validated['type'] === 'production_usage' ? ($validated['product_id'] ?? null) : null,
                'recorded_by' => $request->user()->id,
                'log_date' => $validated['log_date'],
                'type' => $validated['type'],
                'quantity' => $qty,
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->route('stock-logs.index')
            ->with('success', 'Catatan pergerakan stok berhasil disimpan.');
    }

    public function show(StockLog $stockLog): View
    {
        $stockLog->load(['rawMaterial', 'product', 'recorder']);
        return view('stock_logs.show', ['log' => $stockLog]);
    }

    public function edit(StockLog $stockLog): View
    {
        return view('stock_logs.edit', [
            'log' => $stockLog,
            'materials' => RawMaterial::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, StockLog $stockLog): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('stock_logs', 'code')->ignore($stockLog->id)],
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'product_id' => ['nullable', 'exists:products,id'],
            'log_date' => ['required', 'date'],
            'type' => ['required', Rule::in(['production_usage', 'leftover', 'waste', 'internal_consumption'])],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated, $stockLog) {
            $oldMaterial = RawMaterial::whereKey($stockLog->raw_material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $revertedStock = $this->revertStock(
                (float) $oldMaterial->current_stock,
                (float) $stockLog->quantity,
                $stockLog->type,
                $oldMaterial->name
            );
            $oldMaterial->update(['current_stock' => $revertedStock]);

            $newMaterial = (int) $validated['raw_material_id'] === (int) $oldMaterial->id
                ? $oldMaterial->fresh()
                : RawMaterial::whereKey($validated['raw_material_id'])->lockForUpdate()->firstOrFail();

            $before = (float) $newMaterial->current_stock;
            $qty = (float) $validated['quantity'];
            $after = $this->calculateAfterStock($before, $qty, $validated['type'], $newMaterial->name);

            $newMaterial->update(['current_stock' => $after]);

            $stockLog->update([
                'code' => $validated['code'],
                'raw_material_id' => $newMaterial->id,
                'product_id' => $validated['type'] === 'production_usage' ? ($validated['product_id'] ?? null) : null,
                'log_date' => $validated['log_date'],
                'type' => $validated['type'],
                'quantity' => $qty,
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->route('stock-logs.index')
            ->with('success', 'Catatan pergerakan stok berhasil diperbarui.');
    }

    public function destroy(StockLog $stockLog): RedirectResponse
    {
        DB::transaction(function () use ($stockLog) {
            $material = RawMaterial::whereKey($stockLog->raw_material_id)
                ->lockForUpdate()
                ->first();

            if ($material) {
                $reverted = $this->revertStock(
                    (float) $material->current_stock,
                    (float) $stockLog->quantity,
                    $stockLog->type,
                    $material->name
                );
                $material->update(['current_stock' => $reverted]);
            }

            $stockLog->delete();
        });

        return redirect()->route('stock-logs.index')
            ->with('success', 'Catatan pergerakan stok berhasil dihapus.');
    }

    private function calculateAfterStock(float $before, float $qty, string $type, string $materialName): float
    {
        if ($type === 'leftover') {
            return round($before + $qty, 2);
        }

        $after = round($before - $qty, 2);
        if ($after < 0) {
            throw ValidationException::withMessages([
                'quantity' => "Stok {$materialName} tidak mencukupi (tersedia: {$before}).",
            ]);
        }

        return $after;
    }

    private function revertStock(float $current, float $qty, string $type, string $materialName): float
    {
        if ($type === 'leftover') {
            $reverted = round($current - $qty, 2);
            if ($reverted < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Tidak bisa membatalkan catatan sisa untuk {$materialName} karena stok saat ini lebih kecil dari jumlah sisa.",
                ]);
            }
            return $reverted;
        }

        return round($current + $qty, 2);
    }
}