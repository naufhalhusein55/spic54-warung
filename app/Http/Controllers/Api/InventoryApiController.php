<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Procurement;
use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\Sale;
use App\Models\StockLog;
use App\Models\StockOpname;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryApiController extends Controller
{
    public function summary(): JsonResponse
    {
        $lowStockCount = RawMaterial::whereColumn('current_stock', '<=', 'min_stock')->count();

        return response()->json([
            'status' => 'ok',
            'app' => 'Inventory & Sales System - Warung SPIC_54 Makassar',
            'data' => [
                'raw_materials_total' => RawMaterial::count(),
                'low_stock_materials' => $lowStockCount,
                'products_total' => Product::count(),
                'procurements_total' => Procurement::count(),
                'stock_logs_total' => StockLog::count(),
                'stock_opnames_total' => StockOpname::count(),
                'sales_total' => Sale::count(),
                'total_sales_revenue' => (float) Sale::sum('total_amount'),
            ],
        ]);
    }

    public function materials(Request $request): JsonResponse
    {
        $query = RawMaterial::query();

        if ($request->boolean('low_stock')) {
            $query->whereColumn('current_stock', '<=', 'min_stock');
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('name')->get()->map(function (RawMaterial $item) {
            return [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'category' => $item->category,
                'unit' => $item->unit,
                'storage_location' => $item->storage_location,
                'current_stock' => (float) $item->current_stock,
                'min_stock' => (float) $item->min_stock,
                'is_low_stock' => $item->isLowStock(),
            ];
        });

        return response()->json([
            'status' => 'ok',
            'count' => $items->count(),
            'data' => $items,
        ]);
    }

    public function products(): JsonResponse
    {
        $items = Product::orderBy('name')->get()->map(function (Product $product) {
            return [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'ready_stock' => (int) $product->ready_stock,
                'is_active' => (bool) $product->is_active,
                'image_url' => $product->image ? asset('storage/' . $product->image) : null,
            ];
        });

        return response()->json([
            'status' => 'ok',
            'count' => $items->count(),
            'data' => $items,
        ]);
    }

    public function stockLogs(Request $request): JsonResponse
    {
        $query = StockLog::with(['rawMaterial:id,code,name,unit', 'product:id,sku,name']);

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        $logs = $query->latest('log_date')->latest('id')->limit(50)->get();

        return response()->json([
            'status' => 'ok',
            'count' => $logs->count(),
            'data' => $logs,
        ]);
    }

    public function sales(Request $request): JsonResponse
    {
        $query = Sale::with(['product:id,sku,name']);

        if ($request->filled('date')) {
            $query->whereDate('sale_date', $request->date('date')->toDateString());
        }

        $sales = $query->latest('sale_date')->latest('id')->limit(50)->get();

        return response()->json([
            'status' => 'ok',
            'count' => $sales->count(),
            'total_revenue' => (float) $sales->sum('total_amount'),
            'data' => $sales,
        ]);
    }
}