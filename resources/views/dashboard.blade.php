@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', '📊 Dashboard')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name . ' (' . ucfirst(auth()->user()->role) . ')')

@section('content')
<div class="row g-4 mb-4">
    {{-- Stat Cards --}}
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="icon" style="background:#eff6ff"><span>📦</span></div>
                <span class="badge bg-primary">Aktif</span>
            </div>
            <div class="value">{{ $totalProduk }}</div>
            <div class="label">Total Produk</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="icon" style="background:#f0fdf4"><span>👥</span></div>
                <span class="badge bg-success">Member</span>
            </div>
            <div class="value">{{ $totalUser }}</div>
            <div class="label">Total User</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="icon" style="background:#fff7ed"><span>🛒</span></div>
                <span class="badge bg-warning text-dark">{{ $transaksiPending }} pending</span>
            </div>
            <div class="value">{{ $totalTransaksi }}</div>
            <div class="label">Total Transaksi</div>
        </div>
    </div>
    @if(auth()->user()->role === 'admin')
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="icon" style="background:#fef2f2"><span>💰</span></div>
                <span class="badge bg-danger">Hari ini</span>
            </div>
            <div class="value" style="font-size:20px">Rp {{ number_format($pendapatanHariIni) }}</div>
            <div class="label">Pendapatan Hari Ini</div>
        </div>
    </div>
    @endif
</div>

@if(auth()->user()->role === 'admin')
<div class="row g-4 mb-4">
    {{-- Chart --}}
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3">📈 Grafik Transaksi 7 Hari Terakhir</h6>
            <canvas id="chartTransaksi" height="90"></canvas>
        </div>
    </div>
    {{-- Pendapatan Bulan Ini --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100"
             style="background:linear-gradient(135deg,#F97316,#EA580C)">
            <div class="text-white">
                <div style="font-size:14px;opacity:0.8;margin-bottom:8px">💰 Pendapatan Bulan Ini</div>
                <div style="font-size:28px;font-weight:900">Rp {{ number_format($pendapatanBulanIni) }}</div>
                <hr style="border-color:rgba(255,255,255,0.3)">
                <div style="font-size:13px;opacity:0.85">Total transaksi selesai bulan {{ now()->format('F Y') }}</div>
            </div>
            <div class="mt-auto pt-3">
                <a href="{{ url('/laporan') }}" class="btn btn-light btn-sm fw-bold rounded-pill">
                    Lihat Laporan →
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Produk Terlaris --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3">🏆 Produk Terlaris</h6>
            @forelse($produkTerlaris as $p)
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:44px;height:44px;border-radius:10px;overflow:hidden;flex-shrink:0">
                    <img src="{{ $p->gambar_url }}" style="width:100%;height:100%;object-fit:cover"
                         onerror="this.src='https://via.placeholder.com/44x44?text=🍿'"/>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold" style="font-size:13px">{{ $p->nama }}</div>
                    <div class="text-muted" style="font-size:12px">{{ $p->kategori }}</div>
                </div>
                <span class="badge bg-primary">{{ (int)$p->terjual }}x terjual</span>
            </div>
            @empty
            <div class="text-muted text-center py-3">Belum ada data</div>
            @endforelse
        </div>
    </div>
    {{-- Transaksi Terbaru --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">🧾 Transaksi Terbaru</h6>
                <a href="{{ url('/admin/transaksi') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light"><tr>
                        <th>Kode</th><th>Pembeli</th><th>Total</th><th>Status</th>
                    </tr></thead>
                    <tbody>
                    @forelse($transaksiTerbaru as $t)
                    <tr>
                        <td><small class="fw-bold text-primary">{{ $t->kode }}</small></td>
                        <td><small>{{ $t->user->name ?? '-' }}</small></td>
                        <td><small class="fw-bold">Rp {{ number_format($t->total) }}</small></td>
                        <td>{!! $t->status_badge !!}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@else
{{-- USER: Shortcut cards --}}
<div class="row g-4">
    <div class="col-md-4">
        <a href="{{ route('produk.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center" style="transition:transform 0.2s" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
                <div style="font-size:48px;margin-bottom:12px">🍿</div>
                <h5 class="fw-bold">Belanja Snack</h5>
                <p class="text-muted small">Temukan cemilan favoritmu</p>
                <span class="btn btn-primary btn-sm rounded-pill">Lihat Katalog →</span>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('keranjang') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center" style="transition:transform 0.2s" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
                <div style="font-size:48px;margin-bottom:12px">🛒</div>
                <h5 class="fw-bold">Keranjang</h5>
                @php $cnt = collect(session('keranjang',[])) ->sum('qty') @endphp
                <p class="text-muted small">{{ $cnt > 0 ? $cnt . ' item di keranjang' : 'Keranjang kosong' }}</p>
                <span class="btn btn-warning btn-sm rounded-pill text-dark fw-bold">Lihat Keranjang →</span>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('transaksi.riwayat') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center" style="transition:transform 0.2s" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
                <div style="font-size:48px;margin-bottom:12px">📦</div>
                <h5 class="fw-bold">Pesananku</h5>
                <p class="text-muted small">Lacak status pesananmu</p>
                <span class="btn btn-success btn-sm rounded-pill">Riwayat Pesanan →</span>
            </div>
        </a>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if(auth()->user()->role === 'admin')
<script>
const chartData = @json($chartData);
new Chart(document.getElementById('chartTransaksi'), {
    type: 'bar',
    data: {
        labels: chartData.map(d => d.tanggal),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: chartData.map(d => d.total),
            backgroundColor: 'rgba(13,110,253,0.7)',
            borderRadius: 8,
        }, {
            label: 'Jumlah Transaksi',
            data: chartData.map(d => d.count * 10000),
            backgroundColor: 'rgba(249,115,22,0.5)',
            borderRadius: 8,
            type: 'line',
            yAxisID: 'y1',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: {
            y:  { ticks: { callback: v => 'Rp' + (v/1000) + 'k' } },
            y1: { position: 'right', display: false },
        }
    }
});
</script>
@endif
@endpush