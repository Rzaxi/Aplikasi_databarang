<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan Barang Keluar - Aplikasi Data Barang</title>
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
        @include('layouts.header', ['title' => 'Laporan Barang Keluar'])
        
        <!-- Search and Filter -->
        <div class="search-filter">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Cari barang...">
                        <button class="btn btn-primary" type="button" id="searchButton">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="input-group">
                        <span class="input-group-text">Dari</span>
                        <input type="date" id="startDate" class="form-control">
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="input-group">
                        <span class="input-group-text">Sampai</span>
                        <input type="date" id="endDate" class="form-control">
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <button class="btn print-btn w-100" id="printBtn">
                        <i class="bi bi-printer"></i> Cetak
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Data Table -->
        <div class="data-card">
            <div class="data-card-header">
                <h3>Laporan Barang Keluar</h3>
                <div id="reportDate" class="text-muted">
                    Periode: <span id="periodText">Semua</span>
                </div>
            </div>
            <div class="data-card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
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
        let stokData = [];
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
            
            // Set default date to current month
            const today = new Date();
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            
            document.getElementById('startDate').value = firstDay.toISOString().split('T')[0];
            document.getElementById('endDate').value = lastDay.toISOString().split('T')[0];
            
            // Load initial data
            loadKategoriData();
            loadBarangData();
            loadStokData();
            
            // Add event listeners
            document.getElementById('searchButton').addEventListener('click', filterData);
            document.getElementById('searchInput').addEventListener('keyup', function(e) {
                if (e.key === 'Enter') filterData();
            });
            document.getElementById('startDate').addEventListener('change', updatePeriodText);
            document.getElementById('endDate').addEventListener('change', updatePeriodText);
            document.getElementById('printBtn').addEventListener('click', printReport);
            
            // Initial period text
            updatePeriodText();
        });
        
        function updatePeriodText() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (startDate && endDate) {
                const start = new Date(startDate);
                const end = new Date(endDate);
                
                const formattedStart = start.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
                
                const formattedEnd = end.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
                
                document.getElementById('periodText').textContent = `${formattedStart} - ${formattedEnd}`;
                
                // Filter data based on date range
                filterData();
            } else {
                document.getElementById('periodText').textContent = 'Semua';
            }
        }
        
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
                    console.log('Barang data loaded successfully:', barangData);
                    
                    // Setelah barang dimuat, periksa apakah stok dan kategori juga sudah dimuat
                    if (stokData.length > 0 && kategoriData.length > 0) {
                        processData();
                    }
                } else {
                    console.error('Failed to fetch barang data:', await response.text());
                }
            } catch (error) {
                console.error('Error fetching barang data:', error);
            }
        }
        
        async function loadStokData() {
            try {
                // Fetch stok keluar data tanpa token
                const response = await fetch('/stok/list?tipe=keluar');
                
                if (response.ok) {
                    stokData = await response.json();
                    console.log('Stok data loaded successfully:', stokData);
                    
                    // Periksa apakah barang dan kategori sudah dimuat
                    if (barangData.length > 0 && kategoriData.length > 0) {
                        processData();
                    }
                } else {
                    console.error('Failed to fetch stok data:', await response.text());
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
                    console.log('Kategori data loaded successfully:', kategoriData);
                    
                    // Periksa apakah barang dan stok sudah dimuat
                    if (barangData.length > 0 && stokData.length > 0) {
                        processData();
                    }
                } else {
                    console.error('Failed to fetch kategori data:', await response.text());
                }
            } catch (error) {
                console.error('Error fetching kategori data:', error);
            }
        }
        
        function processData() {
            // Make sure all data is loaded
            if (!stokData.length) {
                console.log('Stok data is empty');
                return;
            }
            
            console.log('Stok data loaded:', stokData);
            console.log('Barang data loaded:', barangData);
            console.log('Kategori data loaded:', kategoriData);
            
            // Set filtered data to all data initially
            filteredData = [...stokData];
            
            // Apply initial filter (date range)
            filterData();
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
            
            // Total sudah dihapus sesuai permintaan
            
            if (paginatedData.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = `<td colspan="7" class="text-center">Tidak ada data barang keluar</td>`;
                tbody.appendChild(row);
            } else {
                paginatedData.forEach((stok, index) => {
                    const barang = barangData.find(b => b.id === stok.barang_id);
                    const kategori = barang ? kategoriData.find(k => k.id === barang.kategori_id) : null;
                    
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${startIndex + index + 1}</td>
                        <td>${formatDate(stok.tanggal) || '-'}</td>
                        <td>${barang ? barang.kode_barang : '-'}</td>
                        <td>${barang ? barang.nama_barang : '-'}</td>
                        <td>${kategori ? kategori.nama_kategori : '-'}</td>
                        <td>${stok.jumlah || 0}</td>
                        <td>${stok.keterangan || '-'}</td>
                    `;
                    tbody.appendChild(row);
                });
            }
            
            // Update pagination
            updatePagination();
        }
        
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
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
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            filteredData = stokData.filter(stok => {
                const barang = barangData.find(b => b.id === stok.barang_id);
                
                const matchesSearch = !searchTerm || 
                    (barang && (
                        barang.kode_barang?.toLowerCase().includes(searchTerm) ||
                        barang.nama_barang?.toLowerCase().includes(searchTerm)
                    )) ||
                    stok.keterangan?.toLowerCase().includes(searchTerm);
                
                // Date range filter
                let matchesDateRange = true;
                if (startDate && endDate) {
                    const stokDate = new Date(stok.tanggal);
                    const start = new Date(startDate);
                    const end = new Date(endDate);
                    end.setHours(23, 59, 59); // Set to end of day
                    
                    matchesDateRange = stokDate >= start && stokDate <= end;
                }
                
                return matchesSearch && matchesDateRange;
            });
            
            currentPage = 1; // Reset to first page
            displayStokData();
        }
        
        function printReport() {
            window.print();
        }
        
        async function deleteStok(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                return;
            }
            
            try {
                // Set up headers
                const headers = {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                };
                
                // Log untuk debugging
                console.log(`Menghapus stok dengan ID: ${id}`);
                console.log('Headers:', headers);
                
                // Send DELETE request to API
                const response = await fetch(`/api/stok/${id}`, {
                    method: 'DELETE',
                    headers: headers
                });
                
                // Log response untuk debugging
                console.log('Response status:', response.status);
                
                if (response.ok) {
                    const result = await response.json();
                    console.log('Delete result:', result);
                    alert('Data berhasil dihapus');
                    // Reload data
                    await loadStokData();
                } else {
                    const errorText = await response.text();
                    console.error('Error response:', errorText);
                    try {
                        const errorData = JSON.parse(errorText);
                        alert(`Gagal menghapus data: ${errorData.message || 'Terjadi kesalahan'}`);
                    } catch (e) {
                        alert(`Gagal menghapus data: ${response.status} ${response.statusText}`);
                    }
                }
            } catch (error) {
                console.error('Error deleting stok:', error);
                alert('Terjadi kesalahan saat menghapus data: ' + error.message);
            }
        }
    </script>
</body>
</html>
