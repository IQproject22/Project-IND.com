<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Keranjang;
use App\Models\transaksi;
use App\Models\Mutasistok;
use Illuminate\Http\Request;
use App\Models\detailtransaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index()
    {
        $products = Barang::where('pajang', 'Ya')->get();
        $categories = Kategori::all();
        return view('produk.home', [
            'products' => $products,
            'categories' => $categories,
            'slide' => $products
        ]);
    }

    public function showByCategory($categoryId) //parameter
    {
        $products = Barang::where('idkategori', $categoryId)->where('pajang', 'Ya')->get();
        $categories = Kategori::all();
        return view('produk.home', [
            'products' => $products,
            'categories' => $categories,
            'slide' => Barang::where('pajang', 'Ya')->get(),

        ]);
    }

    public function show($id)
    {
        $products = Barang::findOrFail($id);
        return view('produk.detail', ['products' => $products]);
    }

    public function profile()
    {
        $user = Auth::user();
        return view('produk.profile', ['user' => $user]);
    }

    // KERANJANG

    public function cart()
    {
        $userId = Auth::id();
        $cartItems = Keranjang::where('user_id', $userId)->with('product')->get();
        return view('produk.keranjang', ['cartItems' => $cartItems]);
    }

    public function addToCart(Request $request, $productId)
    {
        $userId = Auth::id();
        $quantity = $request->input('quantity', 1);
        $productId = $request->input('product_id');
        $product = Barang::findOrFail($productId);
        $totalPrice = $product->hargajual * $quantity;

        $cartItem = Keranjang::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->total_harga += $totalPrice;
            $cartItem->save();
        } else {
            Keranjang::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'total_harga' => $totalPrice
            ]);
        }
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function removeFromCart($id)//untuk hapus keranjang
    {
        $cartItem = Keranjang::findOrFail($id);
        $cartItem->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }

    public function updateCart(Request $request, $id)//misal update jumlah barang maka totalnya berubah juga
    {
        $cartItem = Keranjang::findOrFail($id);
        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    // CHECKOUT
    public function checkout(Request $request)//jika brg ditambahkan dlu ke keranjang
{
    $user = Auth::user();
    $cartItems = Keranjang::where('user_id', $user->id)->get();

    if ($cartItems->isEmpty()) {
        return redirect()->back()->with('error', 'Keranjang belanja Anda kosong.');
    }

    // menghitung total
    $totalHarga = $cartItems->sum('total_harga');

    // Membuat transaksi baru dengan status pending
    $transaksi = Transaksi::create([
        'user_id' => $user->id,
        'total_harga' => $totalHarga,
        'status' => 'pending' // Tambahkan status 'pending' atau 'verifying' di sini
    ]);

    // Untuk membuat detail transaksi
    foreach ($cartItems as $item) {
        Detailtransaksi::create([
            'transaksi_id' => $transaksi->id,
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'total_harga' => $item->total_harga
        ]);

        // Jangan kurangi saldo stok barang di sini
        // Update saldo akhir di tabel Barang hanya setelah verifikasi admin

        // Membuat mutasi stok
        Mutasistok::create([
            'barang_id' => $item->product_id,
            'jenis' => 'penjualan',
            'jumlah' => -$item->quantity, // Jumlah negatif karena ini penjualan
            'keterangan' => 'Penjualan oleh ' . $user->name
        ]);
    }
    // Hapus keranjang setelah checkout
    Keranjang::where('user_id', $user->id)->delete();

    return redirect()->route('transaksi.show', $transaksi->id)->with('success', 'Checkout berhasil! Tunggu verifikasi admin.');
}



public function directCheckout(Request $request) //jika langsung beli barang tanpa harus ditambahkan ke keranjang
{
    $userId = Auth::id();
    $productId = $request->input('product_id');
    $quantity = $request->input('quantity', 1);

    $product = Barang::findOrFail($productId);
    $totalPrice = $product->hargajual * $quantity;

    // Membuat transaksi baru dengan status pending
    $transaksi = Transaksi::create([
        'user_id' => $userId,
        'total_harga' => $totalPrice,
        'status' => 'pending' // Tambahkan status 'pending' atau 'verifying' di sini
    ]);

    // Membuat detail transaksi
    Detailtransaksi::create([
        'transaksi_id' => $transaksi->id,
        'product_id' => $productId,
        'quantity' => $quantity,
        'total_harga' => $totalPrice
    ]);

    // Jangan kurangi saldo stok barang di sini
    // Update saldo akhir di tabel Barang hanya setelah verifikasi admin

    // Membuat mutasi stok
    Mutasistok::create([
        'barang_id' => $productId,
        'jenis' => 'penjualan',
        'jumlah' => -$quantity, // Jumlah negatif karena ini penjualan
        'keterangan' => 'Penjualan langsung oleh ' . Auth::user()->name
    ]);
    return redirect()->route('transaksi.show', $transaksi->id)->with('success', 'Checkout berhasil! silakan masukkan bukti pembayaran');
}




    public function showTransaksi($id) //untuk lanjutkan customer untuk uplod buukti pembayaran
    {
        $transaksi = transaksi::with('details.product')->findOrFail($id);
        return view('produk.pembayaran', ['transaksi' => $transaksi]);
    }


   public function confirmTransaction(Request $request, $id)
{
    $request->validate([
        'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'alamat' => 'required|string|max:255',
    ]);

    $transaksi = Transaksi::findOrFail($id);
    if ($request->hasFile('bukti_pembayaran')) {
        $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        $transaksi->bukti_pembayaran = $path;
    }
    $transaksi->alamat = $request->input('alamat');
    $transaksi->save();

    return redirect()->route('transaksi.show', $id)->with('success', 'Bukti pembayaran berhasil diunggah! Tunggu verifikasi admin.');
}




    public function transaksi()
{
    $userId = Auth::id();
    $transaksis = Transaksi::with('details.product')->where('user_id', $userId)->get();
    return view('produk.history', ['transaksis' => $transaksis]);
}


public function showTransactionDetails($id)
{
    $transaksi = Transaksi::with('details.product')->findOrFail($id);
    return view('produk.pembayaran', ['transaksi' => $transaksi]);
}


}






 // 'selectedCategory' => $categoryId
