<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\kategori;
use Illuminate\Http\Request;

class PublikController extends Controller
{
  public function index()
    {
        $products = barang::where('pajang', 'Ya')->get();
        $categories = kategori::all();
        return view('produk.home', [
            'products' => $products,
            'categories' => $categories,
            'slide' => $products // Carousel will always use all products
        ]);
    }

    public function showByCategory($categoryId)
    {
        $products = barang::where('idkategori', $categoryId)->where('pajang', 'Ya')->get();
        $categories = kategori::all();
        return view('produk.home', [
            'products' => $products,
            'categories' => $categories,
            'slide' => barang::where('pajang', 'Ya')->get(), // Carousel will always use all products
            'selectedCategory' => $categoryId
        ]);
    }

    public function show($id)
    {
        $products = barang::findOrFail($id);
        return view('produk.detail', ['products' => $products]);
    }

    public function keranjang()
    {
        return view('produk.keranjang');
    }
}
