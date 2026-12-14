@extends('layout.main')
@section('page_title', 'Tambah Member')
@section('content')
<div class="row">
    <div class="col-lg-6 col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Member</h3>
            </div>
            @if($errors->any())
                <div class="card-body pb-0">
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                </div>
            @endif
            <form action="{{ route('member.store') }}" method="post">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="nama">Nama Member</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Nama" required>
                    </div>
                    <div class="form-group">
                        <label for="no_telp">No Telp</label>
                        <input type="text" class="form-control" id="no_telp" name="no_telp" value="{{ old('no_telp') }}" placeholder="08.......">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control" name="alamat" id="alamat" rows="3" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="mulai_member">Mulai Member</label>
                        <input type="date" class="form-control" id="mulai_member" name="mulai_member" value="{{ old('mulai_member') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="durasi">Durasi</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="durasi" id="durasi" value="{{ old('durasi') }}" placeholder="1" required>
                            <div class="input-group-append"><span class="input-group-text">Bulan</span></div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                    <a href="{{ route('member.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
