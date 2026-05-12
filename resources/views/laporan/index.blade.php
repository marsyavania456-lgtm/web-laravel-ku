{{-- ============================================================
     SAVE AS: resources/views/laporan/index.blade.php
     ============================================================ --}}
@extends('layouts.app')
@section('title','Laporan')
@section('page-title','📊 Laporan Transaksi')
@section('page-subtitle','Filter, analisis, dan export data transaksi')
@section('content')
{{-- Stats --}}
<div class="row g-3 mb-4">
    @foreach([['Total Transaksi',$totalTransaksi,'🛒','primary'],['Selesai',$totalSelesai,'✅','success'],['Pending',$totalPending,'⏳','warning'],['Total Pendapatan','Rp '.number_format($totalPendapatan),'💰','danger']] as [$label,$val,$icon,$color])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
            <div style="font-size:28px">{{ $icon }}</div>
            <div class="fw-bold fs-5 mt-1">{{ $val }}</div>
            <div class="text-muted" style="font-size:12px">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>
{{-- Filter --}}
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <form method="GET" action="/laporan" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="fw-bold mb-1" style="font-size:12px">DARI TANGGAL</label>
            <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
        </div>
        <div class="col-md-3">
            <label class="fw-bold mb-1" style="font-size:12px">SAMPAI TANGGAL</label>
            <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
        </div>
        <div class="col-md-2">
            <label class="fw-bold mb-1" style="font-size:12px">STATUS</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                @foreach(['pending','diproses','selesai','ditolak'] as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="fw-bold mb-1" style="font-size:12px">METODE</label>
            <select name="metode" class="form-select">
                <option value="">Semua</option>
                <option value="COD" {{ request('metode')=='COD'?'selected':'' }}>COD</option>
                <option value="Transfer" {{ request('metode')=='Transfer'?'selected':'' }}>Transfer</option>
            </select>
        </div>
        <div class="col-md-1"><button class="btn btn-primary w-100 fw-bold">Filter</button></div>
        <div class="col-md-1"><a href="/laporan" class="btn btn-outline-secondary w-100">Reset</a></div>
    </form>
</div>
{{-- Export buttons --}}
<div class="d-flex gap-2 mb-3">
    <a href="/laporan/excel?{{ request()->getQueryString() }}" class="btn btn-success fw-bold rounded-pill">
        <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
    </a>
    <a href="/laporan/pdf?{{ request()->getQueryString() }}" class="btn btn-danger fw-bold rounded-pill">
        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
    </a>
</div>
{{-- Table --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr><th>Kode</th><th>Pembeli</th><th>Item</th><th>Total</th><th>Metode</th><th>Status</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
            @forelse($transaksis as $t)
            <tr>
                <td><b class="text-primary" style="font-size:12px">{{ $t->kode }}</b></td>
                <td style="font-size:13px">{{ $t->user->name ?? '-' }}</td>
                <td style="font-size:12px;color:#64748b">{{ $t->details->count() }} item</td>
                <td class="fw-bold" style="color:#F97316">Rp {{ number_format($t->total) }}</td>
                <td><span class="badge bg-secondary">{{ $t->metode_bayar }}</span></td>
                <td>{!! $t->status_badge !!}</td>
                <td><small>{{ $t->created_at->format('d/m/Y H:i') }}</small></td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex justify-content-center p-3">{{ $transaksis->links() }}</div>
</div>
@endsection