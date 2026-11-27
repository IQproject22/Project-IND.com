<?php

namespace App\Http\Controllers;
use App\Models\satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        return view('satuan.index')->with([
            'satuan' => satuan::all(),
        ]);
    }

     public function create()
    {
        return view('satuan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'
        ]);
        $satuan = new satuan;
        $satuan->nama = $request->nama;
        $satuan->save();
        return to_route('satuan.index')->with('success','Data Berhasil Ditambah.');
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
        return view('satuan.edit')->with([
            'satuan' => satuan::find($id),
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

        $satuan = satuan::find($id);
        $satuan->nama = $request->nama;
        $satuan->save();

        return to_route('satuan.index')->with('success','Data Berhasil Diedit.');;
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $satuan = satuan::find($id);
        $satuan->delete();

        return back()->with('success','Data Berhasil Dihapus.');
    }


}


