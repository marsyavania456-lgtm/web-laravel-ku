@extends('layouts.app')
@section('title', $produk->nama)
@section('page-title', '🍿 Detail Produk')

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/produk">Katalog</a></li>
        <li class="breadcrumb-item"><a href="/produk?kategori={{ $produk->kategori }}">{{ $produk->kategori }}</a></li>
        <li class="breadcrumb-item active fw-bold">{{ $produk->nama }}</li>
    </ol>
</nav>

<div class="row g-4">
    {{-- ── GAMBAR ──────────────────────────────────────────────────────────── --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama }}"
                 style="width:100%;aspect-ratio:1;object-fit:cover"
                 onerror="this.src='https://via.placeholder.com/500x500?text=🍿'">
        </div>
        <div class="row g-2 mt-2">
            @for($i=0;$i<4;$i++)
            <div class="col-3">
                <div class="card border-0 rounded-3 overflow-hidden {{ $i==0 ? 'border border-primary' : '' }}" style="border:2px solid #e2e8f0!important">
                    <img src="{{ $produk->gambar_url }}" style="width:100%;aspect-ratio:1;object-fit:cover;opacity:{{ $i==0?1:0.6 }}"
                         onerror="this.src='https://via.placeholder.com/80?text=🍿'">
                </div>
            </div>
            @endfor
        </div>
    </div>

    {{-- ── INFO PRODUK ─────────────────────────────────────────────────────── --}}
    <div class="col-md-7">
        <div class="d-flex gap-2 flex-wrap mb-3">
            <span class="badge" style="background:#e2e8f0;color:#475569">{{ $produk->kategori }}</span>
            @foreach($produk->diet_badges as $badge)
                <span class="badge bg-{{ $badge['color'] }}">{{ $badge['icon'] }} {{ $badge['label'] }}</span>
            @endforeach
        </div>

        <h1 class="fw-bold mb-2" style="font-size:28px">{{ $produk->nama }}</h1>
        <div class="d-flex align-items-center gap-3 mb-3">
            <span style="font-size:28px;font-weight:900;color:#F97316">Rp {{ number_format($produk->harga) }}</span>
            @if($produk->stok > 0)
                <span class="badge bg-success fs-6"><i class="bi bi-check-circle me-1"></i>Stok: {{ $produk->stok }}</span>
            @else
                <span class="badge bg-danger fs-6">Habis</span>
            @endif
        </div>

        <p class="text-muted mb-4" style="line-height:1.7">{{ $produk->deskripsi }}</p>

        {{-- ── DETAIL NUTRISI REAL-TIME ─────────────────────────────────── --}}
        <div class="card border-0 rounded-4 mb-4" style="background:#fff7ed;border:1px solid #fed7aa!important">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span style="font-size:18px">🥗</span>
                    <h6 class="fw-bold mb-0">Detail Nutrisi Real-Time</h6>
                    <span class="badge bg-warning text-dark ms-1">per sajian</span>
                </div>

                {{-- Nutrisi cards --}}
                <div class="row g-2 mb-4">
                    @foreach([
                        ['Kalori','kalori','kal','#ef4444'],
                        ['Protein','protein','g','#2563eb'],
                        ['Karbohidrat','karbohidrat','g','#d97706'],
                        ['Lemak','lemak','g','#7c3aed'],
                        ['Serat','serat','g','#16a34a'],
                    ] as [$label,$key,$unit,$col])
                    <div class="col">
                        <div class="text-center p-2 rounded-3 bg-white shadow-sm">
                            <div style="font-size:20px;font-weight:900;color:{{ $col }}">{{ $produk->$key }}</div>
                            <div style="font-size:10px;color:#94a3b8;font-weight:600">{{ $unit }}</div>
                            <div style="font-size:11px;font-weight:700">{{ $label }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Preview Total Keranjang --}}
                <div class="bg-white rounded-3 p-3" style="border:1px solid #fed7aa">
                    <div class="fw-bold mb-2" style="font-size:13px;color:#F97316">
                        🛒 Preview Total Keranjang (jika ditambahkan <span id="qty-label">1</span>×)
                    </div>
                    @php
                        $nut = $nutKeranjang;
                        $nutItems = [
                            ['Total Kalori',   'kalori',      'kal', 2000,  '#ef4444', $produk->kalori],
                            ['Total Protein',  'protein',     'g',   50,    '#2563eb', $produk->protein],
                            ['Total Karbo',    'karbohidrat', 'g',   300,   '#d97706', $produk->karbohidrat],
                            ['Total Lemak',    'lemak',       'g',   65,    '#7c3aed', $produk->lemak],
                        ];
                    @endphp
                    @foreach($nutItems as [$label,$key,$unit,$max,$col,$perItem])
                    @php $base = $nut[$key]; $added = $perItem * 1; $total = $base + $added; $pct = min(round($total/$max*100),100); @endphp
                    <div class="mb-2" data-base="{{ $base }}" data-per="{{ $perItem }}" data-max="{{ $max }}">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold">{{ $label }}</small>
                            <small style="font-weight:800;color:{{ $col }}">
                                <span class="nut-total">{{ $total }}</span>{{ $unit }}
                                <span class="text-muted fw-normal">({{ $pct }}% AKG)</span>
                            </small>
                        </div>
                        <div class="nut-bar-track">
                            <div class="nut-bar-fill" style="width:{{ $pct }}%;background:{{ $col }}"></div>
                        </div>
                    </div>
                    @endforeach
                    <small class="text-muted fst-italic">* AKG harian 2000 kal</small>
                </div>
            </div>
        </div>

        {{-- ── ADD TO CART ──────────────────────────────────────────────── --}}
        @if($produk->stok > 0)
        <form method="POST" action="/keranjang/{{ $produk->id }}">
            @csrf
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="fw-bold">Jumlah:</span>
                <div class="input-group" style="width:140px">
                    <button type="button" class="btn btn-outline-secondary" onclick="changeQty(-1)">−</button>
                    <input type="number" name="qty" id="qty-input" value="1" min="1" max="{{ $produk->stok }}"
                           class="form-control text-center fw-bold"
                           oninput="updatePreview(this.value)">
                    <button type="button" class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
                </div>
                <small class="text-muted">Maks. {{ $produk->stok }}</small>
            </div>
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-outline-primary flex-fill fw-bold rounded-3 py-2">
                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                </button>
                <a href="{{ route('keranjang') }}" class="btn btn-primary flex-fill fw-bold rounded-3 py-2">
                    <i class="bi bi-bag-check me-2"></i>Beli Sekarang
                </a>
            </div>
        </form>
        @else
        <div class="alert alert-danger fw-bold">😔 Stok produk ini sedang habis.</div>
        @endif
    </div>
