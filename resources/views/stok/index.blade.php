<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Barang Masuk - Aplikasi Data Barang</title>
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
        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    @include('layouts.sidebar')
    
    <!-- Main Content -->
    <div class="main-content">
        @include('layouts.header', ['title' => 'Barang Masuk'])
        
        <!-- Search and Filter -->
        <div class="search-filter">
            <div class="row">
                <div class="col-md-6 mb-2">
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Cari barang masuk...">
                        <button class="btn btn-primary" type="button" id="searchButton">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4 mb-2">
                    <input type="date" id="dateFilter" class="form-control">
                </div>
                <div class="col-md-2 mb-2">
                    <button class="btn btn-primary w-100" id="addStokBtn" data-bs-toggle="modal" data-bs-target="#stokModal">
                        <i class="bi bi-plus-circle"></i> Tambah
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Data Table -->
        <div class="data-card">
            <div class="data-card-header">
                <h3>Daftar Barang Masuk</h3>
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
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataStok">
                            @if(isset($stokMasuk) && count($stokMasuk) > 0)
                                @foreach($stokMasuk as $index => $stok)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $stok->tanggal }}</td>
                                    <td>{{ $stok->barang->kode_barang }}</td>
                                    <td>{{ $stok->barang->nama_barang }}</td>
                                    <td>{{ $stok->jumlah }} {{ $stok->barang->satuan }}</td>
                                    <td>{{ $stok->keterangan }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="editStok({{ $stok->id }})">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="showDeleteModal({{ $stok->id }})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data barang masuk</td>
                                </tr>
                            @endif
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

    <!-- Modal Tambah/Edit Barang Masuk -->
    <div class="modal fade" id="stokModal" tabindex="-1" aria-labelledby="stokModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="stokModalLabel">Tambah Barang Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="stokForm">
                        <input type="hidden" id="stokId">
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" required>
                        </div>
                        <div class="mb-3">
                            <label for="barangId" class="form-label">Barang</label>
                            <select class="form-select" id="barangId" required>
                                <option value="">Pilih Barang</option>
                                @if(isset($barangs) && count($barangs) > 0)
                                    @foreach($barangs as $barang)
                                    <option value="{{ $barang->id }}">{{ $barang->kode_barang }} - {{ $barang->nama_barang }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input type="number" class="form-control" id="jumlah" min="1" required>
                        </div>
                        <input type="hidden" id="keterangan" value="Barang Masuk">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="saveStok">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data barang masuk ini?</p>
                    <input type="hidden" id="deleteStokId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global variables
        let stokData = [];
        let barangData = [];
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
            
            // Set default date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal').value = today;
            
            // Load initial data
            loadBarangData();
            loadStokData();
            
            // Add event listeners
            document.getElementById('searchButton').addEventListener('click', filterData);
            document.getElementById('searchInput').addEventListener('keyup', function(e) {
                if (e.key === 'Enter') filterData();
            });
            document.getElementById('dateFilter').addEventListener('change', filterData);
            document.getElementById('addStokBtn').addEventListener('click', resetForm);
            document.getElementById('saveStok').addEventListener('click', saveStok);
            
            // Load data saat halaman dimuat
            loadStokData();
            document.getElementById('confirmDelete').addEventListener('click', deleteStok);
        });
        
        async function loadStokData() {
            try {
                // Tampilkan pesan loading
                const tbody = document.getElementById('dataStok');
                tbody.innerHTML = '<tr><td colspan="7" class="text-center">Loading...</td></tr>';
                
                // Log untuk debugging
                console.log('Memuat data stok masuk...');
                
                // Gunakan pendekatan tradisional dengan XMLHttpRequest
                const xhr = new XMLHttpRequest();
                xhr.open('GET', '/stok/list?tipe=masuk', true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('Cache-Control', 'no-cache');
                
                xhr.onload = function() {
                    console.log('Response status:', xhr.status);
                    
                    if (xhr.status >= 200 && xhr.status < 300) {
                        try {
                            console.log('Response text:', xhr.responseText);
                            const data = JSON.parse(xhr.responseText);
                            console.log('Loaded stok data:', data);
                            stokData = Array.isArray(data) ? data : [];
                            filteredData = [...stokData];
                            displayStokData();
                        } catch (e) {
                            console.error('Error parsing stok data:', e);
                            tbody.innerHTML = `<tr><td colspan="7" class="text-center">Error: ${e.message}</td></tr>`;
                        }
                    } else {
                        console.error('Failed to fetch stok data. Status:', xhr.status, xhr.responseText);
                        tbody.innerHTML = `<tr><td colspan="7" class="text-center">Error: Gagal memuat data (${xhr.status})</td></tr>`;
                    }
                };
                
                xhr.onerror = function() {
                    console.error('Network error when fetching stok data');
                    tbody.innerHTML = `<tr><td colspan="7" class="text-center">Error: Gagal terhubung ke server</td></tr>`;
                };
                
                xhr.send();
            } catch (error) {
                console.error('Error fetching stok data:', error);
                const tbody = document.getElementById('dataStok');
                tbody.innerHTML = `<tr><td colspan="7" class="text-center">Error: ${error.message}</td></tr>`;
            }
        }
        
        async function loadBarangData() {
            try {
                console.log('Memuat data barang...');
                
                // Gunakan pendekatan tradisional dengan XMLHttpRequest
                const xhr = new XMLHttpRequest();
                xhr.open('GET', '/barang/list', true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('Cache-Control', 'no-cache');
                
                xhr.onload = function() {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        try {
                            console.log('Response text:', xhr.responseText);
                            barangData = JSON.parse(xhr.responseText);
                            console.log('Loaded barang data:', barangData);
                            populateBarangDropdown();
                        } catch (e) {
                            console.error('Error parsing barang data:', e);
                        }
                    } else {
                        console.error('Failed to fetch barang data. Status:', xhr.status, xhr.responseText);
                    }
                };
                
                xhr.onerror = function() {
                    console.error('Network error when fetching barang data');
                };
                
                xhr.send();
            } catch (error) {
                console.error('Error fetching barang data:', error);
            }
        }
        
        function populateBarangDropdown() {
            const select = document.getElementById('barangId');
            select.innerHTML = '<option value="">Pilih Barang</option>';
            
            barangData.forEach(barang => {
                const option = document.createElement('option');
                option.value = barang.id;
                option.textContent = `${barang.kode_barang} - ${barang.nama_barang}`;
                select.appendChild(option);
            });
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
                row.innerHTML = `<td colspan="7" class="text-center">Tidak ada data barang masuk</td>`;
                tbody.appendChild(row);
            } else {
                paginatedData.forEach((stok, index) => {
                    const barang = barangData.find(b => b.id === stok.barang_id);
                    
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${startIndex + index + 1}</td>
                        <td>${formatDate(stok.tanggal) || '-'}</td>
                        <td>${barang ? barang.kode_barang : '-'}</td>
                        <td>${barang ? barang.nama_barang : '-'}</td>
                        <td>${stok.jumlah || 0}</td>
                        <td>${stok.keterangan || '-'}</td>
                        <td class="action-buttons">
                            <button class="btn btn-sm btn-primary edit-btn" data-id="${stok.id}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${stok.id}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                    
                    // Add event listeners to buttons
                    row.querySelector('.edit-btn').addEventListener('click', () => editStok(stok.id));
                    row.querySelector('.delete-btn').addEventListener('click', () => showDeleteModal(stok.id));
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
            const dateFilter = document.getElementById('dateFilter').value;
            
            filteredData = stokData.filter(stok => {
                const barang = barangData.find(b => b.id === stok.barang_id);
                
                const matchesSearch = !searchTerm || 
                    (barang && (
                        barang.kode_barang?.toLowerCase().includes(searchTerm) ||
                        barang.nama_barang?.toLowerCase().includes(searchTerm)
                    )) ||
                    stok.keterangan?.toLowerCase().includes(searchTerm);
                    
                const matchesDate = !dateFilter || stok.tanggal?.includes(dateFilter);
                
                return matchesSearch && matchesDate;
            });
            
            currentPage = 1; // Reset to first page
            displayStokData();
        }
        
        function resetForm() {
            document.getElementById('stokModalLabel').textContent = 'Tambah Barang Masuk';
            document.getElementById('stokForm').reset();
            document.getElementById('stokId').value = '';
            
            // Set default date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal').value = today;
        }
        
        function editStok(id) {
            try {
                // Tampilkan loading di modal
                document.getElementById('stokModalLabel').textContent = 'Edit Barang Masuk';
                document.getElementById('stokId').value = id;
                
                // Ambil data stok dari server dengan form tradisional
                fetch(`/stok/${id}/edit`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(stok => {
                    console.log('Stok data:', stok);
                    
                    // Isi form dengan data stok
                    document.getElementById('stokId').value = stok.id;
                    document.getElementById('tanggal').value = stok.tanggal || '';
                    document.getElementById('barangId').value = stok.barang_id || '';
                    document.getElementById('jumlah').value = stok.jumlah || 0;
                    document.getElementById('keterangan').value = stok.keterangan || '';
                    
                    // Tampilkan modal
                    const modal = new bootstrap.Modal(document.getElementById('stokModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error fetching stok data:', error);
                    alert('Gagal mengambil data stok: ' + error.message);
                });
            } catch (error) {
                console.error('Error editing stok:', error);
                alert('Terjadi kesalahan saat mengedit data: ' + error.message);
            }
        }
        
        function showDeleteModal(id) {
            document.getElementById('deleteStokId').value = id;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
        
        function saveStok() {
            try {
                // Get form data
                const id = document.getElementById('stokId').value;
                const tanggal = document.getElementById('tanggal').value;
                const barangId = document.getElementById('barangId').value;
                const jumlah = document.getElementById('jumlah').value;
                const keterangan = document.getElementById('keterangan').value;
                
                // Validate form
                if (!tanggal || !barangId || !jumlah) {
                    alert('Tanggal, Barang, dan Jumlah harus diisi');
                    return;
                }
                
                // Tampilkan loading
                const saveButton = document.getElementById('saveStok');
                const originalText = saveButton.innerHTML;
                saveButton.disabled = true;
                saveButton.innerHTML = '<i class="bi bi-hourglass"></i> Menyimpan...';
                
                // Buat form untuk submit
                const form = document.createElement('form');
                form.method = 'POST';
                
                // Tentukan URL dan method berdasarkan apakah ini update atau create
                const isUpdate = id !== '';
                if (isUpdate) {
                    form.action = `/stok/${id}`;
                    
                    // Tambahkan method spoofing untuk PUT
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'PUT';
                    form.appendChild(methodField);
                } else {
                    form.action = '/stok';
                }
                
                form.style.display = 'none';
                
                // Tambahkan CSRF token
                const csrfField = document.createElement('input');
                csrfField.type = 'hidden';
                csrfField.name = '_token';
                csrfField.value = '{{ csrf_token() }}';
                form.appendChild(csrfField);
                
                // Tambahkan semua field dari form
                const fields = [
                    { name: 'tanggal', value: tanggal },
                    { name: 'barang_id', value: barangId },
                    { name: 'jumlah', value: jumlah },
                    { name: 'keterangan', value: keterangan || 'Barang Masuk' },
                    { name: 'tipe', value: 'masuk' }
                ];
                
                // Tambahkan field ke form
                fields.forEach(field => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = field.name;
                    input.value = field.value;
                    form.appendChild(input);
                });
                
                // Log untuk debugging
                console.log('Submitting form with data:', fields);
                
                // Tambahkan event listener untuk menangani respons setelah submit
                form.addEventListener('submit', function() {
                    // Akan di-redirect oleh server setelah submit berhasil
                    setTimeout(function() {
                        // Reset button state jika masih di halaman yang sama
                        if (document.getElementById('saveStok')) {
                            saveButton.disabled = false;
                            saveButton.innerHTML = originalText;
                        }
                    }, 2000);
                });
                
                // Tambahkan form ke body dan submit
                document.body.appendChild(form);
                form.submit();
            } catch (error) {
                console.error('Error saving stok data:', error);
                alert('Terjadi kesalahan saat menyimpan data: ' + error.message);
                
                // Reset button state
                const saveButton = document.getElementById('saveStok');
                if (saveButton) {
                    saveButton.disabled = false;
                    saveButton.innerHTML = 'Simpan';
                }
            }
        }
        
        function deleteStok() {
            try {
                const id = document.getElementById('deleteStokId').value;
                
                // Tampilkan loading
                const deleteButton = document.getElementById('confirmDelete');
                const originalText = deleteButton.innerHTML;
                deleteButton.disabled = true;
                deleteButton.innerHTML = '<i class="bi bi-hourglass"></i> Menghapus...';
                
                // Buat form untuk submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/stok/${id}`;
                form.style.display = 'none';
                
                // Tambahkan method spoofing untuk DELETE
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);
                
                // Tambahkan CSRF token
                const csrfField = document.createElement('input');
                csrfField.type = 'hidden';
                csrfField.name = '_token';
                csrfField.value = '{{ csrf_token() }}';
                form.appendChild(csrfField);
                
                // Log untuk debugging
                console.log('Deleting stok with ID:', id);
                
                // Tambahkan event listener untuk menangani respons setelah submit
                form.addEventListener('submit', function() {
                    // Akan di-redirect oleh server setelah submit berhasil
                    setTimeout(function() {
                        // Reset button state jika masih di halaman yang sama
                        if (document.getElementById('confirmDelete')) {
                            deleteButton.disabled = false;
                            deleteButton.innerHTML = originalText;
                        }
                    }, 2000);
                });
                
                // Tambahkan form ke body dan submit
                document.body.appendChild(form);
                form.submit();
            } catch (error) {
                console.error('Error deleting stok data:', error);
                alert('Terjadi kesalahan saat menghapus data: ' + error.message);
                
                // Reset button state
                const deleteButton = document.getElementById('confirmDelete');
                if (deleteButton) {
                    deleteButton.disabled = false;
                    deleteButton.innerHTML = 'Hapus';
                }
            }
        }
    </script>
</body>
</html>
