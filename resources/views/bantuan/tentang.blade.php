<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Tentang Aplikasi - Gudang Material</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-color: #6366F1;
            --secondary-color: #4F46E5;
            --accent-color: #818CF8;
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
        
        /* Gaya baru untuk halaman tentang */
        .about-container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .about-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--accent-color);
        }
        
        .about-logo {
            font-size: 5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            text-align: center;
        }
        
        .about-title {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }
        
        .about-subtitle {
            font-size: 1.2rem;
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .about-version {
            display: inline-block;
            background-color: var(--accent-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
        
        .info-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
        }
        
        .info-card-header {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 20px;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .info-card-body {
            padding: 20px;
        }
        
        .feature-list {
            list-style-type: none;
            padding-left: 0;
        }
        
        .feature-list li {
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
        }
        
        .feature-list li:last-child {
            border-bottom: none;
        }
        
        .feature-list li i {
            color: var(--primary-color);
            margin-right: 10px;
            font-size: 1.1rem;
        }
        
        .contact-info {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .contact-info i {
            color: var(--primary-color);
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .footer-note {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 0.9rem;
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
        @include('layouts.header', ['title' => 'Tentang Aplikasi'])
        
        <div class="about-container animate__animated animate__fadeIn">
            <div class="about-header">
                <div class="about-logo animate__animated animate__bounceIn">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <h1 class="about-title">Aplikasi Gudang Material</h1>
                <p class="about-subtitle">Sistem Manajemen Inventaris Modern</p>
                <span class="about-version">Versi 1.0.0</span>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="info-card animate__animated animate__fadeInLeft">
                        <div class="info-card-header">
                            <i class="bi bi-info-circle-fill"></i> Deskripsi
                        </div>
                        <div class="info-card-body">
                            <p>
                                Aplikasi Gudang Material adalah sistem manajemen inventaris yang dirancang untuk membantu 
                                pengelolaan stok barang dan material. Aplikasi ini memungkinkan pengguna untuk melacak 
                                barang masuk dan keluar, melihat laporan stok, serta mengelola data barang dan kategori.
                            </p>
                            <p>
                                Dengan antarmuka yang intuitif dan fitur yang komprehensif, aplikasi ini menjadi solusi 
                                ideal untuk bisnis yang membutuhkan sistem manajemen inventaris yang efisien dan mudah digunakan.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="info-card animate__animated animate__fadeInRight">
                        <div class="info-card-header">
                            <i class="bi bi-list-check"></i> Fitur Utama
                        </div>
                        <div class="info-card-body">
                            <ul class="feature-list">
                                <li><i class="bi bi-box"></i> Manajemen data barang dan kategori</li>
                                <li><i class="bi bi-arrow-down-up"></i> Pencatatan barang masuk dan keluar</li>
                                <li><i class="bi bi-clipboard-data"></i> Laporan stok barang</li>
                                <li><i class="bi bi-file-earmark-text"></i> Laporan barang masuk dan keluar</li>
                                <li><i class="bi bi-search"></i> Pencarian dan filter data</li>
                                <li><i class="bi bi-graph-up"></i> Dashboard dengan statistik real-time</li>
                                <li><i class="bi bi-shield-lock"></i> Sistem keamanan dengan autentikasi pengguna</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="info-card animate__animated animate__fadeInUp">
                        <div class="info-card-header">
                            <i class="bi bi-people-fill"></i> Tim Pengembang
                        </div>
                        <div class="info-card-body">
                            <p>
                                Aplikasi ini dikembangkan oleh Tim Pengembang Aplikasi Gudang Material, 
                                sebuah tim yang berdedikasi untuk menciptakan solusi manajemen inventaris 
                                yang efisien dan mudah digunakan.
                            </p>
                            <p>
                                Tim kami terdiri dari developer, desainer UI/UX, dan ahli bisnis yang 
                                berpengalaman dalam pengembangan aplikasi manajemen inventaris.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="info-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                        <div class="info-card-header">
                            <i class="bi bi-envelope-fill"></i> Kontak
                        </div>
                        <div class="info-card-body">
                            <div class="contact-info">
                                <i class="bi bi-envelope"></i>
                                <span>Email: support@gudangmaterial.com</span>
                            </div>
                            <div class="contact-info">
                                <i class="bi bi-telephone"></i>
                                <span>Telepon: (021) 1234-5678</span>
                            </div>
                            <div class="contact-info">
                                <i class="bi bi-globe"></i>
                                <span>Website: www.gudangmaterial.com</span>
                            </div>
                            <div class="contact-info">
                                <i class="bi bi-geo-alt"></i>
                                <span>Alamat: Jl. Inventaris No. 123, Jakarta</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-note">
                <p>&copy; 2025 Aplikasi Gudang Material. Hak Cipta Dilindungi.</p>
               
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
