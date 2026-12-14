@extends('layout.main')
@section('page_title', 'Meja ' . $no_meja)
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Pilih Aksi — Meja {{ $no_meja }}</h3>
            </div>
            <div class="card-body">
                <a href="{{ route('bl.menunonmember', $no_meja) }}" class="btn btn-block btn-primary btn-lg mb-2">
                    <i class="fas fa-play mr-1"></i> Mulai / Non Member
                </a>
                @if(!empty($aktif) && $aktif)
                    <a href="{{ route('bl.tambahwaktu', $no_meja) }}" class="btn btn-block btn-info btn-lg mb-2">
                        <i class="fas fa-clock mr-1"></i> Tambah Waktu
                    </a>
                    <button class="btn btn-block btn-danger btn-lg btn-stop" data-nomor-meja="{{ $no_meja }}">
                        <i class="fas fa-stop mr-1"></i> Stop &amp; Bayar
                    </button>
                @endif
                <a href="{{ route('bl.index') }}" class="btn btn-block btn-default mt-2">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const lamaMain = urlParams.get('lama_main');

        document.querySelectorAll('.btn-stop').forEach(button => {
            button.addEventListener('click', function () {
                const nomorMeja = this.getAttribute('data-nomor-meja');
                window.location.href = `/stop/${nomorMeja}?lama_main=${lamaMain}`;
            });
        });
    });
</script>
@endsection
