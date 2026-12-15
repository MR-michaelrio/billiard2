@extends('layout.main')
@section('page_title', 'Pengaturan Umum')
@section('content')

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pengaturan Umum</h3>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="app_name">Nama Website</label>
                        <input type="text" name="app_name" id="app_name" class="form-control"
                               value="{{ old('app_name', $appName) }}" required>
                        <small class="text-muted">Dipakai di judul tab browser dan logo di sidebar.</small>
                    </div>
                    <div class="form-group">
                        <label for="jumlah_meja">Jumlah Meja</label>
                        <input type="number" name="jumlah_meja" id="jumlah_meja" class="form-control"
                               min="1" max="100" value="{{ old('jumlah_meja', $jumlahMeja) }}" required>
                        <small class="text-muted">
                            Jumlah meja billiard. Meja diberi nomor 1 sampai angka ini. Mengurangi jumlah akan menghapus meja bernomor paling besar.
                        </small>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Backup &amp; Restore Data</h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <h6 class="font-weight-bold">Backup</h6>
                <p class="text-muted mb-2">
                    Unduh seluruh data (produk, paket, transaksi, pengguna, pengaturan) menjadi satu berkas <code>.json</code>. Simpan di tempat aman sebagai cadangan.
                </p>
                <a href="{{ route('settings.backup') }}" class="btn btn-success mb-4">
                    <i class="fas fa-download"></i> Unduh Backup
                </a>

                <hr>

                <h6 class="font-weight-bold">Restore</h6>
                <p class="text-muted mb-2">
                    Pulihkan data dari berkas backup. <strong class="text-danger">Peringatan:</strong> seluruh data saat ini akan diganti dengan isi berkas backup.
                </p>
                <form action="{{ route('settings.restore') }}" method="POST" enctype="multipart/form-data"
                      onsubmit="return confirm('Pulihkan data dari backup? Semua data saat ini akan DIGANTI dan tidak bisa dikembalikan.');">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="file" accept=".json,application/json" class="form-control-file" required>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-upload"></i> Pulihkan dari Backup
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