</div>

{{-- ── PRODUK RELATED ──────────────────────────────────────────────────── --}}
@if($related->count())
<div class="mt-5">
    <h5 class="fw-bold mb-4">🍿 Cemilan Serupa</h5>
    <div class="row g-4">
        @foreach($related as $p)
        <div class="col-6 col-md-3">
            <div class="product-card">
                <a href="/produk/{{ $p->id }}">
                    <div class="img-wrap"><img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}"
                        onerror="this.src='https://via.placeholder.com/300?text=🍿'"></div>
                </a>
                <div class="p-3">
                    <div class="fw-bold" style="font-size:13px">{{ $p->nama }}</div>
                    <div class="fw-bold" style="color:#F97316;font-size:15px">Rp {{ number_format($p->harga) }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
const qtyInput = document.getElementById('qty-input');
const maxStok  = {{ $produk->stok }};

function changeQty(d) {
    let v = parseInt(qtyInput.value) + d;
    if (v < 1) v = 1;
    if (v > maxStok) v = maxStok;
    qtyInput.value = v;
    updatePreview(v);
}

function updatePreview(qty) {
    qty = parseInt(qty) || 1;
    document.getElementById('qty-label').textContent = qty;

    document.querySelectorAll('[data-base]').forEach(row => {
        const base  = parseFloat(row.dataset.base);
        const per   = parseFloat(row.dataset.per);
        const max   = parseFloat(row.dataset.max);
        const total = base + per * qty;
        const pct   = Math.min(Math.round(total / max * 100), 100);

        row.querySelector('.nut-total').textContent = Math.round(total * 10) / 10;
        row.querySelector('.nut-bar-fill').style.width = pct + '%';
    });
}
qtyInput?.addEventListener('input', e => updatePreview(e.target.value));
</script>
@endpush