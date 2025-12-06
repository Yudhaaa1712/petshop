<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? 'user@example.com';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PetClinic.id</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🐾%3C/text%3E%3C/svg%3E">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary: #E91E8C;
            --primary-dark: #C4177A;
            --primary-light: #FF4DA6;
            --primary-gradient: linear-gradient(135deg, #E91E8C 0%, #FF6B9D 100%);
            --sidebar-width: 260px;
            --header-height: 64px;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --white: #ffffff;
            --success: #22c55e;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-100);
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--gray-200);
            z-index: 100;
            transition: transform 0.3s ease;
        }
        
        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }
        
        .logo i {
            font-size: 1.5rem;
        }
        
        .sidebar-nav {
            padding: 20px 12px;
        }
        
        .nav-section {
            margin-bottom: 24px;
        }
        
        .nav-section-title {
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0 12px;
            margin-bottom: 8px;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            color: var(--gray-600);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }
        
        .nav-item:hover {
            background: var(--gray-100);
            color: var(--gray-900);
        }
        
        .nav-item.active {
            background: var(--primary-gradient);
            color: var(--white);
        }
        
        .nav-item i {
            width: 20px;
            text-align: center;
        }
        
        .nav-badge {
            margin-left: auto;
            background: var(--primary);
            color: var(--white);
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 10px;
        }
        
        .nav-item.active .nav-badge {
            background: rgba(255, 255, 255, 0.2);
        }
        
        /* Main Content */
        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        /* Header */
        .header {
            height: var(--header-height);
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: var(--gray-600);
            cursor: pointer;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--gray-100);
            padding: 8px 16px;
            border-radius: 8px;
            width: 300px;
        }
        
        .search-box i {
            color: var(--gray-400);
        }
        
        .search-box input {
            border: none;
            background: none;
            outline: none;
            font-size: 14px;
            width: 100%;
            font-family: inherit;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .header-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            cursor: pointer;
            position: relative;
            transition: background 0.2s ease;
        }
        
        .header-icon:hover {
            background: var(--gray-100);
        }
        
        .header-icon .badge {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            background: var(--danger);
            border-radius: 50%;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 8px;
            transition: background 0.2s ease;
        }
        
        .user-menu:hover {
            background: var(--gray-100);
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--primary-gradient);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
            font-size: 14px;
        }
        
        .user-info {
            text-align: left;
        }
        
        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-900);
        }
        
        .user-role {
            font-size: 12px;
            color: var(--gray-500);
        }
        
        /* Content */
        .content {
            padding: 24px;
        }
        
        .page-header {
            margin-bottom: 24px;
        }
        
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 4px;
        }
        
        .page-subtitle {
            font-size: 14px;
            color: var(--gray-500);
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }
        
        .stat-card {
            background: var(--white);
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        .stat-icon.primary {
            background: rgba(233, 30, 140, 0.1);
            color: var(--primary);
        }
        
        .stat-icon.success {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }
        
        .stat-icon.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .stat-icon.info {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }
        
        .stat-trend {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .stat-trend.up {
            color: var(--success);
        }
        
        .stat-trend.down {
            color: var(--danger);
        }
        
        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 4px;
        }
        
        .stat-label {
            font-size: 13px;
            color: var(--gray-500);
        }
        
        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }
        
        .card {
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
        }
        
        .card-header {
            padding: 20px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--gray-900);
        }
        
        .card-action {
            font-size: 13px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .card-action:hover {
            text-decoration: underline;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* Table */
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            text-align: left;
            padding: 12px;
            font-size: 14px;
        }
        
        .table th {
            color: var(--gray-500);
            font-weight: 500;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .table td {
            color: var(--gray-700);
            border-bottom: 1px solid var(--gray-100);
        }
        
        .table tr:last-child td {
            border-bottom: none;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-badge.success {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }
        
        .status-badge.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .status-badge.pending {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }
        
        /* Activity List */
        .activity-list {
            display: flex;
            flex-direction: column;
        }
        
        .activity-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        
        .activity-icon.primary {
            background: rgba(233, 30, 140, 0.1);
            color: var(--primary);
        }
        
        .activity-icon.success {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }
        
        .activity-icon.info {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-size: 14px;
            color: var(--gray-700);
            margin-bottom: 2px;
        }
        
        .activity-time {
            font-size: 12px;
            color: var(--gray-400);
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .quick-action {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 16px;
            background: var(--gray-50);
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .quick-action:hover {
            background: var(--primary-gradient);
        }
        
        .quick-action:hover i,
        .quick-action:hover span {
            color: var(--white);
        }
        
        .quick-action i {
            font-size: 24px;
            color: var(--primary);
        }
        
        .quick-action span {
            font-size: 12px;
            font-weight: 500;
            color: var(--gray-600);
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main {
                margin-left: 0;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .search-box {
                display: none;
            }
            
            .user-info {
                display: none;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="index.php" class="logo">
                <i class="fas fa-paw"></i>
                PetClinic.id
            </a>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Menu Utama</div>
                <a href="#" class="nav-item active">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-calendar-check"></i>
                    Janji Temu
                    <span class="nav-badge">5</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-paw"></i>
                    Pasien
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-file-medical"></i>
                    Rekam Medis
                </a>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Petshop</div>
                <a href="#" class="nav-item">
                    <i class="fas fa-store"></i>
                    Penjualan
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-boxes"></i>
                    Inventori
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-tags"></i>
                    Produk
                </a>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Keuangan</div>
                <a href="#" class="nav-item">
                    <i class="fas fa-chart-line"></i>
                    Laporan
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-money-bill-wave"></i>
                    Penggajian
                </a>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Pengaturan</div>
                <a href="#" class="nav-item">
                    <i class="fas fa-cog"></i>
                    Pengaturan
                </a>
                <a href="?logout=1" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    Keluar
                </a>
            </div>
        </nav>
    </aside>
    
    <!-- Main Content -->
    <main class="main">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari pasien, produk...">
                </div>
            </div>
            
            <div class="header-right">
                <div class="header-icon">
                    <i class="fas fa-bell"></i>
                    <span class="badge"></span>
                </div>
                <div class="header-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="user-menu">
                    <div class="user-avatar">
                        <?= strtoupper(substr($userName, 0, 1)) ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= htmlspecialchars($userName) ?></div>
                        <div class="user-role">Admin</div>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Content -->
        <div class="content">
            <div class="page-header">
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Selamat datang kembali! Ini adalah ringkasan aktivitas klinik Anda hari ini.</p>
            </div>
            
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon primary">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i>
                            12%
                        </div>
                    </div>
                    <div class="stat-value">24</div>
                    <div class="stat-label">Janji Temu Hari Ini</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon success">
                            <i class="fas fa-paw"></i>
                        </div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i>
                            8%
                        </div>
                    </div>
                    <div class="stat-value">156</div>
                    <div class="stat-label">Total Pasien</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon warning">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i>
                            23%
                        </div>
                    </div>
                    <div class="stat-value">Rp2.4M</div>
                    <div class="stat-label">Penjualan Hari Ini</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon info">
                            <i class="fas fa-bed"></i>
                        </div>
                        <div class="stat-trend down">
                            <i class="fas fa-arrow-down"></i>
                            5%
                        </div>
                    </div>
                    <div class="stat-value">8</div>
                    <div class="stat-label">Rawat Inap Aktif</div>
                </div>
            </div>
            
            <!-- Cards -->
            <div class="cards-grid">
                <!-- Recent Appointments -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Janji Temu Terbaru</h3>
                        <a href="#" class="card-action">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Pasien</th>
                                    <th>Pemilik</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Fluffy (Kucing)</td>
                                    <td>Andi Wijaya</td>
                                    <td>09:00</td>
                                    <td><span class="status-badge success">Selesai</span></td>
                                </tr>
                                <tr>
                                    <td>Max (Anjing)</td>
                                    <td>Siti Rahayu</td>
                                    <td>10:30</td>
                                    <td><span class="status-badge warning">Dalam Proses</span></td>
                                </tr>
                                <tr>
                                    <td>Bella (Hamster)</td>
                                    <td>Budi Santoso</td>
                                    <td>11:00</td>
                                    <td><span class="status-badge pending">Menunggu</span></td>
                                </tr>
                                <tr>
                                    <td>Luna (Kucing)</td>
                                    <td>Dewi Lestari</td>
                                    <td>13:00</td>
                                    <td><span class="status-badge pending">Menunggu</span></td>
                                </tr>
                                <tr>
                                    <td>Rocky (Anjing)</td>
                                    <td>Ahmad Fauzi</td>
                                    <td>14:30</td>
                                    <td><span class="status-badge pending">Menunggu</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div>
                    <!-- Quick Actions -->
                    <div class="card" style="margin-bottom: 20px;">
                        <div class="card-header">
                            <h3 class="card-title">Aksi Cepat</h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-actions">
                                <a href="#" class="quick-action">
                                    <i class="fas fa-plus-circle"></i>
                                    <span>Pasien Baru</span>
                                </a>
                                <a href="#" class="quick-action">
                                    <i class="fas fa-calendar-plus"></i>
                                    <span>Janji Temu</span>
                                </a>
                                <a href="#" class="quick-action">
                                    <i class="fas fa-cash-register"></i>
                                    <span>Penjualan</span>
                                </a>
                                <a href="#" class="quick-action">
                                    <i class="fas fa-file-invoice"></i>
                                    <span>Laporan</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Activity -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Aktivitas Terbaru</h3>
                        </div>
                        <div class="card-body">
                            <div class="activity-list">
                                <div class="activity-item">
                                    <div class="activity-icon primary">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-title">Pasien baru terdaftar: Milo</div>
                                        <div class="activity-time">5 menit yang lalu</div>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="activity-icon success">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-title">Pemeriksaan Fluffy selesai</div>
                                        <div class="activity-time">15 menit yang lalu</div>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="activity-icon info">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-title">Penjualan: Rp450.000</div>
                                        <div class="activity-time">30 menit yang lalu</div>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="activity-icon primary">
                                        <i class="fas fa-syringe"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-title">Vaksinasi Max dijadwalkan</div>
                                        <div class="activity-time">1 jam yang lalu</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.querySelector('.menu-toggle');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    </script>
</body>
</html>
