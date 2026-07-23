<?php
include '../konfigurasi/koneksi.php';
include '../konfigurasi/sesi.php';
cek_login();

// Ambil statistik real-time
$stats = [];

// Count profil
$query = "SELECT COUNT(*) as total FROM profil";
$result = mysqli_query($koneksi, $query);
$stats['profil'] = mysqli_fetch_assoc($result)['total'];

// Count tentang
$query = "SELECT COUNT(*) as total FROM tentang";
$result = mysqli_query($koneksi, $query);
$stats['tentang'] = mysqli_fetch_assoc($result)['total'];

// Count pendidikan
$query = "SELECT COUNT(*) as total FROM pendidikan";
$result = mysqli_query($koneksi, $query);
$stats['pendidikan'] = mysqli_fetch_assoc($result)['total'];

// Count pengalaman
$query = "SELECT COUNT(*) as total FROM pengalaman";
$result = mysqli_query($koneksi, $query);
$stats['pengalaman'] = mysqli_fetch_assoc($result)['total'];

// Count kontak
$query = "SELECT COUNT(*) as total FROM kontak";
$result = mysqli_query($koneksi, $query);
$stats['kontak'] = mysqli_fetch_assoc($result)['total'];

// Count total user
$query = "SELECT COUNT(*) as total FROM user";
$result = mysqli_query($koneksi, $query);
$stats['user'] = mysqli_fetch_assoc($result)['total'];

// Ambil aktivitas terakhir (5 data terbaru dari semua tabel)
$aktivitas = [];

// Dari pendidikan
$query = "SELECT 'pendidikan' as source, id, institusi as title, created_at FROM pendidikan ORDER BY created_at DESC LIMIT 3";
$result = mysqli_query($koneksi, $query);
while($row = mysqli_fetch_assoc($result)) {
    $row['icon'] = 'fa-graduation-cap';
    $row['color'] = '#4CAF50';
    $aktivitas[] = $row;
}

// Dari pengalaman
$query = "SELECT 'pengalaman' as source, id, posisi as title, created_at FROM pengalaman ORDER BY created_at DESC LIMIT 3";
$result = mysqli_query($koneksi, $query);
while($row = mysqli_fetch_assoc($result)) {
    $row['icon'] = 'fa-briefcase';
    $row['color'] = '#2196F3';
    $aktivitas[] = $row;
}

// Dari kontak
$query = "SELECT 'kontak' as source, id, CONCAT(jenis, ': ', nilai) as title, created_at FROM kontak ORDER BY created_at DESC LIMIT 3";
$result = mysqli_query($koneksi, $query);
while($row = mysqli_fetch_assoc($result)) {
    $row['icon'] = 'fa-envelope';
    $row['color'] = '#FF9800';
    $aktivitas[] = $row;
}

