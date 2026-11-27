 @extends('template2')

 @section('content')
     <div class="container-fluid">
         <div class="row">
             <div class="card">
                 <div class="card-body">
                     <h1 class="text-center mb-5">HISTORI PEMBELIAN BARANG</h1>
                     <div class="container">
                         <h2>Mutasi Stok</h2>
                         <table class="table">
                             <thead>
                                 <tr>
                                     <th>No</th>
                                     <th>Barang</th>
                                     <th>Jenis</th>
                                     <th>Jumlah</th>
                                     <th>Tanggal</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @foreach ($mutasis as $mutasi)
                                     <tr>
                                         <td>{{ $loop->iteration }}</td>
                                         <td>{{ $mutasi->barang->nama }}</td>
                                         <td>{{ $mutasi->jenis }}</td>
                                         <td>{{ $mutasi->jumlah }}</td>
                                         <td>{{ $mutasi->created_at }}</td>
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
