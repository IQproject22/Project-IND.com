<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\Mutasistok;
use Illuminate\Http\Request;

class MutasiController extends Controller
{
     public function index()
    {
        $mutasis = Mutasistok::with('barang')->orderBy('created_at', 'desc')->get();
        $barang = barang::all();
        return view('pembelian.mutasi', ['mutasis' => $mutasis , 'barang'=>$barang]);
    }
}
