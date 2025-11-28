@extends('layouts.app')

@section('content')

<style>
    /* Style khusus halaman produk */
    .rounded-card {
        border-radius: 14px;
        background: white;
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        border: none;
    }

    .page-title {
        font-weight: 600;
        color: #4A3F78;
    }

    .search-input {
        border-radius: 8px;
    }

    .product-image {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 6px;
        border: 2px solid #E0D4FF;
    }

    .table-hover tbody tr:hover {
        background: rgba(179, 157, 219, 0.15);
    }

    .btn-secondary {
        background: #B39DDB;
        border: none;
    }
    .btn-secondary:hover {
        background: #9f88d0;
    }

    .table-actions .btn {
        margin-right: 4px;
    }

</style>

<div class="card rounded-card">
    <div class="card-body">

        <!-- Header produk -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="page-title">Daftar Produk</h3>
                <p class="text-muted">Kelola produk Anda — cari, filter, tambah, dan lihat barcode.</p>
            </div>

            <div class="d-flex gap-2 align-items-center">

                <!-- FORM CARI & FILTER -->
                <form method="GET" class="d-flex" action="{{ route('products.index') }}">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control search-input me-2"
                           placeholder="Cari nama atau SKU">

                    <select name="category" class="form-select me-2">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @if(request('category') == $cat) selected @endif>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>

                    <button class="btn btn-primary">Cari</button>
                </form>

                <!-- BUTTON TAMBAH -->
                @if(Auth::user()?->role === 'admin')
                    <a href="{{ route('products.create') }}" class="btn btn-secondary">
                        Tambah Produk
                    </a>
                @endif
            </div>
        </div>

        <!-- TABEL PRODUK -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>SKU</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>

                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" class="product-image">
                                @else
                                    <div class="text-muted small">No image</div>
                                @endif
                            </td>

                            <td>{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->category }}</td>
                            <td>Rp {{ number_format($product->price,2) }}</td>
                            <td>{{ $product->stock }}</td>

                            <td class="text-end">
                                <div class="table-actions">

                                    <!-- BARCODE -->
                                    <a href="{{ route('products.qr', $product) }}"
                                       class="btn btn-outline-primary btn-sm"
                                       target="_blank">
                                        Barcode
                                    </a>

                                    <!-- EDIT -->
                                    @if(Auth::user()?->role === 'admin')
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>

                                        <!-- HAPUS -->
                                        <form method="POST" action="{{ route('products.destroy', $product) }}"
                                              onsubmit="return confirm('Hapus produk ini?')"
                                              style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-between align-items-center mt-2">
            <div class="text-muted small">
                Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}
                dari {{ $products->total() }} produk
            </div>

            <div>
                {{ $products->links() }}
            </div>
        </div>

    </div>
</div>

@endsection
