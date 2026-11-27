@extends('template2')

@section('content')
<style>
    .status-pending {
        color: red;
    }
    .status-berhasil {
        color: rgb(12, 207, 12);
    }
</style>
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
                    <table class="table">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>ID Transaksi</th>
                                <th>User</th>
                                <th>Alamat</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($transaksis as $no => $transaksi)
                                <tr>
                                    <td>{{ $no+1 }}</td>
                                    <td>{{ $transaksi->id }}</td>
                                    <td>{{ $transaksi->user->username }}</td>
                                    <td>{{ $transaksi->alamat }}</td>
                                    <td>Rp{{ number_format($transaksi->total_harga, 0, '.', '.') }}</td>
                                    <td>
                        @if($transaksi->status == 'pending')
                            <span class="status-pending">Pending</span>
                        @elseif($transaksi->status == 'berhasil')
                            <span class="status-berhasil">Berhasil</span>
                        @endif
                    </td>
                                    <td>{{ $transaksi->created_at }}</td>
                                    <td>
                                        <a href="{{ route('transaksis.show', $transaksi->id) }}" class="btn btn-info">Lihat
                                            Detail</a>
                                        <a href="{{ route('transaksi.bukti', $transaksi->id) }}"
                                            class="btn btn-primary">Lihat Bukti</a>
                                        <form action="{{ route('transaksi.verify', $transaksi->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success">Verifikasi</button>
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
@endsection
