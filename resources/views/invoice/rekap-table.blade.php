@extends('layout.main')
@section('page_title', 'Rekap Table')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Rekap Table</h3>
            </div>

            <!-- Rekap Table -->
            <div class="card-body" id="rekap-table-container">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Waktu Mulai</th>
                            <th>Waktu Akhir</th>
                            <th>Rental ID</th>
                            <th>No Meja</th>
                            <th>Lama Waktu</th>
                            <th>Harga Table</th>
                            <th>Harga Makanan</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse(($data ?? []) as $rekap)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($rekap['tanggal'])->format('d-m-Y H:i:s') }}</td>
                            <td>{{ \Carbon\Carbon::parse($rekap['tanggalakhir'])->format('d-m-Y H:i:s') }}</td>
                            <td>{{ $rekap['id_rental'] }}</td>
                            <td>{{ $rekap['no_meja'] }}</td>
                            <td>{{ $rekap['lama_waktu'] }}</td>
                            <td>{{ number_format($rekap['mejatotal']) }}</td>
                            <td>{{ number_format($rekap['total_makanan']) }}</td>
                            <td>{{ number_format($rekap['total']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data.</td>
                        </tr>
                    @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Waktu Mulai</th>
                            <th>Waktu Akhir</th>
                            <th>Rental ID</th>
                            <th>No Meja</th>
                            <th>Lama Waktu</th>
                            <th>Harga Table</th>
                            <th>Harga Makanan</th>
                            <th>Total Harga</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection
