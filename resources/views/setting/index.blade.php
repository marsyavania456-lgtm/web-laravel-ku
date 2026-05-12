@extends('layouts.app')
@section('title','Setting Toko')
@section('page-title','⚙️ Setting Toko')
@section('content')
<div class="row g-4">
<div class="col-md-8">
<div class="card border-0 shadow-sm rounded-4 p-4">
<form method="POST" action="/setting">
@csrf
<h6 class="fw-bold mb-3">Informasi Toko</h6>
<div class="mb-3">
    <label class="fw-bold mb-1">Nama Toko</label>
    <input type="text" name="nama_toko" class="form-control" value="{{ old('nama_toko',$setting->nama_toko) }}" required>
</div>
<div class="mb-4">
    <label class="fw-bold mb-1">Tagline</label>
    <input type="text" name="tagline" class="form-control" value="{{ old('tagline',$setting->tagline) }}">
</div>
<h6 class="fw-bold mb-3">Biaya Transaksi</h6>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label class="fw-bold mb-1">Biaya Layanan (Rp)</label>
        <input type="number" name="biaya_layanan" class="form-control" value="{{ old('biaya_layanan',$setting->biaya_layanan) }}" min="0">
    </div>
    <div class="col-md-6">
        <label class="fw-bold mb-1">Ongkos Kirim (Rp)</label>
        <input type="number" name="ongkos_kirim" class="form-control" value="{{ old('ongkos_kirim',$setting->ongkos_kirim) }}" min="0">
    </div>
</div>
<h6 class="fw-bold mb-3">Info Rekening Transfer</h6>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="fw-bold mb-1">Nama Bank</label>
        <input type="text" name="nama_bank" class="form-control" value="{{ old('nama_bank',$setting->nama_bank) }}" placeholder="BCA, BNI, dll">
    </div>
    <div class="col-md-4">
        <label class="fw-bold mb-1">No. Rekening</label>
        <input type="text" name="no_rekening" class="form-control" value="{{ old('no_rekening',$setting->no_rekening) }}">
    </div>
    <div class="col-md-4">
        <label class="fw-bold mb-1">Nama Rekening</label>
        <input type="text" name="nama_rekening" class="form-control" value="{{ old('nama_rekening',$setting->nama_rekening) }}">
    </div>
</div>
<button type="submit" class="btn btn-primary fw-bold px-5 rounded-pill">Simpan Setting</button>
</form>
</div>
</div>
<div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 p-4" style="background:linear-gradient(135deg,#F97316,#EA580C)">
        <div class="text-white">
            <div style="font-size:32px;margin-bottom:8px">🍿</div>
            <h5 class="fw-bold">{{ $setting->nama_toko }}</h5>
            <p style="opacity:0.85;font-size:13px">{{ $setting->tagline }}</p>
            <hr style="border-color:rgba(255,255,255,0.3)">
            <div style="font-size:13px;opacity:0.9">
                <div>Biaya Layanan: <b>Rp {{ number_format($setting->biaya_layanan) }}</b></div>
                <div>Ongkos Kirim: <b>Rp {{ number_format($setting->ongkos_kirim) }}</b></div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
