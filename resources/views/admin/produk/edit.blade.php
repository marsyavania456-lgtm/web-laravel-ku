@extends('layouts.app')
@section('title','Edit Produk')
@section('page-title','✏️ Edit Produk')
@section('content')
<form method="POST" action="/admin/produk/{{ $produk->id }}" enctype="multipart/form-data">
@csrf
<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h6 class="fw-bold mb-3">Informasi Produk</h6>
            <div class="mb-3">
                <label class="fw-bold mb-1">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control @error('nama')is-invalid@enderror" value="{{ old('nama',$produk->nama) }}" required>
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="fw-bold mb-1">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi',$produk->deskripsi) }}</textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="fw-bold mb-1">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select" required>
                        @foreach($kategoris as $k)<option value="{{ $k }}" {{ old('kategori',$produk->kategori)==$k?'selected':'' }}>{{ $k }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold mb-1">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga',$produk->harga) }}" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold mb-1">Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok',$produk->stok) }}" min="0">
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm rounded-4 p-4" style="background:#fff7ed">
            <h6 class="fw-bold mb-3">🥗 Informasi Nutrisi</h6>
            <div class="row g-3">
                @foreach([['Kalori (kal)','kalori'],['Protein (g)','protein'],['Karbohidrat (g)','karbohidrat'],['Lemak (g)','lemak'],['Serat (g)','serat']] as [$label,$name])
                <div class="col-md-4">
                    <label class="fw-bold mb-1" style="font-size:13px">{{ $label }}</label>
                    <input type="number" name="{{ $name }}" class="form-control" value="{{ old($name,$produk->$name) }}" min="0" step="0.1">
                </div>
                @endforeach
            </div>
            <div class="mt-3">
                <label class="fw-bold mb-2" style="font-size:13px">🏷️ Diet Tags</label>
                <div class="row g-2">
                    @foreach($dietOptions as $key => $opt)
                    <div class="col-6 col-md-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="diet_tags[]" value="{{ $key }}" id="dt_{{ $key }}"
                                   {{ in_array($key, old('diet_tags', $produk->diet_tags ?? [])) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="dt_{{ $key }}" style="font-size:13px">{{ $opt['icon'] }} {{ $opt['label'] }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
            <h6 class="fw-bold mb-3">📷 Foto Produk</h6>
            @if($produk->gambar)
            <img src="{{ $produk->gambar_url }}" id="img-preview" style="width:100%;border-radius:10px;margin-bottom:10px;max-height:180px;object-fit:cover">
            @else
            <img id="img-preview" src="" style="width:100%;border-radius:10px;margin-bottom:10px;display:none">
            @endif
            <div class="mb-2" style="border:2px dashed #e2e8f0;border-radius:10px;padding:14px;text-align:center;cursor:pointer" onclick="document.getElementById('gambar').click()">
                <i class="bi bi-cloud-upload" style="font-size:24px;color:#94a3b8"></i>
                <div class="text-muted" style="font-size:12px">Ganti foto (opsional)</div>
            </div>
            <input type="file" name="gambar" id="gambar" accept="image/*" class="d-none" onchange="previewImg(this)">
        </div>
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3">⚙️ Status</h6>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="aktif" id="aktif"
                       {{ old('aktif', $produk->aktif) ? 'checked' : '' }}>
                <label class="form-check-label fw-bold" for="aktif">Produk Aktif</label>
            </div>
        </div>
    </div>
</div>
<div class="d-flex gap-3 mt-3">
    <button type="submit" class="btn btn-primary fw-bold px-5 rounded-pill"><i class="bi bi-save me-1"></i>Update Produk</button>
    <a href="/admin/produk" class="btn btn-outline-secondary fw-bold rounded-pill">Batal</a>
</div>
</form>
@endsection
@push('scripts')
<script>
function previewImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('img-preview');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush