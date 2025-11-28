<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeView();

        $query = Product::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter category
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $products = $query->orderBy('name')->paginate(10)->withQueryString();
        $categories = Product::select('category')->distinct()->whereNotNull('category')->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        if (! $this->isAdmin()) abort(403);
        return view('products.create');
    }

    public function store(StoreProductRequest $request)
    {
        if (! $this->isAdmin()) abort(403);

        $data = $request->validated();

        // upload image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        session()->flash('success', 'Produk berhasil ditambahkan');
        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        if (! $this->isAdmin()) abort(403);
        return view('products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        if (! $this->isAdmin()) abort(403);

        $data = $request->validated();

        // replace image
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        session()->flash('success', 'Produk berhasil diperbarui');
        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        if (! $this->isAdmin()) abort(403);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        session()->flash('success', 'Produk berhasil dihapus');
        return redirect()->route('products.index');
    }

    public function qr(Product $product)
    {
        $code = $product->sku ?? 'product-'.$product->id;

        $qrData = null;

        // SVG barcode first
        if (class_exists('Picqer\\Barcode\\BarcodeGeneratorSVG')) {
            try {
                $generator = new \Picqer\Barcode\BarcodeGeneratorSVG();
                $svg = $generator->getBarcode($code, \Picqer\Barcode\BarcodeGenerator::TYPE_CODE_128);
                $qrData = 'data:image/svg+xml;base64,' . base64_encode($svg);
            } catch (\Throwable $e) {
                $qrData = null;
            }
        }

        // PNG fallback
        if (! $qrData && class_exists('Picqer\\Barcode\\BarcodeGeneratorPNG')) {
            try {
                $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                $png = $generator->getBarcode($code, \Picqer\Barcode\BarcodeGenerator::TYPE_CODE_128);
                $qrData = 'data:image/png;base64,' . base64_encode($png);
            } catch (\Throwable $e) {
                $qrData = null;
            }
        }

        // External fallback
        if (! $qrData) {
            $qrData =
                'https://barcode.tec-it.com/barcode.ashx?data=' .
                urlencode($code) .
                '&code=Code128&dpi=96&imagetype=PNG';
        }

        return view('products.qr', compact('product', 'qrData'));
    }

    private function isAdmin()
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    private function authorizeView()
    {
        if (! Auth::check()) abort(403);
    }
}
