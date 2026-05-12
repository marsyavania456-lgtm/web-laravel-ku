@extends('layouts.app')
@section('title','Keranjang Belanja')
@section('page-title','🛒 Keranjang Belanja')
@section('page-subtitle','Your Snack Stash – Review sebelum checkout')

@section('content')
@if(empty($items))
<div class="text-center py-5">
    <div style="font-size:72px">🛒</div>
    <h4 class="fw-bold mt-3">Keranjangmu masih kosong!</h4>
    <p class="text-muted">Yuk tambahkan cemilan favoritmu.</p>
    <a href="/produk" class="btn btn-primary rounded-pill fw-bold px-4">Belanja Sekarang</a>
</div>
@else
<div class="row g-4">
    {{-- ── CART ITEMS ─────────────────────────────────────────────────── --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-dark text-white rounded-top-4 py-3 px-4">
                <h6 class="mb-0 fw-bold">📋 Item Keranjang ({{ count($items) }} produk)</h6>
            </div>
            <div class="card-body p-0">
                @foreach($items as $item)
                <div class="d-flex align-items-center gap-3 p-4 border-bottom">
                    <img src="{{ $item['produk']->gambar_url }}" style="width:70px;height:70px;object-fit:cover;border-radius:12px;flex-shrink:0"
                         onerror="this.src='https://via.placeholder.com/70?text=🍿'">
                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $item['produk']->nama }}</div>
                        <div class="text-muted" style="font-size:12px">{{ $item['produk']->kategori }}</div>
                        <div class="mt-1">
                            @foreach($item['produk']->diet_badges as $b)
                                <span class="badge bg-{{ $b['color'] }}" style="font-size:10px">{{ $b['icon'] }} {{ $b['label'] }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="text-muted" style="min-width:100px">Rp {{ number_format($item['produk']->harga) }}</div>
                    <form method="POST" action="/keranjang/{{ $item['produk']->id }}/update" class="d-flex align-items-center gap-1">
                        @csrf
                        <button type="submit" name="qty" value="{{ $item['qty']-1 }}" class="btn btn-sm btn-outline-secondary" style="width:28px;height:28px;padding:0">−</button>
                        <span class="fw-bold" style="min-width:28px;text-align:center">{{ $item['qty'] }}</span>
                        <button type="submit" name="qty" value="{{ $item['qty']+1 }}" class="btn btn-sm btn-outline-secondary" style="width:28px;height:28px;padding:0">+</button>
                    </form>
                    <div class="fw-bold text-danger" style="min-width:100px;text-align:right">Rp {{ number_format($item['subtotal']) }}</div>
                    <a href="/keranjang/{{ $item['produk']->id }}/hapus" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus item ini?')">
                        <i class="bi bi-trash"></i>
                    </a>
                </div>
                @endforeach
            </div>
            <div class="card-footer bg-white rounded-bottom-4 p-3">
                <a href="/produk" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold">
                    <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
                </a>
            </div>
        </div>

        {{-- ── RINGKASAN NUTRISI ───────────────────────────────────────── --}}
        <div class="card border-0 shadow-sm rounded-4 p-4" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7)">
            <div class="d-flex align-items-center gap-2 mb-4">
                <span style="font-size:20px">🌿</span>
                <h6 class="fw-bold mb-0">Ringkasan Nutrisi Harian</h6>
                <span class="badge bg-success ms-1">Total {{ array_sum(array_column($items,'qty')) }} item</span>
            </div>
            <div class="row g-4 mb-3">
                @foreach([
                    ['Kalori','kalori','kal',2000,'#ef4444'],
                    ['Protein','protein','g',50,'#2563eb'],
                    ['Karbohidrat','karbohidrat','g',300,'#d97706'],
                    ['Lemak','lemak','g',65,'#7c3aed']
                ] as [$label,$key,$unit,$max,$col])
                @php $val=$nutrisi[$key]; $pct=min(round($val/$max*100),100); $circ=round($pct*2.01); @endphp
                <div class="col-6 col-md-3 text-center">
                    <div style="position:relative;width:80px;height:80px;margin:0 auto 8px">
                        <svg viewBox="0 0 80 80" style="transform:rotate(-90deg);width:100%;height:100%">
                            <circle cx="40" cy="40" r="32" fill="none" stroke="#e2e8f0" stroke-width="8"/>
                            <circle cx="40" cy="40" r="32" fill="none" stroke="{{ $col }}" stroke-width="8"
                                    stroke-dasharray="{{ $circ }} 201" stroke-linecap="round"/>
                        </svg>
                        <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:900;color:{{ $col }}">{{ $pct }}%</div>
                    </div>
                    <div class="fw-bold" style="font-size:14px">{{ $val }}{{ $unit }}</div>
                    <div class="text-muted" style="font-size:12px">{{ $label }}</div>
                </div>
                @endforeach
            </div>
            <div class="alert alert-warning mb-0 rounded-3 py-2">
                <small><i class="bi bi-lightbulb-fill me-1"></i><b>Tips Sehat:</b>
                Total kalori snackmu: <b>{{ $nutrisi['kalori'] }} kal</b>.
                Pastikan sesuai dengan kebutuhan harianmu ({{ round($nutrisi['kalori']/2000*100) }}% dari AKG 2000 kal).</small>
            </div>
        </div>
    </div>

    {{-- ── ORDER SUMMARY ───────────────────────────────────────────────── --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
            <h6 class="fw-bold mb-4">📝 Ringkasan Pesanan</h6>
            <div class="d-flex justify-content-between mb-2 text-muted">
                <span>Subtotal ({{ count($items) }} item)</span><span class="fw-bold text-dark">Rp {{ number_format($subtotal) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2 text-muted">
                <span>Biaya Layanan</span><span class="fw-bold text-dark">Rp {{ number_format($setting->biaya_layanan) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2 text-muted">
                <span>Ongkos Kirim</span><span class="fw-bold text-success">Rp {{ number_format($setting->ongkos_kirim) }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="fw-bold fs-5">Total</span>
                <span class="fw-bold fs-4" style="color:#F97316">Rp {{ number_format($total) }}</span>
            </div>
            <a href="/checkout" class="btn btn-primary fw-bold w-100 py-3 rounded-3 fs-5">
                Lanjut Checkout <i class="bi bi-arrow-right ms-1"></i>
            </a>
            <div class="text-center mt-2 text-muted" style="font-size:12px">
                <i class="bi bi-shield-check me-1"></i>Transaksi aman & terpercaya
            </div>
        </div>
        {{-- Promo Code --}}
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3">🎁 Punya Kode Promo?</h6>
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Masukkan kode...">
                <button class="btn btn-outline-primary fw-bold" onclick="alert('Fitur promo segera hadir!')">Apply</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection