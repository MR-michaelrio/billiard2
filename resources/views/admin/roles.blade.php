@extends('layout.main')
@section('page_title', 'Role')
@section('content')

<div class="row">
    <div class="col-md-5">
        {{-- Form tambah role --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Tambah Role</h3>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('roles.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nama Role</label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="{{ old('name') }}" placeholder="mis. kasir" required>
                    </div>
                    <button type="submit" class="btn btn-success">Tambah</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        {{-- Daftar role --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Role</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th style="width:60px;">#</th>
                            <th>Nama Role</th>
                            <th style="width:120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($roles as $i => $role)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $role->name }}</td>
                            <td>
                                @if($role->name === 'admin')
                                    <span class="text-muted">—</span>
                                @else
                                    <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus role {{ $role->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Belum ada role.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
