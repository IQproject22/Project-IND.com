<?php

namespace App\Http\Controllers;

use App\Models\cart;
use App\Models\barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class cartController extends Controller
{
   public function index()
    {
        $cartItems = Auth::user()->cartItems()->with('barang')->get();
        return view('produk.keranjang', ['cartItems' => $cartItems]);
    }


    public function add(Request $request, $barangId)
    {
        $barang = barang::find($barangId);
        $cartItem = cart::where('user_id', Auth::id())
                        ->where('barang_id', $barangId)
                        ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            cart::create([
                'user_id' => Auth::id(),
                'barang_id' => $barangId,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'barang ditambahkan ke keranjang');
    }

    public function update(Request $request, $id)
    {
        $cartItem = cart::find($id);
        if ($cartItem && $cartItem->user_id == Auth::id()) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui');
    }

    public function remove($id)
    {
        $cartItem = cart::find($id);
        if ($cartItem && $cartItem->user_id == Auth::id()) {
            $cartItem->delete();
        }

        return redirect()->route('cart.index')->with('success', 'barang dihapus dari keranjang');
    }


}




