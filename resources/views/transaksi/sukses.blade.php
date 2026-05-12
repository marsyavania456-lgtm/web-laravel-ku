{{-- SAVE AS: resources/views/transaksi/sukses.blade.php --}}
@extends('layouts.app')
@section('title','Pesanan Berhasil')
@section('content')
<div class="text-center py-4" style="max-width:600px;margin:0 auto">
    <div style="width:120px;height:120px;background:#fff7ed;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:60px">🎉</div>
    <h2 class="fw-bold mb-2" style="color:#F97316">Pesanan Berhasil!</h2>
    <p class="text-muted mb-4">Hore! Pesanan snack kamu sudah masuk. Tunggu konfirmasi dari tim SnackJoy ya!</p>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-start">
        <div class="row g-3 text-center">
            <div class="col-4">
                <div class="text-muted" style="font-size:11px;font-weight:700;letter-spacing:0.6px">KODE PESANAN</div>
                <div class="fw-bold" style="font-size:16px">{{ $transaksi->kode }}</div>
            </div>
            <div class="col-4">
                <div class="text-muted" style="font-size:11px;font-weight:700;letter-spacing:0.6px">STATUS</div>
                <div>{!! $transaksi->status_badge !!}</div>
            </div>
            <div class="col-4">
                <div class="text-muted" style="font-size:11px;font-weight:700;letter-spacing:0.6px">TOTAL BAYAR</div>
                <div class="fw-bold" style="color:#F97316;font-size:16px">Rp {{ number_format($transaksi->total) }}</div>
            </div>
        </div>
        <hr>
        <div class="text-muted" style="font-size:13px">
            <i class="bi bi-geo-alt-fill me-1"></i>{{ $transaksi->alamat_kirim }}
        </div>
    </div>

    <div class="d-flex gap-3 justify-content-center">
        <a href="/transaksi/{{ $transaksi->id }}/struk" class="btn btn-outline-primary fw-bold rounded-pill px-4">
            <i class="bi bi-printer me-1"></i>Cetak Struk
        </a>
        <a href="{{ route('transaksi.riwayat') }}" class="btn btn-primary fw-bold rounded-pill px-4">
            <i class="bi bi-receipt me-1"></i>Lihat Pesanan
        </a>
        <a href="/produk" class="btn btn-outline-secondary fw-bold rounded-pill px-4">
            Lanjut Belanja
        </a>
    </div>
    <p class="text-muted mt-3" style="font-size:13px">
        <i class="bi bi-envelope me-1"></i>Konfirmasi dikirim ke <b>{{ auth()->user()->email }}</b>
    </p>
</div>
@endsection