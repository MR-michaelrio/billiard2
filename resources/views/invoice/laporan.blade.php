@extends('layout.main')
@section('page_title', 'Laporan')
@section('page_subtitle', 'Ringkasan pendapatan, meja & produk')
@section('content')
<style>
    .lp-grid2{ display:grid; grid-template-columns:1.55fr 1fr; gap:20px; margin-top:22px; }
    @media (max-width:1100px){ .lp-grid2{ grid-template-columns:1fr; } }

    .lp-chart{ display:flex; align-items:flex-end; gap:14px; height:200px; padding-top:6px; }
    .lp-bar{ flex:1; display:flex; flex-direction:column; align-items:center; gap:8px; height:100%; justify-content:flex-end; }
    .lp-bar .lpc{ width:62%; min-height:4px; border-radius:8px 8px 0 0; background:linear-gradient(180deg,#8b5cf6,#6366f1); }
    .lp-bar .lpc.hl{ background:linear-gradient(180deg,#34d399,#10b981); }
    .lp-bar small{ font-size:12px; color:var(--nx-muted); font-weight:500; }
    .lp-bar .v{ font-size:10.5px; color:var(--nx-muted); font-weight:600; }

    .lp-mix{ display:flex; flex-direction:column; gap:14px; }
    .lp-ml{ display:flex; align-items:center; gap:12px; }
    .lp-ml i{ width:12px; height:12px; border-radius:4px; display:inline-block; }
    .lp-ml .nm{ font-size:13.5px; font-weight:600; min-width:78px; }
    .lp-ml .track{ flex:1; height:8px; border-radius:6px; background:#eef0f5; overflow:hidden; }
    .lp-ml .track span{ display:block; height:100%; border-radius:6px; }
    .lp-ml .pct{ font-size:13px; font-weight:700; width:44px; text-align:right; }
    .lp-sub{ font-size:13.5px; font-weight:700; margin:20px 0 12px; }

    .lp-tx table{ width:100%; border-collapse:collapse; }
    .lp-tx th{ text-align:left; font-size:12px; text-transform:uppercase; letter-spacing:.03em; color:var(--nx-muted); padding:0 10px 12px; border-bottom:1px solid var(--nx-line); }
    .lp-tx td{ padding:13px 10px; border-bottom:1px solid var(--nx-line); font-size:13.5px; }
    .lp-tx tr:last-child td{ border-bottom:none; }
    .lp-tx .r{ text-align:right; }
    .lp-chip{ font-size:11px; font-weight:700; padding:5px 11px; border-radius:20px; background:#eef0ff; color:#4f46e5; text-decoration:none; display:inline-block; }
    .lp-chip:hover{ background:#e2e6ff; color:#4f46e5; }
    .lp-empty{ text-align:center; color:var(--nx-muted); padding:34px 0; }

    .lp-toolbar{ display:flex; align-items:flex-end; gap:12px; flex-wrap:wrap; margin-bottom:20px; }
    .lp-field{ display:flex; flex-direction:column; gap:5px; }
    .lp-field label{ font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.03em; color:var(--nx-muted); }
    .lp-field input{ border:1px solid var(--nx-line); border-radius:10px; padding:9px 12px; font-size:13.5px; background:#fff; color:#1f2430; }
    .lp-btn{ display:inline-flex; align-items:center; gap:7px; height:40px; padding:0 16px; border-radius:10px; font-size:13.5px; font-weight:700; text-decoration:none; border:1px solid var(--nx-line); cursor:pointer; }
    .nx-body a.lp-btn-ghost, .lp-btn-ghost{ background:#fff; color:#1f2430; }
    .nx-body a.lp-btn-ghost:hover, .lp-btn-ghost:hover{ background:#f3f4f8; color:#1f2430; }
    .nx-body a.lp-btn-primary, .lp-btn-primary{ background:linear-gradient(135deg,#8b5cf6,#6366f1); color:#fff; border:none; margin-left:auto; box-shadow:0 6px 16px rgba(99,102,241,.3); }
    .nx-body a.lp-btn-primary:hover, .lp-btn-primary:hover{ color:#fff; opacity:.94; }
    .lp-tx tfoot td{ padding:14px 10px; border-top:2px solid var(--nx-line); font-size:13.5px; font-weight:800; }
    .lp-period{ font-size:12.5px; color:var(--nx-muted); margin:-6px 0 18px; }

    .lp-tabs{ display:flex; gap:8px; flex-wrap:wrap; margin-bottom:18px; }
    .lp-tab{ display:inline-flex; align-items:center; gap:7px; padding:9px 16px; border-radius:10px; border:1px solid var(--nx-line); background:#fff; color:#4b5563; font-size:13px; font-weight:700; cursor:pointer; transition:all .15s; }
    .lp-tab:hover{ background:#f3f4f8; }
    .lp-tab.active{ background:linear-gradient(135deg,#8b5cf6,#6366f1); color:#fff; border-color:transparent; box-shadow:0 5px 14px rgba(99,102,241,.28); }
    .lp-tab.active i{ color:#fff; }
    .lp-pane[hidden]{ display:none; }
</style>

@php
    $maxChart = max($chartData ?? [0]) ?: 1;
    $lastIdx  = count($chartData ?? []) - 1;
    $totalMix = ($totalMeja ?? 0) + ($totalProduk ?? 0);
    $pctMeja   = $totalMix > 0 ? round(($totalMeja / $totalMix) * 100) : 0;
    $pctProduk = $totalMix > 0 ? round(($totalProduk / $totalMix) * 100) : 0;
    $maxTop = ($topProducts ?? collect())->max('qty') ?: 1;
@endphp

<form method="GET" action="{{ route('laporan.index') }}" class="lp-toolbar">
    <div class="lp-field">
        <label>Dari Tanggal</label>
        <input type="date" name="dari" value="{{ $dari }}">
    </div>
    <div class="lp-field">
        <label>Sampai Tanggal</label>
        <input type="date" name="sampai" value="{{ $sampai }}">
    </div>
    <button type="submit" class="lp-btn lp-btn-ghost"><i class="fas fa-filter"></i> Terapkan</button>
    @if($dari || $sampai)
        <a href="{{ route('laporan.index') }}" class="lp-btn lp-btn-ghost"><i class="fas fa-times"></i> Reset</a>
    @endif
    <a href="{{ route('laporan.pdf', request()->only('dari','sampai')) }}" target="_blank" class="lp-btn lp-btn-primary"><i class="fas fa-file-pdf"></i> Export PDF</a>
</form>

@if($dari || $sampai)
    <div class="lp-period">
        <i class="far fa-calendar-alt"></i>
        Periode: {{ $dari ? \Carbon\Carbon::parse($dari)->format('d M Y') : 'awal' }}
        &ndash; {{ $sampai ? \Carbon\Carbon::parse($sampai)->format('d M Y') : 'sekarang' }}
    </div>
@endif

<div class="nx-stats">
    <div class="nx-stat">
        <div class="nx-ic nx-grad-indigo"><i class="fas fa-wallet"></i></div>
        <div class="nx-lbl">Total Pendapatan</div>
        <div class="nx-val">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        <div class="nx-delta nx-up">Meja + produk (keseluruhan)</div>
    </div>
    <div class="nx-stat">
        <div class="nx-ic nx-grad-blue"><i class="fas fa-table"></i></div>
        <div class="nx-lbl">Pendapatan Meja</div>
        <div class="nx-val">Rp {{ number_format($totalMeja, 0, ',', '.') }}</div>
        <div class="nx-delta">{{ $pctMeja }}% dari total</div>
    </div>
    <div class="nx-stat">
        <div class="nx-ic nx-grad-green"><i class="fas fa-box"></i></div>
        <div class="nx-lbl">Penjualan Produk</div>
        <div class="nx-val">Rp {{ number_format($totalProduk, 0, ',', '.') }}</div>
        <div class="nx-delta">{{ $pctProduk }}% dari total</div>
    </div>
    <div class="nx-stat">
        <div class="nx-ic nx-grad-amber"><i class="fas fa-receipt"></i></div>
        <div class="nx-lbl">Total Transaksi</div>
        <div class="nx-val">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
        <div class="nx-delta">Invoice tercatat</div>
    </div>
</div>

<div class="lp-grid2">
    <!-- Grafik pendapatan -->
    <div class="nx-panel">
        <div class="nx-phead"><h3>Pendapatan</h3><small>7 hari terakhir</small></div>
        <div class="lp-chart">
            @foreach($chartData as $idx => $val)
                <div class="lp-bar">
                    <div class="v">{{ $val > 0 ? number_format($val/1000,0,',','.').'k' : '' }}</div>
                    <div class="lpc {{ $idx === $lastIdx ? 'hl' : '' }}" style="height:{{ max(4, round(($val/$maxChart)*100)) }}%"></div>
                    <small>{{ $chartLabels[$idx] }}</small>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Komposisi + produk terlaris -->
    <div class="nx-panel">
        <div class="nx-phead"><h3>Komposisi Pendapatan</h3></div>
        <div class="lp-mix">
            <div class="lp-ml">
                <i style="background:#6366f1"></i><span class="nm">Sewa Meja</span>
                <div class="track"><span style="width:{{ $pctMeja }}%;background:#6366f1"></span></div>
                <span class="pct">{{ $pctMeja }}%</span>
            </div>
            <div class="lp-ml">
                <i style="background:#10b981"></i><span class="nm">Produk</span>
                <div class="track"><span style="width:{{ $pctProduk }}%;background:#10b981"></span></div>
                <span class="pct">{{ $pctProduk }}%</span>
            </div>
        </div>

        <div class="lp-sub">Produk Terlaris</div>
        <div class="lp-mix">
            @forelse($topProducts as $tp)
                <div class="lp-ml">
                    <span class="nm" style="min-width:110px">{{ $tp->product_name ?? '-' }}</span>
                    <div class="track"><span style="width:{{ max(6, round(($tp->qty/$maxTop)*100)) }}%;background:#8b5cf6"></span></div>
                    <span class="pct">{{ (int) $tp->qty }}</span>
                </div>
            @empty
                <div class="lp-empty" style="padding:14px 0;">Belum ada penjualan produk.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Tabel transaksi (custom, bukan DataTable) dengan tab detail -->
<div class="nx-panel lp-tx" style="margin-top:20px;">
    <div class="lp-tabs">
        <button type="button" class="lp-tab active" data-tab="all"><i class="fas fa-layer-group"></i> Semua</button>
        <button type="button" class="lp-tab" data-tab="meja"><i class="fas fa-table"></i> Penjualan Meja</button>
        <button type="button" class="lp-tab" data-tab="produk"><i class="fas fa-box"></i> Penjualan Produk</button>
    </div>

    {{-- ============ TAB: SEMUA ============ --}}
    <div class="lp-pane" data-pane="all">
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Meja</th>
                    <th>Durasi</th>
                    <th class="r">Sewa Meja</th>
                    <th class="r">Produk</th>
                    <th class="r">Total</th>
                    <th class="r">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    @php
                        $noMeja = optional($inv->rentalinvoice)->no_meja;
                        $durasi = optional($inv->rentalinvoice)->lama_waktu;
                        $total  = $inv->harga_table + $inv->harga_cafe;
                    @endphp
                    <tr>
                        <td><b>#INV-{{ str_pad($inv->id, 4, '0', STR_PAD_LEFT) }}</b></td>
                        <td>{{ $inv->created_at ? $inv->created_at->format('d M Y H:i') : '-' }}</td>
                        <td>{{ $noMeja ? 'Meja '.$noMeja : '—' }}</td>
                        <td>{{ $durasi ?? '—' }}</td>
                        <td class="r">Rp {{ number_format($inv->harga_table, 0, ',', '.') }}</td>
                        <td class="r">Rp {{ number_format($inv->harga_cafe, 0, ',', '.') }}</td>
                        <td class="r"><b>Rp {{ number_format($total, 0, ',', '.') }}</b></td>
                        <td class="r"><a href="{{ route('bl.showrekap', $inv->id) }}" class="lp-chip">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="lp-empty">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
            @if($invoices->count())
            <tfoot>
                <tr>
                    <td colspan="4">TOTAL</td>
                    <td class="r">Rp {{ number_format($totalMeja, 0, ',', '.') }}</td>
                    <td class="r">Rp {{ number_format($totalProduk, 0, ',', '.') }}</td>
                    <td class="r">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- ============ TAB: PENJUALAN MEJA ============ --}}
    <div class="lp-pane" data-pane="meja" hidden>
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Meja</th>
                    <th>Durasi</th>
                    <th class="r">Pendapatan Meja</th>
                    <th class="r">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mejaTransaksi as $inv)
                    <tr>
                        <td><b>#INV-{{ str_pad($inv->id, 4, '0', STR_PAD_LEFT) }}</b></td>
                        <td>{{ $inv->created_at ? $inv->created_at->format('d M Y H:i') : '-' }}</td>
                        <td>{{ optional($inv->rentalinvoice)->no_meja ? 'Meja '.$inv->rentalinvoice->no_meja : '—' }}</td>
                        <td>{{ optional($inv->rentalinvoice)->lama_waktu ?? '—' }}</td>
                        <td class="r"><b>Rp {{ number_format($inv->harga_table, 0, ',', '.') }}</b></td>
                        <td class="r"><a href="{{ route('bl.showrekap', $inv->id) }}" class="lp-chip">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="lp-empty">Belum ada penjualan meja.</td></tr>
                @endforelse
            </tbody>
            @if($mejaCount)
            <tfoot>
                <tr>
                    <td colspan="4">TOTAL ({{ $mejaCount }} transaksi)</td>
                    <td class="r">Rp {{ number_format($totalMeja, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- ============ TAB: PENJUALAN PRODUK ============ --}}
    <div class="lp-pane" data-pane="produk" hidden>
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th class="r">Qty</th>
                    <th class="r">Harga Satuan</th>
                    <th class="r">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produkItems as $it)
                    <tr>
                        <td><b>#ORD-{{ str_pad($it->order_id, 4, '0', STR_PAD_LEFT) }}</b></td>
                        <td>{{ optional(optional($it->order)->created_at)->format('d M Y H:i') ?? '—' }}</td>
                        <td>{{ $it->product_name ?? '-' }}</td>
                        <td class="r">{{ (int) $it->quantity }}</td>
                        <td class="r">Rp {{ number_format($it->price, 0, ',', '.') }}</td>
                        <td class="r"><b>Rp {{ number_format($it->price * $it->quantity, 0, ',', '.') }}</b></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="lp-empty">Belum ada penjualan produk.</td></tr>
                @endforelse
            </tbody>
            @if($produkItems->count())
            <tfoot>
                <tr>
                    <td colspan="3">TOTAL</td>
                    <td class="r">{{ $produkQtyTotal }}</td>
                    <td></td>
                    <td class="r">Rp {{ number_format($produkSubtotal, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

<script>
(function () {
    var tabs  = document.querySelectorAll('.lp-tab');
    var panes = document.querySelectorAll('.lp-pane');
    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var key = btn.getAttribute('data-tab');
            tabs.forEach(function (b) { b.classList.toggle('active', b === btn); });
            panes.forEach(function (p) { p.hidden = (p.getAttribute('data-pane') !== key); });
        });
    });
})();
</script>

@endsection