// Urutkan berdasarkan created_at
usort($aktivitas, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

// Ambil 5 terbaru
$aktivitas = array_slice($aktivitas, 0, 5);

// Format waktu
function waktuLalu($timestamp) {
    $diff = time() - strtotime($timestamp);
    if ($diff < 60) return $diff . ' detik lalu';
    if ($diff < 3600) return floor($diff/60) . ' menit lalu';
    if ($diff < 86400) return floor($diff/3600) . ' jam lalu';
    if ($diff < 604800) return floor($diff/86400) . ' hari lalu';
    return date('d/m/Y H:i', strtotime($timestamp));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            display: flex;
            min-height: 100vh;
        }
        
        /* ========== SIDEBAR ========== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 280px;
            background: linear-gradient(180deg, #2d1b69 0%, #1a0f3d 100%);
            color: white;
            padding: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 30px rgba(0,0,0,0.2);
        }
        
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }
        
        /* Sidebar Header */
        .sidebar-header {
            padding: 25px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            text-align: center;
        }
        
        .sidebar-header .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 5px;
        }
        
        .sidebar-header .logo i {
            font-size: 32px;
            color: #a78bfa;
            background: rgba(167, 139, 250, 0.15);
            padding: 12px;
            border-radius: 12px;
        }
        
        .sidebar-header .logo h2 {
            font-size: 20px;
            font-weight: 700;
            color: white;
        }
        
        .sidebar-header .logo h2 span {
            color: #a78bfa;
        }
        
        .sidebar-header .subtitle {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
            letter-spacing: 1px;
            margin-top: 5px;
        }
        
        /* Sidebar User Info */
        .sidebar-user {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .sidebar-user .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
            border: 2px solid rgba(255,255,255,0.2);
        }
        
        .sidebar-user .user-info {
            flex: 1;
            min-width: 0;
        }
        
        .sidebar-user .user-info .name {
            font-weight: 600;
            font-size: 15px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .sidebar-user .user-info .role {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
            margin-top: 2px;
        }
        
        .sidebar-user .user-info .role i {
            margin-right: 5px;
            font-size: 10px;
        }
        
        .sidebar-user .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #4ade80;
            border: 2px solid rgba(255,255,255,0.2);
            flex-shrink: 0;
            animation: pulse-dot 2s infinite;
        }
        
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Sidebar Nav */
        .sidebar-nav {
            padding: 15px 0;
        }
        
        .sidebar-nav .nav-label {
            padding: 10px 25px;
            font-size: 11px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            letter-spacing: 1.5px;
            font-weight: 600;
        }
        
        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            gap: 15px;
            font-size: 15px;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav a i {
            width: 22px;
            text-align: center;
            font-size: 18px;
            transition: all 0.3s ease;
        }
        
        .sidebar-nav a span {
            flex: 1;
        }
        
        .sidebar-nav a .badge {
            background: rgba(255,255,255,0.1);
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 11px;
            color: rgba(255,255,255,0.6);
        }
        
        .sidebar-nav a .badge.active-badge {
            background: #a78bfa;
            color: white;
        }
        
        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.05);
            color: white;
            border-left-color: #a78bfa;
        }
        
        .sidebar-nav a:hover i {
            color: #a78bfa;
            transform: translateX(3px);
        }
        
        .sidebar-nav a.active {
            background: rgba(167, 139, 250, 0.15);
            color: white;
            border-left-color: #a78bfa;
        }
        
        .sidebar-nav a.active i {
            color: #a78bfa;
        }
        
        .sidebar-nav a.logout {
            margin-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 20px;
            color: rgba(255,100,100,0.7);
        }
        
        .sidebar-nav a.logout:hover {
            background: rgba(255,0,0,0.1);
            color: #ff6b6b;
            border-left-color: #ff6b6b;
        }
        
        .sidebar-nav a.logout:hover i {
            color: #ff6b6b;
        }
        
        /* Sidebar Footer */
        .sidebar-footer {
            padding: 20px 25px;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: auto;
        }
        
        .sidebar-footer .version {
            font-size: 11px;
            color: rgba(255,255,255,0.3);
            text-align: center;
        }
        
        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 25px 30px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        
        /* Top Header */
        .top-header {
            background: white;
            padding: 18px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .top-header .left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .top-header .left .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #333;
            cursor: pointer;
            padding: 5px;
        }
        
        .top-header .left h1 {
            font-size: 22px;
            color: #333;
            font-weight: 700;
        }
        
        .top-header .left h1 i {
            color: #764ba2;
            margin-right: 10px;
        }
        
        .top-header .right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .top-header .right .datetime {
            color: #888;
            font-size: 14px;
        }
        
        .top-header .right .datetime i {
            margin-right: 8px;
            color: #764ba2;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 22px 25px;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-card .stat-icon {
            font-size: 28px;
            color: #764ba2;
            margin-bottom: 10px;
            display: inline-block;
            background: rgba(118, 75, 162, 0.1);
            padding: 12px;
            border-radius: 12px;
        }
        
        .stat-card .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            display: block;
        }
        
        .stat-card .stat-label {
            color: #888;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .stat-card .stat-change {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }
        
        .stat-card .stat-change.positive {
            background: #d4edda;
            color: #155724;
        }
        
        .stat-card .stat-change.negative {
            background: #f8d7da;
            color: #721c24;
        }
        
        /* Two Column Layout */
        .two-col {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .panel {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .panel-header {
            padding: 18px 25px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .panel-header h3 {
            font-size: 16px;
            color: #333;
            font-weight: 600;
        }
        
        .panel-header h3 i {
            color: #764ba2;
            margin-right: 10px;
        }
        
        .panel-header .panel-action {
            color: #764ba2;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }
        
        .panel-header .panel-action:hover {
            text-decoration: underline;
        }
        
        .panel-body {
            padding: 20px 25px;
        }
        
        /* Activity List */
        .activity-list {
            list-style: none;
        }
        
        .activity-list li {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f5f5f5;
            gap: 15px;
        }
        
        .activity-list li:last-child {
            border-bottom: none;
        }
        
        .activity-list li .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: white;
            flex-shrink: 0;
        }
        
        .activity-list li .activity-content {
            flex: 1;
            min-width: 0;
        }
        
        .activity-list li .activity-content .activity-title {
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }
        
        .activity-list li .activity-content .activity-source {
            font-size: 12px;
            color: #888;
            margin-top: 2px;
        }
        
        .activity-list li .activity-time {
            font-size: 12px;
            color: #aaa;
            white-space: nowrap;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .quick-actions .qa-btn {
            padding: 15px;
            border: 2px solid #f0f0f0;
            border-radius: 10px;
            background: white;
            text-align: center;
            text-decoration: none;
            color: #555;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .quick-actions .qa-btn:hover {
            border-color: #764ba2;
            background: rgba(118, 75, 162, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .quick-actions .qa-btn i {
            font-size: 24px;
            color: #764ba2;
            display: block;
            margin-bottom: 5px;
        }
        
        .quick-actions .qa-btn span {
            font-size: 13px;
            font-weight: 500;
        }
        
        /* System Info */
        .system-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }
        
        .system-info .info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 13px;
        }
        
        .system-info .info-item .label {
            color: #888;
        }
        
        .system-info .info-item .value {
            color: #333;
            font-weight: 500;
        }
        
        /* ========== SIDEBAR TOGGLE (Mobile) ========== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
        
        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .two-col {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .top-header .left .menu-toggle {
                display: block;
            }
            
            .top-header .right .datetime {
                display: none;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .top-header {
                padding: 15px 20px;
            }
            
            .top-header .left h1 {
                font-size: 18px;
            }
            
            .quick-actions {
                grid-template-columns: 1fr 1fr;
            }
            
            .system-info {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .stat-card .stat-number {
                font-size: 24px;
            }
            
            .stat-card .stat-icon {
                font-size: 20px;
                padding: 8px;
            }
            
            .panel-body {
                padding: 15px;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
            }
            
            .top-header .left h1 {
                font-size: 16px;
            }
            
            .top-header .left h1 i {
                margin-right: 5px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-user-cog"></i>
                <h2>Admin<span>Panel</span></h2>
            </div>
            <div class="subtitle">PORTFOLIO MANAGEMENT</div>
        </div>
        
        <div class="sidebar-user">
            <div class="avatar">
                <?php 
                $initial = strtoupper(substr($_SESSION['username'], 0, 1));
                echo $initial;
                ?>
            </div>
            <div class="user-info">
                <div class="name"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                <div class="role"><i class="fas fa-shield-alt"></i> Administrator</div>
            </div>
            <div class="status-dot" title="Online"></div>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>
            
            <a href="dashboard.php" class="active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
                <span class="badge active-badge">Live</span>
            </a>
            
            <a href="profil.php">
                <i class="fas fa-user"></i>
                <span>Profil</span>
                <span class="badge"><?php echo $stats['profil']; ?></span>
            </a>
            
            <a href="tentang.php">
                <i class="fas fa-info-circle"></i>
                <span>Tentang</span>
                <span class="badge"><?php echo $stats['tentang']; ?></span>
            </a>
            
            <a href="pendidikan.php">
                <i class="fas fa-graduation-cap"></i>
                <span>Pendidikan</span>
                <span class="badge"><?php echo $stats['pendidikan']; ?></span>
            </a>
            
            <a href="pengalaman.php">
                <i class="fas fa-briefcase"></i>
                <span>Pengalaman</span>
                <span class="badge"><?php echo $stats['pengalaman']; ?></span>
            </a>
            
            <a href="kontak.php">
                <i class="fas fa-envelope"></i>
                <span>Kontak</span>
                <span class="badge"><?php echo $stats['kontak']; ?></span>
            </a>
            
            <div class="nav-label" style="margin-top:15px;">Sistem</div>
            
           
            
            <a href="logout.php" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <div class="version">v2.0.0 &bull; HMPS Pendidikan Informatika</div>
        </div>
    </aside>
    
    <!-- ========== MAIN CONTENT ========== -->
    <main class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div class="left">
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h1><i class="fas fa-home"></i> Dashboard</h1>
            </div>
            <div class="right">
                <div class="datetime">
                    <i class="fas fa-calendar-alt"></i>
                    <span id="currentDateTime"></span>
                </div>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-user"></i></div>
                <span class="stat-number"><?php echo $stats['profil']; ?></span>
                <div class="stat-label">Data Profil</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-info-circle"></i></div>
                <span class="stat-number"><?php echo $stats['tentang']; ?></span>
                <div class="stat-label">Data Tentang</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
                <span class="stat-number"><?php echo $stats['pendidikan']; ?></span>
                <div class="stat-label">Data Pendidikan</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-briefcase"></i></div>
                <span class="stat-number"><?php echo $stats['pengalaman']; ?></span>
                <div class="stat-label">Data Pengalaman</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-envelope"></i></div>
                <span class="stat-number"><?php echo $stats['kontak']; ?></span>
                <div class="stat-label">Data Kontak</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <span class="stat-number"><?php echo $stats['user']; ?></span>
                <div class="stat-label">Total Pengguna</div>
            </div>
        </div>
        
        <!-- Two Column -->
        <div class="two-col">
            <!-- Activity Panel -->
            <div class="panel">
                <div class="panel-header">
                    <h3><i class="fas fa-clock"></i> Aktivitas Terbaru</h3>
                    <a href="#" class="panel-action">Lihat semua</a>
                </div>
                <div class="panel-body">
                    <?php if(count($aktivitas) > 0): ?>
                        <ul class="activity-list">
                            <?php foreach($aktivitas as $item): ?>
                                <li>
                                    <div class="activity-icon" style="background: <?php echo $item['color']; ?>;">
                                        <i class="fas <?php echo $item['icon']; ?>"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-title"><?php echo htmlspecialchars($item['title']); ?></div>
                                        <div class="activity-source">
                                            <i class="fas <?php echo $item['icon']; ?>"></i>
                                            <?php echo ucfirst($item['source']); ?>
                                        </div>
                                    </div>
                                    <div class="activity-time"><?php echo waktuLalu($item['created_at']); ?></div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p style="color: #888; text-align: center; padding: 20px;">
                            <i class="fas fa-inbox" style="font-size: 40px; display: block; margin-bottom: 10px; color: #ddd;"></i>
                            Belum ada aktivitas
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Actions & Info -->
            <div>
                <!-- Quick Actions -->
                <div class="panel" style="margin-bottom: 20px;">
                    <div class="panel-header">
                        <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
                    </div>
                    <div class="panel-body">
                        <div class="quick-actions">
                            <a href="profil.php" class="qa-btn">
                                <i class="fas fa-user-edit"></i>
                                <span>Edit Profil</span>
                            </a>
                            <a href="pendidikan.php" class="qa-btn">
                                <i class="fas fa-plus-circle"></i>
                                <span>Tambah Pendidikan</span>
                            </a>
                            <a href="pengalaman.php" class="qa-btn">
                                <i class="fas fa-plus-circle"></i>
                                <span>Tambah Pengalaman</span>
                            </a>
                            <a href="kontak.php" class="qa-btn">
                                <i class="fas fa-plus-circle"></i>
                                <span>Tambah Kontak</span>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- System Info -->
                <div class="panel">
                    <div class="panel-header">
                        <h3><i class="fas fa-server"></i> Informasi Sistem</h3>
                    </div>
                    <div class="panel-body">
                        <div class="system-info">
                            <div class="info-item">
                                <span class="label">PHP Version</span>
                                <span class="value"><?php echo phpversion(); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Database</span>
                                <span class="value">MySQL</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Server</span>
                                <span class="value"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Status</span>
                                <span class="value" style="color: #4ade80;">
                                    <i class="fas fa-circle" style="font-size: 10px;"></i> Online
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script>
        // ========== SIDEBAR TOGGLE ==========
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const menuToggle = document.getElementById('menuToggle');
        
        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        }
        
        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
        
        // Close sidebar on resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768 && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
        
        // ========== REAL-TIME CLOCK ==========
        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('currentDateTime').textContent = now.toLocaleDateString('id-ID', options);
        }
        
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
        // ========== SIDEBAR ACTIVE STATE (Real-time) ==========
        // Highlight menu item berdasarkan URL
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.sidebar-nav a');
        
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href && currentPath.includes(href)) {
                link.classList.add('active');
            } else if (href === 'dashboard.php' && currentPath.endsWith('dashboard.php')) {
                link.classList.add('active');
            }
        });
        
        // ========== AUTO REFRESH STATS (every 30 seconds) ==========
        // Optional: refresh halaman setiap 30 detik untuk update statistik
        // setInterval(() => { location.reload(); }, 30000);
        
        // ========== KEYBOARD SHORTCUTS ==========
        document.addEventListener('keydown', function(e) {
            // Ctrl + B = Toggle Sidebar
            if (e.ctrlKey && e.key === 'b') {
                e.preventDefault();
                toggleSidebar();
            }
        });
        
        console.log('✅ Dashboard loaded successfully');
        console.log('👤 User: <?php echo $_SESSION['username']; ?>');
        console.log('📊 Stats:', <?php echo json_encode($stats); ?>);
    </script>
</body>
</html>