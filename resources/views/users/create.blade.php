@extends('layouts.app')
@section('title','Tambah User')
@section('page-title','➕ Tambah User Baru')
@section('content')
<div class="row justify-content-center">
<div class="col-md-7">
<div class="card border-0 shadow-sm rounded-4 p-4">
<form method="POST" action="/admin/users">
@csrf
<div class="mb-3">
    <label class="fw-bold mb-1">Nama Lengkap <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name')is-invalid@enderror" value="{{ old('name') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="fw-bold mb-1">Email <span class="text-danger">*</span></label>
    <input type="email" name="email" class="form-control @error('email')is-invalid@enderror" value="{{ old('email') }}" required>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="fw-bold mb-1">Role <span class="text-danger">*</span></label>
        <select name="role" class="form-select @error('role')is-invalid@enderror">
            <option value="user" {{ old('role')=='user'?'selected':'' }}>👤 User</option>
            <option value="admin" {{ old('role')=='admin'?'selected':'' }}>👑 Admin</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="fw-bold mb-1">No. Telepon</label>
        <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" placeholder="+62...">
    </div>
</div>
<div class="mb-3">
    <label class="fw-bold mb-1">Alamat</label>
    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap...">{{ old('alamat') }}</textarea>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label class="fw-bold mb-1">Password <span class="text-danger">*</span></label>
        <input type="password" name="password" class="form-control @error('password')is-invalid@enderror" required>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="fw-bold mb-1">Konfirmasi Password <span class="text-danger">*</span></label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-success fw-bold px-4 rounded-pill"><i class="bi bi-person-plus me-1"></i>Simpan</button>
    <a href="/admin/users" class="btn btn-outline-secondary rounded-pill fw-bold">Batal</a>
</div>
</form>
</div>
</div>
</div>
@endsection
