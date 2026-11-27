@extends('template2')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <h1 class="text-center mb-5">Edit Data Barang</h1>
                    <a href="{{ route('barang.index') }}" class="btn btn-primary mb-3">KEMBALI</a>
                    <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="kode" class="form-label">KODE</label>
                            <input type="text" class="form-control" name="kode" id="kode"
                                value="{{ $barang->kode }}">
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">NAMA</label>
                            <input type="text" class="form-control" name="nama" id="nama"
                                value="{{ $barang->nama }}">
                        </div>
                        <div class="mb-3">
                            <label for="idsatuan" class="form-label">SATUAN</label>
                            <select name="idsatuan" id="idsatuan" required class="form-control">
                                @foreach ($satuan as $s)
                                    <option value="{{ $s->id }}" {{ $s->id == $barang->idsatuan ? 'selected' : '' }}>
                                        {{ $s->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="idkategori" class="form-label">KATEGORI</label>
                            <select name="idkategori" id="idkategori" required class="form-control">
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id }}"
                                        {{ $k->id == $barang->idkategori ? 'selected' : '' }}> {{ $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="saldoawal" class="form-label">SALDO</label>
                            <input type="text" class="form-control" name="saldoawal" id="saldoawal"
                                value="{{ $barang->saldoawal }}">
                        </div>
                        <div class="mb-3">
                            <label for="hargabeliakhir" class="form-label">HARGA BELI</label>
                            <input type="text" class="form-control" name="hargabeliakhir" id="hargabeliakhir"
                                value="{{ $barang->hargabeliakhir }}">
                        </div>
                        <div class="mb-3">
                            <label for="hargajual" class="form-label">HARGA JUAL</label>
                            <input type="text" class="form-control" name="hargajual" id="hargajual"
                                value="{{ $barang->hargajual }}">
                        </div>
                        <div class="mb-3">
                            <label for="tglexp" class="form-label">KADALUARSA</label>
                            <input type="date" class="form-control" name="tglexp" id="tglexp"
                                value="{{ $barang->tglexp }}">
                        </div>

                        {{-- <div class="mb-3">
                            <label for="foto" class="form-label">FOTO</label>
                            <input type="file" class="form-control" id="foto" name="foto[]" multiple accept="image/*"
                                onchange="document.getElementById('output').src = window.URL.createObjectURL(this.files[0])">
                        </div> --}}
                        <div class="mb-3">
                            <div class="mb-3">
                                <label for="foto" class="form-label">FOTO</label>
                                <input type="file" class="form-control" id="foto" name="foto[]" multiple
                                    accept="image/*" onchange="previewImages()">
                            </div>
                            <div id="preview" class="row">
                                @foreach (json_decode($barang->foto) as $path)
                                    <div class="col-md-3">
                                        <img src="{{ Storage::url($path) }}" class="img-fluid img-thumbnail mb-2"
                                            style="max-height: 150px; max-width: 150px;">
                                    </div>
                                @endforeach
                            </div>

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
                            <div class="mb-3">
                                <label for="pajang" class="form-label">PAJANG</label>
                                <select name="pajang" id="pajang" required class="form-control">
                                    <option value="Ya" {{ $barang->pajang == 'Ya' ? 'selected' : '' }}>Ya</option>
                                    <option value="Tidak" {{ $barang->pajang == 'Tidak' ? 'selected' : '' }}>Tidak
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">DESKRIPSI</label>
                                <textarea class="form-control" id="deskripsi" name="keterangan" rows="3">{{ $barang->keterangan }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>


                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
