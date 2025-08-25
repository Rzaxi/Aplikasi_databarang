<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan Stok - Aplikasi Data Barang</title>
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
        .user-info {
            display: flex;
            align-items: center;
        }
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        .data-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .data-card-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .data-card-header h3 {
            font-size: 1.1rem;
            margin: 0;
        }
        .data-card-body {
            padding: 20px;
        }
        .search-filter {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
        .badge-stock {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        .badge-stock.high {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10B981;
        }
        .badge-stock.medium {
            background-color: rgba(249, 115, 22, 0.1);
            color: #F97316;
        }
        .badge-stock.low {
            background-color: rgba(239, 68, 68, 0.1);
            color: #EF4444;
        }
        .print-btn {
            background-color: var(--primary-color);
            color: white;
        }
        @media print {
            .sidebar, .header, .search-filter, .pagination-container, .no-print {
                display: none !important;
            }
            .main-content {
                margin-left: 0;
                padding: 0;
            }
            .data-card {
                box-shadow: none;
                margin-bottom: 0;
            }
            .data-card-header {
                border-bottom: 2px solid #000;
            }
            body {
                background-color: white;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    @include('layouts.sidebar')
    
    <!-- Main Content -->
    <div class="main-content">
        @include('layouts.header', ['title' => 'Laporan Stok Barang'])
        
        <!-- Search and Filter -->
        <div class="search-filter">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Cari barang...">
                        <button class="btn btn-primary" type="button" id="searchButton">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <select id="kategoriFilter" class="form-select">
                        <option value="">Semua Kategori</option>
                        <!-- Kategori akan dimuat dari API -->
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select id="stokFilter" class="form-select">
                        <option value="">Semua Status Stok</option>
                        <option value="low">Stok Rendah</option>
                        <option value="medium">Stok Sedang</option>
                        <option value="high">Stok Tinggi</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button class="btn print-btn w-100" id="printBtn">
                        <i class="bi bi-printer"></i> Cetak
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Data Table -->
        <div class="data-card">
            <div class="data-card-header">
                <h3>Laporan Stok Barang</h3>
                <div id="reportDate" class="text-muted">Per Tanggal: <span id="currentDate"></span></div>
            </div>
            <div class="data-card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok Masuk</th>
                                <th>Stok Keluar</th>
                                <th>Stok Tersedia</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="dataStok">
                            <!-- Data akan dimuat melalui JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pagination-container">
                <p>Menampilkan <span id="dataCount">0</span> dari <span id="totalData">0</span> data</p>
                <div id="pagination" class="pagination">
                    <!-- Pagination akan dimuat melalui JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global variables
        let barangData = [];
        let stokMasukData = [];
        let stokKeluarData = [];
        let kategoriData = [];
        let currentPage = 1;
        let itemsPerPage = 10;
        let filteredData = [];
        
        document.addEventListener('DOMContentLoaded', function() {
            // Get user info from localStorage or session
            const userInfo = JSON.parse(localStorage.getItem('user')) || 
                           JSON.parse(sessionStorage.getItem('user'));
            if (userInfo && userInfo.name) {
                document.getElementById('userName').textContent = userInfo.name;
            }
            
            // Set current date
            const today = new Date();
            document.getElementById('currentDate').textContent = today.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
            
            // Load initial data
            loadKategoriData();
            loadBarangData();
            loadStokData();
            
            // Add event listeners
            document.getElementById('searchButton').addEventListener('click', filterData);
            document.getElementById('searchInput').addEventListener('keyup', function(e) {
                if (e.key === 'Enter') filterData();
            });
            document.getElementById('kategoriFilter').addEventListener('change', filterData);
            document.getElementById('stokFilter').addEventListener('change', filterData);
            document.getElementById('printBtn').addEventListener('click', printReport);
        });
        
        async function loadBarangData() {
            try {
                // Get token from various sources
                let token = localStorage.getItem('token') || 
                           '{{ Session::get("token") }}' || 
                           '{{ request()->cookie("token") }}';
                
                // Set up headers
                const headers = {};
                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }
                headers['Cache-Control'] = 'no-cache';
                headers['X-Requested-With'] = 'XMLHttpRequest';
                
                // Fetch barang data
                const response = await fetch('/web-api/barang');
                
                if (response.ok) {
                    barangData = await response.json();
                    processData();
                } else {
                    console.error('Failed to fetch barang data:', await response.text());
                }
            } catch (error) {
                console.error('Error fetching barang data:', error);
            }
        }
        
        async function loadStokData() {
            try {
                // Get token from various sources
                let token = localStorage.getItem('token') || 
                           '{{ Session::get("token") }}' || 
                           '{{ request()->cookie("token") }}';
                
                // Set up headers
                const headers = {};
                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }
                headers['Cache-Control'] = 'no-cache';
                headers['X-Requested-With'] = 'XMLHttpRequest';
                
                // Fetch stok masuk data
                const responseMasuk = await fetch('/stok/list?tipe=masuk');
                
                if (responseMasuk.ok) {
                    stokMasukData = await responseMasuk.json();
                } else {
                    console.error('Failed to fetch stok masuk data:', await responseMasuk.text());
                }
                
                // Fetch stok keluar data
                const responseKeluar = await fetch('/stok/list?tipe=keluar');
                
                if (responseKeluar.ok) {
                    stokKeluarData = await responseKeluar.json();
                    processData();
                } else {
                    console.error('Failed to fetch stok keluar data:', await responseKeluar.text());
                }
            } catch (error) {
                console.error('Error fetching stok data:', error);
            }
        }
        
        async function loadKategoriData() {
            try {
                // Fetch kategori data tanpa token
                const response = await fetch('/web-api/kategori');
                
                if (response.ok) {
                    kategoriData = await response.json();
                    populateKategoriDropdown();
                } else {
                    console.error('Failed to fetch kategori data:', await response.text());
                }
            } catch (error) {
                console.error('Error fetching kategori data:', error);
            }
        }
        
        function populateKategoriDropdown() {
            const select = document.getElementById('kategoriFilter');
            select.innerHTML = '<option value="">Semua Kategori</option>';
            
            kategoriData.forEach(kategori => {
                const option = document.createElement('option');
                option.value = kategori.id;
                option.textContent = kategori.nama_kategori;
                select.appendChild(option);
            });
        }
        
        function processData() {
            // Make sure all data is loaded
            if (!barangData.length || !kategoriData.length) return;
            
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
                
                // Determine stock status
                if (stokTersedia <= 5) {
                    barang.status_stok = 'low';
                } else if (stokTersedia <= 10) {
                    barang.status_stok = 'medium';
                } else {
                    barang.status_stok = 'high';
                }
            });
            
            // Set filtered data to all data initially
            filteredData = [...barangData];
            
            // Display data
            displayStokData();
        }
        
        function displayStokData() {
            const tbody = document.getElementById('dataStok');
            tbody.innerHTML = '';
            
            // Calculate pagination
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedData = filteredData.slice(startIndex, endIndex);
            
            // Update counts
            document.getElementById('dataCount').textContent = paginatedData.length;
            document.getElementById('totalData').textContent = filteredData.length;
            
            if (paginatedData.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = `<td colspan="8" class="text-center">Tidak ada data stok</td>`;
                tbody.appendChild(row);
            } else {
                paginatedData.forEach((barang, index) => {
                    const kategori = kategoriData.find(k => k.id === barang.kategori_id);
                    
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${startIndex + index + 1}</td>
                        <td>${barang.kode_barang || '-'}</td>
                        <td>${barang.nama_barang || '-'}</td>
                        <td>${kategori ? kategori.nama_kategori : '-'}</td>
                        <td>${barang.stok_masuk || 0}</td>
                        <td>${barang.stok_keluar || 0}</td>
                        <td>${barang.stok_tersedia || 0}</td>
                        <td>
                            <span class="badge-stock ${barang.status_stok}">
                                ${barang.status_stok === 'low' ? 'Rendah' : barang.status_stok === 'medium' ? 'Sedang' : 'Tinggi'}
                            </span>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            }
            
            // Update pagination
            updatePagination();
        }
        
        function updatePagination() {
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';
            
            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            
            // Previous button
            const prevBtn = document.createElement('button');
            prevBtn.classList.add('btn', 'btn-sm', currentPage === 1 ? 'btn-outline-secondary' : 'btn-outline-primary');
            prevBtn.innerHTML = '<i class="bi bi-chevron-left"></i>';
            prevBtn.disabled = currentPage === 1;
            prevBtn.addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    displayStokData();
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
                        displayStokData();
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
                    displayStokData();
                }
            });
            pagination.appendChild(nextBtn);
        }
        
        function filterData() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const kategoriId = document.getElementById('kategoriFilter').value;
            const stokStatus = document.getElementById('stokFilter').value;
            
            filteredData = barangData.filter(barang => {
                const matchesSearch = !searchTerm || 
                    barang.kode_barang?.toLowerCase().includes(searchTerm) ||
                    barang.nama_barang?.toLowerCase().includes(searchTerm);
                    
                const matchesKategori = !kategoriId || barang.kategori_id == kategoriId;
                
                const matchesStokStatus = !stokStatus || barang.status_stok === stokStatus;
                
                return matchesSearch && matchesKategori && matchesStokStatus;
            });
            
            currentPage = 1; // Reset to first page
            displayStokData();
        }
        
        function printReport() {
            window.print();
        }
    </script>
</body>
</html>
