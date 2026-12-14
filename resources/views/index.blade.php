@extends('layout.main')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan aktivitas & pendapatan')
@section('content')
<style>
    .nx-grid2{ display:grid; grid-template-columns:1.55fr 1fr; gap:20px; margin-top:22px; }
    @media (max-width:1100px){ .nx-grid2{ grid-template-columns:1fr; } }

    .nx-chart{ display:flex; align-items:flex-end; gap:14px; height:210px; padding-top:6px; }
    .nx-bar{ flex:1; display:flex; flex-direction:column; align-items:center; gap:8px; height:100%; justify-content:flex-end; }
    .nx-bar .col{ width:62%; min-height:4px; border-radius:8px 8px 0 0; background:linear-gradient(180deg,#8b5cf6,#6366f1); }
    .nx-bar .col.hl{ background:linear-gradient(180deg,#34d399,#10b981); }
    .nx-bar small{ font-size:12px; color:var(--nx-muted); font-weight:500; }
    .nx-bar .v{ font-size:10.5px; color:var(--nx-muted); font-weight:600; }

    .nx-mix{ display:flex; flex-direction:column; gap:16px; margin-top:4px; }
    .nx-ml{ display:flex; align-items:center; gap:12px; }
    .nx-ml i{ width:12px; height:12px; border-radius:4px; display:inline-block; }
    .nx-ml .nm{ font-size:13.5px; font-weight:600; min-width:70px; }
    .nx-ml .track{ flex:1; height:8px; border-radius:6px; background:#eef0f5; overflow:hidden; }
    .nx-ml .track span{ display:block; height:100%; border-radius:6px; }
    .nx-ml .pct{ font-size:13px; font-weight:700; width:44px; text-align:right; }
    .nx-mixtotal{ margin-top:18px; padding-top:16px; border-top:1px dashed #d7dce8; display:flex; justify-content:space-between; align-items:center; }
    .nx-mixtotal span{ color:var(--nx-muted); font-size:13px; } .nx-mixtotal b{ font-size:20px; font-weight:800; }

    .nx-tx table{ width:100%; border-collapse:collapse; }
    .nx-tx th{ text-align:left; font-size:12px; text-transform:uppercase; letter-spacing:.03em; color:var(--nx-muted); padding:0 10px 12px; border-bottom:1px solid var(--nx-line); }
    .nx-tx td{ padding:13px 10px; border-bottom:1px solid var(--nx-line); font-size:13.5px; }
    .nx-tx tr:last-child td{ border-bottom:none; }
    .nx-tx .r{ text-align:right; }
    .nx-tag{ font-size:11px; font-weight:700; padding:4px 11px; border-radius:20px; background:#dcfce7; color:#15803d; }
    .nx-txempty{ text-align:center; color:var(--nx-muted); padding:30px 0; }
</style>

@php
    $maxChart = max($chartData ?? [0]) ?: 1;
    $lastIdx  = count($chartData ?? []) - 1;
    $totalMix = ($sumTable ?? 0) + ($sumCafe ?? 0);
    $pctTable = $totalMix > 0 ? round(($sumTable / $totalMix) * 100) : 0;
    $pctCafe  = $totalMix > 0 ? round(($sumCafe / $totalMix) * 100) : 0;
@endphp

<div class="nx-stats">
    <div class="nx-stat">
        <div class="nx-ic nx-grad-indigo"><i class="fas fa-wallet"></i></div>
        <div class="nx-lbl">Pendapatan Hari Ini</div>
        <div class="nx-val">Rp {{ number_format($revenueToday ?? 0, 0, ',', '.') }}</div>
        <div class="nx-delta nx-up">Invoice meja + produk</div>
    </div>
    <div class="nx-stat">
        <div class="nx-ic nx-grad-blue"><i class="fas fa-receipt"></i></div>
        <div class="nx-lbl">Order Hari Ini</div>
        <div class="nx-val">{{ number_format($today_order, 0, ',', '.') }}</div>
        <div class="nx-delta nx-up">Transaksi masuk hari ini</div>
    </div>
    <div class="nx-stat">
        <div class="nx-ic nx-grad-green"><i class="fas fa-id-card"></i></div>
        <div class="nx-lbl">Member</div>
        <div class="nx-val">{{ number_format($member, 0, ',', '.') }}</div>
        <div class="nx-delta">Total member terdaftar</div>
    </div>
    <div class="nx-stat">
        <div class="nx-ic nx-grad-amber"><i class="fas fa-users"></i></div>
        <div class="nx-lbl">Total Pelanggan</div>
        <div class="nx-val">{{ number_format($member + $nonmember, 0, ',', '.') }}</div>
        <div class="nx-delta">Member + non-member</div>
    </div>
</div>

<div class="nx-grid2">
    <!-- Grafik pendapatan 7 hari -->
    <div class="nx-panel">
        <div class="nx-phead"><h3>Pendapatan</h3><small>7 hari terakhir</small></div>
        <div class="nx-chart">
            @foreach($chartData as $idx => $val)
                <div class="nx-bar">
                    <div class="v">{{ $val > 0 ? number_format($val/1000,0,',','.').'k' : '' }}</div>
                    <div class="col {{ $idx === $lastIdx ? 'hl' : '' }}" style="height:{{ max(4, round(($val/$maxChart)*100)) }}%"></div>
                    <small>{{ $chartLabels[$idx] }}</small>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Komposisi pendapatan -->
    <div class="nx-panel">
        <div class="nx-phead"><h3>Komposisi Pendapatan</h3></div>
        <div class="nx-mix">
            <div class="nx-ml">
                <i style="background:#6366f1"></i><span class="nm">Sewa Meja</span>
                <div class="track"><span style="width:{{ $pctTable }}%;background:#6366f1"></span></div>
                <span class="pct">{{ $pctTable }}%</span>
            </div>
            <div class="nx-ml">
                <i style="background:#10b981"></i><span class="nm">Produk</span>
                <div class="track"><span style="width:{{ $pctCafe }}%;background:#10b981"></span></div>
                <span class="pct">{{ $pctCafe }}%</span>
            </div>
        </div>
        <div class="nx-mixtotal">
            <span>Total Pendapatan</span>
            <b>Rp {{ number_format($totalMix, 0, ',', '.') }}</b>
        </div>
    </div>
</div>

<!-- Transaksi terbaru -->
<div class="nx-panel nx-tx" style="margin-top:20px;">
    <div class="nx-phead"><h3>Transaksi Terbaru</h3><small>5 terakhir</small></div>
    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th class="r">Sewa Meja</th>
                <th class="r">Produk</th>
                <th class="r">Total</th>
                <th class="r">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentTx as $tx)
                <tr>
                    <td><b>#INV-{{ str_pad($tx->id, 4, '0', STR_PAD_LEFT) }}</b></td>
                    <td>{{ $tx->created_at ? $tx->created_at->format('d M Y H:i') : '-' }}</td>
                    <td class="r">Rp {{ number_format($tx->harga_table, 0, ',', '.') }}</td>
                    <td class="r">Rp {{ number_format($tx->harga_cafe, 0, ',', '.') }}</td>
                    <td class="r"><b>Rp {{ number_format($tx->harga_table + $tx->harga_cafe, 0, ',', '.') }}</b></td>
                    <td class="r"><span class="nx-tag">LUNAS</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="nx-txempty">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
