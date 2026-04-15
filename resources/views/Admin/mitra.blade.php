@include('Menu2.header')

<div class="container-fluid flex-fill">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Mitra</h6>
            <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#createMitraModal">Tambah Mitra</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama Mitra</th>
                            <th>Kontak / Email</th>
                            <th>Status Kerjasama</th>
                            <th>Kontribusi Peran</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mitras as $mitra)
                            <tr>
                                <td>{{ $mitra->nama_mitra }}</td>
                                <td>{{ $mitra->nomor_kontakemail }}</td>
                                <td>{{ $mitra->status_kerjasama ?? '-' }}</td>
                                <td>{{ $mitra->kontribusi_peran ?? '-' }}</td>
                                <td>{{ $mitra->created_at->format('d-m-Y') }}</td>

                                <td>
                                    <a href="#" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#editMitraModal{{ $mitra->mitra_id }}">Edit</a>

                                    <form action="{{ route('mitra.destroy', $mitra->mitra_id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin hapus?')">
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

<!-- Modal Create Mitra -->
<div class="modal fade" id="createMitraModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('mitra.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Mitra</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Mitra</label>
                        <input type="text" name="nama_mitra" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor / Email Kontak</label>
                        <input type="text" name="nomor_kontakemail" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Status Kerjasama</label>
                        <input type="text" name="status_kerjasama" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Kontribusi Peran</label>
                        <textarea name="kontribusi_peran" class="form-control"></textarea>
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

<!-- Modal Edit Mitra -->
@foreach ($mitras as $mitra)
<div class="modal fade" id="editMitraModal{{ $mitra->mitra_id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('mitra.update', $mitra->mitra_id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Mitra</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Mitra</label>
                        <input type="text" name="nama_mitra" class="form-control" value="{{ $mitra->nama_mitra }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor / Email Kontak</label>
                        <input type="text" name="nomor_kontakemail" class="form-control" value="{{ $mitra->nomor_kontakemail }}" required>
                    </div>

                    <div class="form-group">
                        <label>Status Kerjasama</label>
                        <input type="text" name="status_kerjasama" class="form-control" value="{{ $mitra->status_kerjasama }}">
                    </div>

                    <div class="form-group">
                        <label>Kontribusi Peran</label>
                        <textarea name="kontribusi_peran" class="form-control">{{ $mitra->kontribusi_peran }}</textarea>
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
