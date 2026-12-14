<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pendapatan — {{ $siteName ?? 'Laporan' }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1f2430; margin: 0; background: #f3f4f8; padding: 28px;
            font-size: 13px; line-height: 1.45;
        }
        .sheet { max-width: 820px; margin: 0 auto; background: #fff; padding: 38px 42px; border-radius: 6px; }

        .doc-head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1f2430; padding-bottom: 16px; margin-bottom: 22px; }
        .doc-head .brand { font-size: 20px; font-weight: 800; letter-spacing: -.01em; }
        .doc-head .sub { color: #6b7280; font-size: 12px; margin-top: 2px; }
        .doc-head .right { text-align: right; }
        .doc-head .right h1 { font-size: 15px; margin: 0 0 4px; text-transform: uppercase; letter-spacing: .04em; }
        .doc-head .right .meta { font-size: 11.5px; color: #6b7280; }

        .sum { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 26px; }
        .sum .box { border: 1px solid #e5e7eb; border-radius: 8px; padding: 13px 14px; }
        .sum .box .k { font-size: 10.5px; text-transform: uppercase; letter-spacing: .03em; color: #6b7280; font-weight: 700; }
        .sum .box .v { font-size: 17px; font-weight: 800; margin-top: 5px; }
        .sum .box.hl { background: #f5f3ff; border-color: #ddd6fe; }
        .sum .box.hl .v { color: #5b21b6; }

        h2.section { font-size: 13px; text-transform: uppercase; letter-spacing: .04em; color: #374151; margin: 26px 0 10px; }

        table { width: 100%; border-collapse: collapse; }
        thead th { text-align: left; font-size: 10.5px; text-transform: uppercase; letter-spacing: .03em; color: #6b7280; padding: 8px 9px; border-bottom: 1.5px solid #d1d5db; }
        tbody td { padding: 8px 9px; border-bottom: 1px solid #eef0f3; font-size: 12.5px; }
        tfoot td { padding: 10px 9px; border-top: 2px solid #1f2430; font-weight: 800; font-size: 12.5px; }
        .r { text-align: right; }
        .muted { color: #9ca3af; }

        .footer-note { margin-top: 30px; padding-top: 14px; border-top: 1px solid #e5e7eb; font-size: 11px; color: #9ca3af; text-align: center; }

        /* Toolbar (tidak ikut tercetak) */
        .toolbar { max-width: 820px; margin: 0 auto 18px; display: flex; gap: 10px; justify-content: flex-end; }
        .toolbar button, .toolbar a {
            border: none; cursor: pointer; font-weight: 700; font-size: 13px; text-decoration: none;
            padding: 10px 18px; border-radius: 8px; display: inline-flex; align-items: center; gap: 7px;
        }
        .toolbar .print { background: #6366f1; color: #fff; }
        .toolbar .back { background: #fff; color: #374151; border: 1px solid #d1d5db; }

        @media print {
            body { background: #fff; padding: 0; font-size: 12px; }
            .sheet { max-width: none; padding: 0; border-radius: 0; }
            .toolbar { display: none; }
            @page { margin: 16mm 14mm; }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <a href="{{ route('laporan.index') }}" class="back">&larr; Kembali</a>
        <button class="print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="doc-head">
            <div>
                <div class="brand">{{ $siteName ?? 'Laporan' }}</div>
                <div class="sub">Laporan Pendapatan Penjualan</div>
            </div>
            <div class="right">
                <h1>Laporan Pendapatan</h1>
                <div class="meta">
                    Periode:
                    {{ $dari ? \Carbon\Carbon::parse($dari)->format('d M Y') : 'Awal' }}
                    &ndash;
                    {{ $sampai ? \Carbon\Carbon::parse($sampai)->format('d M Y') : 'Sekarang' }}
                </div>
                <div class="meta">Dicetak: {{ now()->format('d M Y H:i') }}</div>
            </div>
        </div>

        <div class="sum">
            <div class="box">
                <div class="k">Pendapatan Meja</div>
                <div class="v">Rp {{ number_format($totalMeja, 0, ',', '.') }}</div>
            </div>
            <div class="box">
                <div class="k">Penjualan Produk</div>
                <div class="v">Rp {{ number_format($totalProduk, 0, ',', '.') }}</div>
            </div>
            <div class="box hl">
                <div class="k">Total Gabungan</div>
                <div class="v">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
            <div class="box">
                <div class="k">Total Transaksi</div>
                <div class="v">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
            </div>
        </div>

        <h2 class="section">Rincian Transaksi</h2>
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
                        <td>#INV-{{ str_pad($inv->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $inv->created_at ? $inv->created_at->format('d M Y H:i') : '-' }}</td>
                        <td>{{ $noMeja ? 'Meja '.$noMeja : '—' }}</td>
                        <td>{{ $durasi ?? '—' }}</td>
                        <td class="r">Rp {{ number_format($inv->harga_table, 0, ',', '.') }}</td>
                        <td class="r">Rp {{ number_format($inv->harga_cafe, 0, ',', '.') }}</td>
                        <td class="r"><b>Rp {{ number_format($total, 0, ',', '.') }}</b></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted" style="text-align:center;padding:24px 0;">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
            @if($invoices->count())
            <tfoot>
                <tr>
                    <td colspan="4">TOTAL</td>
                    <td class="r">Rp {{ number_format($totalMeja, 0, ',', '.') }}</td>
                    <td class="r">Rp {{ number_format($totalProduk, 0, ',', '.') }}</td>
                    <td class="r">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>

        @if($topProducts->count())
        <h2 class="section">Produk Terlaris</h2>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="r">Terjual (Qty)</th>
                    <th class="r">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topProducts as $tp)
                    <tr>
                        <td>{{ $tp->product_name ?? '-' }}</td>
                        <td class="r">{{ (int) $tp->qty }}</td>
                        <td class="r">Rp {{ number_format($tp->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div class="footer-note">
            Laporan ini dihasilkan otomatis oleh sistem {{ $siteName ?? '' }} — {{ now()->format('d M Y H:i') }}
        </div>
    </div>

    <script>
        // Buka dialog cetak otomatis agar bisa langsung "Simpan sebagai PDF".
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 350);
        });
    </script>
</body>
</html>
