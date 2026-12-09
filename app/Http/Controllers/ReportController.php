<?php

namespace App\Http\Controllers;

use App\Models\Procurement;
use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\Sale;
use App\Models\StockLog;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->date('start_date')?->toDateString() ?? now()->startOfMonth()->toDateString();
        $endDate = $request->date('end_date')?->toDateString() ?? now()->toDateString();

        $materials = RawMaterial::orderBy('name')->get();
        $lowStockMaterials = $materials->filter(fn (RawMaterial $m) => $m->isLowStock());
        $products = Product::orderBy('name')->get();

        $procurements = Procurement::with('rawMaterial')
            ->whereBetween('procurement_date', [$startDate, $endDate])
            ->latest('procurement_date')
            ->get();

        $stockLogs = StockLog::with(['rawMaterial', 'product'])
            ->whereBetween('log_date', [$startDate, $endDate])
            ->latest('log_date')
            ->get();

        $sales = Sale::with('product')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->latest('sale_date')
            ->get();

        $opnames = StockOpname::with('rawMaterial')
            ->whereBetween('opname_date', [$startDate, $endDate])
            ->latest('opname_date')
            ->get();

        $summary = [
            'procurement_cost' => (float) $procurements->sum('total_cost'),
            'production_usage_count' => $stockLogs->where('type', 'production_usage')->count(),
            'waste_count' => $stockLogs->where('type', 'waste')->count(),
            'sales_revenue' => (float) $sales->sum('total_amount'),
            'sales_portions' => (int) $sales->sum('quantity_sold'),
        ];

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'materials',
            'lowStockMaterials',
            'products',
            'procurements',
            'stockLogs',
            'sales',
            'opnames',
            'summary'
        ));
    }
}