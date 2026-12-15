<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Server realtime (opsional)
    |--------------------------------------------------------------------------
    |
    | URL server socket Node untuk sinkron antar-layar secara realtime.
    | Biarkan KOSONG untuk mode offline/standalone (mis. tablet Android) —
    | aplikasi tetap berjalan penuh, timer meja dihitung dari waktu_akhir
    | di sisi klien, tanpa panggilan jaringan apa pun ke Node.
    |
    | Isi mis. "http://127.0.0.1:3001" bila ingin memakai push realtime.
    |
    */

    'push_url' => env('REALTIME_PUSH_URL', ''),

    // Batas waktu (detik) tiap kirim push, agar tidak menggantung UI.
    'timeout' => (float) env('REALTIME_TIMEOUT', 0.5),

];
