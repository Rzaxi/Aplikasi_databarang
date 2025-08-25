<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        try {
            $barangs = Barang::with('kategori')->get();
            
            // Tambahkan total_stok ke setiap barang
            $barangs->each(function($barang) {
                $barang->total_stok = $barang->getTotalStokAttribute();
            });
            
            return response()->json($barangs);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'kode_barang' => 'required|string|unique:barangs',
                'nama_barang' => 'required|string',
                'kategori_id' => 'required|exists:kategoris,id',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
                'satuan' => 'nullable|string',
                'deskripsi' => 'nullable|string',
                'stok' => 'nullable|numeric|min:0'
            ]);

            // Pisahkan stok dari data barang
            $stok = $request->input('stok', 0);
            $barangData = collect($validated)->except('stok')->toArray();
            
            // Buat barang baru
            $barang = Barang::create($barangData);
            
            // Jika ada stok awal, buat entri stok masuk
            if ($stok > 0) {
                $barang->stokMasuk()->create([
                    'jumlah' => $stok,
                    'tanggal' => now(),
                    'keterangan' => 'Stok awal',
                    'tipe' => 'masuk'
                ]);
            }
            
            return response()->json($barang, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $barang = Barang::with(['kategori', 'stokMasuk', 'stokKeluar'])->find($id);
            
            if (!$barang) {
                return response()->json(['message' => 'Barang tidak ditemukan'], 404);
            }

            return response()->json($barang);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $barang = Barang::find($id);
            
            if (!$barang) {
                return response()->json(['message' => 'Barang tidak ditemukan'], 404);
            }

            $validated = $request->validate([
                'kode_barang' => 'required|string|unique:barangs,kode_barang,' . $id,
                'nama_barang' => 'required|string',
                'kategori_id' => 'required|exists:kategoris,id',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
                'satuan' => 'nullable|string',
                'deskripsi' => 'nullable|string'
            ]);

            $barang->update($validated);
            return response()->json($barang);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $barang = Barang::find($id);
            
            if (!$barang) {
                return response()->json(['message' => 'Barang tidak ditemukan'], 404);
            }

            $barang->delete();
            return response()->json(['message' => 'Barang berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
