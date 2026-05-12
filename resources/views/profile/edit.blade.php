@extends('layouts.app')
@section('title','Profile')
@section('page-title','👤 Profile Saya')
@section('content')
<div class="row g-4">
<div class="col-md-7">
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h6 class="fw-bold mb-3">Informasi Akun</h6>
        <form method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PATCH')
        <div class="mb-3">
            <label class="fw-bold mb-1">Nama Lengkap</label>
            <input type="text" name="name" class="form-control @error('name')is-invalid@enderror" value="{{ old('name', auth()->user()->name) }}">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="fw-bold mb-1">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}">
        </div>
        <div class="mb-3">
            <label class="fw-bold mb-1">No. Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ old('telepon', auth()->user()->telepon) }}" placeholder="+62...">
        </div>
        <div class="mb-4">
            <label class="fw-bold mb-1">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat pengiriman default...">{{ old('alamat', auth()->user()->alamat) }}</textarea>
        </div>
        <button class="btn btn-primary fw-bold px-4 rounded-pill">Simpan Profile</button>
        </form>
    </div>
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h6 class="fw-bold mb-3">🔑 Ganti Password</h6>
        <form method="POST" action="{{ route('password.update') }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="fw-bold mb-1">Password Lama</label>
            <input type="password" name="current_password" class="form-control @error('current_password')is-invalid@enderror">
            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="fw-bold mb-1">Password Baru</label>
            <input type="password" name="password" class="form-control @error('password')is-invalid@enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="fw-bold mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
        <button class="btn btn-warning fw-bold px-4 rounded-pill">Update Password</button>
        </form>
    </div>
</div>
<div class="col-md-5">
    <div class="card border-0 shadow-sm rounded-4 p-4" style="background:linear-gradient(135deg,#0d6efd,#0a58ca)">
        <div class="text-white text-center py-2">
            <div style="width:70px;height:70px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:900;margin:0 auto 12px">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ auth()->user()->name }}</h5>
            <div style="opacity:0.75;font-size:13px">{{ auth()->user()->email }}</div>
            <div class="mt-2">
                @if(auth()->user()->role==='admin')
                <span class="badge bg-danger">👑 Admin</span>
                @else
                <span class="badge bg-light text-dark">👤 User</span>
                @endif
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,0.25)">
        <div class="text-white" style="font-size:13px">
            <div class="mb-2"><i class="bi bi-telephone me-2"></i>{{ auth()->user()->telepon ?? 'Belum diisi' }}</div>
            <div><i class="bi bi-geo-alt me-2"></i>{{ auth()->user()->alamat ?? 'Belum diisi' }}</div>
        </div>
    </div>
</div>
</div>
@endsection
