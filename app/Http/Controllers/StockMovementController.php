<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockMovementController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        $movements = StockMovement::with('product','user')->latest()->take(50)->get();
        return view('stock.index', compact('products','movements'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();

        $movement = StockMovement::create($data);

        $product = Product::find($data['product_id']);
        $product->adjustStock($data['quantity'], $data['type']);

        return redirect()->back()->with('success', 'Stock movement recorded');
    }
}
