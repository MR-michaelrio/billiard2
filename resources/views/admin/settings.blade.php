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
</div>

@endsection
