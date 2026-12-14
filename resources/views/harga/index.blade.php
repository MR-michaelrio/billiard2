@extends('layout.main')
@section('page_title', 'Harga Rental')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Harga Rental</h3>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center" style="width:120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($harga as $p)
                        <tr>
                            <td>{{ $p->jenis }}</td>
                            <td class="text-right">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('harga.edit', $p->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('harga.destroy', $p->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus harga {{ $p->jenis }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data harga.</td></tr>
                    @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Jenis</th>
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
