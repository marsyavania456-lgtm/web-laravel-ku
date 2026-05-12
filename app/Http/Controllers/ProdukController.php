<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    const KATEGORIS = ['Keripik', 'Coklat', 'Minuman', 'Kacang', 'Lainnya'];
    const DIET_OPTIONS = [
        'low-calorie'  => ['label' => 'Low Calorie',  'icon' => '🔥', 'desc' => '< 100 kal/sajian'],
        'gluten-free'  => ['label' => 'Gluten-Free',  'icon' => '🌾', 'desc' => 'Bebas gluten'],
        'high-protein' => ['label' => 'High Protein', 'icon' => '💪', 'desc' => '≥ 5g protein'],
        'vegan'        => ['label' => 'Vegan',         'icon' => '🌿', 'desc' => 'Tanpa produk hewani'],
    ];

    public function index(Request $request)
    {
        $query = Produk::query()->where('aktif', true);

        // Search
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }
        // Kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        // Diet Smart Filter
        if ($request->filled('diet')) {
            foreach ((array)$request->diet as $diet) {
                if ($diet === 'low-calorie')  $query->where('kalori', '<', 100);
                if ($diet === 'high-protein') $query->where('protein', '>=', 5);
                if ($diet === 'gluten-free')  $query->whereJsonContains('diet_tags', 'gluten-free');
                if ($diet === 'vegan')        $query->whereJsonContains('diet_tags', 'vegan');
            }
        }
        // Sort
        if ($request->filled('sort')) {
            match($request->sort) {
                'harga-asc'  => $query->orderBy('harga'),
                'harga-desc' => $query->orderByDesc('harga'),
                'terbaru'    => $query->latest(),
                default      => $query->orderBy('nama'),
            };
        } else {
            $query->orderBy('nama');
        }

        $produk    = $query->paginate(12)->withQueryString();
        $kategoris = self::KATEGORIS;
        $dietOptions = self::DIET_OPTIONS;

        // Keranjang untuk Nutrisi Real-Time
        $keranjang    = session('keranjang', []);
        $nutKeranjang = $this->calcNutritionCart($keranjang);

        return view('produk.index', compact('produk','kategoris','dietOptions','nutKeranjang'));
    }

    public function show($id)
    {
        $produk      = Produk::where('aktif', true)->findOrFail($id);
        $keranjang   = session('keranjang', []);
        $nutKeranjang = $this->calcNutritionCart($keranjang);
        $related     = Produk::where('kategori', $produk->kategori)
                        ->where('id', '!=', $id)->where('aktif', true)->take(4)->get();
        $dietOptions = self::DIET_OPTIONS;
        return view('produk.show', compact('produk','nutKeranjang','related','dietOptions'));
    }

    // ADMIN ONLY
    public function adminIndex()
    {
        $produk = Produk::latest()->paginate(15);
        $kategoris = self::KATEGORIS;
        return view('admin.produk.index', compact('produk','kategoris'));
    }

    public function create()
    {
        $kategoris   = self::KATEGORIS;
        $dietOptions = self::DIET_OPTIONS;
        return view('admin.produk.create', compact('kategoris','dietOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|max:150',
            'kategori'    => 'required|in:' . implode(',', self::KATEGORIS),
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'kalori'      => 'required|integer|min:0',
            'protein'     => 'required|numeric|min:0',
            'karbohidrat' => 'required|numeric|min:0',
            'lemak'       => 'required|numeric|min:0',
            'serat'       => 'nullable|numeric|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi'   => 'nullable|max:1000',
        ]);

        $data = $request->only([
            'nama','deskripsi','kategori','harga','stok',
            'kalori','protein','karbohidrat','lemak','serat'
        ]);
        $data['diet_tags'] = $request->diet_tags ?? [];
        $data['aktif']     = $request->has('aktif');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);
        return redirect('/admin/produk')->with('success', '✅ Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk      = Produk::findOrFail($id);
        $kategoris   = self::KATEGORIS;
        $dietOptions = self::DIET_OPTIONS;
        return view('admin.produk.edit', compact('produk','kategoris','dietOptions'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama'        => 'required|max:150',
            'kategori'    => 'required|in:' . implode(',', self::KATEGORIS),
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'kalori'      => 'required|integer|min:0',
            'protein'     => 'required|numeric|min:0',
            'karbohidrat' => 'required|numeric|min:0',
            'lemak'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'nama','deskripsi','kategori','harga','stok',
            'kalori','protein','karbohidrat','lemak','serat'
        ]);
        $data['diet_tags'] = $request->diet_tags ?? [];
        $data['aktif']     = $request->has('aktif');

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) Storage::disk('public')->delete($produk->gambar);
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);
        return redirect('/admin/produk')->with('success', '✅ Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->gambar) Storage::disk('public')->delete($produk->gambar);
        $produk->delete();
        return redirect('/admin/produk')->with('success', '🗑️ Produk berhasil dihapus!');
    }

    private function calcNutritionCart(array $keranjang): array
    {
        $total = ['kalori' => 0, 'protein' => 0, 'karbohidrat' => 0, 'lemak' => 0];
        foreach ($keranjang as $id => $item) {
            $p = Produk::find($id);
            if ($p) {
                $qty = $item['qty'];
                $total['kalori']      += $p->kalori      * $qty;
                $total['protein']     += $p->protein      * $qty;
                $total['karbohidrat'] += $p->karbohidrat  * $qty;
                $total['lemak']       += $p->lemak        * $qty;
            }
        }
        return $total;
    }
}