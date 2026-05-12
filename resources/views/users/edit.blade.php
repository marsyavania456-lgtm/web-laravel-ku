@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', '✏️ Edit User')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <form method="POST" action="/admin/users/{{ $data->id }}">
                @csrf
                @method('PUT') {{-- Wajib untuk proses update di Laravel --}}

                <div class="mb-3">
                    <label class="fw-bold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $data->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="fw-bold mb-1">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $data->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold mb-1">Role</label>
                        <select name="role" class="form-select">
                            <option value="user" {{ old('role', $data->role) == 'user' ? 'selected' : '' }}>👤 User</option>
                            <option value="admin" {{ old('role', $data->role) == 'admin' ? 'selected' : '' }}>👑 Admin</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold mb-1">No. Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $data->telepon) }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="fw-bold mb-1">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $data->alamat) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill">
                        <i class="bi bi-save me-1"></i>Update
                    </button>
                    <a href="/admin/users" class="btn btn-outline-secondary rounded-pill fw-bold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection