@extends('layouts.app')
@section('title','Tambah Produk')
@section('page-title','➕ Tambah Produk Baru')

@section('content')
<form method="POST" action="/admin/produk" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-3">Informasi Produk</h6>
                <div class="mb-3">
                    <label class="fw-bold mb-1">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="fw-bold mb-1">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi produk...">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="fw-bold mb-1">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k }}" {{ old('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold mb-1">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}" min="0" required>
                        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold mb-1">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok',0) }}" min="0" required>
                        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background:#fff7ed">
                <h6 class="fw-bold mb-3">🥗 Informasi Nutrisi (per sajian)</h6>
                <div class="row g-3">
                    @php
                        $nutrisi = [
                            ['Kalori (kal)', 'kalori'],
                            ['Protein (g)', 'protein'],
                            ['Karbohidrat (g)', 'karbohidrat'],
                            ['Lemak (g)', 'lemak'],
                            ['Serat (g)', 'serat']
                        ];
                    @endphp
                    @foreach($nutrisi as $n)
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size:13px">{{ $n[0] }}</label>
                        <input type="number" name="{{ $n[1] }}" class="form-control" value="{{ old($n[1], 0) }}" min="0" step="0.1">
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
                                    {{ is_array(old('diet_tags')) && in_array($key, old('diet_tags')) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="dt_{{ $key }}" style="font-size:13px">
                                    {{ $opt['icon'] }} {{ $opt['label'] }}
                                </label>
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
                <div class="mb-3 text-center" id="img-preview-wrap"
                     style="background:#f8fafc;border:2px dashed #e2e8f0;border-radius:12px;padding:24px;cursor:pointer"
                     onclick="document.getElementById('gambar').click()">
                    <img id="img-preview" src="" style="max-width:100%;max-height:180px;display:none;border-radius:8px;margin-bottom:8px">
                    <div id="upload-placeholder">
                        <i class="bi bi-cloud-upload" style="font-size:32px;color:#94a3b8"></i>
                        <div class="text-muted mt-1" style="font-size:13px">Klik untuk upload gambar</div>
                    </div>
                </div>
                <input type="file" name="gambar" id="gambar" accept="image/*" class="d-none" onchange="previewImg(this)">
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3">⚙️ Status</h6>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="aktif" id="aktif" checked>
                    <label class="form-check-label fw-bold" for="aktif">Produk Aktif</label>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn btn-primary fw-bold px-5 rounded-pill">Simpan Produk</button>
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
            document.getElementById('img-preview').src = e.target.result;
            document.getElementById('img-preview').style.display = 'block';
            document.getElementById('upload-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush