@extends('layouts.app')
@section('title','Data User')
@section('page-title','👥 Data User')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Cari nama / email..." value="{{ request('search') }}" style="width:250px">
        <button class="btn btn-primary fw-bold">Cari</button>
    </form>
    <a href="/admin/users/create" class="btn btn-success fw-bold rounded-pill"><i class="bi bi-person-plus me-1"></i>Tambah User</a>
</div>
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark"><tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Telepon</th><th>Bergabung</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($data as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#0d6efd,#0a58ca);display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:14px;flex-shrink:0">
                            {{ strtoupper(substr($d->name,0,1)) }}
                        </div>
                        <div class="fw-bold">{{ $d->name }}</div>
                    </div>
                </td>
                <td class="text-muted">{{ $d->email }}</td>
                <td>
                    @if($d->role==='admin')
                        <span class="badge bg-danger fw-bold">👑 Admin</span>
                    @else
                        <span class="badge bg-primary fw-bold">👤 User</span>
                    @endif
                </td>
                <td class="text-muted">{{ $d->telepon ?? '-' }}</td>
                <td><small class="text-muted">{{ $d->created_at->format('d M Y') }}</small></td>
                <td>
                    <a href="/admin/users/{{ $d->id }}/edit" class="btn btn-sm btn-warning rounded-pill fw-bold me-1">Edit</a>
                    <a href="/admin/users/{{ $d->id }}/reset" class="btn btn-sm btn-info rounded-pill fw-bold me-1 text-white"
                       onclick="return confirm('Reset password ke snackjoy123?')">Reset PW</a>
                    @if($d->id !== auth()->id())
                    <a href="/admin/users/{{ $d->id }}/hapus" class="btn btn-sm btn-danger rounded-pill fw-bold"
                       onclick="return confirm('Hapus user ini?')">Hapus</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada user</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex justify-content-center p-3">{{ $data->links() }}</div>
</div>
@endsection