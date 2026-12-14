@extends('layout.main')
@section('page_title', 'Paket')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Paket</h3>
                <a href="{{ route('paket.create') }}" class="btn btn-primary btn-sm ml-auto">
                    <i class="fas fa-plus mr-1"></i> Tambah Paket
                </a>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nama Paket</th>
                            <th>Jam</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center" style="width:120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($paket as $p)
                        <tr>
                            <td>{{ $p->nama ?? '-' }}</td>
                            <td>{{ $p->jam }}</td>
                            <td class="text-right">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('paket.edit', $p->id_paket) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('paket.destroy', $p->id_paket) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus paket ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada paket.</td></tr>
                    @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Nama Paket</th>
                            <th>Jam</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
