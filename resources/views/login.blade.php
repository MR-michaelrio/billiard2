<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk · {{ $siteName ?? 'Nimbus' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;}
    html,body{height:100%;}
    body{display:flex;min-height:100vh;color:#0f172a;}
    .left{width:52%;background:linear-gradient(160deg,#17162f 0%,#2a2660 55%,#4f46e5 120%);color:#fff;padding:60px;position:relative;overflow:hidden;display:flex;flex-direction:column;}
    .glow{position:absolute;border-radius:50%;filter:blur(70px);opacity:.5;}
    .g1{width:360px;height:360px;background:#6366f1;top:-80px;right:-80px;}
    .g2{width:300px;height:300px;background:#8b5cf6;bottom:-100px;left:-60px;}
    .brand{display:flex;align-items:center;gap:14px;position:relative;z-index:2;}
    .brand .logo{width:52px;height:52px;border-radius:15px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;box-shadow:0 10px 24px rgba(99,102,241,.6);font-size:26px;}
    .brand b{font-size:22px;font-weight:800;}.brand span{display:block;font-size:12px;color:#b9bed4;}
    .hero{margin-top:auto;position:relative;z-index:2;}
    .hero h2{font-size:38px;font-weight:800;line-height:1.15;letter-spacing:-.02em;}
    .hero p{font-size:15px;color:#c7cbe4;margin-top:16px;line-height:1.6;max-width:440px;}
    .feats{display:flex;gap:28px;margin-top:34px;position:relative;z-index:2;}
    .feat b{font-size:24px;font-weight:800;}.feat small{display:block;color:#b9bed4;font-size:13px;margin-top:2px;}
    .art{position:absolute;right:-30px;top:130px;z-index:1;}
    .fcard{position:absolute;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);border-radius:18px;box-shadow:0 20px 50px rgba(0,0,0,.3);backdrop-filter:blur(6px);}
    .c1{width:250px;height:148px;top:0;right:40px;transform:rotate(-8deg);padding:18px;}
    .c1 .mini{display:flex;align-items:flex-end;gap:7px;height:60px;margin-top:10px;}
    .c1 .mini i{flex:1;border-radius:4px 4px 0 0;background:linear-gradient(180deg,#a5b4fc,#6366f1);display:block;}
    .c1 .lab{font-size:12px;color:#dfe3f5;font-weight:600;}.c1 .big{font-size:22px;font-weight:800;color:#fff;margin-top:2px;}
    .c2{width:200px;height:90px;top:155px;right:120px;transform:rotate(6deg);padding:16px;display:flex;align-items:center;gap:14px;}
    .c2 .ring{width:52px;height:52px;border-radius:50%;background:conic-gradient(#34d399 0 68%,rgba(255,255,255,.2) 0);display:flex;align-items:center;justify-content:center;}
    .c2 .ring b{width:36px;height:36px;border-radius:50%;background:#2a2660;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:800;}
    .c2 .lab{font-size:12px;color:#dfe3f5;}.c2 .big{font-size:18px;font-weight:800;color:#fff;}

    .right{flex:1;background:#f7f8fc;display:flex;align-items:center;justify-content:center;padding:24px;}
    .card{width:100%;max-width:420px;background:#fff;border-radius:24px;padding:44px 40px;box-shadow:0 30px 70px rgba(16,24,40,.12);}
    .card h1{font-size:28px;font-weight:800;letter-spacing:-.02em;}
    .card .mut{color:#7b8395;font-size:14.5px;margin-top:8px;margin-bottom:28px;}
    .alert{background:#fee2e2;color:#b91c1c;border-radius:12px;padding:12px 16px;font-size:13.5px;font-weight:500;margin-bottom:20px;}
    .fld{margin-bottom:18px;}
    .fld label{font-size:13px;font-weight:600;color:#334155;display:block;margin-bottom:8px;}
    .inpwrap{display:flex;align-items:center;gap:11px;border:1.5px solid #e6e8f0;border-radius:13px;padding:0 16px;background:#fbfbfe;transition:.15s;}
    .inpwrap:focus-within{border-color:#6366f1;box-shadow:0 0 0 4px rgba(99,102,241,.12);background:#fff;}
    .inpwrap svg{width:19px;height:19px;stroke:#9398b8;fill:none;stroke-width:1.9;flex-shrink:0;}
    .inpwrap input{border:none;outline:none;background:transparent;padding:14px 0;font-size:15px;width:100%;color:#0f172a;}
    .row{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;font-size:13.5px;}
    .row label{display:flex;align-items:center;gap:8px;color:#475569;cursor:pointer;}
    .row a{color:#6366f1;text-decoration:none;font-weight:600;}
    .btn{width:100%;padding:15px;border:none;border-radius:13px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;font-size:15.5px;font-weight:700;box-shadow:0 12px 24px rgba(99,102,241,.4);cursor:pointer;}
    .btn:hover{filter:brightness(1.05);}
    .foot{text-align:center;color:#9398b8;font-size:12.5px;margin-top:26px;}
    @media (max-width:900px){ .left{display:none;} }
  </style>
</head>
<body>
  <div class="left">
    <div class="glow g1"></div><div class="glow g2"></div>
    <div class="art">
      <div class="fcard c1"><div class="lab">Pendapatan</div><div class="big">Rp 48,2 Jt</div><div class="mini"><i style="height:40%"></i><i style="height:62%"></i><i style="height:50%"></i><i style="height:80%"></i><i style="height:68%"></i><i style="height:100%"></i><i style="height:85%"></i></div></div>
      <div class="fcard c2"><div class="ring"><b>68%</b></div><div><div class="lab">Konversi</div><div class="big">+5,4%</div></div></div>
    </div>
    <div class="brand">
      <div class="logo">☁️</div>
      <div><b>{{ $siteName ?? 'Nimbus' }}</b><span>Admin Dashboard</span></div>
    </div>
    <div class="hero">
      <h2>Kelola bisnis Anda<br>dari satu dasbor<br>yang powerful.</h2>
      <p>Pantau penjualan, kelola produk &amp; pelanggan, dan ambil keputusan lebih cepat dengan data real-time.</p>
      <div class="feats">
        <div class="feat"><b>Cepat</b><small>Transaksi kilat</small></div>
        <div class="feat"><b>Rapi</b><small>Data terpusat</small></div>
        <div class="feat"><b>Aman</b><small>Akses per-peran</small></div>
      </div>
    </div>
  </div>

  <div class="right">
    <div class="card">
      <h1>Masuk</h1>
      <div class="mut">Selamat datang kembali. Silakan masuk ke akun Anda.</div>

      @if(Session::has('error'))
        <div class="alert">{{ Session::get('error') }}</div>
      @endif

      <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="fld">
          <label for="email">Email</label>
          <div class="inpwrap">
            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" name="email" id="email" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
          </div>
        </div>
        <div class="fld">
          <label for="password">Kata Sandi</label>
          <div class="inpwrap">
            <svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
            <input type="password" name="password" id="password" placeholder="••••••••" required>
          </div>
        </div>
        <div class="row">
          <label><input type="checkbox" name="remember"> Ingat saya</label>
        </div>
        <button type="submit" class="btn">Masuk ke Dashboard</button>
      </form>

      <div class="foot">© {{ date('Y') }} {{ $siteName ?? 'Nimbus' }} · v1.0</div>
    </div>
  </div>
</body>
</html>
