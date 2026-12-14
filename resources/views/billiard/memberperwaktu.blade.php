@extends('layout.main')
@section('page_title', 'Meja ' . $no_meja)
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Member Per-Waktu — Meja {{ $no_meja }}</h3>
            </div>
            <form action="{{ route('bl.storemember') }}" method="post">
                @csrf
                <input type="hidden" value="{{ $no_meja }}" name="no_meja">
                <div class="card-body">
                    <div class="form-group">
                        <label for="nama">Nama Member</label>
                        <select class="form-control select2" id="nama" name="nama" style="width: 100%;">
                            @foreach($member as $m)
                                <option value="{{ $m->id_member }}">{{ $m->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="lama">Lama Main</label>
                        <input type="time" class="form-control" name="lama_waktu" id="lama" value="00:00">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-play mr-1"></i> Mulai</button>
                    <a href="{{ route('bl.menumember', $no_meja) }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
