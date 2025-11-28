<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        if (! Auth::check()) abort(403);

        $products = Product::orderBy('name')->get();
        $query = StockMovement::with('product','user');

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->input('product_id'));
        }

        // Filter by type (in/out)
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(20);

        // Summary calculations
        $summary = [
            'total_in' => StockMovement::where('type', 'in')->sum('quantity'),
            'total_out' => StockMovement::where('type', 'out')->sum('quantity'),
            'net_stock' => StockMovement::where('type', 'in')->sum('quantity') - StockMovement::where('type', 'out')->sum('quantity'),
            'total_movements' => StockMovement::count(),
        ];

        // CSV export
        if ($request->input('export') === 'csv') {
            return $this->exportToCSV($query->get());
        }

        return view('reports.index', compact('products','movements','summary'));
    }

    private function exportToCSV($movements)
    {
        $filename = 'laporan_stok_'.date('Y-m-d_H-i-s').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $columns = ['Tanggal', 'Produk', 'Tipe', 'Jumlah', 'User', 'Catatan'];

        $callback = function () use ($movements, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');

            foreach ($movements as $m) {
                fputcsv($file, [
                    $m->created_at->format('Y-m-d H:i:s'),
                    $m->product?->name ?? '—',
                    ucfirst($m->type),
                    $m->quantity,
                    $m->user?->name ?? 'System',
                    $m->notes ?? '—',
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
