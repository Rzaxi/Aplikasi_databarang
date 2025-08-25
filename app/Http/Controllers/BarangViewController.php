<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BarangController;
use App\Models\Barang;
use App\Models\Stok;

class BarangViewController extends Controller
{
    public function index()
    {
        // Ambil data barang dengan kategori dan hitung total stok
        $barangs = Barang::with('kategori')->get();
        
        // Tambahkan total_stok ke setiap barang
        $barangs->each(function($barang) {
            $barang->total_stok = $barang->getTotalStokAttribute();
        });
        
        // Ambil semua kategori untuk dropdown
        $kategoris = \App\Models\Kategori::all();
        
        return view('barang', ['barangs' => $barangs, 'kategoris' => $kategoris]);
    }

    public function create()
    {
        return view('barang.create');
    }
    
    public function getList()
    {
        // Ambil data barang dengan kategori dan hitung total stok
        $barangs = Barang::with('kategori')->get();
        
        // Tambahkan total_stok ke setiap barang
        $barangs->each(function($barang) {
            $barang->total_stok = $barang->getTotalStokAttribute();
        });
        
        return response()->json($barangs);
    }

    public function edit($id)
    {
        return view('barang.edit', ['id' => $id]);
    }
    
    public function store(Request $request)
    {
        try {
            // Validasi input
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
    
            // Cek apakah kategori ada
            $kategori = \App\Models\Kategori::find($request->kategori_id);
            if (!$kategori) {
                // Jika kategori tidak ditemukan, buat kategori baru
                $kategori = \App\Models\Kategori::create([
                    'nama_kategori' => 'Kategori ' . $request->kategori_id,
                    'deskripsi' => 'Dibuat otomatis'
                ]);
                $validated['kategori_id'] = $kategori->id;
            }
    
            // Pisahkan stok dari data barang
            $stok = $request->input('stok', 0);
            $barangData = collect($validated)->except('stok')->toArray();
            
            // Buat barang baru
            $barang = Barang::create($barangData);
            
            // Redirect kembali ke halaman barang dengan pesan sukses
            return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
        } catch (\Exception $e) {
            // Log error
            \Log::error('Error saat menyimpan barang: ' . $e->getMessage());
            
            // Redirect kembali dengan error
            return redirect()->back()->withInput()->withErrors(['error' => 'Gagal menyimpan barang: ' . $e->getMessage()]);
        }
    }
    
    public function update(Request $request, $id)
    {
        try {
            // Cari barang berdasarkan ID
            $barang = Barang::find($id);
            
            if (!$barang) {
                return redirect()->route('barang.index')->with('error', 'Barang tidak ditemukan');
            }
            
            // Validasi input
            $validated = $request->validate([
                'kode_barang' => 'required|string|unique:barangs,kode_barang,' . $id,
                'nama_barang' => 'required|string',
                'kategori_id' => 'required|exists:kategoris,id',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
                'satuan' => 'nullable|string',
                'deskripsi' => 'nullable|string'
            ]);
            
            // Update barang
            $barang->update($validated);
            
            // Redirect dengan pesan sukses
            return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui');
        } catch (\Exception $e) {
            // Log error
            \Log::error('Error saat memperbarui barang: ' . $e->getMessage());
            
            // Redirect dengan pesan error
            return redirect()->route('barang.index')->with('error', 'Gagal memperbarui barang: ' . $e->getMessage());
        }
    }
    
    public function destroy($id)
    {
        try {
            // Cari barang berdasarkan ID
            $barang = Barang::find($id);
            
            if (!$barang) {
                return redirect()->route('barang.index')->with('error', 'Barang tidak ditemukan');
            }
            
            // Hapus barang
            $barang->delete();
            
            // Redirect dengan pesan sukses
            return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
        } catch (\Exception $e) {
            // Log error
            \Log::error('Error saat menghapus barang: ' . $e->getMessage());
            
            // Redirect dengan pesan error
            return redirect()->route('barang.index')->with('error', 'Gagal menghapus barang: ' . $e->getMessage());
        }
    }
}
