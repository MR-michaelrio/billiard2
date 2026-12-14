@extends('layout.main')
@section('page_title', 'Tambah Produk')
@section('content')
<div class="row">
    <div class="col-lg-6 col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Produk</h3>
            </div>
            @if($errors->any())
                <div class="card-body pb-0">
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                </div>
            @endif
            <form action="{{ route('produk.store') }}" method="post">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="nama">Nama Produk</label>
                        <input type="text" class="form-control" id="nama" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Nama produk" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga') }}" placeholder="10000" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="qty">QTY</label>
                        <input type="number" class="form-control" name="qty" id="qty" value="{{ old('qty') }}" placeholder="1" required>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                    <a href="{{ route('pr.stok') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
