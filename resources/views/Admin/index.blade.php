@include('Menu2.header')

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Produk</h6>
            <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#createProdukModal">Tambah
                Produk</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Tanggal Pembuatan</th>
                            <th>Harga</th>
                            <th>Gambar</th>
                            <th>Pencipta</th>
                            <th>Mitra</th>
                            <th>Matkul</th>
                            <th>Bukti</th>
                            <th>Prodi</th> 
                            <th>Nomor Kontak</th> 
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $item)
                            <tr>
                                <td>{{ $item->nama_produk }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ Str::limit($item->deskripsi, 50) }}</td>
                                <td>{{ $item->status_ketersediaan }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_pembuatan)->format('d-m-Y') }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->gambar->count() > 0)
                                        <img src="{{ asset('storage/' . $item->gambar->first()->gambar) }}"
                                            width="50">
                                    @else
                                        <span>Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>
                                    @foreach ($item->cipta as $cipta)
                                        {{ $cipta->pencipta->nama_pencipta ?? '-' }}<br>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach ($item->kerjasama as $kerjasama)
                                        {{ $kerjasama->mitra->nama_mitra ?? '-' }}<br>
                                    @endforeach
                                </td>
                                 <td>
                                    @foreach ($item->collab as $collab)
                                        {{ $collab->matkul->nama_matkul ?? '-' }}<br>
                                    @endforeach
                                </td>
                                <td>
                                  @if ($item->bukti)
                                    <a href="{{ asset('storage/' . $item->bukti->dokumen) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-info">
                                        Lihat PDF
                                    </a>
                                @else
                                    <span>Tidak ada bukti</span>
                                @endif
                                </td>
                                  <td>
                                    {{ $item->prod->nama_prod ?? '-' }}
                                </td>
                                <td>
                                    {{ $item->nomor_kontak ?? '-' }} 
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#editProdukModal{{ $item->produk_id }}">Edit</a>
                                    <form action="{{ route('produk.destroy', $item->produk_id) }}" method="POST"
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

