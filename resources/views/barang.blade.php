<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Barang - Aplikasi Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366F1;
            --sidebar-width: 250px;
            --header-height: 60px;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: var(--primary-color);
            color: white;
            padding-top: 20px;
            z-index: 1000;
            transition: all 0.3s;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 0 15px 20px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
        }
        .sidebar-header h3 {
            font-size: 1.2rem;
            margin-left: 10px;
            margin-bottom: 0;
        }
        .sidebar-menu {
            padding: 20px 0;
        }
        .menu-category {
            text-transform: uppercase;
            font-size: 0.8rem;
            padding: 10px 25px;
            margin-top: 15px;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.6);
        }
        .menu-item {
            padding: 12px 25px;
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            margin-bottom: 12px;
        }
        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .menu-item i {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        .header h1 {
            font-size: 1.5rem;
            margin: 0;
        }
        .data-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        .data-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
        }
        .table th {
            background-color: #f8f9fa;
            border-top: none;
        }
        .badge-stock {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        .badge-high {
            background-color: #4CAF50;
            color: white;
        }
        .badge-medium {
            background-color: #FFA500;
            color: white;
        }
        .badge-low {
            background-color: #FF4444;
            color: white;
        }
        .pagination {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Sidebar (same as dashboard) -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('layouts.header', ['title' => 'Data Barang'])

        <div class="data-card">
            <div class="data-card-header">
                <h3>Daftar Barang</h3>
                <button class="btn btn-primary" id="addButton" data-bs-toggle="modal" data-bs-target="#barangModal">
                    <i class="bi bi-plus-lg"></i> Tambah Barang
                </button>
            </div>

            <!-- Search and Filter -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="searchInput" placeholder="Cari nama atau kode barang..." aria-label="Cari barang" oninput="handleSearchInput(this.value)">
                    </div>
                    <small class="text-muted">Ketik untuk mencari, hasil akan muncul secara otomatis</small>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <select class="form-select" id="categoryFilter" onchange="handleCategoryFilter(this.value)">
                            <option value="">Semua Kategori</option>
                            <!-- Kategori akan diisi dari JavaScript -->
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="barangTableBody">
                        @if(isset($barangs) && count($barangs) > 0)
                            @foreach($barangs as $index => $barang)
                                <tr>
                                    <td>{{ $barang->kode_barang }}</td>
                                    <td>{{ $barang->nama_barang }}</td>
                                    <td>{{ $barang->kategori ? $barang->kategori->nama_kategori : '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $barang->total_stok <= 10 ? 'low' : ($barang->total_stok <= 20 ? 'medium' : 'high') }}">
                                            {{ $barang->total_stok }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="editBarang({{ $barang->id }})">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteBarang({{ $barang->id }})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data barang</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Menampilkan <span id="dataCount">0</span> dari <span id="totalData">0</span> data
                </div>
                <div id="pagination" class="btn-group">
                    <!-- Pagination buttons will be added here -->
                </div>
            </div>

            <!-- Add Modal -->
            <div class="modal fade" id="barangModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Barang</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="addBarangForm">
                                <div class="mb-3">
                                    <label for="kode_barang" class="form-label">Kode Barang</label>
                                    <input type="text" class="form-control" id="kode_barang" name="kode_barang" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nama_barang" class="form-label">Nama Barang</label>
                                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
                                </div>
                                <div class="mb-3">
                                    <label for="kategori_id" class="form-label">Kategori</label>
                                    <select class="form-select" id="kategori_id" name="kategori_id" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Field stok awal dihapus sesuai permintaan -->
                                <div class="mb-3">
                                    <label for="harga_beli" class="form-label">Harga Beli</label>
                                    <input type="number" class="form-control" id="harga_beli" name="harga_beli" required>
                                </div>
                                <div class="mb-3">
                                    <label for="harga_jual" class="form-label">Harga Jual</label>
                                    <input type="number" class="form-control" id="harga_jual" name="harga_jual" required>
                                </div>
                                <input type="hidden" class="form-control" id="satuan" name="satuan" value="pcs">
                                <input type="hidden" class="form-control" id="deskripsi" name="deskripsi" value="">
                                <div class="modal-footer px-0 pb-0">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="button" class="btn btn-primary" id="saveButton" onclick="saveBarang()">
                                        <i class="bi bi-save"></i> Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Edit Modal -->
            <div class="modal fade" id="editBarangModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Barang</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="editBarangForm">
                                <input type="hidden" id="editBarangId" name="id">
                                <div class="mb-3">
                                    <label for="editKodeBarang" class="form-label">Kode Barang</label>
                                    <input type="text" class="form-control" id="editKodeBarang" name="kode_barang" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editNamaBarang" class="form-label">Nama Barang</label>
                                    <input type="text" class="form-control" id="editNamaBarang" name="nama_barang" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editKategoriId" class="form-label">Kategori</label>
                                    <select class="form-select" id="editKategoriId" name="kategori_id" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editHargaBeli" class="form-label">Harga Beli</label>
                                    <input type="number" class="form-control" id="editHargaBeli" name="harga_beli" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editHargaJual" class="form-label">Harga Jual</label>
                                    <input type="number" class="form-control" id="editHargaJual" name="harga_jual" required>
                                </div>
                                <input type="hidden" class="form-control" id="editSatuan" name="satuan" value="pcs">
                                <input type="hidden" class="form-control" id="editDeskripsi" name="deskripsi" value="">
                                <div class="modal-footer px-0 pb-0">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="button" class="btn btn-primary" id="saveEditBarang" onclick="saveEditBarang()">
                                        <i class="bi bi-save"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Delete Modal -->
            <div class="modal fade" id="deleteBarangModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="deleteBarangId">
                            <p>Apakah Anda yakin ingin menghapus barang ini?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-danger" id="confirmDeleteBarang" onclick="confirmDeleteBarang()">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <script>
                // Variabel global untuk menyimpan data
                let barangData = [];
                let kategoriData = [];
                let stokMasukData = [];
                let stokKeluarData = [];
                let filteredData = [];
                let currentPage = 1;
                let itemsPerPage = 10;
                
                document.addEventListener('DOMContentLoaded', function() {
                    console.log('DOM fully loaded');
                    
                    // Tampilkan data barang yang sudah di-render dari server
                    const addButton = document.getElementById('addButton');
                    if (addButton) {
                        addButton.addEventListener('click', function() {
                            openAddModal();
                        });
                    }
                    
                    // Event listener untuk tombol save edit
                    const saveEditBarangBtn = document.getElementById('saveEditBarang');
                    if (saveEditBarangBtn) {
                        saveEditBarangBtn.addEventListener('click', function() {
                            saveEditBarang();
                        });
                    }
                    
                    // Event listener untuk tombol confirm delete
                    const confirmDeleteBarangBtn = document.getElementById('confirmDeleteBarang');
                    if (confirmDeleteBarangBtn) {
                        confirmDeleteBarangBtn.addEventListener('click', function() {
                            confirmDeleteBarang();
                        });
                    }
                
                    // Setup form submit event
                    const barangForm = document.getElementById('barangForm');
                    if (barangForm) {
                        barangForm.addEventListener('submit', function(e) {
                            e.preventDefault();
                            submitForm();
                        });
                    }
                    
                    // Setup form pencarian
                    const searchForm = document.getElementById('searchForm');
                    if (searchForm) {
                        searchForm.addEventListener('submit', function(e) {
                            e.preventDefault();
                            searchBarangByName();
                        });
                    }
                    
                    // Load data kategori terlebih dahulu
                    loadKategoriData().then(() => {
                        // Setelah kategori dimuat, inisialisasi data barang
                        initializeDataFromServer();
                    }).catch(error => {
                        console.error('Error saat memuat kategori:', error);
                        // Jika gagal memuat kategori, tetap inisialisasi data barang
                        initializeDataFromServer();
                    });
                });
                
                // Fungsi untuk menginisialisasi data dari server
                function initializeDataFromServer() {
                    try {
                        // Ambil data barang dari tabel yang sudah di-render oleh server
                        const rows = document.querySelectorAll('#barangTableBody tr');
                        barangData = [];
                        
                        // Jika tidak ada data dari server, muat dari API
                        if (rows.length === 0 || (rows.length === 1 && rows[0].querySelector('td')?.colSpan === 7)) {
                            console.log('Tidak ada data dari server, memuat dari API...');
                            loadBarangData();
                            return;
                        }
                        
                        // Inisialisasi jumlah data
                        const dataCountElement = document.getElementById('dataCount');
                        const totalDataElement = document.getElementById('totalData');
                        
                        // Jika ada baris data (tidak kosong dan bukan pesan "tidak ada data")
                        if (rows.length > 0 && !(rows.length === 1 && rows[0].querySelector('td')?.colSpan === 7)) {
                            if (dataCountElement) {
                                dataCountElement.textContent = Math.min(rows.length, itemsPerPage);
                            }
                            
                            if (totalDataElement) {
                                totalDataElement.textContent = rows.length;
                            }
                        }
                        
                        // Ekstrak data dari tabel HTML
                        rows.forEach(row => {
                            const cells = row.querySelectorAll('td');
                            if (cells.length >= 7) {
                                const kodeBarang = cells[0].textContent.trim();
                                const namaBarang = cells[1].textContent.trim();
                                const kategoriNama = cells[2].textContent.trim();
                                const totalStok = parseInt(cells[3].querySelector('span')?.textContent.trim() || '0');
                                const hargaBeli = cells[4].textContent.replace(/[^\d]/g, '').trim();
                                const hargaJual = cells[5].textContent.replace(/[^\d]/g, '').trim();
                                
                                // Ambil ID barang dari button edit
                                const editButton = cells[6].querySelector('button.btn-primary');
                                const idMatch = editButton?.getAttribute('onclick')?.match(/editBarang\((\d+)\)/);
                                const id = idMatch ? parseInt(idMatch[1]) : null;
                                
                                // Cari kategori berdasarkan nama untuk mendapatkan ID kategori
                                let kategoriId = null;
                                if (kategoriData && kategoriData.length > 0) {
                                    const kategori = kategoriData.find(k => k.nama_kategori === kategoriNama);
                                    if (kategori) {
                                        kategoriId = kategori.id;
                                    }
                                }
                                
                                if (id) {
                                    barangData.push({
                                        id: id,
                                        kode_barang: kodeBarang,
                                        nama_barang: namaBarang,
                                        kategori_id: kategoriId, // Simpan ID kategori langsung
                                        kategori: { 
                                            id: kategoriId, // Tambahkan ID kategori di objek kategori
                                            nama_kategori: kategoriNama,
                                            kategori_id: kategoriId // Tambahkan kategori_id juga untuk keamanan
                                        },
                                        total_stok: totalStok,
                                        status_stok: getStockStatus(totalStok),
                                        harga_beli: hargaBeli,
                                        harga_jual: hargaJual
                                    });
                                }
                            }
                        });
                        
                        console.log('Data barang dari server berhasil diinisialisasi:', barangData);
                        
                        // Inisialisasi filteredData dengan data dari server
                        filteredData = [...barangData];
                    } catch (error) {
                        console.error('Error saat menginisialisasi data dari server:', error);
                        // Jika terjadi error, coba muat dari API
                        loadBarangData();
                    }
                }
                
                // Fungsi untuk memuat data barang dari API
                async function loadBarangData() {
                    try {
                        const response = await fetch('/web-api/barang');
                        if (response.ok) {
                            const data = await response.json();
                            // Periksa format respons API
                            if (data.success === true && Array.isArray(data.data)) {
                                barangData = data.data;
                            } else if (Array.isArray(data)) {
                                barangData = data;
                            } else {
                                console.error('Format data tidak valid:', data);
                                barangData = [];
                            }
                            
                            console.log('Data barang berhasil dimuat dari API:', barangData);
                            
                            // Inisialisasi filteredData dengan data dari API
                            filteredData = [...barangData];
                            
                            // Update tampilan tabel
                            updateBarangTable();
                            
                            // Update informasi jumlah data
                            const dataCountElement = document.getElementById('dataCount');
                            const totalDataElement = document.getElementById('totalData');
                            
                            if (dataCountElement) {
                                dataCountElement.textContent = Math.min(barangData.length, itemsPerPage);
                            }
                            
                            if (totalDataElement) {
                                totalDataElement.textContent = barangData.length;
                            }
                        } else {
                            console.error('Gagal memuat data barang:', await response.text());
                        }
                    } catch (error) {
                        console.error('Error saat memuat data barang:', error);
                    }
                }
                
                // Variabel untuk menyimpan filter aktif
                let activeSearchTerm = '';
                let activeCategoryId = '';
                
                // Fungsi untuk menangani input pencarian
                function handleSearchInput(value) {
                    console.log('Pencarian dinamis:', value);
                    
                    // Simpan nilai pencarian aktif
                    activeSearchTerm = value.trim().toLowerCase();
                    
                    // Reset halaman ke halaman pertama
                    currentPage = 1;
                    
                    // Terapkan filter gabungan (pencarian dan kategori)
                    applyFilters();
                }
                
                // Fungsi untuk menangani filter kategori
                function handleCategoryFilter(categoryId) {
                    console.log('Filter kategori:', categoryId);
                    
                    // Simpan kategori aktif
                    activeCategoryId = categoryId;
                    
                    // Reset halaman ke halaman pertama
                    currentPage = 1;
                    
                    // Terapkan filter gabungan (pencarian dan kategori)
                    applyFilters();
                }
                
                // Fungsi untuk menerapkan semua filter
                function applyFilters() {
                    // Mulai dengan semua data
                    filteredData = [...barangData];
                    
                    // Terapkan filter pencarian jika ada
                    if (activeSearchTerm) {
                        filteredData = filteredData.filter(item => {
                            return (
                                (item.nama_barang && item.nama_barang.toLowerCase().includes(activeSearchTerm)) ||
                                (item.kode_barang && item.kode_barang.toLowerCase().includes(activeSearchTerm))
                            );
                        });
                    }
                    
                    // Terapkan filter kategori jika ada
                    if (activeCategoryId) {
                        console.log('Menerapkan filter kategori:', activeCategoryId);
                        
                        filteredData = filteredData.filter(item => {
                            // Debug untuk melihat struktur item
                            console.log('Item yang difilter:', item);
                            
                            // Periksa kategori_id langsung
                            if (item.kategori_id && item.kategori_id == activeCategoryId) {
                                console.log('Match berdasarkan kategori_id');
                                return true;
                            }
                            
                            // Periksa objek kategori jika ada
                            if (item.kategori && item.kategori.id == activeCategoryId) {
                                console.log('Match berdasarkan kategori.id');
                                return true;
                            }
                            
                            // Tambahan: periksa kategori_id di dalam objek kategori
                            if (item.kategori && item.kategori.kategori_id == activeCategoryId) {
                                console.log('Match berdasarkan kategori.kategori_id');
                                return true;
                            }
                            
                            return false;
                        });
                        
                        console.log('Hasil filter kategori:', filteredData.length, 'item');
                    }
                    
                    // Update tampilan tabel
                    updateBarangTable();
                    
                    // Update pagination
                    updatePagination();
                }
                
                // Fungsi untuk mencari barang berdasarkan nama menggunakan API
                function searchBarangByName() {
                    // Ambil nilai input pencarian
                    const searchTerm = document.getElementById('searchInput').value.trim();
                    
                    if (!searchTerm) {
                        // Jika input kosong, tampilkan semua data
                        // Tampilkan indikator loading
                        const tableBody = document.getElementById('barangTableBody');
                        tableBody.innerHTML = '<tr><td colspan="7" class="text-center">Memuat data...</td></tr>';
                        
                        // Muat ulang semua data
                        loadBarangData();
                        return false;
                    }
                    
                    // Tampilkan indikator loading
                    const tableBody = document.getElementById('barangTableBody');
                    tableBody.innerHTML = '<tr><td colspan="7" class="text-center">Mencari data...</td></tr>';
                    
                    console.log('Mencari barang dengan nama:', searchTerm);
                    
                    // Panggil API pencarian dengan timeout
                    const timeoutPromise = new Promise((_, reject) => {
                        setTimeout(() => reject(new Error('Timeout: Permintaan terlalu lama')), 10000);
                    });
                    
                    const fetchPromise = fetch(`/web-api/barang/search?nama=${encodeURIComponent(searchTerm)}`);
                    
                    Promise.race([fetchPromise, timeoutPromise])
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`Gagal melakukan pencarian: ${response.status} ${response.statusText}`);
                            }
                            return response.json();
                        })
                        .then(response => {
                            console.log('Hasil pencarian:', response);
                            
                            // Periksa format respons API
                            if (response.success === false) {
                                throw new Error(response.message || 'Terjadi kesalahan');
                            }
                            
                            // Ambil data dari respons API
                            const data = response.data || response;
                            
                            // Pastikan data adalah array
                            if (!Array.isArray(data)) {
                                throw new Error('Format data tidak valid');
                            }
                            
                            // Update data barang dengan hasil pencarian
                            barangData = data;
                            
                            // Inisialisasi filteredData dengan data hasil pencarian
                            filteredData = [...barangData];
                            
                            // Reset halaman ke halaman pertama
                            currentPage = 1;
                            
                            // Tampilkan hasil pencarian
                            if (barangData.length === 0) {
                                tableBody.innerHTML = '<tr><td colspan="7" class="text-center">Tidak ada data yang sesuai dengan pencarian "' + searchTerm + '"</td></tr>';
                            } else {
                                updateBarangTable();
                            }
                        })
                        .catch(error => {
                            console.error('Error saat mencari barang:', error);
                            tableBody.innerHTML = '<tr><td colspan="7" class="text-center">Terjadi kesalahan saat mencari data: ' + error.message + '</td></tr>';
                        });
                    
                    // Kembalikan false agar form tidak melakukan refresh halaman
                    return false;
                }
                
                // Fungsi untuk memuat data kategori untuk dropdown filter
                async function loadKategoriData() {
                    return new Promise(async (resolve, reject) => {
                        try {
                            console.log('Memuat data kategori...');
                            // Gunakan endpoint yang sama dengan laporan stok
                            const response = await fetch('/web-api/kategori');
                            if (response.ok) {
                                kategoriData = await response.json();
                                console.log('Data kategori berhasil dimuat:', kategoriData);
                                
                                // Isi dropdown kategori di form tambah dan edit
                                populateKategoriDropdowns();
                                
                                // Isi dropdown filter kategori
                                populateCategoryFilter();
                                
                                // Resolve promise setelah kategori berhasil dimuat
                                resolve(kategoriData);
                            } else {
                                console.error('Gagal memuat data kategori:', await response.text());
                                reject(new Error('Gagal memuat data kategori'));
                            }
                        } catch (error) {
                            console.error('Error saat memuat data kategori:', error);
                            reject(error);
                        }
                    });
                }
                
                // Fungsi untuk mengisi dropdown filter kategori
                function populateCategoryFilter() {
                    const categoryFilter = document.getElementById('categoryFilter');
                    if (!categoryFilter) return;
                    
                    // Simpan opsi pertama (Semua Kategori)
                    const defaultOption = categoryFilter.options[0];
                    
                    // Kosongkan dropdown
                    categoryFilter.innerHTML = '';
                    
                    // Tambahkan kembali opsi default
                    categoryFilter.appendChild(defaultOption);
                    
                    // Tambahkan opsi kategori
                    if (Array.isArray(kategoriData)) {
                        kategoriData.forEach(kategori => {
                            const option = document.createElement('option');
                            option.value = kategori.id;
                            option.textContent = kategori.nama_kategori;
                            categoryFilter.appendChild(option);
                        });
                    }
                }
                
                // Fungsi untuk mengisi dropdown kategori di form tambah dan edit
                function populateKategoriDropdowns() {
                    try {
                        // Dropdown kategori di form tambah
                        const kategoriSelect = document.getElementById('kategori_id');
                        const editKategoriSelect = document.getElementById('edit_kategori_id');
                        
                        if (kategoriSelect) {
                            // Kosongkan dropdown
                            kategoriSelect.innerHTML = '<option value="">Pilih Kategori</option>';
                            
                            // Tambahkan opsi kategori
                            if (Array.isArray(kategoriData)) {
                                kategoriData.forEach(kategori => {
                                    const option = document.createElement('option');
                                    option.value = kategori.id;
                                    option.textContent = kategori.nama_kategori;
                                    kategoriSelect.appendChild(option);
                                });
                            }
                        }
                        
                        if (editKategoriSelect) {
                            // Kosongkan dropdown
                            editKategoriSelect.innerHTML = '<option value="">Pilih Kategori</option>';
                            
                            // Tambahkan opsi kategori
                            if (Array.isArray(kategoriData)) {
                                kategoriData.forEach(kategori => {
                                    const option = document.createElement('option');
                                    option.value = kategori.id;
                                    option.textContent = kategori.nama_kategori;
                                    editKategoriSelect.appendChild(option);
                                });
                            }
                        }
                    } catch (error) {
                        console.error('Error saat mengisi dropdown kategori:', error);
                    }
                }
                
                // Fungsi untuk memuat data kategori dari halaman (fallback)
                function loadKategoriFromPage() {
                    try {
                        const kategoriSelect = document.getElementById('kategori_id');
                        if (kategoriSelect) {
                            kategoriData = [];
                            Array.from(kategoriSelect.options).forEach(option => {
                                if (option.value) {
                                    kategoriData.push({
                                        id: option.value,
                                        nama_kategori: option.textContent
                                    });
                                }
                            });
                            console.log('Data kategori dari halaman:', kategoriData);
                            populateKategoriDropdown();
                        }
                    } catch (error) {
                        console.error('Error saat memuat kategori dari halaman:', error);
                    }
                }
                
                // Fungsi untuk mengisi dropdown kategori
                function populateKategoriDropdown() {
                    const select = document.getElementById('categoryFilter');
                    select.innerHTML = '<option value="">Semua Kategori</option>';
                    
                    kategoriData.forEach(kategori => {
                        const option = document.createElement('option');
                        option.value = kategori.id;
                        option.textContent = kategori.nama_kategori;
                        select.appendChild(option);
                    });
                }
                
                // Fungsi untuk memuat data stok
                async function loadStokData() {
                    try {
                        // Fetch stok masuk
                        const responseMasuk = await fetch('/stok/list?tipe=masuk');
                        if (responseMasuk.ok) {
                            stokMasukData = await responseMasuk.json();
                            console.log('Data stok masuk berhasil dimuat:', stokMasukData);
                        } else {
                            console.error('Gagal memuat data stok masuk:', await responseMasuk.text());
                        }
                        
                        // Fetch stok keluar
                        const responseKeluar = await fetch('/stok/list?tipe=keluar');
                        if (responseKeluar.ok) {
                            stokKeluarData = await responseKeluar.json();
                            console.log('Data stok keluar berhasil dimuat:', stokKeluarData);
                            processData();
                        } else {
                            console.error('Gagal memuat data stok keluar:', await responseKeluar.text());
                        }
                    } catch (error) {
                        console.error('Error saat memuat data stok:', error);
                    }
                }
                
                // Fungsi untuk memproses data
                function processData() {
                    // Make sure all data is loaded
                    if (!barangData.length) return;
                    console.log('Processing data with:', { 
                        barangCount: barangData.length, 
                        kategoriCount: kategoriData.length,
                        stokMasukCount: stokMasukData.length,
                        stokKeluarCount: stokKeluarData.length
                    });
                    
                    // Calculate stock for each item
                    barangData.forEach(barang => {
                        // Calculate total stock in
                        const stokMasuk = stokMasukData
                            .filter(stok => stok.barang_id === barang.id)
                            .reduce((total, stok) => total + (parseInt(stok.jumlah) || 0), 0);
                        
                        // Calculate total stock out
                        const stokKeluar = stokKeluarData
                            .filter(stok => stok.barang_id === barang.id)
                            .reduce((total, stok) => total + (parseInt(stok.jumlah) || 0), 0);
                        
                        // Calculate available stock
                        const stokTersedia = stokMasuk - stokKeluar;
                        
                        // Add stock data to barang object
                        barang.stok_masuk = stokMasuk;
                        barang.stok_keluar = stokKeluar;
                        barang.stok_tersedia = stokTersedia;
                        barang.total_stok = stokTersedia; // Untuk kompatibilitas
                        
                        // Determine stock status
                        if (stokTersedia <= 5) {
                            barang.status_stok = 'low';
                        } else if (stokTersedia <= 10) {
                            barang.status_stok = 'medium';
                        } else {
                            barang.status_stok = 'high';
                        }
                        
                        // Pastikan kategori_id tersedia untuk filtering
                        if (!barang.kategori_id && barang.kategori) {
                            barang.kategori_id = barang.kategori.id;
                        }
                    });
                    
                    // Set filtered data to all data initially
                    filteredData = [...barangData];
                    
                    // Display data
                    updateBarangTable();
                }
                
                // Fungsi untuk memfilter data berdasarkan input pencarian dan filter
                function filterData() {
                    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
                    const categoryId = document.getElementById('categoryFilter').value;
                    const stockFilter = document.getElementById('stockFilter').value;
                    
                    console.log('Filtering data with:', { 
                        searchTerm, 
                        categoryId, 
                        stockFilter,
                        totalData: barangData.length
                    });
                    
                    // Filter data barang
                    filteredData = barangData.filter(barang => {
                        // Filter berdasarkan pencarian
                        const matchesSearch = !searchTerm || 
                            (barang.kode_barang && barang.kode_barang.toLowerCase().includes(searchTerm)) ||
                            (barang.nama_barang && barang.nama_barang.toLowerCase().includes(searchTerm));
                        
                        // Filter berdasarkan kategori
                        let matchesCategory = true;
                        if (categoryId) {
                            // Pastikan kategori_id tersedia
                            const barangKategoriId = barang.kategori_id || (barang.kategori ? barang.kategori.id : null);
                            matchesCategory = String(barangKategoriId) === String(categoryId);
                        }
                        
                        // Filter berdasarkan stok
                        let matchesStock = true;
                        
                        if (stockFilter === 'low') {
                            matchesStock = barang.status_stok === 'low';
                        } else if (stockFilter === 'medium') {
                            matchesStock = barang.status_stok === 'medium';
                        } else if (stockFilter === 'high') {
                            matchesStock = barang.status_stok === 'high';
                        }
                        
                        const result = matchesSearch && matchesCategory && matchesStock;
                        return result;
                    });
                    
                    console.log('Filtered data count:', filteredData.length);
                    
                    // Reset to first page
                    currentPage = 1;
                    
                    // Update tampilan
                    updateBarangTable();
                }
                
                // Fungsi untuk memperbarui tampilan tabel barang
                function updateBarangTable() {
                    const tbody = document.getElementById('barangTableBody');
                    
                    // Pastikan filteredData adalah array
                    if (!Array.isArray(filteredData)) {
                        console.error('filteredData bukan array:', filteredData);
                        filteredData = [];
                    }
                    
                    // Calculate pagination
                    const startIndex = (currentPage - 1) * itemsPerPage;
                    const endIndex = startIndex + itemsPerPage;
                    const paginatedData = filteredData.slice(startIndex, endIndex);
                    
                    // Update informasi jumlah data
                    const dataCountElement = document.getElementById('dataCount');
                    const totalDataElement = document.getElementById('totalData');
                    
                    if (dataCountElement) {
                        dataCountElement.textContent = paginatedData.length;
                    }
                    
                    if (totalDataElement) {
                        totalDataElement.textContent = filteredData.length;
                    }
                    
                    // Log info untuk debugging
                    console.log('Menampilkan data:', { 
                        total: filteredData.length,
                        showing: paginatedData.length,
                        page: currentPage
                    });
                    
                    // Jika tidak ada data yang difilter
                    if (paginatedData.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center">Tidak ada data barang yang sesuai</td></tr>';
                    } else {
                        // Perbarui tabel dengan data yang difilter
                        let html = '';
                        paginatedData.forEach((barang, index) => {
                            // Cari kategori berdasarkan ID
                            let kategoriNama = '-';
                            
                            // Coba ambil dari kategori_id
                            if (barang.kategori_id) {
                                const kategori = kategoriData.find(k => k.id == barang.kategori_id);
                                if (kategori) {
                                    kategoriNama = kategori.nama_kategori;
                                }
                            }
                            
                            // Jika tidak ditemukan, coba ambil dari objek kategori
                            if (kategoriNama === '-' && barang.kategori) {
                                kategoriNama = barang.kategori.nama_kategori || '-';
                            }
                            
                            // Tentukan status stok dan warna badge
                            const totalStok = barang.stok_tersedia || barang.total_stok || 0;
                            let statusStok = barang.status_stok || 'high';
                            if (!barang.status_stok) {
                                if (totalStok <= 5) {
                                    statusStok = 'low';
                                } else if (totalStok <= 10) {
                                    statusStok = 'medium';
                                } else {
                                    statusStok = 'high';
                                }
                            }
                            
                            html += `
                                <tr>
                                    <td>${barang.kode_barang || '-'}</td>
                                    <td>${barang.nama_barang || '-'}</td>
                                    <td>${kategoriNama}</td>
                                    <td>
                                        <span class="badge badge-${statusStok}">
                                            ${totalStok}
                                        </span>
                                    </td>
                                    <td>Rp ${formatNumber(barang.harga_beli || 0)}</td>
                                    <td>Rp ${formatNumber(barang.harga_jual || 0)}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="editBarang(${barang.id})">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteBarang(${barang.id})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });
                        
                        tbody.innerHTML = html;
                    }
                    
                    // Update pagination
                    updatePagination();
                }
                
                function updatePagination() {
                    try {
                        // Pastikan elemen pagination ada
                        const pagination = document.getElementById('pagination');
                        if (!pagination) {
                            console.error('Elemen pagination tidak ditemukan');
                            return;
                        }
                        
                        pagination.innerHTML = '';
                        
                        // Pastikan filteredData adalah array
                        if (!Array.isArray(filteredData)) {
                            console.error('filteredData bukan array:', filteredData);
                            filteredData = [];
                        }
                        
                        const totalPages = Math.ceil(filteredData.length / itemsPerPage) || 1;
                        
                        // Previous button
                        const prevBtn = document.createElement('button');
                        prevBtn.classList.add('btn', 'btn-sm', currentPage === 1 ? 'btn-outline-secondary' : 'btn-outline-primary');
                        prevBtn.innerHTML = '<i class="bi bi-chevron-left"></i>';
                        prevBtn.disabled = currentPage === 1;
                        prevBtn.addEventListener('click', () => {
                            if (currentPage > 1) {
                                currentPage--;
                                updateBarangTable();
                            }
                        });
                        pagination.appendChild(prevBtn);
                    
                    // Page buttons
                    for (let i = 1; i <= totalPages; i++) {
                        if (totalPages <= 5 || i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                            const pageBtn = document.createElement('button');
                            pageBtn.classList.add('btn', 'btn-sm', i === currentPage ? 'btn-primary' : 'btn-outline-primary');
                            pageBtn.textContent = i;
                            pageBtn.addEventListener('click', () => {
                                currentPage = i;
                                updateBarangTable();
                            });
                            pagination.appendChild(pageBtn);
                        } else if (i === 2 || i === totalPages - 1) {
                            const ellipsis = document.createElement('span');
                            ellipsis.classList.add('px-2');
                            ellipsis.textContent = '...';
                            pagination.appendChild(ellipsis);
                        }
                    }
                    
                    // Next button
                    const nextBtn = document.createElement('button');
                    nextBtn.classList.add('btn', 'btn-sm', currentPage === totalPages ? 'btn-outline-secondary' : 'btn-outline-primary');
                    nextBtn.innerHTML = '<i class="bi bi-chevron-right"></i>';
                    nextBtn.disabled = currentPage === totalPages;
                    nextBtn.addEventListener('click', () => {
                        if (currentPage < totalPages) {
                            currentPage++;
                            updateBarangTable();
                        }
                    });
                    pagination.appendChild(nextBtn);
                    } catch (error) {
                        console.error('Error saat memperbarui pagination:', error);
                    }
                }
                
                // Fungsi untuk memformat angka dengan pemisah ribuan
                function formatNumber(number) {
                    return new Intl.NumberFormat('id-ID').format(number);
                }
                
                // Fungsi untuk memuat ulang halaman setelah perubahan data
                function reloadPage() {
                    window.location.reload();
                }
                
                // Fungsi untuk menyimpan barang baru menggunakan API
                function saveBarang() {
                    // Ambil data dari form
                    const kodeBarang = document.getElementById('kode_barang').value;
                    const namaBarang = document.getElementById('nama_barang').value;
                    const kategoriId = document.getElementById('kategori_id').value;
                    // Stok awal dihapus sesuai permintaan
                    const hargaBeli = document.getElementById('harga_beli').value;
                    const hargaJual = document.getElementById('harga_jual').value;
                    const satuan = document.getElementById('satuan').value;
                    const deskripsi = document.getElementById('deskripsi').value;
                    
                    // Validasi data
                    if (!kodeBarang || !namaBarang || !kategoriId || !hargaBeli || !hargaJual) {
                        alert('Semua field harus diisi!');
                        return;
                    }
                    
                    // Siapkan data untuk dikirim ke API
                    const data = {
                        kode_barang: kodeBarang,
                        nama_barang: namaBarang,
                        kategori_id: kategoriId,
                        // stok dihapus sesuai permintaan
                        harga_beli: hargaBeli,
                        harga_jual: hargaJual,
                        satuan: satuan,
                        deskripsi: deskripsi
                    };
                    
                    console.log('Sending data to API:', data);
                    
                    // Kirim data ke API
                    fetch('/web-api/barang', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => {
                        // Cek status respons
                        console.log('Response status:', response.status);
                        return response.json().then(data => {
                            if (!response.ok) {
                                throw new Error(data.message || 'Terjadi kesalahan saat menyimpan data');
                            }
                            return data;
                        });
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        
                        // Periksa apakah respons berhasil
                        if (data.success) {
                            // Tutup modal - gunakan ID modal yang benar (barangModal, bukan addBarangModal)
                            const modal = bootstrap.Modal.getInstance(document.getElementById('barangModal'));
                            if (modal) {
                                modal.hide();
                            } else {
                                console.warn('Modal tidak ditemukan, menutup secara manual');
                                // Jika instance modal tidak ditemukan, coba tutup dengan jQuery
                                $('#barangModal').modal('hide');
                            }
                            
                            // Reset form
                            document.getElementById('addBarangForm').reset();
                            
                            // Tampilkan pesan sukses
                            alert(data.message || 'Barang berhasil ditambahkan!');
                            
                            // Reload halaman untuk menampilkan data baru
                            reloadPage();
                        } else {
                            // Jika ada error tapi tidak tertangkap di catch
                            throw new Error(data.message || 'Gagal menambahkan barang');
                        }
                    })
                    .catch(error => {
                        console.error('Error adding barang:', error);
                        // Tampilkan pesan error yang lebih spesifik
                        alert('Gagal menambahkan barang: ' + error.message);
                        
                        // Jangan tutup modal agar user bisa memperbaiki input
                        // Aktifkan kembali tombol submit
                        const submitButton = document.getElementById('saveBarang');
                        submitButton.disabled = false;
                        submitButton.innerHTML = 'Simpan';
                    });
                }

        function getStockStatus(stock) {
            if (stock <= 10) return 'low';
            if (stock <= 20) return 'medium';
            return 'high';
        }

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }

        // Fungsi untuk mengedit barang
        function editBarang(id) {
            console.log('Editing barang with ID:', id);
            
            // Dapatkan data barang dari tabel yang sudah ada
            try {
                // Ambil data barang dari tabel yang sudah ada
                const rows = document.querySelectorAll('#barangTableBody tr');
                let barangData = null;
                
                // Cari baris dengan ID barang yang sesuai
                rows.forEach(row => {
                    const editButton = row.querySelector('button.btn-primary');
                    if (editButton && editButton.getAttribute('onclick').includes(`editBarang(${id})`)) {
                        // Ambil data dari kolom-kolom tabel
                        const kodeBarang = row.cells[0].textContent.trim();
                        const namaBarang = row.cells[1].textContent.trim();
                        const kategori = row.cells[2].textContent.trim();
                        const stok = row.cells[3].querySelector('span').textContent.trim();
                        const hargaBeli = row.cells[4].textContent.replace(/[^\d]/g, '').trim();
                        const hargaJual = row.cells[5].textContent.replace(/[^\d]/g, '').trim();
                        
                        barangData = {
                            id: id,
                            kode_barang: kodeBarang,
                            nama_barang: namaBarang,
                            kategori_nama: kategori,
                            total_stok: stok,
                            harga_beli: hargaBeli,
                            harga_jual: hargaJual,
                            satuan: 'pcs', // Default
                            deskripsi: ''
                        };
                    }
                });
                
                if (barangData) {
                    console.log('Barang data from table:', barangData);
                    
                    // Isi form dengan data barang
                    document.getElementById('editBarangId').value = barangData.id;
                    document.getElementById('editKodeBarang').value = barangData.kode_barang || '';
                    document.getElementById('editNamaBarang').value = barangData.nama_barang || '';
                    
                    // Isi dropdown kategori
                    const kategoriSelect = document.getElementById('editKategoriId');
                    // Pastikan dropdown kategori memiliki opsi
                    if (kategoriSelect.options.length === 0) {
                        // Jika tidak ada opsi, tambahkan opsi default
                        const option = document.createElement('option');
                        option.value = '1'; // Default kategori ID
                        option.textContent = barangData.kategori_nama;
                        kategoriSelect.appendChild(option);
                    }
                    // Pilih kategori berdasarkan nama
                    for (let i = 0; i < kategoriSelect.options.length; i++) {
                        if (kategoriSelect.options[i].textContent === barangData.kategori_nama) {
                            kategoriSelect.selectedIndex = i;
                            break;
                        }
                    }
                    
                    document.getElementById('editHargaBeli').value = barangData.harga_beli || 0;
                    document.getElementById('editHargaJual').value = barangData.harga_jual || 0;
                    document.getElementById('editSatuan').value = barangData.satuan || 'pcs';
                    document.getElementById('editDeskripsi').value = barangData.deskripsi || '';
                    
                    // Tampilkan modal edit
                    const modal = new bootstrap.Modal(document.getElementById('editBarangModal'));
                    modal.show();
                } else {
                    alert('Data barang tidak ditemukan di tabel');
                }
            } catch (error) {
                console.error('Error preparing edit form:', error);
                alert('Gagal menyiapkan form edit: ' + error.message);
            }
        }
        
        // Fungsi untuk menampilkan modal konfirmasi hapus
        function showDeleteModal(id) {
            console.log('Showing delete modal for barang with ID:', id);
            document.getElementById('deleteBarangId').value = id;
            const modal = new bootstrap.Modal(document.getElementById('deleteBarangModal'));
            modal.show();
        }
        
        // Fungsi untuk menghapus barang
        function deleteBarang(id) {
            console.log('Deleting barang with ID:', id);
            showDeleteModal(id);
        }

        // Fungsi untuk menyimpan perubahan barang
        function saveEditBarang() {
            try {
                // Ambil data dari form edit
                const id = document.getElementById('editBarangId').value;
                const kodeBarang = document.getElementById('editKodeBarang').value;
                const namaBarang = document.getElementById('editNamaBarang').value;
                const kategoriId = document.getElementById('editKategoriId').value;
                const hargaBeli = document.getElementById('editHargaBeli').value;
                const hargaJual = document.getElementById('editHargaJual').value;
                const satuan = document.getElementById('editSatuan').value;
                const deskripsi = document.getElementById('editDeskripsi').value;
                
                // Validasi data
                if (!kodeBarang || !namaBarang || !kategoriId || !hargaBeli || !hargaJual) {
                    alert('Semua field harus diisi!');
                    return;
                }
                
                // Siapkan data untuk dikirim ke API
                const data = {
                    kode_barang: kodeBarang,
                    nama_barang: namaBarang,
                    kategori_id: kategoriId,
                    harga_beli: hargaBeli,
                    harga_jual: hargaJual,
                    satuan: satuan,
                    deskripsi: deskripsi
                };
                
                console.log('Sending edit data to API:', data);
                
                // Kirim data ke API
                fetch(`/web-api/barang/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => {
                    // Cek status respons
                    console.log('Edit response status:', response.status);
                    return response.json().then(data => {
                        if (!response.ok) {
                            throw new Error(data.message || 'Terjadi kesalahan saat memperbarui data');
                        }
                        return data;
                    });
                })
                .then(data => {
                    console.log('Edit response data:', data);
                    
                    // Periksa apakah respons berhasil
                    if (data.success) {
                        // Tutup modal dengan penanganan error
                        try {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('editBarangModal'));
                            if (modal) {
                                modal.hide();
                            } else {
                                console.warn('Modal edit tidak ditemukan, menutup secara manual');
                                $('#editBarangModal').modal('hide');
                            }
                        } catch (modalError) {
                            console.warn('Error menutup modal:', modalError);
                        }
                        
                        // Tampilkan pesan sukses
                        alert(data.message || 'Barang berhasil diperbarui!');
                        
                        // Reload halaman untuk menampilkan data yang diperbarui
                        reloadPage();
                    } else {
                        // Jika ada error tapi tidak tertangkap di catch
                        throw new Error(data.message || 'Gagal memperbarui barang');
                    }
                })
                .catch(error => {
                    console.error('Error updating barang:', error);
                    alert('Gagal memperbarui barang. Silakan coba lagi.');
                });
            } catch (error) {
                console.error('Error saving edit:', error);
                alert('Terjadi kesalahan saat menyimpan perubahan. Silakan coba lagi.');
            }
        }
        
        // Fungsi untuk mengkonfirmasi penghapusan barang
        function confirmDeleteBarang() {
            try {
                const id = document.getElementById('deleteBarangId').value;
                console.log('Confirming delete barang with ID:', id);
                
                // Tampilkan loading
                const deleteButton = document.getElementById('confirmDeleteBarang');
                const originalText = deleteButton.innerHTML;
                deleteButton.disabled = true;
                deleteButton.innerHTML = '<i class="bi bi-hourglass"></i> Menghapus...';
                
                console.log('Sending delete request for barang ID:', id);
                
                // Kirim permintaan hapus ke API
                fetch(`/web-api/barang/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    // Cek status respons
                    console.log('Delete response status:', response.status);
                    
                    // Jika status OK (2xx), anggap berhasil tanpa mencoba parse JSON
                    if (response.ok) {
                        // Tutup modal
                        try {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteBarangModal'));
                            if (modal) {
                                modal.hide();
                            } else {
                                console.warn('Modal delete tidak ditemukan, menutup secara manual');
                                $('#deleteBarangModal').modal('hide');
                            }
                        } catch (modalError) {
                            console.warn('Error menutup modal:', modalError);
                        }
                        
                        // Tampilkan pesan sukses
                        alert('Barang berhasil dihapus!');
                        
                        // Reload halaman untuk menampilkan data terbaru
                        reloadPage();
                        return { success: true }; // Return untuk chain promise
                    }
                    
                    // Jika status tidak OK, coba parse response
                    return response.text().then(text => {
                        if (!text) {
                            throw new Error('Terjadi kesalahan saat menghapus data');
                        }
                        
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            throw new Error('Terjadi kesalahan saat menghapus data');
                        }
                    });
                })
                .then(data => {
                    // Fungsi ini hanya dijalankan jika response tidak OK tapi berhasil di-parse sebagai JSON
                    console.log('Delete response data:', data);
                    
                    // Jika data sudah diproses di atas (status OK), tidak perlu melakukan apa-apa lagi
                    if (data.success) {
                        return;
                    }
                    
                    // Jika sampai di sini, berarti ada error dari server dalam format JSON
                    throw new Error(data.message || 'Gagal menghapus barang');
                })
                .catch(error => {
                    console.error('Error deleting barang:', error);
                    // Kembalikan tombol ke keadaan semula
                    deleteButton.disabled = false;
                    deleteButton.innerHTML = originalText;
                    
                    // Tutup modal karena kemungkinan data sudah terhapus meskipun ada error
                    try {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('deleteBarangModal'));
                        if (modal) {
                            modal.hide();
                        }
                    } catch (e) { /* ignore */ }
                    
                    // Reload halaman untuk memastikan data terupdate
                    reloadPage();
                });
            } catch (error) {
                console.error('Error in delete function:', error);
                alert('Terjadi kesalahan saat menghapus barang.');
            }
        }
        
        function openAddModal() {
            // Reset form sebelum menampilkan modal
            document.getElementById('barangForm').reset();
            
            // Tampilkan modal menggunakan Bootstrap API
            const modal = new bootstrap.Modal(document.getElementById('barangModal'));
            modal.show();
        }
        // Fungsi untuk mengirim form secara tradisional
        function submitForm() {
            // Show loading indicator
            const saveButton = document.getElementById('saveButton');
            saveButton.disabled = true;
            saveButton.innerHTML = '<i class="bi bi-hourglass"></i> Menyimpan...';
            
            // Submit form secara tradisional
            document.getElementById('barangForm').submit();
            
            // Form akan di-redirect oleh server, tidak perlu menangani respons di sini
        }

        // Fungsi editBarang sudah didefinisikan di atas

        // Fungsi untuk menghapus barang
        function deleteBarang(id) {
            // Tampilkan modal konfirmasi
            document.getElementById('deleteBarangId').value = id;
            const modal = new bootstrap.Modal(document.getElementById('deleteBarangModal'));
            modal.show();
        }

        async function loadBarangData(page = 1) {
            try {
                const response = await fetch(`/web-api/barang?page=${page}`);
                const data = await response.json();
                
                // Tampilkan data di tabel
                const tableBody = document.getElementById('barangTableBody');
                tableBody.innerHTML = '';
                
                data.data.forEach(barang => {
                    tableBody.innerHTML += `
                        <tr>
                            <td>${barang.kode_barang}</td>
                            <td>${barang.nama_barang}</td>
                            <td>${barang.kategori.nama_kategori}</td>
                            <td>${barang.stok}</td>
                            <td>${formatRupiah(barang.harga_beli)}</td>
                            <td>${formatRupiah(barang.harga_jual)}</td>
                            <td>
                                <button class="btn btn-primary" onclick="editBarang(${barang.id})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-danger" onclick="deleteBarang(${barang.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
                
                // Update pagination
                updatePagination(data);
            } catch (error) {
                console.error('Error loading barang data:', error);
            }
        }
        
        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function updatePagination(data) {
            const pagination = document.getElementById('pagination');
            if (!pagination) return;
            
            pagination.innerHTML = '';

            // Pastikan data memiliki properti last_page dan current_page
            const totalPages = data && data.last_page ? data.last_page : 1;
            const currentPage = data && data.current_page ? data.current_page : 1;

            if (totalPages > 1) {
                // Previous button
                pagination.innerHTML += `
                    <button class="btn btn-outline-primary" onclick="loadBarangData(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>
                        <i class="bi bi-chevron-left"></i>
                    </button>
                `;

                // Page numbers
                for (let i = 1; i <= totalPages; i++) {
                    pagination.innerHTML += `
                        <button class="btn ${i === currentPage ? 'btn-primary' : 'btn-outline-primary'}" onclick="loadBarangData(${i})">
                            ${i}
                        </button>
                    `;
                }

                // Next button
                pagination.innerHTML += `
                    <button class="btn btn-outline-primary" onclick="loadBarangData(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>
                        <i class="bi bi-chevron-right"></i>
                    </button>
                `;
            }
        }
    </script>
</body>
</html>
