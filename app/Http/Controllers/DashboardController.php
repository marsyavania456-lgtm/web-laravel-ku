<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $totalProduk     = Produk::where('aktif', true)->count();
        $totalUser       = User::where('role', 'user')->count();
        $totalTransaksi  = Transaksi::count();
        $transaksiPending = Transaksi::where('status', 'pending')->count();

        $pendapatanHariIni = Transaksi::where('status', 'selesai')
            ->whereDate('updated_at', $today)->sum('total');

        $pendapatanBulanIni = Transaksi::where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('total');

        // Chart data: transaksi 7 hari terakhir
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData[] = [
                'tanggal' => $date->format('d/m'),
                'total'   => Transaksi::where('status', 'selesai')
                    ->whereDate('updated_at', $date)->sum('total'),
                'count'   => Transaksi::whereDate('created_at', $date)->count(),
            ];
        }

        // Produk terlaris
        $produkTerlaris = Produk::withCount(['transaksiDetails as terjual' => function ($q) {
            $q->selectRaw('sum(qty)');
        }])->orderByDesc('terjual')->take(5)->get();

        $transaksiTerbaru = Transaksi::with('user')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalProduk', 'totalUser', 'totalTransaksi', 'transaksiPending',
            'pendapatanHariIni', 'pendapatanBulanIni',
            'chartData', 'produkTerlaris', 'transaksiTerbaru'
        ));
    }
}