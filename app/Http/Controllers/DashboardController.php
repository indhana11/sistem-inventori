<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Basic summaries
        $totalProducts = Product::count();
        $totalStockValue = Product::sum(DB::raw('price * stock'));

        // Low stock (threshold configurable here)
        $lowStockThreshold = 5;
        $lowStock = Product::where('stock', '<', $lowStockThreshold)
            ->orderBy('stock')
            ->limit(6)
            ->get();

        // Recent stock movements
        $recentMovements = StockMovement::with('product','user')
            ->latest()
            ->limit(8)
            ->get();

        // Top products by outgoing quantity
        $topProducts = StockMovement::select('product_id', DB::raw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as out_qty'))
            ->groupBy('product_id')
            ->orderByDesc('out_qty')
            ->limit(6)
            ->with('product')
            ->get();

        // Produk per kategori (dihitung di PHP agar kompatibel dengan semua DB)
        $byCategory = Product::all()->groupBy(function ($p) {
            return $p->category ?: 'Umum';
        })->map->count()->sortDesc();

        $catLabels = $byCategory->keys()->toArray();
        $catData = $byCategory->values()->toArray();

        // Ambil semua pergerakan dan kelompokkan per bulan di PHP
        $allMovements = StockMovement::orderBy('created_at')->get();
        $months = $allMovements->map(function ($m) { return $m->created_at->format('Y-m'); })->unique()->values()->toArray();

        $inData = [];
        $outData = [];
        foreach ($months as $m) {
            $inData[] = $allMovements->where('created_at', '>=', Carbon::parse($m.'-01'))
                ->where('created_at', '<', Carbon::parse($m.'-01')->addMonth())
                ->where('type','in')
                ->sum('quantity');

            $outData[] = $allMovements->where('created_at', '>=', Carbon::parse($m.'-01'))
                ->where('created_at', '<', Carbon::parse($m.'-01')->addMonth())
                ->where('type','out')
                ->sum('quantity');
        }

        // Transaksi per bulan (jumlah movement)
        $tx = $allMovements->groupBy(function ($m) { return $m->created_at->format('Y-m'); });
        $txMonths = $tx->keys()->toArray();
        $txData = $tx->map->count()->values()->toArray();

        return view('dashboard', compact(
            'totalProducts',
            'totalStockValue',
            'lowStock',
            'recentMovements',
            'topProducts',
            'catLabels','catData','months','inData','outData','txMonths','txData'
        ));
    }
}
