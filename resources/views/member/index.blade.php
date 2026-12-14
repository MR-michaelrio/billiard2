@extends('layout.main')
@section('page_title', 'Member')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Member</h3>
                <a href="{{ route('member.create') }}" class="btn btn-primary btn-sm ml-auto">
                    <i class="fas fa-plus mr-1"></i> Tambah Member
                </a>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Id Member</th>
                            <th>Nama</th>
                            <th>Mulai Member</th>
                            <th>Akhir Member</th>
                            <th class="text-center" style="width:120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($members as $p)
                        <tr>
                            <td>{{ $p->id_member }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->mulai_member }}</td>
                            <td>{{ $p->akhir_member }}</td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('member.edit', $p->id_member) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('member.destroy', $p->id_member) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus member {{ $p->nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada member.</td></tr>
                    @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Id Member</th>
                            <th>Nama</th>
                            <th>Mulai Member</th>
                            <th>Akhir Member</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
