@extends('layouts.app')
@section('title','Detail Pesanan')
@section('page-title','📦 Detail Pesanan')
@section('content')
<div class="row g-4">
<div class="col-md-8">
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h5 class="fw-bold mb-1">{{ $transaksi->kode }}</h5>
            <small class="text-muted">{{ $transaksi->created_at->format('d M Y, H:i') }}</small>
        </div>
        {!! $transaksi->status_badge !!}
    </div>
    @foreach($transaksi->details as $d)
    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
        <img src="{{ $d->produk->gambar_url }}" style="width:60px;height:60px;object-fit:cover;border-radius:12px;flex-shrink:0"
             onerror="this.src='https://via.placeholder.com/60?text=🍿'">
        <div class="flex-grow-1">
            <div class="fw-bold">{{ $d->produk->nama }}</div>
            <small class="text-muted">{{ $d->produk->kategori }} • Rp {{ number_format($d->harga) }}/pcs</small>
        </div>
        <div class="badge bg-light text-dark fw-bold">x{{ $d->qty }}</div>
        <div class="fw-bold" style="color:#F97316">Rp {{ number_format($d->subtotal) }}</div>
    </div>
    @endforeach
    <div class="pt-2">
        <div class="d-flex justify-content-between text-muted mb-1"><span>Subtotal</span><span>Rp {{ number_format($transaksi->total - 17000) }}</span></div>
        <div class="d-flex justify-content-between text-muted mb-1"><span>Biaya Layanan</span><span>Rp 2.000</span></div>
        <div class="d-flex justify-content-between text-muted mb-2"><span>Ongkos Kirim</span><span>Rp 15.000</span></div>
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">TOTAL</span>
            <span class="fw-bold fs-4" style="color:#F97316">Rp {{ number_format($transaksi->total) }}</span>
        </div>
    </div>
</div>
</div>
<div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
        <h6 class="fw-bold mb-3">🚚 Info Pengiriman</h6>
        <div class="fw-bold">{{ $transaksi->nama_penerima }}</div>
        <div class="text-muted" style="font-size:13px">{{ $transaksi->alamat_kirim }}</div>
        <hr>
        <div class="d-flex justify-content-between"><span class="text-muted">Metode Bayar</span><b>{{ $transaksi->metode_bayar }}</b></div>
        @if($transaksi->catatan)
        <div class="mt-2 p-2 rounded-2 bg-light"><small>📝 {{ $transaksi->catatan }}</small></div>
        @endif
    </div>
    <div class="d-flex flex-column gap-2">
        @if($transaksi->status === 'selesai')
        <a href="/transaksi/{{ $transaksi->id }}/struk" class="btn btn-success fw-bold rounded-pill"><i class="bi bi-printer me-1"></i>Cetak Struk</a>
        @endif
        <a href="{{ route('transaksi.riwayat') }}" class="btn btn-outline-secondary fw-bold rounded-pill"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>
</div>
@endsection
