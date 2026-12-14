@extends('layout.main')
@section('page_title', 'Meja')
@section('content')
<style>
    .meja-link{ text-decoration:none; display:block; color:inherit; }
    .meja-link:hover .card{ transform:translateY(-3px); box-shadow:0 12px 26px rgba(16,24,40,.1); }
    .meja-link .card{ transition:.15s; border-radius:18px; overflow:hidden; margin-bottom:22px; position:relative; }
    .meja-link .card::before{ content:''; position:absolute; top:0; left:0; right:0; height:5px; z-index:2; }
    .meja-link .card.st-green::before{ background:#10b981; }
    .meja-link .card.st-amber::before{ background:#f59e0b; }
    .meja-link .card.st-red::before{ background:#ef4444; }
    .meja-link .card-body{ padding:18px; }

    .meja-head{ display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:14px; }
    .meja-no{ font-size:18px; font-weight:800; color:#0f172a; line-height:1.1; }
    .meja-type{ font-size:12px; color:#7b8395; font-weight:500; margin-top:2px; }
    .meja-pill{ font-size:10.5px; font-weight:800; padding:5px 10px; border-radius:20px; letter-spacing:.02em; white-space:nowrap; }
    .pill-green{ background:#dcfce7; color:#15803d; }
    .pill-amber{ background:#fef3c7; color:#b45309; }
    .pill-red{ background:#fee2e2; color:#b91c1c; }

    /* "felt" meja + timer */
    .meja {
        color:#fff;
        width:100%;
        min-height:96px;
        border-radius:14px;
        display:flex;
        align-items:center;
        justify-content:center;
        text-align:center;
        box-shadow:inset 0 1px 8px rgba(0,0,0,.14);
    }
    .meja-green  { background:linear-gradient(135deg,#34d399,#10b981); }
    .meja-yellow { background:linear-gradient(135deg,#fbbf24,#f59e0b); }
    .meja-red    { background:linear-gradient(135deg,#fb7185,#ef4444); }

    .countdown, .stopwatch {
        font-weight:800;
        color:#fff;
        font-size:27px;
        letter-spacing:1px;
        font-variant-numeric:tabular-nums;
        text-shadow:0 1px 3px rgba(0,0,0,.25);
    }

    .meja-info{ display:flex; justify-content:space-between; align-items:center; font-size:12.5px; margin-top:14px; }
    .meja-info span{ color:#7b8395; }
    .meja-info b{ color:#0f172a; font-weight:700; text-transform:capitalize; }

    .meja-btn{
        margin-top:14px; text-align:center; font-size:13.5px; font-weight:700;
        padding:11px 0; border-radius:11px; color:#fff;
        background:linear-gradient(135deg,#6366f1,#8b5cf6);
        box-shadow:0 8px 16px rgba(99,102,241,.3);
    }
    .meja-btn.btn-idle{ background:#f1f3f9; color:#4f46e5; box-shadow:none; }

    .divider { height:20px; background-color:#000; margin:20px 0; }
    .kasir {
        writing-mode: vertical-rl; text-align:center; background-color:#5f5f5f;
        color:#fff; padding:100px 10px; font-size:24px; justify-content:center;
    }
</style>

<div class="container-fluid">
    <div class="row">
        @foreach($meja_rental as $mi)
            @php
                $st = $mi['status'] ?? 'kosong';
                if (in_array($st, ['lanjut','tambahanlanjut','baru','tambahan'])) { $pill='BERJALAN'; $pillClass='pill-amber'; $stClass='st-amber'; }
                elseif ($st === 'selesai') { $pill='WAKTU HABIS'; $pillClass='pill-red'; $stClass='st-red'; }
                else { $pill='KOSONG'; $pillClass='pill-green'; $stClass='st-green'; }
                $isIdle = ($pill === 'KOSONG');
            @endphp
            <div class="col-6 col-md-4 col-lg-3">
                <a href="#" class="menu-link meja-link"
                   data-nomor-meja="{{ $mi['nomor_meja'] }}"
                   data-idle="{{ $isIdle ? 1 : 0 }}"
                   data-status="{{ $st }}">
                    <div class="card {{ $stClass }}">
                        <div class="card-body">
                            <div class="meja-head">
                                <div>
                                    <div class="meja-no">Meja {{ $mi['nomor_meja'] }}</div>
                                </div>
                                <span class="meja-pill {{ $pillClass }}">{{ $pill }}</span>
                            </div>

                            <div class="meja {{ $st === 'lanjut' ? 'meja-yellow' : ($mi['waktu_akhir'] ? 'meja-yellow' : 'meja-green') }}"
                                 data-end-time="{{ $mi['waktu_akhir'] }}"
                                 data-start-time="{{ $mi['waktu_mulai'] }}"
                                 data-nomor-meja="{{ $mi['nomor_meja'] }}">
                                <div class="{{ in_array($mi['status'], ['lanjut','tambahanlanjut']) ? 'stopwatch' : 'countdown' }}"
                                     data-status="{{ $st }}">
                                    @if($mi['status'] === 'lanjut' || $mi['status'] === 'tambahanlanjut')
                                        00:00:00
                                    @elseif($mi['status'] === 'tambahan')
                                        {{ $mi['waktu_akhir'] ?? 'Siap' }}
                                    @elseif($mi['status'] === 'selesai')
                                        00:00:00
                                    @elseif(empty($mi['status']) || $mi['status'] === 'kosong')
                                        Siap
                                    @else
                                        Siap
                                    @endif
                                </div>
                            </div>

                            @if(!empty($mi['pelanggan']))
                                <div class="meja-info">
                                    <span>Pelanggan</span>
                                    <b>{{ $mi['pelanggan'] }}</b>
                                </div>
                            @endif
                            <div class="meja-info">
                                <span>Tarif</span>
                                <b>Rp {{ number_format($tarif_jam ?? 0, 0, ',', '.') }}/jam</b>
                            </div>
                            <div class="meja-info">
                                <span>Status</span>
                                <b>{{ $st }}</b>
                            </div>

                            <div class="meja-btn {{ $isIdle ? 'btn-idle' : '' }}">
                                {{ $isIdle ? 'Mulai Sewa' : 'Kelola Meja' }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const links = document.querySelectorAll('.menu-link');

        links.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();

                const nomorMeja = this.getAttribute('data-nomor-meja');
                const status = this.getAttribute('data-status');
                const isIdle = this.getAttribute('data-idle') === '1';

                // Meja kosong -> layar sewa cepat (cari nama + pilih paket).
                if (isIdle) {
                    window.location.href = `/bl/sewa/${nomorMeja}`;
                    return;
                }

                let lamaMain = '00:00:00';
                if (status === 'lanjut' || status === 'tambahanlanjut') {
                    lamaMain = this.querySelector('.stopwatch').innerText;
                }

                window.location.href = `/bl/menu/${nomorMeja}?lama_main=${lamaMain}`;
            });
        });
    });

    // --- COUNTDOWN ---
    function startCountdown(element, endTime) {
    function parseDateTime(dateTimeStr) {
        if (!dateTimeStr) return new Date();
        return new Date(dateTimeStr.replace(' ', 'T'));
    }

    // Tambahkan class kuning saat countdown dimulai
    element.querySelector('.meja').classList.remove('meja-green', 'meja-red');
    element.querySelector('.meja').classList.add('meja-yellow');

    function updateCountdown() {
        const now = new Date().getTime();
        const endTimeMillis = parseDateTime(endTime).getTime();
        const timeRemaining = endTimeMillis - now;

        if (timeRemaining <= 0) {
            element.querySelector('.countdown').innerHTML = "00:00:00";
            element.querySelector('.meja').classList.remove('meja-green', 'meja-yellow');
            element.querySelector('.meja').classList.add('meja-red');
            return;
        }

        const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

        element.querySelector('.countdown').innerHTML =
            `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
}

    // --- STOPWATCH ---
    function startStopwatch(element, startTime) {
        const start = startTime ? new Date(startTime.replace(' ', 'T')).getTime() : new Date().getTime();
        element.querySelector('.meja').classList.remove('meja-green');
        element.querySelector('.meja').classList.add('meja-yellow');

        function updateStopwatch() {
            const now = new Date().getTime();
            const elapsed = now - start;

            const hours = Math.floor((elapsed % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((elapsed % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((elapsed % (1000 * 60)) / 1000);

            element.querySelector('.stopwatch').innerHTML =
                `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        updateStopwatch();
        setInterval(updateStopwatch, 1000);
    }

    // --- RESET STOPWATCH ---
    function resetStopwatch(noMeja) {
        const element = document.querySelector(`.meja[data-nomor-meja="${noMeja}"]`);
        if (element) {
            const stopwatchElement = element.closest('.card-body').querySelector('.stopwatch');
            if (stopwatchElement) {
                stopwatchElement.innerHTML = '00:00:00';
            }
            element.classList.remove('meja-yellow', 'meja-red');
            element.classList.add('meja-green');
        }
    }

    // --- INIT TIMER BERDASARKAN STATUS ---
    document.addEventListener('DOMContentLoaded', function () {
        const timerElements = document.querySelectorAll('.countdown, .stopwatch');

        timerElements.forEach(element => {
            const status = element.getAttribute('data-status') || 'kosong';
            const cardBody = element.closest('.card-body');
            const meja = cardBody.querySelector('.meja');
            const startTime = meja.getAttribute('data-start-time');
            const endTimeString = meja.getAttribute('data-end-time');
            console.log("endTimeString",endTimeString);
            meja.classList.remove('meja-green', 'meja-yellow', 'meja-red');

            switch (status) {
                case 'baru':
                    if (endTimeString) {
                        startCountdown(cardBody, endTimeString);
                    } else {
                        element.innerHTML = "00:00:00";
                        meja.classList.add('meja-green');
                    }
                    break;

                case 'lanjut':
                    startStopwatch(cardBody, startTime);
                    break;

                case 'tambahan':
                    if (endTimeString) {
                        startCountdown(cardBody, endTimeString);
                    }
                    break;

                case 'selesai':
                    element.innerHTML = "00:00:00";
                    meja.classList.add('meja-red');
                    break;

                case 'tambahanlanjut':
                    startStopwatch(cardBody, startTime);
                    break;

                default:
                    element.innerHTML = "Siap";
                    meja.classList.add('meja-green');
            }
        });
    });

    // --- HANDLE RESPONSE ---
    function handleSuccessResponse(data) {
        if (data.success) {
            resetStopwatch(data.no_meja);
            showAlert('Success','Order submitted successfully','success');
            window.location.href = '{{ route("bl.index") }}';
        } else {
            showAlert('Error','There was an error submitting the order','error');
        }
    }
</script>
@endsection
