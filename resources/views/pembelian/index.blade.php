@extends('template2')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card">
            <div class="card-body">
                <h1 class="text-center mb-5">HISTORI PEMBELIAN BARANG</h1>
 <a href="{{ route('purchase.create') }}"><button type="button" class="btn btn-primary mb-3">
                         Input Pembelian
                     </button></a>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Nobukti</th>
                                <th>Nama Supplier</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Tanggal Pembelian</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($pembelian as $no => $item)
                            <tr>
                                <td>{{ $no+1 }}</td>
                                <td>{{ $item->no_bukti }}</td>
                                <td>{{ $item->suplier->nama }}</td>
                                <td>{{ $item->barang->nama }}</td>
                                <td>Rp{{ number_format($item->price, 0, '.', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp{{ number_format($item->total, 0, '.', '.') }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
















{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembelian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
        }
        .container {
            width: 80%;
            margin: auto;
            background-color: #2a2a72;
            padding: 20px;
            border-radius: 8px;
            color: white;
        }
        .form-section {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .form-section div {
            flex: 1 1 45%;
        }
        .form-section div label, .table-section th, .table-section td {
            display: block;
            margin-bottom: 5px;
        }
        .table-section {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table-section th, .table-section td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
            background-color: white;
            color: black;
        }
        .table-section th {
            background-color: #2a2a72;
            color: white;
        }
        .form-section .item-entry {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-section .item-entry div {
            flex: 1;
        }
        button {
            background-color: #2a2a72;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color: #4a4a9a;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-section">
        <div>
            <label for="no-bukti">NO bukti</label>
            <input type="text" id="no-bukti">
        </div>
        <div>
            <label for="tanggal-beli">Tanggal Beli</label>
            <input type="date" id="tanggal-beli">
        </div>
        <div>
            <label for="pemasok">Pemasok</label>
            <select id="pemasok">
                <option value="">--Pilih Pemasok--</option>
                <!-- Add options here -->
            </select>
        </div>
        <div>
            <label for="ket">Keterangan</label>
            <input type="text" id="ket">
        </div>
    </div>
    <div class="form-section item-entry">
        <div>
            <label for="nama-barang">Nama Barang</label>
            <input type="text" id="nama-barang">
        </div>
        <div>
            <label for="qty">QTY</label>
            <input type="number" id="qty">
        </div>
        <div>
            <label for="harga">Harga</label>
            <input type="number" id="harga">
        </div>
        <div>
            <button id="simpan">Simpan</button>
        </div>
    </div>
    <table class="table table-striped table-hover" border="">
                        <thead class="text-center">
                            <tr>
                                <th>ID</th>
                                <th>Nama Supplier</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Harga</th>

                                <th>Tanggal Pembelian</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($pembelian as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->suplier }}</td>
                                <td>{{ $item->barang->nama }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->price }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
</div>

<script>
    // Add JavaScript here to handle form actions and table updates
</script>

</body>
</html> --}}