<!-- Modal Create Produk -->
<div class="modal fade" id="createProdukModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Jasa">Jasa</option>
                            <option value="Produk">Produk</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Status Ketersediaan</label>
                        <select name="status_ketersediaan" class="form-control" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Tidak Tersedia">Tidak Tersedia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Pembuatan</label>
                        <input type="date" name="tanggal_pembuatan" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Prodi</label>
                        <select name="prod_id" class="form-control" required>
                            <option value="">-- Pilih Prodi --</option>
                            @foreach ($prodi as $p)
                                <option value="{{ $p->prod_id }}">{{ $p->nama_prod }}</option>
                            @endforeach
                        </select>
                    </div>
                        <div class="form-group">
                            <label>Nomor Kontak</label>
                            <input type="text" name="nomor_kontak" class="form-control" required>
                        </div>
                    <div class="form-group">
                        <label>Gambar</label>
                        <input type="file" name="gambar[]" class="form-control" multiple>
                    </div>
                    <div class="form-group">
                        <label>Bukti Kerja Sama (PDF)</label>
                        <input type="file" name="bukti" class="form-control" accept="application/pdf">
                    </div>

                    <div class="form-group">
                        <label>Pencipta</label>
                        <select name="pencipta[]" class="form-control" required>
                            <option value="">-- Pilih Pencipta --</option>
                            @foreach ($pencipta as $pt)
                                <option value="{{ $pt->pencipta_id }}">{{ $pt->nama_pencipta }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Mitra</label>
                        <select name="mitra[]" class="form-control" multiple>
                            @foreach ($mitra as $m)
                                <option value="{{ $m->mitra_id }}">{{ $m->nama_mitra }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Tahan Ctrl untuk memilih lebih dari satu</small>
                    </div>
                    <div class="form-group">
                        <label>Matkul</label>
                        <select name="matkul[]" class="form-control" multiple>
                            @foreach ($matkul as $mt)
                                <option value="{{ $mt->matkul_id }}">{{ $mt->nama_matkul }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Tahan Ctrl untuk memilih lebih dari satu</small>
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

<!-- Modal Edit Produk -->
@foreach ($produk as $item)
    <div class="modal fade" id="editProdukModal{{ $item->produk_id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route('produk.update', $item->produk_id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Produk</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control"
                                value="{{ $item->nama_produk }}" required>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori" class="form-control" required>
                                <option value="Jasa" {{ $item->kategori == 'Jasa' ? 'selected' : '' }}>Jasa</option>
                                <option value="Produk" {{ $item->kategori == 'Produk' ? 'selected' : '' }}>Produk
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control">{{ $item->deskripsi }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Status Ketersediaan</label>
                            <select name="status_ketersediaan" class="form-control" required>
                                <option value="Tersedia"
                                    {{ $item->status_ketersediaan == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Tidak Tersedia"
                                    {{ $item->status_ketersediaan == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak
                                    Tersedia</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Pembuatan</label>
                            <input type="date" name="tanggal_pembuatan" class="form-control"
                                value="{{ \Carbon\Carbon::parse($item->tanggal_pembuatan)->format('Y-m-d') }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number" name="harga" class="form-control" value="{{ $item->harga }}"
                                required>
                        </div>
                            <div class="form-group">
                            <label>Prodi</label>
                            <select name="prod_id" class="form-control" required>
                                @foreach($prodi as $prod)
                                    <option value="{{ $prod->prod_id }}"
                                        {{ $item->prod_id == $prod->prod_id ? 'selected' : '' }}>
                                        {{ $prod->nama_prod }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                            <div class="form-group">
                                <label>Nomor Kontak</label>
                                <input type="text" name="nomor_kontak" class="form-control"
                                    value="{{ $item->nomor_kontak }}" required>
                            </div>

                        <div class="form-group">
                            <label>Gambar</label>
                            <input type="file" name="gambar[]" class="form-control" multiple> 
                            <div class="mt-2">
                                @foreach ($item->gambar as $img)
                                    <img src="{{ asset('storage/' . $img->gambar) }}" width="50"
                                        class="me-2 mb-2">
                                @endforeach
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Bukti Kerja Sama (PDF)</label>
                            <input type="file" name="bukti" class="form-control" accept="application/pdf">

                            @if($item->bukti)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $item->bukti->dokumen) }}" 
                                    target="_blank" class="btn btn-sm btn-primary">
                                        Lihat Bukti (PDF)
                                    </a>
                                    <p class="text-muted mt-1">{{ $item->bukti->nama_dokumen }}</p>
                                </div>
                            @endif
                        </div>
                     <div class="form-group">
                        <label>Pencipta</label>
                        <select name="pencipta[]" class="form-control" multiple required>
                            @foreach ($pencipta as $pt)
                                <option value="{{ $pt->pencipta_id }}"
                                    {{ $item->cipta->pluck('pencipta_id')->contains($pt->pencipta_id) ? 'selected' : '' }}>
                                    {{ $pt->nama_pencipta }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">
                            Tahan Ctrl untuk memilih lebih dari satu
                        </small>
                    </div>
                        <div class="form-group">
                            <label>Mitra</label>
                            <select name="mitra[]" class="form-control" multiple>
                                @foreach ($mitra as $m)
                                    <option value="{{ $m->mitra_id }}"
                                        {{ $item->kerjasama->pluck('mitra_id')->contains($m->mitra_id) ? 'selected' : '' }}>
                                        {{ $m->nama_mitra }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Tahan Ctrl untuk memilih lebih dari satu</small>
                        </div>

                        <div class="form-group">
                            <label>Matkul</label>
                            <select name="matkul[]" class="form-control" multiple>
                                @foreach ($matkul as $mt)
                                    <option value="{{ $mt->matkul_id }}"
                                        {{ $item->collab->pluck('matkul_id')->contains($mt->matkul_id) ? 'selected' : '' }}>
                                        {{ $mt->nama_matkul }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Tahan Ctrl untuk memilih lebih dari satu</small>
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