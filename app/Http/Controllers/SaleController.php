<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sale::with(['product', 'recorder']);

        if ($request->filled('sale_date')) {
            $query->whereDate('sale_date', $request->date('sale_date')->toDateString());
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->integer('product_id'));
        }

        $sales = $query->latest('sale_date')->latest('id')->paginate(12)->withQueryString();
        $products = Product::orderBy('name')->get();
        $totalRevenue = (clone $query)->sum('total_amount');

        return view('sales.index', compact('sales', 'products', 'totalRevenue'));
    }

    public function create(): View
    {
        return view('sales.create', [
            'sale' => new Sale([
                'code' => 'SLS-' . now()->format('YmdHis'),
                'sale_date' => now()->toDateString(),
                'payment_method' => 'Tunai',
            ]),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:sales,code'],
            'product_id' => ['required', 'exists:products,id'],
            'sale_date' => ['required', 'date'],
            'quantity_sold' => ['required', 'integer', 'min:1'],
            'closing_stock' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['required', 'string', 'max:40'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $qtySold = (int) $validated['quantity_sold'];
            $currentStock = (int) $product->ready_stock;

            if ($qtySold > $currentStock) {
                throw ValidationException::withMessages([
                    'quantity_sold' => "Stok siap jual {$product->name} tidak mencukupi (tersedia: {$currentStock} porsi).",
                ]);
            }

            $newStock = $currentStock - $qtySold;
            $unitPrice = (float) $product->price;
            $totalAmount = round($unitPrice * $qtySold, 2);

            $product->update(['ready_stock' => $newStock]);

            Sale::create([
                'code' => $validated['code'],
                'product_id' => $product->id,
                'recorded_by' => $request->user()->id,
                'sale_date' => $validated['sale_date'],
                'quantity_sold' => $qtySold,
                'closing_stock' => $validated['closing_stock'] ?? $newStock,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Pencatatan penjualan berhasil disimpan.');
    }

    public function show(Sale $sale): View
    {
        $sale->load(['product', 'recorder']);
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale): View
    {
        return view('sales.edit', [
            'sale' => $sale,
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:sales,code,' . $sale->id],
            'product_id' => ['required', 'exists:products,id'],
            'sale_date' => ['required', 'date'],
            'quantity_sold' => ['required', 'integer', 'min:1'],
            'closing_stock' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['required', 'string', 'max:40'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated, $sale) {
            $oldProduct = Product::whereKey($sale->product_id)
                ->lockForUpdate()
                ->firstOrFail();
            $oldProduct->increment('ready_stock', (int) $sale->quantity_sold);

            $newProduct = (int) $validated['product_id'] === (int) $oldProduct->id
                ? $oldProduct->fresh()
                : Product::whereKey($validated['product_id'])->lockForUpdate()->firstOrFail();

            $qtySold = (int) $validated['quantity_sold'];
            $available = (int) $newProduct->ready_stock;

            if ($qtySold > $available) {
                throw ValidationException::withMessages([
                    'quantity_sold' => "Stok siap jual {$newProduct->name} tidak mencukupi (tersedia: {$available} porsi).",
                ]);
            }

            $newStock = $available - $qtySold;
            $unitPrice = (float) $newProduct->price;
            $totalAmount = round($unitPrice * $qtySold, 2);

            $newProduct->update(['ready_stock' => $newStock]);

            $sale->update([
                'code' => $validated['code'],
                'product_id' => $newProduct->id,
                'sale_date' => $validated['sale_date'],
                'quantity_sold' => $qtySold,
                'closing_stock' => $validated['closing_stock'] ?? $newStock,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Data penjualan berhasil diperbarui.');
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        DB::transaction(function () use ($sale) {
            $product = Product::whereKey($sale->product_id)
                ->lockForUpdate()
                ->first();

            if ($product) {
                $product->increment('ready_stock', (int) $sale->quantity_sold);
            }

            $sale->delete();
        });

        return redirect()->route('sales.index')
            ->with('success', 'Data penjualan berhasil dihapus.');
    }
}