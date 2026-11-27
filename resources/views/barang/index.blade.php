 @extends('template2')

 @section('content')
     <div class="container-fluid">
         <div class="row">
             <div class="card">
                 <div class="card-body">
                     <h1 class="text-center mb-5">DATA BARANG</h1>
                     <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
                         Tambah Data
                     </button>
                     @if (session('success'))
                         <div class="alert alert-success" role="alert"> {{ session('success') }} </div>
                     @endif
                     <div class="table-responsive">
                         <table class="table table-striped table-hover">
                             <thead class="text-center">
                                 <tr>
                                     <th>ID</th>
                                     <th>KODE</th>
                                     <th>NAMA</th>
                                     <th>SATUAN</th>
                                     <th>KATEGORI</th>
                                     <th>SALDO AWAL</th>
                                     <th>HARGA BELI</th>
                                     <th>HARGA JUAL</th>
                                     <th>KADALUARSA</th>
                                     <th>GAMBAR</th>
                                     <th>PAJANG</th>
                                     <th>SALDO AKHIR</th>
                                     <th>KETERANGAN</th>
                                     <th>AKSI</th>
                                 </tr>
                             </thead>
                             <tbody class="text-center">
                                 @foreach ($barang as $no => $hasil)
                                     <tr>
                                         <th>{{ $no + 1 }}</td>
                                         <td>{{ $hasil->kode }}</td>
                                         <td>{{ $hasil->nama }}</td>
                                         <td>{{ $hasil->satuan->nama }}</td>
                                         <td>{{ $hasil->kategori->nama }}</td>
                                         <td>{{ $hasil->saldoawal }}</td>
                                         <td>Rp{{ number_format($hasil->hargabeliakhir, 0, '.', '.') }}</td>
                                         <td>Rp{{ number_format($hasil->hargajual, 0, '.', '.') }}</td>
                                         <td>{{ $hasil->tglexp }}</td>
                                         <td>
                                             @foreach (json_decode($hasil->foto) as $path)
                                                 <img src="{{ Storage::url($path) }}" width="50" height="50">
                                             @endforeach
                                         </td>
                                         <td>{{ $hasil->pajang }}</td>
                                         <td>{{ $hasil->saldoakhir}}</td>

                                         <td>{{ $hasil->keterangan }}</td>
                                         <td>
                                             <form id="deleteForm_{{ $hasil->id }}"
                                                 action="{{ route('barang.destroy', $hasil->id) }}" method="post">
                                                 @csrf
                                                 @method('delete')
                                                 <a href="{{ url('/barang/' . $hasil->id . '/edit') }}"
                                                     class="btn btn-success"><i class="bi bi-pencil-square"></i></a>
                                                 <button type="button" class="btn btn-danger"
                                                     onclick="confirmDelete('{{ $hasil->id }}')"><i
                                                         class="bi bi-trash"></i></button>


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
     </div>

     <!-- Modal Tambah Data -->

     <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
         <div class="modal-dialog">
             <div class="modal-content">
                 <!-- Form tambah data -->
                 <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                     @csrf
                     <div class="modal-header">
                         <h5 class="modal-title" id="tambahModalLabel">Tambah Data Barang</h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="modal-body">
                         <div class="mb-3">
                             <label for="kode" class="form-label">KODE</label>
                             <input type="text" class="form-control" name="kode" id="kode">
                         </div>
                         <div class="mb-3">
                             <label for="nama" class="form-label">NAMA</label>
                             <input type="text" class="form-control" name="nama" id="nama">
                         </div>
                         <div class="mb-3">
                             <label for="idsatuan" class="form-label">SATUAN</label>
                             <select name="idsatuan" id="idsatuan" required class="form-control">
                                 <option>--pilih--</option>
                                 @foreach ($satuan as $s)
                                     <option value="{{ $s->id }}" {{ $s->nama == $s->id ? 'selected ' : '' }}>
                                         {{ $s->nama }}</option>
                                 @endforeach
                             </select>
                         </div>
                         <div class="mb-3">
                             <label for="idkategori" class="form-label">KATEGORI</label>
                             <select name="idkategori" id="idkategori" required class="form-control">
                                 <option>--pilih--</option>
                                 @foreach ($kategori as $k)
                                     <option value="{{ $k->id }}" {{ $k->nama == $k->id ? 'selected ' : '' }}>
                                         {{ $k->nama }}</option>
                                 @endforeach
                             </select>
                         </div>
                         <div class="mb-3">
                             <label for="saldoawal" class="form-label">SALDO AWAL</label>
                             <input type="text" class="form-control" name="saldoawal" id="saldoawal">
                         </div>
                         <div class="mb-3">
                             <label for="hargabeliakhir" class="form-label">HARGA BELI</label>
                             <input type="text" class="form-control" name="hargabeliakhir" id="hargabeliakhir">
                         </div>
                         <div class="mb-3">
                             <label for="hargajual" class="form-label">HARGA JUAL</label>
                             <input type="text" class="form-control" name="hargajual" id="hargajual">
                         </div>
                         <div class="mb-3">
                             <label for="tglexp" class="form-label">KADALUARSA</label>
                             <input type="date" class="form-control" name="tglexp" id="tglexp">
                         </div>
                         <div class="mb-3">
                             <label for="foto" class="form-label">FOTO</label>
                             <input type="file" class="form-control" id="foto" name="foto[]" multiple
                                 accept="image/*" onchange="previewImages()">
                         </div>
                         <div id="preview" class="row" rows=></div>

                         <div class="mt-3"><img id="output" width="220"></div>
                         <div class="mb-3">
                             <label for="pajang" class="form-label">PAJANG</label>
                             <select name="pajang" id="pajang" required class="form-control">
                                 <option value="Ya">Ya</option>
                                 <option value="Tidak">Tidak</option>
                             </select>
                         </div>

                         <div class="mb-3">
                             <label for="keterangan" class="form-label">DESKRIPSI</label>
                             <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                         </div>
                         <div class="modal-footer">
                             <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                             <button type="submit" class="btn btn-primary">Tambah</button>
                         </div>
                 </form>
             </div>
         </div>
     </div>

     <!-- Modal Edit Data -->
     {{-- <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Form edit data -->
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Data Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="edit_nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="edit_nama" name="nama">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}

     <script>
         function previewImages() {
             const preview = document.getElementById('preview');
             preview.innerHTML = ''; // Clear existing previews
             const files = document.getElementById('foto').files;

             Array.from(files).forEach(file => {
                 if (file.type.startsWith('image/')) {
                     const img = document.createElement('img');
                     img.classList.add('img-fluid', 'm-2');
                     img.style.maxHeight = '150px';
                     img.style.maxWidth = '150px';
                     img.src = URL.createObjectURL(file);
                     preview.appendChild(img);
                 }
             });
         }
     </script>
 @endsection
