@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Pergerakan Stok</h3>
    <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#formStok">
        <i class="bi bi-plus-circle"></i> Tambah Pergerakan
    </button>
</div>

<!-- Add Stock Movement Form -->
<div class="collapse mb-3" id="formStok">
    <div class="card p-3">
        <h5 class="mb-3">Form Pergerakan Stok Baru</h5>
        <form method="POST" action="{{ route('stock.store') }}">
            @csrf
            <div class="row gy-2">
                <div class="col-md-4">
                    <label class="form-label">Produk</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }} (Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label class="form-label">Tipe</label>
                    <select name="type" class="form-select" required>
                        <option value="in">Masuk</option>
                        <option value="out">Keluar</option>
                    </select>
                    @error('type')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="quantity" class="form-control" min="1" placeholder="0" required>
                    @error('quantity')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Catatan</label>
                    <input type="text" name="notes" class="form-control" placeholder="Opsional: keterangan pergerakan stok">
                    @error('notes')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Simpan Pergerakan
                    </button>
                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Recent Movements Table -->
<div class="card p-3">
    <h5>Pergerakan Stok Terbaru</h5>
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
                        <td colspan="6" class="text-center text-muted py-3">Belum ada pergerakan stok</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
