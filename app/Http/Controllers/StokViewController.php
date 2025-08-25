<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\StokController;

class StokViewController extends Controller
{
    public function index()
    {
        // Redirect ke halaman barang masuk
        return redirect()->route('stok.masuk');
    }

    public function masuk()
    {
        // Ambil data stok masuk dengan relasi barang
        $stokMasuk = \App\Models\Stok::with('barang')
            ->where('tipe', 'masuk')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Ambil data barang untuk dropdown
        $barangs = \App\Models\Barang::all();
        
        return view('stok.index', compact('stokMasuk', 'barangs'));
    }

    public function keluar()
    {
        // Ambil data stok keluar dengan relasi barang
        // Pastikan hanya mengambil data dengan tipe 'keluar'
        $stokKeluar = \App\Models\Stok::with('barang')
            ->where('tipe', 'keluar')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Ambil data barang untuk dropdown
        $barangs = \App\Models\Barang::all();
        
        return view('stok.keluar', compact('stokKeluar', 'barangs'));
    }

    public function createMasuk()
    {
        return view('stok.create-masuk');
    }

    public function createKeluar()
    {
        return view('stok.create-keluar');
    }

    public function getList(Request $request)
    {
        // Ambil parameter tipe dari request
        $tipe = $request->query('tipe', 'masuk'); // Default ke 'masuk' jika tidak ada
        
        // Import model Stok
        $stokModel = new \App\Models\Stok;
        
        // Ambil data stok berdasarkan tipe
        $stokData = $stokModel::with('barang')
            ->where('tipe', $tipe)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json($stokData);
    }
    
    public function edit($id)
    {
        try {
            // Cari data stok
            $stok = \App\Models\Stok::with('barang')->findOrFail($id);
            
            // Jika request adalah AJAX, kembalikan data dalam format JSON
            if (request()->ajax()) {
                return response()->json($stok);
            }
            
            // Jika bukan AJAX, tampilkan halaman edit
            return view('stok.edit', compact('stok'));
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['error' => 'Data stok tidak ditemukan'], 404);
            }
            
            return redirect()->back()->with('error', 'Data stok tidak ditemukan');
        }
    }
    
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
            'tipe' => 'required|in:masuk,keluar'
        ]);
        
        try {
            // Simpan data stok
            $stok = new \App\Models\Stok;
            $stok->tanggal = $validated['tanggal'];
            $stok->barang_id = $validated['barang_id'];
            $stok->jumlah = $validated['jumlah'];
            $stok->keterangan = $validated['keterangan'] ?? ($validated['tipe'] == 'masuk' ? 'Barang Masuk' : 'Barang Keluar');
            $stok->tipe = $validated['tipe'];
            $stok->save();
            
            // Redirect ke halaman yang sesuai dengan pesan sukses
            $redirectRoute = $validated['tipe'] == 'masuk' ? 'stok.masuk' : 'stok.keluar';
            return redirect()->route($redirectRoute)->with('success', 'Data barang ' . $validated['tipe'] . ' berhasil ditambahkan');
        } catch (\Exception $e) {
            // Redirect dengan pesan error
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }
    
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
            'tipe' => 'required|in:masuk,keluar'
        ]);
        
        try {
            // Cari data stok
            $stok = \App\Models\Stok::findOrFail($id);
            
            // Update data
            $stok->tanggal = $validated['tanggal'];
            $stok->barang_id = $validated['barang_id'];
            $stok->jumlah = $validated['jumlah'];
            $stok->keterangan = $validated['keterangan'] ?? ($validated['tipe'] == 'masuk' ? 'Barang Masuk' : 'Barang Keluar');
            $stok->tipe = $validated['tipe'];
            $stok->save();
            
            // Redirect ke halaman yang sesuai dengan pesan sukses
            $redirectRoute = $validated['tipe'] == 'masuk' ? 'stok.masuk' : 'stok.keluar';
            return redirect()->route($redirectRoute)->with('success', 'Data barang ' . $validated['tipe'] . ' berhasil diperbarui');
        } catch (\Exception $e) {
            // Redirect dengan pesan error
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage())->withInput();
        }
    }
    
    public function destroy($id)
    {
        try {
            // Cari data stok
            $stok = \App\Models\Stok::findOrFail($id);
            $tipe = $stok->tipe;
            
            // Hapus data
            $stok->delete();
            
            // Redirect ke halaman yang sesuai dengan pesan sukses
            $redirectRoute = $tipe == 'masuk' ? 'stok.masuk' : 'stok.keluar';
            return redirect()->route($redirectRoute)->with('success', 'Data barang ' . $tipe . ' berhasil dihapus');
        } catch (\Exception $e) {
            // Redirect dengan pesan error
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function laporanStok()
    {
        return view('laporan.stok');
    }

    public function laporanMasuk()
    {
        return view('laporan.masuk');
    }

    public function laporanKeluar()
    {
        return view('laporan.keluar');
    }
}
