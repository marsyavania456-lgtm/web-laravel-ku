@extends('layouts.app')
@section('title','Admin Panel')
@section('page-title','👑 Admin Panel')
@section('page-subtitle','Pusat kendali SnackJoy')
@section('content')
<div class="row g-4">
    @foreach([
        ['/admin/produk','📦','Kelola Produk','CRUD produk snack','primary'],
        ['/admin/transaksi','🛒','Semua Transaksi','Approve & ubah status','warning'],
        ['/laporan','📊','Laporan','Export PDF & Excel','success'],
        ['/admin/users','👥','Data User','CRUD member & admin','info'],
        ['/setting','⚙️','Setting Toko','Biaya & info toko','secondary'],
    ] as [$url,$icon,$title,$desc,$color])
    <div class="col-md-4 col-lg-3">
        <a href="{{ $url }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100"
                 onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform=''"
                 style="transition:transform 0.2s">
                <div style="font-size:48px;margin-bottom:12px">{{ $icon }}</div>
                <h5 class="fw-bold">{{ $title }}</h5>
                <p class="text-muted small mb-3">{{ $desc }}</p>
                <span class="btn btn-{{ $color }} btn-sm rounded-pill fw-bold">Buka →</span>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endsection