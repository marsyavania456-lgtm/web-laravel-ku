<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar – SnackJoy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Nunito', sans-serif; }
        body { background: #f0f2f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .reg-card { display: grid; grid-template-columns: 1fr 1.4fr; max-width: 880px; width: 100%; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.12); }
        .reg-left { background: linear-gradient(135deg, #F97316, #EA580C); padding: 40px; display: flex; flex-direction: column; justify-content: center; color: white; }
        .reg-right { background: white; padding: 40px; overflow-y: auto; }
        @media(max-width:640px) { .reg-card { grid-template-columns: 1fr; } .reg-left { display: none; } }
    </style>
</head>
<body>
<div class="reg-card">
    <div class="reg-left">
        <div style="font-size:28px;font-weight:900;margin-bottom:24px">🍿 SnackJoy</div>
        <h2 style="font-weight:900;margin-bottom:12px">Bergabung dan Nikmati!</h2>
        <p style="opacity:0.85;font-size:14px;line-height:1.7;margin-bottom:24px">
            Daftar sekarang dan dapatkan akses ke ratusan pilihan snack premium terbaik dari seluruh Indonesia.
        </p>
        <div style="background:rgba(255,255,255,0.15);border-radius:14px;padding:16px;font-size:13px">
            <div class="mb-2">✅ Belanja mudah & aman</div>
            <div class="mb-2">✅ Smart Filter – diet-friendly snacks</div>
            <div class="mb-2">✅ Lacak pesanan real-time</div>
            <div>✅ Info nutrisi lengkap tiap produk</div>
        </div>
        <div style="font-size:12px;opacity:0.6;margin-top:20px">© {{ date('Y') }} SnackJoy Inc.</div>
    </div>
    <div class="reg-right">
        <h3 class="fw-bold mb-1">Buat Akun Baru</h3>
        <p class="text-muted mb-4" style="font-size:14px">Isi data diri kamu untuk memulai.</p>

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label class="fw-bold mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nama kamu" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="fw-bold mb-1">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@contoh.com" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Konfirmasi Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>
            
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agree" required>
                    <label class="form-check-label" for="agree" style="font-size:13px">
                        Saya setuju dengan <a href="#" class="text-primary fw-bold">Syarat & Ketentuan</a> SnackJoy
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary fw-bold w-100 py-3 rounded-pill" style="font-size:15px">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-3" style="font-size:13px">
            Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-primary">Masuk</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>