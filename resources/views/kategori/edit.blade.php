@extends('template2')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <h1 class="text-center mb-5">Edit Data Kategori</h1>
                    <a href="{{ route('kategori.index') }}" class="btn btn-primary mb-3">KEMBALI</a>
                    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nama" class="form-label">NAMA</label>
                            <input type="text" class="form-control" name="nama" id="nama" value="{{ $kategori->nama }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
