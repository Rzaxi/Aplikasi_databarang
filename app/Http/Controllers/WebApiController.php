<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class WebApiController extends Controller
{
    // ===== AUTH ENDPOINTS =====
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'role' => 'required|in:administrator,admin_gudang,kepala_gudang',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Registrasi berhasil',
                'data' => $user
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan registrasi',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // ===== USER MANAGEMENT ENDPOINTS =====
    
    public function getAllUsers()
    {
        try {
            $users = User::all();
            return response()->json([
                'success' => true,
                'data' => $users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pengguna',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getUser($id)
    {
        try {
            $user = User::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    
    public function updateUser(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Validasi berbeda untuk update, email harus unik kecuali untuk pengguna ini sendiri
            $rules = [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $id,
                'role' => 'required|in:administrator,admin_gudang,kepala_gudang',
            ];
            
            // Jika password diisi, tambahkan validasi password
            if ($request->filled('password')) {
                $rules['password'] = 'required|string|min:8|confirmed';
            }
            
            $validated = $request->validate($rules);
            
            // Update data pengguna
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->role = $validated['role'];
            
            // Update password jika diisi
            if ($request->filled('password')) {
                $user->password = Hash::make($validated['password']);
            }
            
            $user->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui',
                'data' => $user
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data pengguna',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Cek apakah ini adalah pengguna terakhir (admin)
            if (User::count() <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus pengguna terakhir',
                    'error' => 'Minimal harus ada satu pengguna dalam sistem'
                ], 400);
            }
            
            // Cek apakah pengguna mencoba menghapus dirinya sendiri
            if (Auth::check() && Auth::id() == $id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus akun yang sedang digunakan',
                    'error' => 'Anda tidak dapat menghapus akun yang sedang aktif'
                ], 400);
            }
            
            $user->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pengguna',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function login(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);
            
            if (!Auth::attempt($validated)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email atau password salah'
                ], 401);
            }
            
            $user = User::where('email', $validated['email'])->first();
            $token = $user->createToken('auth_token')->plainTextToken;
            
            return response()->json([
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'user' => $user,
                    'token' => $token
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan login',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan logout',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function profile(Request $request)
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $request->user()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil profil',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // ===== KATEGORI ENDPOINTS =====
    public function getAllKategori()
    {
        try {
            $kategoris = Kategori::all();
            return response()->json($kategoris);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function getKategori($id)
    {
        try {
            $kategori = Kategori::find($id);
            
            if (!$kategori) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            return response()->json($kategori);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function storeKategori(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_kategori' => 'required|string|unique:kategoris',
                'deskripsi' => 'nullable|string'
            ]);
            
            $kategori = Kategori::create($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan',
                'data' => $kategori
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan kategori',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function updateKategori(Request $request, $id)
    {
        try {
            $kategori = Kategori::find($id);
            
            if (!$kategori) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            $validated = $request->validate([
                'nama_kategori' => 'required|string|unique:kategoris,nama_kategori,' . $id,
                'deskripsi' => 'nullable|string'
            ]);

            $kategori->update($validated);
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil diperbarui',
                'data' => $kategori
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui kategori',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function deleteKategori($id)
    {
        try {
            $kategori = Kategori::find($id);
            
            if (!$kategori) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            $kategori->delete();
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kategori',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getAllBarang()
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
    
    public function searchBarang(Request $request)
    {
        try {
            // Log request untuk debugging
            \Log::info('Search Barang Request', [
                'query_params' => $request->all(),
                'nama' => $request->query('nama')
            ]);
            
            $search = $request->query('nama');
            
            if (empty($search)) {
                \Log::info('Search term empty, returning all barang');
                return $this->getAllBarang();
            }
            
            \Log::info('Searching for barang with term: ' . $search);
            
            // Gunakan query builder untuk mencari barang berdasarkan nama atau kode
            $barangs = Barang::with('kategori')
                ->where(function($query) use ($search) {
                    $query->where('nama_barang', 'like', '%' . $search . '%')
                          ->orWhere('kode_barang', 'like', '%' . $search . '%');
                })
                ->get();
            
            \Log::info('Search results count: ' . $barangs->count());
            
            // Tambahkan total_stok ke setiap barang
            $barangs->each(function($barang) {
                $barang->total_stok = $barang->getTotalStokAttribute();
                $barang->status_stok = $this->getStockStatus($barang->total_stok);
            });
            
            return response()->json([
                'success' => true,
                'count' => $barangs->count(),
                'data' => $barangs
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in searchBarang: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Terjadi kesalahan saat mencari data'
            ], 500);
        }
    }
    
    private function getStockStatus($stock)
    {
        if ($stock <= 10) return 'low';
        if ($stock <= 20) return 'medium';
        return 'high';
    }

    public function getBarang($id)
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

    public function storeBarang(Request $request)
    {
        try {
            $validated = $request->validate([
                'kode_barang' => 'required|string|unique:barangs',
                'nama_barang' => 'required|string',
                'kategori_id' => 'required|exists:kategoris,id',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
                'satuan' => 'nullable|string',
                'deskripsi' => 'nullable|string'
                // Menghapus validasi stok awal
            ]);
            
            // Buat barang baru tanpa stok awal
            $barang = Barang::create($validated);
            
            // Tidak lagi menambahkan stok awal otomatis
            
            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan',
                'data' => $barang
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan barang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateBarang(Request $request, $id)
    {
        try {
            // Log request untuk debugging
            \Log::info('Update Barang Request:', [
                'id' => $id,
                'request_data' => $request->all()
            ]);
            
            $barang = Barang::find($id);
            
            if (!$barang) {
                \Log::warning('Barang tidak ditemukan dengan ID: ' . $id);
                return response()->json([
                    'success' => false,
                    'message' => 'Barang tidak ditemukan'
                ], 404);
            }
            
            // Log data barang sebelum update
            \Log::info('Data barang sebelum update:', [
                'id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang
            ]);

            // Jika kode_barang yang dikirim sama dengan kode_barang yang sudah ada di database
            // maka tidak perlu validasi unique
            $kodeBarangRule = 'required|string';
            if ($request->input('kode_barang') !== $barang->kode_barang) {
                $kodeBarangRule .= '|unique:barangs,kode_barang,' . $id;
            }
            
            $validated = $request->validate([
                'kode_barang' => $kodeBarangRule,
                'nama_barang' => 'required|string',
                'kategori_id' => 'required|exists:kategoris,id',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
                'satuan' => 'nullable|string',
                'deskripsi' => 'nullable|string'
            ]);
            
            // Log data yang divalidasi
            \Log::info('Data yang divalidasi:', $validated);

            // Pastikan kita mengupdate barang yang ada, bukan membuat baru
            $barang->update($validated);
            
            // Refresh model dari database untuk memastikan data terupdate
            $barang->refresh();
            
            // Log data barang setelah update
            \Log::info('Data barang setelah update:', [
                'id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil diperbarui',
                'data' => $barang
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui barang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteBarang($id)
    {
        try {
            $barang = Barang::find($id);
            
            if (!$barang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barang tidak ditemukan'
                ], 404);
            }

            $barang->delete();
            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus barang',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // ===== STOK ENDPOINTS =====
    public function getAllStok()
    {
        try {
            $stoks = Stok::with('barang')->get();
            return response()->json($stoks);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function getStok($id)
    {
        try {
            $stok = Stok::with('barang')->find($id);
            
            if (!$stok) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak ditemukan'
                ], 404);
            }

            return response()->json($stok);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function storeStok(Request $request)
    {
        try {
            $validated = $request->validate([
                'barang_id' => 'required|exists:barangs,id',
                'jumlah' => 'required|numeric',
                'tipe' => 'required|in:masuk,keluar',
                'keterangan' => 'nullable|string',
                'tanggal' => 'nullable|date'
            ]);
            
            // Tambahkan tanggal jika tidak ada
            if (!isset($validated['tanggal'])) {
                $validated['tanggal'] = now();
            }
            
            $stok = Stok::create($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Stok berhasil ditambahkan',
                'data' => $stok
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan stok',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function stokMasuk(Request $request)
    {
        try {
            $validated = $request->validate([
                'barang_id' => 'required|exists:barangs,id',
                'jumlah' => 'required|numeric|min:1',
                'keterangan' => 'nullable|string',
                'tanggal' => 'nullable|date'
            ]);
            
            // Tambahkan tipe dan tanggal
            $validated['tipe'] = 'masuk';
            if (!isset($validated['tanggal'])) {
                $validated['tanggal'] = now();
            }
            
            $stok = Stok::create($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Stok masuk berhasil ditambahkan',
                'data' => $stok
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan stok masuk',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function stokKeluar(Request $request)
    {
        try {
            $validated = $request->validate([
                'barang_id' => 'required|exists:barangs,id',
                'jumlah' => 'required|numeric|min:1',
                'keterangan' => 'nullable|string',
                'tanggal' => 'nullable|date'
            ]);
            
            // Periksa apakah stok cukup
            $barang = Barang::find($validated['barang_id']);
            $stokTersedia = $barang->getTotalStokAttribute();
            
            if ($stokTersedia < $validated['jumlah']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi',
                    'stok_tersedia' => $stokTersedia,
                    'jumlah_diminta' => $validated['jumlah']
                ], 422);
            }
            
            // Tambahkan tipe dan tanggal
            $validated['tipe'] = 'keluar';
            if (!isset($validated['tanggal'])) {
                $validated['tanggal'] = now();
            }
            
            $stok = Stok::create($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Stok keluar berhasil ditambahkan',
                'data' => $stok
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan stok keluar',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function updateStok(Request $request, $id)
    {
        try {
            $stok = Stok::find($id);
            
            if (!$stok) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak ditemukan'
                ], 404);
            }

            $validated = $request->validate([
                'barang_id' => 'required|exists:barangs,id',
                'jumlah' => 'required|numeric|min:0',
                'tipe' => 'required|in:masuk,keluar',
                'keterangan' => 'nullable|string',
                'tanggal' => 'nullable|date'
            ]);

            // Jika tipe keluar, periksa apakah stok cukup
            if ($validated['tipe'] === 'keluar') {
                $barang = Barang::find($validated['barang_id']);
                $stokTersedia = $barang->getTotalStokAttribute() + $stok->jumlah; // Tambahkan stok saat ini karena akan dikurangi lagi
                
                if ($stokTersedia < $validated['jumlah']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok tidak mencukupi',
                        'stok_tersedia' => $stokTersedia,
                        'jumlah_diminta' => $validated['jumlah']
                    ], 422);
                }
            }

            $stok->update($validated);
            return response()->json([
                'success' => true,
                'message' => 'Stok berhasil diperbarui',
                'data' => $stok
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui stok',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function deleteStok($id)
    {
        try {
            $stok = Stok::find($id);
            
            if (!$stok) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak ditemukan'
                ], 404);
            }

            $stok->delete();
            return response()->json([
                'success' => true,
                'message' => 'Stok berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus stok',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
