@extends('layouts.app')

@section('content')
<div class="text-center">
    <h4>Barcode untuk: {{ $product->name }}</h4>
    <p>SKU: {{ $product->sku ?? 'produk-' . $product->id }}</p>
    @if(!empty($qrData))
        @php $isData = is_string($qrData) && strpos($qrData, 'data:') === 0; @endphp
        <img id="barcode-image" src="{{ $qrData }}" alt="Barcode untuk {{ $product->name }}" class="img-fluid" style="max-width:320px">
    @else
        <div class="alert alert-warning">Barcode tidak tersedia.</div>
    @endif
    <div class="mt-3">
        <button class="btn btn-primary" onclick="window.print()">Cetak</button>
        @if(!empty($qrData))
            <button id="download-png" class="btn btn-secondary">Download PNG</button>
            <a id="download-svg" class="btn btn-outline-secondary" href="{{ $qrData }}" download="{{ $product->sku ?? 'product-'.$product->id }}.svg">Download SVG</a>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const btn = document.getElementById('download-png');
    if(!btn) return;
    btn.addEventListener('click', async function(){
        const img = document.getElementById('barcode-image');
        if(!img) return alert('Gambar barcode tidak ditemukan');
        const src = img.src || '';

        // Jika sudah berupa PNG data URI, langsung download
        if(src.startsWith('data:image/png')){
            const a = document.createElement('a');
            a.href = src;
            a.download = '{{ $product->sku ?? "product-".$product->id }}.png';
            document.body.appendChild(a);
            a.click();
            a.remove();
            return;
        }

        // Jika SVG data URI, render ke canvas lalu unduh PNG
        if(src.startsWith('data:image/svg+xml')){
            try{
                const imgEl = new Image();
                imgEl.onload = function(){
                    const canvas = document.createElement('canvas');
                    canvas.width = imgEl.naturalWidth || imgEl.width || 600;
                    canvas.height = imgEl.naturalHeight || imgEl.height || 200;
                    const ctx = canvas.getContext('2d');
                    // putih background untuk PNG
                    ctx.fillStyle = '#ffffff'; ctx.fillRect(0,0,canvas.width,canvas.height);
                    ctx.drawImage(imgEl, 0, 0, canvas.width, canvas.height);
                    const png = canvas.toDataURL('image/png');
                    const a = document.createElement('a');
                    a.href = png;
                    a.download = '{{ $product->sku ?? "product-".$product->id }}.png';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                };
                imgEl.onerror = function(){ alert('Gagal memproses SVG ke PNG pada browser ini'); };
                // penting: data URI ada dalam atribut src; assign langsung
                imgEl.src = src;
            } catch(e){
                alert('Gagal mengonversi SVG ke PNG: ' + e.message);
            }
            return;
        }

        // Jika link eksternal (tec-it), buka di tab baru agar user bisa simpan
        if(src.startsWith('http')){
            window.open(src, '_blank');
            return;
        }

        alert('Format gambar tidak dikenali untuk diunduh.');
    });
});
</script>
<style>
@media print{
    /* Sembunyikan tombol saat print */
    #download-png, #download-svg, .btn { visibility: hidden !important; }
}
</style>
@endpush

@endsection
