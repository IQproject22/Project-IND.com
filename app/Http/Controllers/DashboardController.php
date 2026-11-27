<?php

namespace App\Http\Controllers;

use App\Models\barang;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $barangcount = barang::count();
        return view('dashboarddua', ['barang_count' => $barangcount]);
    }
}
