{{-- SAVE AS: resources/views/admin/produk/index.blade.php --}}
@extends('layouts.app')
@section('title','Kelola Produk')
@section('page-title','📦 Kelola Produk')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}" style="width:220px">
        <select name="kategori" class="form-select" style="width:150px" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $k)<option value="{{ $k }}" {{ request('kategori')==$k?'selected':'' }}>{{ $k }}</option>@endforeach
        </select>
        <button class="btn btn-primary fw-bold">Cari</button>
    </form>
    <a href="/admin/produk/create" class="btn btn-success fw-bold rounded-pill"><i class="bi bi-plus-circle me-1"></i>Tambah Produk</a>
</div>
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark"><tr>
                <th width="60">Foto</th><th>Nama Produk</th><th>Kategori</th>
                <th>Harga</th><th>Stok</th><th>Nutrisi</th><th>Status</th><th width="130">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($produk as $p)
            <tr>
                <td><img src="{{ $p->gambar_url }}" style="width:50px;height:50px;object-fit:cover;border-radius:10px"
                         onerror="this.src='https://via.placeholder.com/50?text=🍿'"></td>
                <td>
                    <div class="fw-bold">{{ $p->nama }}</div>
                    <div class="d-flex gap-1 mt-1">
                        @foreach($p->diet_badges as $b)
                            <span class="badge bg-{{ $b['color'] }}" style="font-size:9px">{{ $b['icon'] }}</span>
                        @endforeach
                    </div>
                </td>
                <td><span class="badge bg-primary">{{ $p->kategori }}</span></td>
                <td class="fw-bold" style="color:#F97316">Rp {{ number_format($p->harga) }}</td>
                <td><span class="badge {{ $p->stok > 10 ? 'bg-success' : ($p->stok > 0 ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $p->stok }}</span></td>
                <td style="font-size:11px;color:#64748b">🔥{{ $p->kalori }}kal 💪{{ $p->protein }}g</td>
                <td>
                    @if($p->aktif)<span class="badge bg-success">Aktif</span>
                    @else<span class="badge bg-secondary">Nonaktif</span>@endif
                </td>
                <td>
                    <a href="/admin/produk/{{ $p->id }}/edit" class="btn btn-sm btn-warning rounded-pill me-1 fw-bold">Edit</a>
                    <a href="/admin/produk/{{ $p->id }}/hapus" class="btn btn-sm btn-danger rounded-pill fw-bold"
                       onclick="return confirm('Hapus produk ini?')">Del</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada produk</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex justify-content-center p-3">{{ $produk->links() }}</div>
</div>
@endsection