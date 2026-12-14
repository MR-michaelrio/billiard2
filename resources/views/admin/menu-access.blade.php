@extends('layout.main')
@section('page_title', 'Kelola Akses Menu')
@section('content')

<div class="row">
    <div class="col-12">
        {{-- Form tambah user baru --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Tambah User</h3>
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
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name">Nama</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select name="role" id="role" class="form-control" required>
                                    <option value="">- pilih role -</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @if($roles->isEmpty())
                                    <small class="text-danger">Belum ada role. Tambahkan dulu di menu <a href="{{ route('roles.index') }}">Role</a>.</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="form-group w-100">
                                <button type="submit" class="btn btn-success btn-block">Tambah</button>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">User baru otomatis bisa melihat semua menu; atur pembatasannya di tabel bawah.</small>
                </form>
            </div>
        </div>

        {{-- Daftar user + pengaturan akses --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Kelola Akses Menu User</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Centang menu yang boleh dilihat tiap user, lalu klik <strong>Simpan</strong> pada barisnya.
                    User dengan role <strong>admin</strong> selalu bisa melihat semua menu.
                </p>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th style="min-width:160px;">User</th>
                                <th>Role</th>
                                <th>Akses Menu</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($users as $user)
                            @php $isAdmin = $user->role === 'admin'; @endphp
                            <tr>
                                <td>
                                    <strong>{{ $user->name }}</strong><br>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </td>
                                <td>{{ $user->role ?? '-' }}</td>
                                <td>
                                    @if($isAdmin)
                                        <em class="text-muted">Admin — selalu melihat semua menu.</em>
                                    @else
                                        @php $allowed = $user->allowedMenuKeys(); @endphp
                                        <form action="{{ route('users.access.update', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="row">
                                                @foreach($menus as $key => $item)
                                                    <div class="col-6 col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                   name="menus[]" value="{{ $key }}"
                                                                   id="menu-{{ $user->id }}-{{ $key }}"
                                                                   {{ in_array($key, $allowed, true) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="menu-{{ $user->id }}-{{ $key }}">
                                                                {{ $item['label'] }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm mt-2">Simpan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Belum ada user.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
