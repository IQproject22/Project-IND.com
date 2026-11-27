<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\satuan;
use App\Models\kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        $barang = barang::all();
        $kategori = kategori::all();
        $satuan = satuan::all();
        return view('barang.index',['barang'=> $barang, 'satuan'=> $satuan, 'kategori'=> $kategori]); //'barang ' ini namanya string dan metode array asosiatif

    }
     public function create()
    {
        $barang = barang::all();
        $kategori = kategori::all();
        $satuan = satuan::all();
        return view('barang.index',['barang'=> $barang, 'satuan'=> $satuan , 'kategori'=> $kategori]);
    }
public function store(Request $request)
{
    // dd($request);
    $request->validate([
        'kode' => 'required',
        'nama' => 'required',
        'idsatuan' => 'required',
        'idkategori' => 'required',
        'saldoawal' => 'required',
        'hargabeliakhir' => 'required',
        'hargajual' => 'required',
        'tglexp' => 'required',
        'foto' => 'required',
        'pajang' => 'required',
        'keterangan' => 'required'
    ]);


    $barang = new barang;
    $barang->kode = $request->kode;
    $barang->nama = $request->nama;
    $barang->idsatuan = $request->idsatuan;
    $barang->idkategori = $request->idkategori;
    $barang->saldoawal = $request->saldoawal;
    $barang->saldoakhir = $request->saldoawal;
    $barang->hargabeliakhir = $request->hargabeliakhir;
    $barang->hargajual = $request->hargajual;
    $barang->tglexp = $request->tglexp;

    $photos = $request->file('foto');
    $photoPaths = [];
    foreach ($photos as $photo) {
        $photoPath = $photo->store('public/upload/barang'); // Adjust path as needed
        $photoPaths[] = $photoPath;
    }

    $barang->foto = json_encode($photoPaths);
    // $barang->pajang = $request->pajang == 'Tidak' ? false : true;
    $barang->pajang = $request->pajang;
    $barang->keterangan = $request->keterangan;

    $barang->save();

    return redirect()->route('barang.index')->with('success', 'Data Berhasil Ditambah.');
}

    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        return view('barang.edit')->with([
            'barang' => barang::where('id',$id)->first(),
             'kategori' => kategori::all(),
        'satuan' => satuan::all(),
        ]);
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'kode' => 'required',
        'nama' => 'required',
        'idsatuan' => 'required',
        'idkategori' => 'required',
        'saldoawal' => 'required',
        'hargabeliakhir' => 'required',
        'hargajual' => 'required',
        'tglexp' => 'required',
        'pajang' => 'required',
        'keterangan' => 'required'
    ]);
    $barang = Barang::find($id);

    if ($request->hasFile('foto')) {

        // Hapus foto lama dari sistem penyimpanan
        foreach (json_decode($barang->foto) as $path) {
            Storage::delete($path);
        }

        // Simpan foto baru ke sistem penyimpanan
        $photos = $request->file('foto');
        $photoPaths = [];
        foreach ($photos as $photo) {
            $photoPath = Storage::putFile('public/upload/barang', $photo);
            $photoPaths[] = $photoPath;
        }

        // Simpan jalur foto baru dalam database
        $barang->foto = json_encode($photoPaths);
    } else {
        $barang->foto = $barang->foto;
    }

    // Perbarui atribut lainnya
    $barang->kode = $request->kode;
    $barang->nama = $request->nama;
    $barang->idsatuan = $request->idsatuan;
    $barang->idkategori = $request->idkategori;
    $barang->saldoawal = $request->saldoawal;
    $barang->hargabeliakhir = $request->hargabeliakhir;
    $barang->hargajual = $request->hargajual;
    $barang->tglexp = $request->tglexp;
    $barang->pajang = $request->pajang;
    $barang->keterangan = $request->keterangan;

    $barang->save();

    return redirect()->route('barang.index')->with('success', 'Data Berhasil Diedit.');
}


    // public function destroy(string $id)
    // {
    //     $barang = barang::find($id);
    //     File::delete($barang->foto);
    //     $barang->delete();

    //     return back()->with('success','Data Berhasil Dihapus.');
    // }

    public function destroy(string $id)
{
    $barang = barang::find($id);

    // Decode the JSON field to get the photo paths
    $photoPaths = json_decode($barang->foto, true);

    // Delete each photo from storage
    if ($photoPaths) {
        foreach ($photoPaths as $path) {
            Storage::delete($path);
        }
    }
     $barang->delete();

    return back()->with('success', 'Data Berhasil Dihapus.');


}
}
