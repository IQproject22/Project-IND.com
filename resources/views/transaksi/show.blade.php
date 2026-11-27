@extends('template2')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <h1 class="text-center mb-5">TRANSAKSI PENGGUNA</h1>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class=" mb-3">
                        <div class="card-body">
                            <h5>ID Transaksi: {{ $transaksi->id }}</h5>
                            <p>Pengguna: {{ $transaksi->user->username }}</p>
                            <p>Status: {{ $transaksi->status }}</p>
                            <p>Total Harga: Rp{{ number_format($transaksi->total_harga, 0, '.', '.') }}</p>
                            <h5>Detail Produk</h5>
                            <table class="table">
                                <thead class="text-center">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Total Harga</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    @foreach ($transaksi->details as $detail)
                                        <tr>
                                            <td>{{ $detail->product->nama }}</td>
                                            {{-- <td>{{ $detail->product->hargajual }}</td> --}}
                                            <td> Rp{{ number_format($detail->product->hargajual, 0, '.', '.') }}</td>
                                            <td>{{ $detail->quantity }}</td>
                                            <td> Rp{{ number_format($detail->total_harga, 0, '.', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <h4>Verifikasi Pembayaran</h4>
                    <form action="{{ route('transaksi.verify', $transaksi->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        {{-- <div class="form-group">
                            <label for="bukti_pembayaran">Unggah Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                                class="form-control @error('bukti_pembayaran') is-invalid @enderror">
                            @error('bukti_pembayaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}

                        <button type="submit" class="btn btn-success mt-3">Verifikasi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
