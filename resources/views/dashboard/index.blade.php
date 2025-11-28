@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Produk</h5>
                <p class="fs-3">{{ $totalProducts }}</p>
                <canvas id="chartCategory" height="150"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Stok</h5>
                <p class="fs-3">{{ $totalStock }}</p>
                <canvas id="chartStock" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Transaksi per Bulan</h5>
                <canvas id="chartTx" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<h5>Pergerakan Stok Terbaru</h5>
<table class="table table-sm">
    <thead><tr><th>Tanggal</th><th>Produk</th><th>Tipe</th><th>Qty</th><th>User</th></tr></thead>
    <tbody>
        @foreach($recentMovements as $m)
            <tr>
                <td>{{ $m->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $m->product->name }}</td>
                <td>{{ $m->type }}</td>
                <td>{{ $m->quantity }}</td>
                <td>{{ $m->user?->email ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@push('scripts')
<script>
const catLabels = {!! json_encode($catLabels) !!};
const catData = {!! json_encode($catData) !!};
const months = {!! json_encode($months) !!};
const inData = {!! json_encode($inData) !!};
const outData = {!! json_encode($outData) !!};
const txMonths = {!! json_encode($txMonths) !!};
const txData = {!! json_encode($txData) !!};

new Chart(document.getElementById('chartCategory'), {
    type: 'doughnut',
    data: { labels: catLabels, datasets: [{ data: catData, backgroundColor: ['#6fb3f2','#9ad0ff','#cfeeff','#f7d6e0'] }] },
    options: { responsive:true, maintainAspectRatio:false }
});

new Chart(document.getElementById('chartStock'), {
    type: 'bar',
    data: { labels: months, datasets: [{ label:'Masuk', data: inData, backgroundColor:'#58d68d' },{ label:'Keluar', data: outData, backgroundColor:'#f39c12' }] },
    options: { responsive:true, maintainAspectRatio:false }
});

new Chart(document.getElementById('chartTx'), {
    type: 'line',
    data: { labels: txMonths, datasets: [{ label:'Transaksi', data: txData, borderColor:'#6fb3f2', fill:true, backgroundColor:'rgba(111,179,242,0.15)' }] },
    options: { responsive:true, maintainAspectRatio:false }
});
</script>
@endpush

@endsection
