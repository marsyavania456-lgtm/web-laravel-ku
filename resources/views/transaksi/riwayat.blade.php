{{-- SAVE AS: resources/views/transaksi/riwayat.blade.php --}}
@extends('layouts.app')
@section('title','Riwayat Pesanan')
@section('page-title','📦 Riwayat Pesanan')
@section('page-subtitle','Semua pesananmu ada di sini')
@section('content')
@if($transaksis->isEmpty())
<div class="text-center py-5">
    <div style="font-size:64px">📭</div>
    <h5 class="fw-bold mt-3">Belum ada pesanan</h5>
    <a href="/produk" class="btn btn-primary rounded-pill mt-2">Mulai Belanja</a>
</div>
@else
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-dark text-white py-3 px-4"><h6 class="mb-0 fw-bold">📋 Semua Pesananku</h6></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Kode</th><th>Tanggal</th><th>Items</th><th>Total</th><th>Metode</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @foreach($transaksis as $t)
            <tr>
                <td><b class="text-primary" style="font-size:12px">{{ $t->kode }}</b></td>
                <td><small>{{ $t->created_at->format('d M Y H:i') }}</small></td>
                <td>
                    @foreach($t->details->take(2) as $d)
                    <small class="d-block">{{ $d->produk->nama }} x{{ $d->qty }}</small>
                    @endforeach
                    @if($t->details->count() > 2)<small class="text-muted">+{{ $t->details->count()-2 }} lainnya</small>@endif
                </td>
                <td class="fw-bold" style="color:#F97316">Rp {{ number_format($t->total) }}</td>
                <td><span class="badge bg-secondary">{{ $t->metode_bayar }}</span></td>
                <td>{!! $t->status_badge !!}</td>
                <td>
                    <a href="/transaksi/{{ $t->id }}" class="btn btn-sm btn-outline-primary rounded-pill">Detail</a>
                    @if($t->status === 'selesai')
                    <a href="/transaksi/{{ $t->id }}/struk" class="btn btn-sm btn-outline-success rounded-pill">🖨️ Struk</a>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white p-3 d-flex justify-content-center">{{ $transaksis->links() }}</div>
</div>
@endif
@endsection