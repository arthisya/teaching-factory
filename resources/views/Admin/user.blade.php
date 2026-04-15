@include('Menu2.header')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data User</h6>
            <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#createUserModal">Tambah
                User</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Password (Hash)</th>
                            <th>Level</th>
                            <th>Program Studi</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->password }}</td>
                                <td>
                                    @if ($user->level == 1)
                                        User Biasa
                                    @elseif($user->level == 2)
                                        Pengurus Prodi
                                    @elseif($user->level == 3)
                                        Pengurus PCR
                                    @endif
                                </td>
                                <td>{{ $user->prod->nama_prod ?? '-' }}</td>
                                <td>{{ $user->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#editUserModal{{ $user->user_id }}">Edit</a>
                                    <form action="{{ route('user.destroy', $user->user_id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Create User -->
<div class="modal fade" id="createUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Level</label>
                        <select name="level" class="form-control" required>
                            <option value="1">User Biasa</option>
                            <option value="2">Pengurus Prodi</option>
                            <option value="3">Pengurus PCR</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Program Studi (Opsional)</label>
                        <select name="prod_id" class="form-control">
                            <option value="">-- Pilih Program Studi --</option>
                            @foreach ($prods as $prod)
                                <option value="{{ $prod->prod_id }}">{{ $prod->nama_prod }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
@foreach ($users as $user)
    <div class="modal fade" id="editUserModal{{ $user->user_id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('user.update', $user->user_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="{{ $user->username }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Password (Kosongkan jika tidak ingin diganti)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Level</label>
                            <select name="level" class="form-control" required>
                                <option value="1" {{ $user->level == 1 ? 'selected' : '' }}>User Biasa</option>
                                <option value="2" {{ $user->level == 2 ? 'selected' : '' }}>Pengurus Prodi
                                </option>
                                <option value="3" {{ $user->level == 3 ? 'selected' : '' }}>Pengurus PCR</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Program Studi (Opsional)</label>
                            <select name="prod_id" class="form-control">
                                <option value="">-- Pilih Program Studi --</option>
                                @foreach ($prods as $prod)
                                    <option value="{{ $prod->prod_id }}"
                                        {{ $user->prod_id == $prod->prod_id ? 'selected' : '' }}>
                                        {{ $prod->nama_prod }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@include('Menu2.footer')
