<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login – SnackJoy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800;900&display=swap" rel="stylesheet">
<style>
* { font-family: 'Nunito', sans-serif; }
body { background: #f0f2f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
.login-card { display: grid; grid-template-columns: 1fr 1fr; max-width: 860px; width: 100%; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.12); }
.login-left { background: linear-gradient(135deg, #FF8C00, #FF8C00); padding: 40px; display: flex; flex-direction: column; justify-content: space-between; color: white; }
.login-right { background: white; padding: 40px; }
@media(max-width:640px) { .login-card { grid-template-columns: 1fr; } .login-left { display: none; } }
</style>
</head>
<body>
<div class="login-card">
    <div class="login-left">
        <div>
            <div style="font-size:28px;font-weight:900;letter-spacing:-0.5px">🍿 SnackJoy</div>
            <div style="font-size:13px;opacity:0.7;margin-top:4px">Sistem Penjualan Snack</div>
        </div>
        <div>
            <h2 style="font-weight:900;margin-bottom:12px">Cemilan Enak,<br>Mood Jadi Naik! 🎉</h2>
            <p style="opacity:0.85;font-size:14px;line-height:1.6">Temukan ratusan pilihan snack premium. Belanja mudah, dikirim cepat!</p>
            <div style="background:rgba(255,255,255,0.12);border-radius:16px;padding:20px;text-align:center;font-size:52px;margin-top:20px">🍿🍫🥜</div>
        </div>
        <div style="font-size:12px;opacity:0.6">© {{ date('Y') }} SnackJoy Inc.</div>
    </div>
    <div class="login-right">
        <h3 class="fw-bold mb-1">Selamat Datang Kembali</h3>
        <p class="text-muted mb-4" style="font-size:14px">Masuk untuk melanjutkan belanjamu.</p>

        @if($errors->any())
        <div class="alert alert-danger rounded-3">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="fw-bold mb-1">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
        </div>
        <div class="mb-3">
            <label class="fw-bold mb-1">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label fw-bold" for="remember" style="font-size:13px">Ingat Saya</label>
            </div>
            @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-primary fw-bold" style="font-size:13px">Lupa Password?</a>
            @endif
        </div>
       <button type="submit" 
        class="btn fw-bold w-100 py-3 rounded-pill text-white" 
        style="font-size:15px; background-color: #FF8C00; border-color: #FF8C00;">Masuk</button>
        </form>

        <div class="text-center mt-4" style="font-size:13px">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-bold text-primary">Daftar Sekarang</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
