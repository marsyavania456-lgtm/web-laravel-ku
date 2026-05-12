<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // ─── KERANJANG ───────────────────────────────────────────────────────────

    public function keranjang()
    {
        $keranjang = session('keranjang', []);
        $items     = $this->enrichCart($keranjang);
        $setting   = Setting::get();
        $subtotal  = collect($items)->sum('subtotal');
        $total     = $subtotal + $setting->biaya_layanan + $setting->ongkos_kirim;
        $nutrisi   = $this->calcNutrition($keranjang);
        return view('keranjang.index', compact('items','subtotal','total','setting','nutrisi'));
    }

    public function tambahKeranjang(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $qty    = max(1, (int)$request->qty);

        if ($produk->stok < $qty) {
            return back()->with('error', '⚠️ Stok tidak mencukupi!');
        }

        $keranjang = session('keranjang', []);
        if (isset($keranjang[$id])) {
            $keranjang[$id]['qty'] += $qty;
        } else {
            $keranjang[$id] = ['qty' => $qty];
        }
        // Cek stok maksimal
        if ($keranjang[$id]['qty'] > $produk->stok) {
            $keranjang[$id]['qty'] = $produk->stok;
        }
        session(['keranjang' => $keranjang]);
        return back()->with('success', '🛒 ' . $produk->nama . ' ditambahkan ke keranjang!');
    }

    public function updateKeranjang(Request $request, $id)
    {
        $keranjang = session('keranjang', []);
        $qty       = (int)$request->qty;

        if ($qty <= 0) {
            unset($keranjang[$id]);
        } else {
            $produk = Produk::find($id);
            $keranjang[$id]['qty'] = min($qty, $produk->stok ?? $qty);
        }
        session(['keranjang' => $keranjang]);
        return redirect('/keranjang');
    }

    public function hapusKeranjang($id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);
        return redirect('/keranjang')->with('success', 'Item dihapus dari keranjang.');
    }

    // ─── CHECKOUT ────────────────────────────────────────────────────────────

    public function checkout()
    {
        $keranjang = session('keranjang', []);
        if (empty($keranjang)) return redirect('/produk')->with('error', 'Keranjang kosong!');

        $items    = $this->enrichCart($keranjang);
        $setting  = Setting::get();
        $subtotal = collect($items)->sum('subtotal');
        $total    = $subtotal + $setting->biaya_layanan + $setting->ongkos_kirim;
        $nutrisi  = $this->calcNutrition($keranjang);

        return view('transaksi.checkout', compact('items','subtotal','total','setting','nutrisi'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|max:100',
            'alamat_kirim'  => 'required|max:500',
            'metode_bayar'  => 'required|in:COD,Transfer',
            'catatan'       => 'nullable|max:300',
        ]);

        $keranjang = session('keranjang', []);
        if (empty($keranjang)) return redirect('/produk')->with('error', 'Keranjang kosong!');

        $setting  = Setting::get();
        $items    = $this->enrichCart($keranjang);
        $subtotal = collect($items)->sum('subtotal');
        $total    = $subtotal + $setting->biaya_layanan + $setting->ongkos_kirim;

        DB::transaction(function () use ($request, $items, $total, $keranjang) {
            $transaksi = Transaksi::create([
                'user_id'       => auth()->id(),
                'kode'          => Transaksi::generateKode(),
                'total'         => $total,
                'status'        => 'pending',
                'metode_bayar'  => $request->metode_bayar,
                'nama_penerima' => $request->nama_penerima,
                'alamat_kirim'  => $request->alamat_kirim,
                'catatan'       => $request->catatan,
            ]);

            foreach ($items as $item) {
                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $item['produk']->id,
                    'qty'          => $item['qty'],
                    'harga'        => $item['produk']->harga,
                    'subtotal'     => $item['subtotal'],
                ]);
                // Kurangi stok
                $item['produk']->decrement('stok', $item['qty']);
            }

            session(['keranjang' => [], 'transaksi_id' => $transaksi->id]);
        });

        return redirect('/transaksi/sukses')->with('success', '🎉 Pesanan berhasil dibuat!');
    }

    public function sukses()
    {
        $transaksiId = session('transaksi_id');
        if (!$transaksiId) return redirect('/produk');

        $transaksi = Transaksi::with('details.produk')->findOrFail($transaksiId);
        return view('transaksi.sukses', compact('transaksi'));
    }

    // ─── RIWAYAT USER ────────────────────────────────────────────────────────

    public function riwayat()
    {
        $transaksis = Transaksi::with('details.produk')
            ->where('user_id', auth()->id())
            ->latest()->paginate(10);
        return view('transaksi.riwayat', compact('transaksis'));
    }

    public function detail($id)
    {
        $transaksi = Transaksi::with('details.produk')
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        return view('transaksi.detail', compact('transaksi'));
    }

    public function struk($id)
    {
        $transaksi = Transaksi::with('details.produk','user')->findOrFail($id);
        // Hanya pemilik atau admin
        if (auth()->id() !== $transaksi->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('transaksi.struk', compact('transaksi'));
    }

    // ─── ADMIN ───────────────────────────────────────────────────────────────

    public function adminIndex(Request $request)
    {
        $query = Transaksi::with('user')->latest();

        if ($request->filled('status'))  $query->where('status', $request->status);
        if ($request->filled('tanggal')) $query->whereDate('created_at', $request->tanggal);
        if ($request->filled('search'))
            $query->where('kode', 'like', '%'.$request->search.'%')
                  ->orWhereHas('user', fn($q) => $q->where('name','like','%'.$request->search.'%'));

        $transaksis = $query->paginate(15)->withQueryString();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function adminDetail($id)
    {
        $transaksi = Transaksi::with('details.produk','user')->findOrFail($id);
        return view('admin.transaksi.detail', compact('transaksi'));
    }

    public function ubahStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,diproses,selesai,ditolak']);
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status'      => $request->status,
            'approved_at' => in_array($request->status, ['selesai','ditolak']) ? now() : null,
            'approved_by' => auth()->id(),
        ]);
        return back()->with('success', '✅ Status transaksi diupdate!');
    }

    // ─── HELPERS ─────────────────────────────────────────────────────────────

    private function enrichCart(array $keranjang): array
    {
        $items = [];
        foreach ($keranjang as $id => $data) {
            $produk = Produk::find($id);
            if ($produk) {
                $items[] = [
                    'produk'   => $produk,
                    'qty'      => $data['qty'],
                    'subtotal' => $produk->harga * $data['qty'],
                ];
            }
        }
        return $items;
    }

    private function calcNutrition(array $keranjang): array
    {
        $total = ['kalori' => 0, 'protein' => 0, 'karbohidrat' => 0, 'lemak' => 0];
        foreach ($keranjang as $id => $data) {
            $p = Produk::find($id);
            if ($p) {
                $qty = $data['qty'];
                $total['kalori']      += $p->kalori      * $qty;
                $total['protein']     += $p->protein      * $qty;
                $total['karbohidrat'] += $p->karbohidrat  * $qty;
                $total['lemak']       += $p->lemak        * $qty;
            }
        }
        return $total;
    }
}