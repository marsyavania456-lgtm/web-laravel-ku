<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan {{ $transaksi->kode }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Courier New', monospace; background: #f5f5f5; }
        .struk { max-width: 380px; margin: 20px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .struk-header { background: linear-gradient(135deg, #F97316, #EA580C); color: #fff; padding: 20px; text-align: center; }
        .struk-body { padding: 20px; }
        .divider { border-top: 2px dashed #e2e8f0; margin: 12px 0; }
        .row-info { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 13px; }
        .qr-section { text-align: center; padding: 16px 0; }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .struk { box-shadow: none; margin: 0; max-width: 100%; border-radius: 0; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="no-print text-center py-3">
    <a href="/transaksi/riwayat" class="btn btn-sm btn-outline-secondary me-2">← Kembali</a>
    <button onclick="window.print()" class="btn btn-sm btn-primary">🖨️ Cetak</button>
</div>

<div class="struk">
    <div class="struk-header">
        <div style="font-size:28px;font-weight:900;letter-spacing:-0.5px">🍿 SnackJoy</div>
        <div style="font-size:12px;opacity:0.85">Cemilan Enak, Mood Jadi Naik!</div>
    </div>

    {{-- QR Code --}}
    <div class="qr-section border-bottom">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode('SnackJoy|'.$transaksi->kode.'|'.$transaksi->user->name.'|Rp'.number_format($transaksi->total)) }}"
             alt="QR Code" style="width:120px;height:120px;border-radius:8px">
        <div style="font-size:11px;color:#94a3b8;margin-top:6px">Scan untuk verifikasi pesanan</div>
    </div>

    <div class="struk-body">
        <div style="font-size:11px;text-align:center;color:#94a3b8;margin-bottom:12px">BUKTI PESANAN</div>
        <div class="row-info"><span>Kode</span><b>{{ $transaksi->kode }}</b></div>
        <div class="row-info"><span>Tanggal</span><span>{{ $transaksi->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="row-info"><span>Pembeli</span><span>{{ $transaksi->user->name }}</span></div>
        <div class="row-info"><span>Metode</span><span>{{ $transaksi->metode_bayar }}</span></div>
        <div class="row-info"><span>Status</span><b style="color:{{ $transaksi->status === 'selesai' ? 'green' : 'orange' }}">{{ strtoupper($transaksi->status) }}</b></div>

        <div class="divider"></div>
        <div style="font-size:12px;font-weight:bold;margin-bottom:8px">DETAIL ITEM</div>
        @foreach($transaksi->details as $d)
        <div class="row-info">
            <span>{{ $d->produk->nama }}<br><small class="text-muted">{{ $d->qty }}x @ Rp {{ number_format($d->harga) }}</small></span>
            <span>Rp {{ number_format($d->subtotal) }}</span>
        </div>
        @endforeach

        <div class="divider"></div>
        <div class="row-info text-muted"><span>Subtotal</span><span>Rp {{ number_format($transaksi->total - 2000 - 15000) }}</span></div>
        <div class="row-info text-muted"><span>Biaya Layanan</span><span>Rp 2.000</span></div>
        <div class="row-info text-muted"><span>Ongkos Kirim</span><span>Rp 15.000</span></div>
        <div class="divider"></div>
        <div class="row-info" style="font-size:16px;font-weight:900">
            <span>TOTAL</span>
            <span style="color:#F97316">Rp {{ number_format($transaksi->total) }}</span>
        </div>

        @if($transaksi->alamat_kirim)
        <div class="divider"></div>
        <div style="font-size:12px;color:#64748b">
            <b>Kirim ke:</b><br>{{ $transaksi->nama_penerima }}<br>{{ $transaksi->alamat_kirim }}
        </div>
        @endif

        <div class="divider"></div>
        <div class="text-center" style="font-size:12px;color:#94a3b8">
            Terima kasih telah berbelanja di SnackJoy! 🙏<br>
            <b>www.snackjoy.id</b>
        </div>
    </div>
</div>
</body>
</html>