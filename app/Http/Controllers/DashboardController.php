<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\StokController;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function getData()
    {
        $barang = (new BarangController())->index();
        $kategori = (new KategoriController())->index();
        $stok = (new StokController())->index();

        return response()->json([
            'barang' => $barang,
            'kategori' => $kategori,
            'stok' => $stok
        ]);
    }
}
