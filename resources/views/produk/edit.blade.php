@extends('layout.main')
@section('page_title', 'Edit Produk')
@section('content')
<div class="row">
    <div class="col-lg-6 col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Edit Produk</h3>
            </div>
            @if($errors->any())
                <div class="card-body pb-0">
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                </div>
            @endif
            <form action="{{ route('produk.update', $produk->id_produk) }}" method="post">
                @method('PUT')
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="nama">Nama Produk</label>
                        <input type="text" class="form-control" id="nama" value="{{ old('nama_produk', $produk->nama_produk) }}" name="nama_produk" placeholder="Nama produk" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" class="form-control" id="harga" value="{{ old('harga', $produk->harga) }}" name="harga" placeholder="10000" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="qty">QTY</label>
                        <input type="number" class="form-control" name="qty" value="{{ old('qty', $produk->qty) }}" id="qty" placeholder="1" required>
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
