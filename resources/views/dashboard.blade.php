<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Data Barang</title>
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
            margin-bottom: 30px;
            border-bottom: 1px solid #e9ecef;
        }
        .user-info {
            display: flex;
            align-items: center;
            position: relative;
            cursor: pointer;
        }
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 100%;
            z-index: 1000;
            display: none;
            min-width: 10rem;
            padding: 0.5rem 0;
            margin: 0.125rem 0 0;
            font-size: 1rem;
            color: #212529;
            text-align: left;
            list-style: none;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0,0,0,.15);
            border-radius: 0.25rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,.175);
        }
        .dropdown-menu.show {
            display: block;
        }
        .dropdown-item {
            display: block;
            width: 100%;
            padding: 0.25rem 1.5rem;
            clear: both;
            font-weight: 400;
            color: #212529;
            text-align: inherit;
            white-space: nowrap;
            background-color: transparent;
            border: 0;
            text-decoration: none;
        }
        .dropdown-item:hover {
            color: #16181b;
            text-decoration: none;
            background-color: #f8f9fa;
        }
        .stats-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.8rem;
        }
        .stats-icon.blue {
            background-color: rgba(99, 102, 241, 0.1);
            color: #6366F1;
        }
        .stats-icon.green {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10B981;
        }
        .stats-icon.orange {
            background-color: rgba(249, 115, 22, 0.1);
            color: #F97316;
        }
        .stats-icon.purple {
            background-color: rgba(139, 92, 246, 0.1);
            color: #8B5CF6;
        }
        .stats-info h3 {
            font-size: 1.8rem;
            margin: 0;
            font-weight: 600;
        }
        .stats-info p {
            margin: 0;
            color: #6c757d;
            font-size: 0.9rem;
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
        .table {
            margin-bottom: 0;
        }
        .table th {
            font-weight: 600;
            color: #495057;
        }
        .pagination-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
        .pagination-info p {
            margin: 0;
            font-size: 0.9rem;
            color: #6c757d;
        }
        .pagination {
            margin: 0;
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
    </style>
</head>
<body>
    <!-- Sidebar (same as barang) -->
    @include('layouts.sidebar')
    
    <!-- Main Content -->
    <div class="main-content">
        @include('layouts.header', ['title' => 'Dashboard'])
        
        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="bi bi-box2-fill"></i>
                    </div>
                    <div class="stats-info">
                        <h3 id="totalBarang">0</h3>
                        <p>Data Barang</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon green">
                        <i class="bi bi-arrow-down-circle-fill"></i>
                    </div>
                    <div class="stats-info">
                        <h3 id="totalBarangMasuk">0</h3>
                        <p>Data Barang Masuk</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon orange">
                        <i class="bi bi-arrow-up-circle-fill"></i>
                    </div>
                    <div class="stats-info">
                        <h3 id="totalBarangKeluar">0</h3>
                        <p>Data Barang Keluar</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon purple">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stats-info">
                        <h3 id="totalUser">0</h3>
                        <p>Data User</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Data Cards -->
        <div class="row">
            <div class="col-md-8">
                <div class="data-card">
                    <div class="data-card-header">
                        <h3>Data Barang Terbaru</h3>
                        <a href="{{ route('barang.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                    </div>
                    <div class="data-card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>ID Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Jenis Barang</th>
                                        <th>Stok</th>
                                        <th>Satuan</th>
                                    </tr>
                                </thead>
                                <tbody id="dataBarang">
                                    <!-- Data will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="pagination-info">
                        <p>Menampilkan <span id="dataCount">0</span> dari <span id="totalData">0</span> data</p>
                        <div>
                            <button class="btn btn-sm btn-outline-primary">1</button>
                            <button class="btn btn-sm btn-outline-secondary">2</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="data-card">
                    <div class="data-card-header">
                        <h3>Stok Minimum</h3>
                    </div>
                    <div class="data-card-body">
                        <div class="alert alert-warning" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            Stok barang telah mencapai batas minimum
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Barang</th>
                                        <th>Stok</th>
                                    </tr>
                                </thead>
                                <tbody id="lowStockItems">
                                    <!-- Low stock items will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para mostrar/ocultar el dropdown del perfil
        function toggleDropdown() {
            document.getElementById('userDropdown').classList.toggle('show');
        }
        
        // Cerrar el dropdown si se hace clic fuera de él
        window.onclick = function(event) {
            if (!event.target.matches('.user-info') && !event.target.matches('#userName') && !event.target.matches('.user-info img')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            loadDashboardData();
            // Get user info from localStorage
            const userInfo = JSON.parse(localStorage.getItem('user'));
            if (userInfo && userInfo.name) {
                document.getElementById('userName').textContent = userInfo.name;
            }
        });

        async function loadDashboardData() {
            try {
                // Get token from various sources
                let token = localStorage.getItem('token') || 
                           '{{ Session::get("token") }}' || 
                           '{{ request()->cookie("token") }}';
                
                // If token doesn't exist, try to get from URL (for debugging)
                if (!token) {
                    const urlParams = new URLSearchParams(window.location.search);
                    token = urlParams.get('token');
                }
                
                // If still no token, we'll try to load data anyway
                // The server-side middleware should handle authentication
                
                // Set up headers for all requests
                const headers = {};
                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }
                headers['Cache-Control'] = 'no-cache';
                headers['Pragma'] = 'no-cache';
                headers['X-Requested-With'] = 'XMLHttpRequest';
                
                // Fetch all data in parallel with error handling
                let barangData = [], kategoriData = [], stokData = [];
                
                try {
                    const barangResponse = await fetch('/web-api/barang');
                    if (barangResponse.ok) {
                        barangData = await barangResponse.json();
                        console.log('Barang data loaded:', barangData);
                    } else {
                        console.error('Failed to fetch barang data:', await barangResponse.text());
                    }
                } catch (error) {
                    console.error('Error fetching barang data:', error);
                }
                
                try {
                    const kategoriResponse = await fetch('/web-api/kategori');
                    if (kategoriResponse.ok) {
                        kategoriData = await kategoriResponse.json();
                        console.log('Kategori data loaded:', kategoriData);
                    } else {
                        console.error('Failed to fetch kategori data:', await kategoriResponse.text());
                    }
                } catch (error) {
                    console.error('Error fetching kategori data:', error);
                }
                
                try {
                    // Fetch stok masuk
                    const stokMasukResponse = await fetch('/stok/list?tipe=masuk');
                    let stokMasukData = [];
                    if (stokMasukResponse.ok) {
                        stokMasukData = await stokMasukResponse.json();
                        console.log('Stok masuk data loaded:', stokMasukData);
                    } else {
                        console.error('Failed to fetch stok masuk data:', await stokMasukResponse.text());
                    }
                    
                    // Fetch stok keluar
                    const stokKeluarResponse = await fetch('/stok/list?tipe=keluar');
                    let stokKeluarData = [];
                    if (stokKeluarResponse.ok) {
                        stokKeluarData = await stokKeluarResponse.json();
                        console.log('Stok keluar data loaded:', stokKeluarData);
                    } else {
                        console.error('Failed to fetch stok keluar data:', await stokKeluarResponse.text());
                    }
                    
                    // Gabungkan data stok
                    stokData = [...stokMasukData, ...stokKeluarData];
                } catch (error) {
                    console.error('Error fetching stok data:', error);
                }

                // Update total counts
                document.getElementById('totalBarang').textContent = barangData.length || 0;
                
                // Count stok masuk and keluar
                const stokMasuk = stokData.filter(s => s.tipe === 'masuk').length || 0;
                const stokKeluar = stokData.filter(s => s.tipe === 'keluar').length || 0;
                
                document.getElementById('totalBarangMasuk').textContent = stokMasuk;
                document.getElementById('totalBarangKeluar').textContent = stokKeluar;
                document.getElementById('totalUser').textContent = '1'; // Hardcoded for now

                // Update data count and total
                document.getElementById('dataCount').textContent = Math.min(barangData.length, 10);
                document.getElementById('totalData').textContent = barangData.length;

                // Update barang table
                const tbody = document.getElementById('dataBarang');
                tbody.innerHTML = '';

                if (barangData.length === 0) {
                    const row = document.createElement('tr');
                    row.innerHTML = `<td colspan="6" class="text-center">Tidak ada data barang</td>`;
                    tbody.appendChild(row);
                } else {
                    barangData.slice(0, 10).forEach((barang, index) => {
                        const kategori = kategoriData.find(k => k.id === barang.kategori_id);
                        
                        // Calculate total stok for this barang
                        let totalStok = 0;
                        const barangStoks = stokData.filter(s => s.barang_id === barang.id);
                        
                        if (barangStoks.length > 0) {
                            const stokMasuk = barangStoks
                                .filter(s => s.tipe === 'masuk')
                                .reduce((sum, item) => sum + (parseInt(item.jumlah) || 0), 0);
                                
                            const stokKeluar = barangStoks
                                .filter(s => s.tipe === 'keluar')
                                .reduce((sum, item) => sum + (parseInt(item.jumlah) || 0), 0);
                                
                            totalStok = stokMasuk - stokKeluar;
                        } else if (barang.total_stok !== undefined) {
                            // Jika barang memiliki properti total_stok, gunakan itu
                            totalStok = barang.total_stok;
                        }
                        
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${barang.kode_barang || '-'}</td>
                            <td>${barang.nama_barang || '-'}</td>
                            <td>${kategori ? kategori.nama_kategori : '-'}</td>
                            <td>
                                <span class="badge-stock ${totalStok > 10 ? 'high' : totalStok > 5 ? 'medium' : 'low'}">
                                    ${totalStok}
                                </span>
                            </td>
                            <td>${barang.satuan || 'Pcs'}</td>
                        `;
                        tbody.appendChild(row);
                    });
                }

                // Update low stock items
                const lowStockItems = document.getElementById('lowStockItems');
                lowStockItems.innerHTML = '';
                
                // Calculate stock levels for all items
                const stockLevels = barangData.map(barang => {
                    // Calculate total stok for this barang
                    let totalStok = 0;
                    const barangStoks = stokData.filter(s => s.barang_id === barang.id);
                    
                    if (barangStoks.length > 0) {
                        const stokMasuk = barangStoks
                            .filter(s => s.tipe === 'masuk')
                            .reduce((sum, item) => sum + (parseInt(item.jumlah) || 0), 0);
                            
                        const stokKeluar = barangStoks
                            .filter(s => s.tipe === 'keluar')
                            .reduce((sum, item) => sum + (parseInt(item.jumlah) || 0), 0);
                            
                        totalStok = stokMasuk - stokKeluar;
                    } else if (barang.total_stok !== undefined) {
                        // Jika barang memiliki properti total_stok, gunakan itu
                        totalStok = barang.total_stok;
                    }
                    
                    return {
                        ...barang,
                        stok: totalStok
                    };
                });
                
                // Filter items with low stock
                const lowStockData = stockLevels
                    .filter(item => item.stok <= 5)
                    .slice(0, 5);
                
                if (lowStockData.length === 0) {
                    lowStockItems.innerHTML = '<tr><td colspan="2" class="text-center">Tidak ada barang dengan stok minimum</td></tr>';
                } else {
                    lowStockData.forEach(item => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${item.nama_barang}</td>
                            <td><span class="badge-stock low">${item.stok}</span></td>
                        `;
                        lowStockItems.appendChild(row);
                    });
                }

            } catch (error) {
                console.error('Error:', error);
                // Don't alert, just log to console
            }
        }
    </script>
</body>
</html>
