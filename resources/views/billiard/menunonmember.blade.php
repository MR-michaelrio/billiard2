@extends('layout.main')
@section('page_title', 'Meja ' . $no_meja)
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Non Member — Meja {{ $no_meja }}</h3>
            </div>
            <div class="card-body">
                <a href="{{ route('bl.nonmemberlanjutan', $no_meja) }}" class="btn btn-block btn-primary btn-lg mb-2">
                    <i class="fas fa-infinity mr-1"></i> Lanjutan
                </a>
                <a href="{{ route('bl.nonmemberperwaktu', $no_meja) }}" class="btn btn-block btn-primary btn-lg">
                    <i class="fas fa-hourglass-half mr-1"></i> Per-Waktu
                </a>
                <a href="{{ route('bl.menu', $no_meja) }}" class="btn btn-block btn-default mt-2">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
