@extends('layouts.app')

@section('content')
<div class="row gy-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Dashboard</h3>
            <div>
                <a href="{{ route('products.create') }}" class="btn btn-primary me-2">Tambah Produk</a>
                <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">Stok Masuk/Keluar</a>
            </div>
        </div>
    </div>

    <!-- Summary cards -->
    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <small class="text-muted">Total Produk</small>
                    <h4 class="mb-0">{{ number_format($totalProducts) }}</h4>
                </div>
                <div class="ms-3">
                    <i class="bi bi-box-seam" style="font-size:28px;color:#6d28d9;"></i>
                </div>
            </div>
            <div class="mt-2 text-muted small">Klik "Produk" untuk melihat daftar lengkap.</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <small class="text-muted">Nilai Stok</small>
                    <h4 class="mb-0">Rp {{ number_format($totalStockValue,0,',','.') }}</h4>
                </div>
                <div class="ms-3">
                    <i class="bi bi-wallet2" style="font-size:28px;color:#a78bfa;"></i>
                </div>
            </div>
            <div class="mt-2 text-muted small">Perkiraan nilai (harga x jumlah) semua stok.</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <small class="text-muted">Produk Low Stock</small>
                    <h4 class="mb-0">{{ $lowStock->count() }}</h4>
                </div>
                <div class="ms-3">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size:28px;color:#ef4444;"></i>
                </div>
            </div>
            <div class="mt-2 text-muted small">Produk dengan stok kurang dari 5.</div>
        </div>
    </div>

    <!-- Main content -->
    <div class="col-lg-8">
        <div class="card p-3">
            <h5>Pergerakan Terakhir</h5>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Produk</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $m)
                        <tr>
                            <td>{{ $m->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $m->product?->name ?? '—' }}</td>
                            <td>{{ ucfirst($m->type) }}</td>
                            <td>{{ $m->quantity }}</td>
                            <td>{{ $m->user?->name ?? 'System' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada pergerakan stok</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card p-3 mt-3">
            <h5>Top Produk (Keluar)</h5>
            <ul class="list-group list-group-flush">
                @forelse($topProducts as $tp)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $tp->product?->name ?? '—' }}</strong>
                            <div class="small text-muted">ID: {{ $tp->product_id }}</div>
                        </div>
                        <span class="badge bg-primary rounded-pill">{{ $tp->out_qty }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Belum ada data penjualan</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3">
            <h5>Produk Low Stock</h5>
            <ul class="list-group list-group-flush">
                @forelse($lowStock as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $p->name }}</strong>
                            <div class="small text-muted">SKU: {{ $p->sku ?? '-' }}</div>
                        </div>
                        <span class="badge bg-danger rounded-pill">{{ $p->stock }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Semua stok aman</li>
                @endforelse
            </ul>
            <div class="mt-3 text-end">
                <a href="{{ route('products.index') }}?filter=low" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
        </div>

        <div class="card p-3 mt-3">
            <h5>Quick Barcode</h5>
            <p class="small text-muted">Cetak barcode cepat untuk produk (pilih produk di daftar produk).</p>
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-primary">Buka Produk</a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // small enhancements can be added here
</script>
@endpush
