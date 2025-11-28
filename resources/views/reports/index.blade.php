@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Laporan Stok</h3>
            <form method="GET" action="{{ route('reports.index') }}" style="display:inline;">
                @foreach(request()->query() as $key => $value)
                    @if($key !== 'export')
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <button type="submit" name="export" value="csv" class="btn btn-success btn-sm">
                    <i class="bi bi-download"></i> Export CSV
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row gy-2 mb-3">
    <div class="col-md-3">
        <div class="card p-2">
            <small class="text-muted">Total Stok Masuk</small>
            <h5>{{ number_format($summary['total_in']) }} pcs</h5>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-2">
            <small class="text-muted">Total Stok Keluar</small>
            <h5>{{ number_format($summary['total_out']) }} pcs</h5>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-2">
            <small class="text-muted">Net Stok</small>
            <h5>{{ number_format($summary['net_stock']) }} pcs</h5>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-2">
            <small class="text-muted">Total Pergerakan</small>
            <h5>{{ number_format($summary['total_movements']) }}</h5>
        </div>
    </div>
</div>

<!-- Filter Form -->
<div class="card p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small">Produk</label>
            <select name="product_id" class="form-select form-select-sm">
                <option value="">-- Semua Produk --</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Tipe</label>
            <select name="type" class="form-select form-select-sm">
                <option value="">-- Semua --</option>
                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar</option>
            </select>
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<!-- Movements Table -->
<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal & Jam</th>
                    <th>Produk</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>User</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                    <tr>
                        <td class="small">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $m->product?->name ?? '—' }}</td>
                        <td>
                            @if($m->type === 'in')
                                <span class="badge bg-success">Masuk</span>
                            @else
                                <span class="badge bg-danger">Keluar</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $m->quantity }}</td>
                        <td class="small">{{ $m->user?->name ?? 'System' }}</td>
                        <td class="small">{{ $m->notes ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Tidak ada data pergerakan stok</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($movements->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $movements->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection
