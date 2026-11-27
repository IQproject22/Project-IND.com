<?php

namespace App\Http\Controllers;
use App\Models\suplier;
use Illuminate\Http\Request;

class SuplierController extends Controller
{
    public function index()
    {
        return view('suplier.index')->with([
            'suplier' => suplier::all(),
        ]);
    }

     public function create()
    {
        return view('suplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'
        ]);
        $suplier = new suplier;
        $suplier->nama = $request->nama;
        $suplier->save();
        return to_route('suplier.index')->with('success','Data Berhasil Ditambah.');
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
        return view('suplier.edit')->with([
            'suplier' => suplier::find($id),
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

        $suplier = suplier::find($id);
        $suplier->nama = $request->nama;
        $suplier->save();

        return to_route('suplier.index')->with('success','Data Berhasil Diedit.');;
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $suplier = suplier::find($id);
        $suplier->delete();

        return back()->with('success','Data Berhasil Dihapus.');
    }


}


