<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('user','details.produk')->latest();

        if ($request->filled('tanggal_dari'))
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        if ($request->filled('tanggal_sampai'))
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        if ($request->filled('status'))
            $query->where('status', $request->status);
        if ($request->filled('metode'))
            $query->where('metode_bayar', $request->metode);

        $transaksis       = $query->paginate(15)->withQueryString();
        $totalPendapatan  = (clone $query->getQuery())->where('status','selesai')->sum('total');
        $totalTransaksi   = $transaksis->total();
        $totalSelesai     = Transaksi::where('status','selesai')->count();
        $totalPending     = Transaksi::where('status','pending')->count();

        return view('laporan.index', compact(
            'transaksis','totalPendapatan','totalTransaksi','totalSelesai','totalPending'
        ));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new LaporanExport($request->all()),
            'laporan-snackjoy-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $query = Transaksi::with('user','details.produk')->latest();

        if ($request->filled('tanggal_dari'))
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        if ($request->filled('tanggal_sampai'))
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        if ($request->filled('status'))
            $query->where('status', $request->status);

        $transaksis      = $query->get();
        $totalPendapatan = $transaksis->where('status','selesai')->sum('total');

        $pdf = Pdf::loadView('laporan.pdf', compact('transaksis','totalPendapatan'))
                  ->setPaper('A4', 'landscape');

        return $pdf->download('laporan-snackjoy-' . now()->format('Y-m-d') . '.pdf');
    }
}