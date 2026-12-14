@extends('layout.main')
@section('page_title', 'Mulai Sewa — Meja ' . $no_meja)
@section('page_subtitle', 'Cari nama lalu pilih paket')
@section('content')
<style>
    .sw-wrap{ max-width:720px; }
    .sw-card{ background:#fff; border:1px solid var(--nx-line); border-radius:16px; padding:22px 24px; box-shadow:0 10px 30px rgba(16,24,40,.05); }
    .sw-field{ margin-bottom:18px; position:relative; }
    .sw-field label{ display:block; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.03em; color:var(--nx-muted); margin-bottom:7px; }
    .sw-field input[type=text]{ width:100%; border:1px solid var(--nx-line); border-radius:11px; padding:12px 14px; font-size:14.5px; color:#1f2430; background:#fff; }
    .sw-field input[type=text]:focus{ outline:none; border-color:var(--nx-accent); box-shadow:0 0 0 3px rgba(99,102,241,.15); }
    #nama-list{ position:absolute; z-index:20; left:0; right:0; top:100%; margin-top:4px; background:#fff; border:1px solid var(--nx-line); border-radius:11px; box-shadow:0 12px 26px rgba(16,24,40,.12); overflow:hidden; display:none; }
    #nama-list .list-group-item{ display:block; padding:10px 14px; font-size:14px; color:#1f2430; text-decoration:none; border:none; border-bottom:1px solid var(--nx-line); cursor:pointer; }
    #nama-list .list-group-item:last-child{ border-bottom:none; }
    #nama-list .list-group-item:hover{ background:#f3f4f8; }

    .sw-sub{ font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.03em; color:var(--nx-muted); margin:22px 0 12px; }
    .pk-grid{ display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:12px; }
    .pk{ cursor:pointer; border:1.5px solid var(--nx-line); border-radius:14px; padding:16px 14px; text-align:center; transition:all .15s; background:#fff; position:relative; }
    .pk:hover{ border-color:#c7cbf5; background:#fafaff; }
    .pk .jam{ font-size:18px; font-weight:800; color:#1f2430; }
    .pk .lbl{ font-size:11.5px; color:var(--nx-muted); margin-top:1px; }
    .pk .harga{ font-size:14px; font-weight:800; color:var(--nx-accent); margin-top:9px; }
    .pk.sel{ border-color:var(--nx-accent); background:linear-gradient(180deg,#f5f3ff,#eef0ff); box-shadow:0 8px 18px rgba(99,102,241,.18); }
    .pk.sel::after{ content:'\f00c'; font-family:'Font Awesome 5 Free'; font-weight:900; position:absolute; top:8px; right:10px; color:var(--nx-accent); font-size:12px; }
    .pk-empty{ border:1px dashed var(--nx-line); border-radius:12px; padding:22px; text-align:center; color:var(--nx-muted); font-size:14px; }

    .sw-actions{ display:flex; gap:10px; margin-top:24px; }
    .sw-btn{ display:inline-flex; align-items:center; gap:8px; border:none; cursor:pointer; font-weight:700; font-size:14px; padding:12px 22px; border-radius:11px; text-decoration:none; }
    .nx-body a.sw-primary, .sw-primary{ background:linear-gradient(135deg,#8b5cf6,#6366f1); color:#fff; box-shadow:0 8px 18px rgba(99,102,241,.3); }
    .sw-primary:disabled{ opacity:.5; cursor:not-allowed; box-shadow:none; }
    .nx-body a.sw-ghost, .sw-ghost{ background:#fff; color:#4b5563; border:1px solid var(--nx-line); }
    .nx-body a.sw-ghost:hover{ background:#f3f4f8; color:#4b5563; }
</style>

<div class="sw-wrap">
    <form action="{{ route('bl.storesewa') }}" method="post" id="sewaForm">
        @csrf
        <input type="hidden" name="no_meja" value="{{ $no_meja }}">
        <input type="hidden" name="id_paket" id="id_paket" value="">

        <div class="sw-card">
            <div class="sw-field">
                <label for="nama">Nama Pelanggan</label>
                <input type="text" id="nama" name="nama" placeholder="Ketik untuk cari nama…" autocomplete="off" required>
                <div id="nama-list" class="list-group"></div>
            </div>

            <div class="sw-field" style="margin-bottom:0;">
                <label for="No_Telp">Nomor Telp <span style="font-weight:500;text-transform:none;letter-spacing:0;">(opsional)</span></label>
                <input type="text" id="No_Telp" name="no_telp" placeholder="08.......">
            </div>

            <div class="sw-sub">Pilih Paket</div>
            @if($paket->isEmpty())
                <div class="pk-empty">
                    Belum ada paket. Tambahkan paket dulu di menu <a href="{{ route('paket.index') }}">Paket</a>.
                </div>
            @else
                <div class="pk-grid">
                    @foreach($paket as $p)
                        @php
                            [$ph,$pm,$ps] = array_map('intval', array_pad(explode(':', $p->jam), 3, '0'));
                            $lbl = trim(($ph ? $ph.' jam ' : '').($pm ? $pm.' mnt' : '')) ?: $p->jam;
                        @endphp
                        <div class="pk" data-id="{{ $p->id_paket }}">
                            <div class="jam">{{ $lbl }}</div>
                            <div class="lbl">{{ $p->jam }}</div>
                            <div class="harga">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="sw-actions">
                <button type="submit" class="sw-btn sw-primary" id="btnMulai" disabled>
                    <i class="fas fa-play"></i> Mulai Sewa
                </button>
                <a href="{{ route('bl.index') }}" class="sw-btn sw-ghost">Batal</a>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    // --- Autocomplete nama ---
    $('#nama').on('keyup', function () {
        var query = $(this).val();
        if (query.length > 1) {
            $.ajax({
                url: "{{ route('search.names') }}",
                type: "GET",
                data: { term: query },
                success: function (data) {
                    $('#nama-list').empty();
                    $.each(data, function (index, item) {
                        $('#nama-list').append(
                            '<a href="#" class="list-group-item list-group-item-action" data-telp="' +
                            (item.no_telp || '') + '">' + item.nama + '</a>'
                        );
                    });
                    if (data.length) { $('#nama-list').show(); } else { $('#nama-list').hide(); }
                }
            });
        } else {
            $('#nama-list').empty().hide();
        }
    });

    $('#nama-list').on('click', 'a', function (e) {
        e.preventDefault();
        $('#nama').val($(this).text());
        $('#No_Telp').val($(this).data('telp'));
        $('#nama-list').empty().hide();
    });

    $(document).on('click', function (event) {
        if (!$(event.target).closest('#nama').length && !$(event.target).closest('#nama-list').length) {
            $('#nama-list').empty().hide();
        }
    });

    // --- Pilih paket ---
    $('.pk').on('click', function () {
        $('.pk').removeClass('sel');
        $(this).addClass('sel');
        $('#id_paket').val($(this).data('id'));
        $('#btnMulai').prop('disabled', false);
    });
});
</script>
@endsection
