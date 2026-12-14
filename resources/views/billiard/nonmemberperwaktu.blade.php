@extends('layout.main')
@section('page_title', 'Meja ' . $no_meja)
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Non Member Per-Waktu — Meja {{ $no_meja }}</h3>
            </div>
            <form action="{{ route('bl.storenonmember2') }}" method="post">
                @csrf
                <input type="hidden" value="{{ $no_meja }}" name="no_meja">
                <div class="card-body">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama" autocomplete="off">
                        <div id="nama-list" class="list-group"></div>
                    </div>
                    <div class="form-group">
                        <label for="No_Telp">Nomor Telp</label>
                        <input type="text" class="form-control" id="No_Telp" name="no_telp" placeholder="08.......">
                    </div>
                    <div class="form-group">
                        <label for="lama">Lama Main</label>
                        <input type="time" class="form-control" name="lama_waktu" id="lama" value="00:00">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-play mr-1"></i> Mulai</button>
                    <a href="{{ route('bl.menunonmember', $no_meja) }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#nama').on('keyup', function() {
        var query = $(this).val();
        if (query.length > 1) {
            $.ajax({
                url: "{{ route('search.names') }}",
                type: "GET",
                data: { term: query },
                success: function(data) {
                    $('#nama-list').empty();
                    $.each(data, function(index, item) {
                        $('#nama-list').append('<a href="#" class="list-group-item list-group-item-action" data-id="'+ item.id +'" data-telp="'+ item.no_telp +'">' + item.nama + '</a>');
                    });
                    $('#nama-list').show();
                }
            });
        } else {
            $('#nama-list').empty().hide();
        }
    });

    $('#nama-list').on('click', 'a', function(e) {
        e.preventDefault();
        var nama = $(this).text();
        var no_telp = $(this).data('telp');
        $('#nama').val(nama);
        $('#No_Telp').val(no_telp);
        $('#nama-list').empty().hide();
    });

    $(document).on('click', function(event) {
        if (!$(event.target).closest('#nama').length && !$(event.target).closest('#nama-list').length) {
            $('#nama-list').empty().hide();
        }
    });
});
</script>
@endsection
