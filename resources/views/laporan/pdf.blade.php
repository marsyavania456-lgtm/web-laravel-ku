<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan SnackJoy</title>
<style>
    body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; }
    .header { background: #F97316; color: white; padding: 16px 20px; margin-bottom: 20px; border-radius: 8px; }
    .header h1 { font-size: 22px; margin: 0 0 4px; }
    .header p  { margin: 0; font-size: 12px; opacity: 0.85; }
    .stats { display: flex; gap: 12px; margin-bottom: 20px; }
    .stat-box { flex: 1; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; text-align: center; }
    .stat-box .val { font-size: 20px; font-weight: 900; color: #F97316; }
    .stat-box .lbl { font-size: 11px; color: #64748b; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #1e293b; color: white; padding: 8px 10px; font-size: 11px; text-align: left; }
    td { padding: 7px 10px; border-bottom: 1px solid #f1f5f9; font-size: 11px; }
    tr:nth-child(even) td { background: #f8fafc; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: bold; }
    .badge-success { background: #dcfce7; color: #16a34a; }
    .badge-warning { background: #fef9c3; color: #ca8a04; }
    .badge-danger  { background: #fee2e2; color: #dc2626; }
    .badge-info    { background: #dbeafe; color: #2563eb; }
    .footer { margin-top: 20px; text-align: center; color: #94a3b8; font-size: 11px; }
</style>
</head>
<body>
<div class="header">
    <h1>🍿 SnackJoy — Laporan Transaksi</h1>
    <p>Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</p>
</div>
<div class="stats">
    <div class="stat-box"><div class="val">{{ $transaksis->count() }}</div><div class="lbl">Total Transaksi</div></div>
    <div class="stat-box"><div class="val">{{ $transaksis->where('status','selesai')->count() }}</div><div class="lbl">Selesai</div></div>
    <div class="stat-box"><div class="val">{{ $transaksis->where('status','pending')->count() }}</div><div class="lbl">Pending</div></div>
    <div class="stat-box"><div class="val">Rp {{ number_format($totalPendapatan) }}</div><div class="lbl">Total Pendapatan</div></div>
</div>
<table>
    <thead><tr><th>No</th><th>Kode</th><th>Pembeli</th><th>Item</th><th>Total</th><th>Metode</th><th>Status</th><th>Tanggal</th></tr></thead>
    <tbody>
    @foreach($transaksis as $i => $t)
    <tr>
        <td>{{ $i+1 }}</td>
        <td><b>{{ $t->kode }}</b></td>
        <td>{{ $t->user->name ?? '-' }}</td>
        <td>{{ $t->details->count() }} item</td>
        <td><b>Rp {{ number_format($t->total) }}</b></td>
        <td>{{ $t->metode_bayar }}</td>
        <td>
            @php $colors = ['selesai'=>'success','pending'=>'warning','diproses'=>'info','ditolak'=>'danger'] @endphp
            <span class="badge badge-{{ $colors[$t->status] ?? 'info' }}">{{ ucfirst($t->status) }}</span>
        </td>
        <td>{{ $t->created_at->format('d/m/Y') }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
<div class="footer">SnackJoy © {{ date('Y') }} — Cemilan Enak, Mood Jadi Naik!</div>
</body>
</html>