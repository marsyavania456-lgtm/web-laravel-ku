{{-- SAVE AS: resources/views/admin/transaksi/detail.blade.php --}}
@extends('layouts.app')
@section('title','Detail Transaksi')
@section('page-title','🔍 Detail Transaksi')
@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $transaksi->kode }}</h5>
                    <small class="text-muted">{{ $transaksi->created_at->format('d M Y, H:i') }}</small>
                </div>
                {!! $transaksi->status_badge !!}
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background:#f8fafc">
                        <div class="fw-bold mb-2"><i class="bi bi-person-circle me-1"></i>Info Pembeli</div>
                        <div>{{ $transaksi->user->name }}</div>
                        <div class="text-muted">{{ $transaksi->user->email }}</div>
                        <div class="text-muted">{{ $transaksi->user->telepon ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background:#f8fafc">
                        <div class="fw-bold mb-2"><i class="bi bi-geo-alt me-1"></i>Alamat Kirim</div>
                        <div class="fw-bold">{{ $transaksi->nama_penerima }}</div>
                        <div class="text-muted" style="font-size:13px">{{ $transaksi->alamat_kirim }}</div>
                    </div>
                </div>
            </div>
            <h6 class="fw-bold mb-3">📦 Detail Item</h6>
            @foreach($transaksi->details as $d)
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                <img src="{{ $d->produk->gambar_url }}" style="width:56px;height:56px;object-fit:cover;border-radius:10px"
                     onerror="this.src='https://via.placeholder.com/56?text=🍿'">
                <div class="flex-grow-1">
                    <div class="fw-bold">{{ $d->produk->nama }}</div>
                    <small class="text-muted">{{ $d->produk->kategori }} • Rp {{ number_format($d->harga) }}/pcs</small>
                </div>
                <div class="text-center"><div class="badge bg-light text-dark fw-bold">x{{ $d->qty }}</div></div>
                <div class="fw-bold" style="color:#F97316;min-width:100px;text-align:right">Rp {{ number_format($d->subtotal) }}</div>
            </div>
            @endforeach
            <div class="d-flex justify-content-between pt-2">
                <span class="fw-bold fs-5">TOTAL</span>
                <span class="fw-bold fs-4" style="color:#F97316">Rp {{ number_format($transaksi->total) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
            <h6 class="fw-bold mb-3">⚡ Update Status</h6>
            <form method="POST" action="/admin/transaksi/{{ $transaksi->id }}/status">
                @csrf
                <select name="status" class="form-select mb-3">
                    @foreach(['pending'=>'⏳ Pending','diproses'=>'🔄 Diproses','selesai'=>'✅ Selesai','ditolak'=>'❌ Ditolak'] as $val => $label)
                    <option value="{{ $val }}" {{ $transaksi->status==$val?'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary fw-bold w-100 rounded-pill">Update Status</button>
            </form>
        </div>
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3">ℹ️ Info Pesanan</h6>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Metode Bayar</span><b>{{ $transaksi->metode_bayar }}</b></div>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Dibuat</span><small>{{ $transaksi->created_at->format('d/m/Y H:i') }}</small></div>
            @if($transaksi->catatan)<div class="mt-2 p-2 rounded-2 bg-light"><small>📝 {{ $transaksi->catatan }}</small></div>@endif
            <a href="/transaksi/{{ $transaksi->id }}/struk" class="btn btn-outline-success fw-bold w-100 mt-3 rounded-pill">🖨️ Cetak Struk</a>
        </div>
    </div>
</div>
<a href="/admin/transaksi" class="btn btn-outline-secondary rounded-pill mt-2"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
@endsection