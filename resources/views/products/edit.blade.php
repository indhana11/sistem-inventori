@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h3 class="page-title">Edit Produk</h3>
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control">
                @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control">
                @error('sku') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $product->category) }}" class="form-control">
                @error('category') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control">
                @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control">
                @error('stock') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
                @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar (opsional)</label>
                @if($product->image)
                    <div class="mb-2"><img src="{{ asset('storage/'.$product->image) }}" class="product-image" alt=""></div>
                @endif
                <input type="file" name="image" class="form-control">
                @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-secondary">Simpan Perubahan</button>
                <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
