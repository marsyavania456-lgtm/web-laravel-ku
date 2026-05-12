{{-- SAVE AS: resources/views/admin/transaksi/index.blade.php --}}
@extends('layouts.app')
@section('title','Semua Transaksi')
@section('page-title','🛒 Semua Transaksi')
@section('page-subtitle','Kelola dan approve transaksi user')
@section('content')
<form method="GET" class="row g-2 mb-4 align-items-end">
    <div class="col-md-3"><input type="text" name="search" class="form-control" placeholder="Cari kode / nama..." value="{{ request('search') }}"></div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            @foreach(['pending','diproses','selesai','ditolak'] as $s)
            <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}"></div>
    <div class="col-md-1"><button class="btn btn-primary w-100 fw-bold">Filter</button></div>
    <div class="col-md-1"><a href="/admin/transaksi" class="btn btn-outline-secondary w-100">Reset</a></div>
</form>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark"><tr>
                <th>Kode</th><th>Pembeli</th><th>Items</th><th>Total</th>
                <th>Metode</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($transaksis as $t)
            <tr>
                <td><b class="text-primary" style="font-size:12px">{{ $t->kode }}</b></td>
                <td>
                    <div class="fw-bold" style="font-size:13px">{{ $t->user->name ?? '-' }}</div>
                    <small class="text-muted">{{ $t->user->email ?? '' }}</small>
                </td>
                <td><small class="text-muted">{{ $t->details->count() }} item</small></td>
                <td class="fw-bold" style="color:#F97316">Rp {{ number_format($t->total) }}</td>
                <td><span class="badge bg-secondary">{{ $t->metode_bayar }}</span></td>
                <td>{!! $t->status_badge !!}</td>
                <td><small>{{ $t->created_at->format('d/m/Y H:i') }}</small></td>
                <td>
                    <a href="/admin/transaksi/{{ $t->id }}" class="btn btn-sm btn-outline-primary rounded-pill">Detail</a>
                    <a href="/transaksi/{{ $t->id }}/struk" class="btn btn-sm btn-outline-success rounded-pill">Struk</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada transaksi</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex justify-content-center p-3">{{ $transaksis->links() }}</div>
</div>
@endsection