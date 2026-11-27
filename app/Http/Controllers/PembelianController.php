<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\suplier;
use App\Models\pembelian;
use App\Models\Mutasistok;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    public function index()
{
    // Mengambil data pembelian, bisa disesuaikan dengan kebutuhan sorting atau filter lainnya
    $pembelian = pembelian::with('barang', 'suplier')->orderBy('created_at', 'desc')->get();
    $suplier = suplier::all();

     return view('pembelian.index',['pembelian'=> $pembelian, 'suplier'=> $suplier]);
}


    public function create()
    {
        $barang = barang::all();
        $suplier= suplier::all();
        return view('pembelian.create',['barang' => $barang, 'suplier'=> $suplier]);
    }

    //  public function getHarga($id)
    // {
    //     $barang = barang::find($id);

    //     if ($barang) {
    //         return response()->json(['harga' => $barang->harga]);
    //     }

    //     return response()->json(['harga' => 0], 404);
    // }


public function store(Request $request)
{
    $request->validate([
        'barang_id' => 'required',
        'quantity' => 'required|integer|min:1',
        'price' => 'required|numeric|min:0',
        'idsuplier' => 'required|string|max:255',
        'total'=>'required',
    ]);

    // Buat record pembelian baru
     $pembelian = new pembelian();
        $pembelian->barang_id = $request->barang_id;
        $pembelian->quantity = $request->quantity;
        $pembelian->idsuplier = $request->idsuplier;
        $pembelian->price = $request->price;
        $pembelian->total = $request->total;

    $pembelian->no_bukti = 'G-' . strtoupper(Str::random(8)); // Nomor bukti dengan kode depan G- dan random 8 karakter

    // Simpan pembelian
    $pembelian->save();




    // Update saldo awal di tabel Barang
    $barang = Barang::find($request->barang_id);
    $barang->saldoakhir += $request->quantity;
    $barang->save();

     Mutasistok::create([
        'barang_id' => $request->barang_id,
        'jenis' => 'pembelian',
        'jumlah' => $request->quantity,
        'saldoawal' => $request->saldoawal,
        'saldoakhir' => $request->saldoakhir,
        'keterangan' => 'Pembelian oleh admin'
    ]);

    return redirect()->route('barang.index')->with('success', 'Pembelian barang berhasil dicatat.');
}


public function getHarga($id)
{
    $barang = Barang::find($id);
    if ($barang) {
        return response()->json(['hargabeliakhir' => $barang->hargabeliakhir]);
    }
    return response()->json(['hargabeliakhir' => 0], 404);
}

}












//     public function store(Request $request)
//     {
//         $request->validate([
//             'barang_id' => 'required',
//             'quantity' => 'required|integer|min:1',
//             'suplier' => 'required|string|max:255',
//             'price' => 'required|numeric|min:0'
//         ]);

//         $pembelian = new pembelian();
//         $pembelian->barang_id = $request->barang_id;
//         $pembelian->quantity = $request->quantity;
//         $pembelian->suplier = $request->suplier;
//         $pembelian->price = $request->price;
//         $pembelian->save();

//         $barang = barang::find($request->barang_id);
//         $barang->saldoakhir += $request->quantity;
//         $barang->save();

//         return redirect()->route('barang.index')->with('success', 'Pembelian berhasil dicatat.');
//     }


