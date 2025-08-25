<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stok;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StokController extends Controller
{
    public function index(Request $request)
    {
        // Filter berdasarkan tipe (masuk/keluar) jika parameter tipe disediakan
        $query = Stok::with('barang');
        
        if ($request->has('tipe') && in_array($request->tipe, ['masuk', 'keluar'])) {
            $query->where('tipe', $request->tipe);
        }
        
        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date_format:Y-m-d',
            'keterangan' => 'nullable'
        ]);

        // Set keterangan otomatis jika tidak diisi
        if (empty($validated['keterangan'])) {
            $validated['keterangan'] = $validated['tipe'] === 'masuk' ? 'Barang Masuk' : 'Barang Keluar';
        }

        $stok = Stok::create($validated);
        return response()->json($stok, 201);
    }
    
    public function show($id)
    {
        $stok = Stok::with('barang')->find($id);
        
        if (!$stok) {
            return response()->json(['message' => 'Data stok tidak ditemukan'], 404);
        }
        
        return response()->json($stok);
    }
    
    public function update(Request $request, $id)
    {
        $stok = Stok::find($id);
        
        if (!$stok) {
            return response()->json(['message' => 'Data stok tidak ditemukan'], 404);
        }
        
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date_format:Y-m-d',
            'keterangan' => 'nullable'
        ]);
        
        // Set keterangan otomatis jika tidak diisi
        if (empty($validated['keterangan'])) {
            $validated['keterangan'] = $validated['tipe'] === 'masuk' ? 'Barang Masuk' : 'Barang Keluar';
        }
        
        $stok->update($validated);
        return response()->json($stok);
    }
    
    public function destroy($id)
    {
        $stok = Stok::find($id);
        
        if (!$stok) {
            return response()->json(['message' => 'Data stok tidak ditemukan'], 404);
        }
        
        $stok->delete();
        return response()->json(['message' => 'Data stok berhasil dihapus']);
    }

    public function masuk(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date_format:Y-m-d',
            'keterangan' => 'nullable'
        ]);

        $validated['tipe'] = 'masuk';
        
        // Set keterangan otomatis jika tidak diisi
        if (empty($validated['keterangan'])) {
            $validated['keterangan'] = 'Barang Masuk';
        }
        
        $stok = Stok::create($validated);
        return response()->json($stok, 201);
    }

    public function keluar(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date_format:Y-m-d',
            'keterangan' => 'nullable'
        ]);

        $validated['tipe'] = 'keluar';
        
        // Set keterangan otomatis jika tidak diisi
        if (empty($validated['keterangan'])) {
            $validated['keterangan'] = 'Barang Keluar';
        }
        
        $stok = Stok::create($validated);
        return response()->json($stok, 201);
    }
}
