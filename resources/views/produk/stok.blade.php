@extends('layout.main')
@section('page_title', 'Produk')
@section('page_subtitle', 'Kelola katalog & stok produk')
@section('content')
<style>
    .pg-head{ display:flex; align-items:center; justify-content:space-between; margin-bottom:22px; gap:14px; flex-wrap:wrap; }
    .pg-head h3{ font-size:17px; font-weight:800; margin:0; }
    .pg-grid{ display:grid; grid-template-columns:repeat(4,1fr); gap:20px; }
    @media (max-width:1200px){ .pg-grid{ grid-template-columns:repeat(3,1fr); } }
    @media (max-width:860px){ .pg-grid{ grid-template-columns:repeat(2,1fr); } }
    @media (max-width:560px){ .pg-grid{ grid-template-columns:1fr; } }

    .pg-card{ background:#fff; border:1px solid var(--nx-line); border-radius:18px; padding:16px; box-shadow:0 1px 3px rgba(16,24,40,.04); }
    .pg-thumb{ height:120px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:46px; position:relative; margin-bottom:14px; background:#eef0ff; }
    .pg-stk{ position:absolute; top:10px; right:10px; font-size:10.5px; font-weight:800; padding:4px 9px; border-radius:20px; }
    .s-ok{ background:#dcfce7; color:#15803d; }
    .s-low{ background:#fef3c7; color:#b45309; }
    .s-out{ background:#fee2e2; color:#b91c1c; }
    .pg-sku{ font-size:11px; color:var(--nx-muted); font-weight:600; letter-spacing:.02em; }
    .pg-name{ font-size:15px; font-weight:700; margin-top:3px; color:#0f172a; }
    .pg-row{ display:flex; align-items:center; justify-content:space-between; margin-top:12px; }
    .pg-price{ font-size:18px; font-weight:800; color:#0f172a; }
    .pg-acts{ display:flex; gap:7px; }
    .pg-empty{ grid-column:1/-1; text-align:center; color:var(--nx-muted); padding:50px 0; }
</style>

<div class="pg-head">
    <h3>Daftar Produk</h3>
    <a href="{{ route('produk.create') }}" class="btn btn-primary">
        <i class="fas fa-plus mr-1"></i> Tambah Produk
    </a>
</div>

<div class="pg-grid">
    @php $thumbs = ['#eef0ff','#dcfce7','#fef3c7','#fce7f3','#e0f2fe','#ffedd5','#ede9fe','#fee2e2']; @endphp
    @forelse($produk as $i => $p)
        @php
            $q = (int) $p->qty;
            if ($q <= 0) { $sc='s-out'; $sl='Habis'; }
            elseif ($q <= 5) { $sc='s-low'; $sl='Sisa '.$q; }
            else { $sc='s-ok'; $sl='Stok '.$q; }
            $bg = $thumbs[$i % count($thumbs)];
        @endphp
        <div class="pg-card">
            <div class="pg-thumb" style="background:{{ $bg }}">
                <span class="pg-stk {{ $sc }}">{{ $sl }}</span>
                <i class="fas fa-box" style="color:#94a3b8;font-size:40px;"></i>
            </div>
            <div class="pg-sku">SKU-{{ $p->id_produk }}</div>
            <div class="pg-name">{{ $p->nama_produk }}</div>
            <div class="pg-row">
                <div class="pg-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                <div class="pg-acts">
                    <a href="{{ route('produk.edit', $p->id_produk) }}" class="btn btn-warning btn-sm" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus produk {{ $p->nama_produk }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="pg-empty">Belum ada produk.</div>
    @endforelse
</div>
@endsection
