<?php

namespace App\Http\Controllers;
use App\Models\kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index')->with([
            'kategori' => kategori::all(),
        ]);
    }

     public function create()
    {
        return view('kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'


        ]);

        $kategori = new kategori;
        $kategori->nama = $request->nama;
        $kategori->save();

        return to_route('kategori.index')->with('success','Data Berhasil Ditambah.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('kategori.edit')->with([
            'kategori' => kategori::find($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate([
            'nama'
        ]);

        $kategori = kategori::find($id);

        $kategori->nama = $request->nama;
        $kategori->save();

        return to_route('kategori.index')->with('success','Data Berhasil Diedit.');;
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = kategori::find($id);
        $kategori->delete();

        return back()->with('success','Data Berhasil Dihapus.');
    }


}


