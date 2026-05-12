@extends('layouts.app')
@section('title','Katalog Snack')
@section('page-title','🍿 Katalog Snack')
@section('page-subtitle','Temukan cemilan favoritmu dengan Smart Filter')

@section('content')
<form method="GET" action="/produk" id="filterForm">
{{-- ── SMART FILTER PANEL ───────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span style="font-size:20px">⚡</span>
        <h6 class="fw-bold mb-0" style="font-size:16px">Smart Filter</h6>
        <span class="badge bg-primary ms-1">AI-powered</span>
        @if(request()->hasAny(['diet','kategori','search']))
            <a href="/produk" class="btn btn-sm btn-outline-secondary rounded-pill ms-auto">Reset Filter</a>
        @endif
    </div>

    {{-- Search --}}
    <div class="row g-3 mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari nama snack..."
                       value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k }}" {{ request('kategori')==$k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="">Urutkan</option>
                <option value="harga-asc"  {{ request('sort')=='harga-asc'  ? 'selected' : '' }}>Harga ↑</option>
                <option value="harga-desc" {{ request('sort')=='harga-desc' ? 'selected' : '' }}>Harga ↓</option>
                <option value="terbaru"    {{ request('sort')=='terbaru'    ? 'selected' : '' }}>Terbaru</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100 fw-bold"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
    </div>

    {{-- Diet Preference --}}
    <div>
        <div class="text-muted fw-bold mb-2" style="font-size:12px;text-transform:uppercase;letter-spacing:0.6px">
            🥗 Preferensi Diet
        </div>
        <div class="row g-2">
            @foreach($dietOptions as $key => $opt)
            @php $checked = in_array($key, (array)request('diet',[])) @endphp
            <div class="col-6 col-md-3">
                <label class="diet-filter-card d-block {{ $checked ? 'selected' : '' }}" style="cursor:pointer">
                    <input type="checkbox" name="diet[]" value="{{ $key }}"
                           {{ $checked ? 'checked' : '' }}
                           class="d-none diet-check">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span style="font-size:22px">{{ $opt['icon'] }}</span>
                        @if($checked)
                            <span style="width:18px;height:18px;border-radius:50%;background:#0d6efd;display:inline-flex;align-items:center;justify-content:center;color:white;font-size:10px">✓</span>
                        @endif
                    </div>
                    <div class="fw-bold" style="font-size:13px">{{ $opt['label'] }}</div>
                    <div class="text-muted" style="font-size:11px">{{ $opt['desc'] }}</div>
                </label>
            </div>
            @endforeach
        </div>
    </div>
</div>
</form>

{{-- ── NUTRITION CART SUMMARY ───────────────────────────────────────────── --}}
@if(array_sum(array_column(session('keranjang',[]),'qty')) > 0)
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0!important">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span style="font-size:18px">🌿</span>
        <h6 class="fw-bold mb-0">Nutrisi Keranjangmu Saat Ini</h6>
    </div>
    <div class="row g-3">
        @foreach([['Kalori','kalori','kal',2000,'#ef4444'],['Protein','protein','g',50,'#2563eb'],['Karbo','karbohidrat','g',300,'#d97706'],['Lemak','lemak','g',65,'#7c3aed']] as [$label,$key,$unit,$max,$col])
        @php $val = $nutKeranjang[$key]; $pct = min(round($val/$max*100),100); @endphp
        <div class="col-6 col-md-3">
            <div class="fw-bold" style="font-size:13px">{{ $label }}</div>
            <div class="d-flex justify-content-between mb-1">
                <small style="font-weight:800;color:{{ $col }}">{{ $val }}{{ $unit }}</small>
                <small class="text-muted">{{ $pct }}% AKG</small>
            </div>
            <div class="nut-bar-track"><div class="nut-bar-fill" style="width:{{ $pct }}%;background:{{ $col }}"></div></div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ── PRODUCT GRID ─────────────────────────────────────────────────────── --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="fw-bold text-muted">{{ $produk->total() }} produk ditemukan</span>
    <a href="{{ route('keranjang') }}" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark">
        <i class="bi bi-cart3 me-1"></i>Keranjang ({{ array_sum(array_column(session('keranjang',[]),'qty')) }})
    </a>
</div>

@if($produk->isEmpty())
<div class="text-center py-5">
    <div style="font-size:64px">🔍</div>
    <h5 class="fw-bold mt-3">Produk tidak ditemukan</h5>
    <p class="text-muted">Coba ubah kombinasi filter</p>
    <a href="/produk" class="btn btn-primary rounded-pill">Reset Filter</a>
</div>
@else
<div class="row g-4">
    @foreach($produk as $p)
    <div class="col-6 col-md-4 col-lg-3">
        <div class="product-card h-100">
            <a href="/produk/{{ $p->id }}" class="text-decoration-none">
                <div class="img-wrap">
                    <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}"
                         onerror="this.src='https://via.placeholder.com/300x200?text=🍿'">
                    @if($p->stok <= 5 && $p->stok > 0)
                        <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark">Sisa {{ $p->stok }}</span>
                    @elseif($p->stok == 0)
                        <div class="position-absolute inset-0 d-flex align-items-center justify-content-center"
                             style="background:rgba(0,0,0,0.5);inset:0;position:absolute">
                            <span class="badge bg-dark fs-6">Habis</span>
                        </div>
                    @endif
                </div>
            </a>
            <div class="p-3">
                <div class="d-flex gap-1 flex-wrap mb-2">
                    @foreach($p->diet_badges as $badge)
                        <span class="badge bg-{{ $badge['color'] }}" style="font-size:10px">{{ $badge['icon'] }} {{ $badge['label'] }}</span>
                    @endforeach
                    <span class="badge" style="background:#e2e8f0;color:#475569;font-size:10px">{{ $p->kategori }}</span>
                </div>
                <a href="/produk/{{ $p->id }}" class="text-decoration-none">
                    <div class="fw-bold text-dark" style="font-size:14px;margin-bottom:2px">{{ $p->nama }}</div>
                </a>
                <div class="d-flex gap-2 align-items-center mb-1" style="font-size:12px;color:#64748b">
                    <span>🔥 {{ $p->kalori }} kal</span>
                    <span>💪 {{ $p->protein }}g</span>
                </div>
                <div class="fw-bold mb-3" style="color:#F97316;font-size:16px">Rp {{ number_format($p->harga) }}</div>
                @if($p->stok > 0)
                <form method="POST" action="/keranjang/{{ $p->id }}">
                    @csrf
                    <input type="hidden" name="qty" value="1">
                    <button class="btn btn-outline-primary btn-sm w-100 fw-bold rounded-3">
                        <i class="bi bi-cart-plus me-1"></i>Tambah ke Keranjang
                    </button>
                </form>
                @else
                <button class="btn btn-secondary btn-sm w-100 fw-bold rounded-3" disabled>Stok Habis</button>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-4 d-flex justify-content-center">{{ $produk->links() }}</div>
@endif
@endsection

@push('scripts')
<script>
// Auto-submit diet checkboxes
document.querySelectorAll('.diet-check').forEach(cb => {
    cb.addEventListener('change', () => document.getElementById('filterForm').submit());
});
// Toggle selected style
document.querySelectorAll('.diet-filter-card').forEach(card => {
    card.addEventListener('click', function() {
        const cb = this.querySelector('.diet-check');
        this.classList.toggle('selected', cb.checked);
    });
});
</script>
@endpush