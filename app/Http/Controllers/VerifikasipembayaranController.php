<?php

namespace App\Http\Controllers;
use App\Models\transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerifikasipembayaranController extends Controller
{
 public function showTransactions()
    {
        $transaksis = Transaksi::with('details.product', 'user')->get(); //where('status', 'pending')->
        return view('transaksi.index', ['transaksis' => $transaksis]);
    }

    // Metode untuk menampilkan detail transaksi
    public function showTransaksi($id)
    {
        $transaksi = Transaksi::with('details.product')->findOrFail($id);
        return view('transaksi.show', ['transaksi' => $transaksi]);
    }

    // Metode untuk verifikasi transaksi
    public function verifyTransaction($id)
    {
        $transaksi = Transaksi::with('details.product')->findOrFail($id);

        // Update stok produk
        foreach ($transaksi->details as $detail) {
            $product = $detail->product;
            $product->saldoakhir -= $detail->quantity;
            $product->save();
        }

        $transaksi->status = 'berhasil';
        $transaksi->verified = true;
        $transaksi->save();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diverifikasi!');
    }

    // Metode untuk melihat bukti pembayaran
    public function showBuktiPembayaran($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        if ($transaksi->bukti_pembayaran) {
            return response()->file(storage_path('app/public/' . $transaksi->bukti_pembayaran));
        } else {
            return redirect()->back()->with('error', 'Bukti pembayaran tidak ditemukan');
        }
    }
}
