<?php
include '../konfigurasi/koneksi.php';
include '../konfigurasi/sesi.php';
cek_login();

$message = '';
$error = '';

// Ambil data tentang
$query = "SELECT * FROM tentang LIMIT 1";
$result = mysqli_query($koneksi, $query);
$tentang = mysqli_fetch_assoc($result);

// Proses update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $deskripsi = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));
    $visi = mysqli_real_escape_string($koneksi, trim($_POST['visi']));
    $misi = mysqli_real_escape_string($koneksi, trim($_POST['misi']));
    
    // Validasi
    if(empty($deskripsi)) {
        $error = 'Deskripsi harus diisi!';
    } else {
        if($tentang) {
            // Update
            $query = "UPDATE tentang SET 
                deskripsi='$deskripsi',
                visi='$visi',
                misi='$misi',
                updated_at=NOW()
                WHERE id=" . $tentang['id'];
        } else {
            // Insert
            $query = "INSERT INTO tentang (deskripsi, visi, misi) 
                      VALUES ('$deskripsi', '$visi', '$misi')";
        }
        
        if(mysqli_query($koneksi, $query)) {
            $message = 'Data tentang berhasil disimpan!';
            // Refresh data
            $result = mysqli_query($koneksi, "SELECT * FROM tentang LIMIT 1");
            $tentang = mysqli_fetch_assoc($result);
        } else {
            $error = 'Gagal menyimpan: ' . mysqli_error($koneksi);
        }
    }
}

// Hitung jumlah visi dan misi untuk statistik
$visi_count = $tentang && $tentang['visi'] ? count(array_filter(explode("\n", trim($tentang['visi'])))) : 0;
$misi_count = $tentang && $tentang['misi'] ? count(array_filter(explode("\n", trim($tentang['misi'])))) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tentang - Admin Panel</title>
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
        
        /* ========== CONTENT BOX ========== */
        .content-box {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .content-header {
            padding: 20px 25px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .content-header h2 {
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }
        
        .content-header h2 i {
            color: #764ba2;
            margin-right: 10px;
        }
        
        .content-body {
            padding: 25px;
        }
        
        /* ========== MESSAGES ========== */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        
        .alert-success i {
            color: #16a34a;
            font-size: 18px;
        }
        
        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .alert-error i {
            color: #dc2626;
            font-size: 18px;
        }
        
        /* ========== STATS MINI ========== */
        .stats-mini {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stats-mini .stat-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .stats-mini .stat-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .stats-mini .stat-item .number {
            font-size: 24px;
            font-weight: 700;
            color: #764ba2;
            display: block;
        }
        
        .stats-mini .stat-item .label {
            font-size: 13px;
            color: #888;
            margin-top: 5px;
        }
        
        .stats-mini .stat-item i {
            color: #764ba2;
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        /* ========== FORM ========== */
        .form-group {
            margin-bottom: 22px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group label .required {
            color: #dc3545;
            margin-left: 3px;
        }
        
        .form-group .help-text {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }
        
        .form-group .help-text i {
            margin-right: 5px;
        }
        
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
            background: #fafafa;
            color: #333;
            resize: vertical;
        }
        
        .form-group textarea:focus {
            outline: none;
            border-color: #764ba2;
            background: white;
            box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
        }
        
        .form-group textarea.deskripsi {
            min-height: 120px;
        }
        
        .form-group textarea.visi-misi {
            min-height: 150px;
        }
        
        /* ========== COUNTER ========== */
        .counter {
            display: flex;
            justify-content: flex-end;
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }
        
        .counter .count {
            font-weight: 600;
            color: #764ba2;
        }
        
        /* ========== BUTTONS ========== */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
            flex-wrap: wrap;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(118, 75, 162, 0.4);
        }
        
        .btn-submit:active {
            transform: translateY(0);
        }
        
        .btn-submit i {
            font-size: 18px;
        }
        
        .btn-reset {
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-reset:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        /* ========== SIDEBAR OVERLAY ========== */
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
            .stats-mini {
                grid-template-columns: repeat(2, 1fr);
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
            
            .top-header .left h1 {
                font-size: 18px;
            }
            
            .content-body {
                padding: 15px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .form-actions .btn-submit,
            .form-actions .btn-reset,
            .form-actions .btn-back {
                width: 100%;
                justify-content: center;
            }
            
            .stats-mini {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
        }
        
        @media (max-width: 480px) {
            .top-header {
                padding: 12px 15px;
            }
            
            .top-header .left h1 {
                font-size: 16px;
            }
            
            .content-header {
                padding: 15px;
            }
            
            .content-header h2 {
                font-size: 16px;
            }
            
            .stats-mini {
                grid-template-columns: 1fr 1fr;
            }
            
            .stats-mini .stat-item .number {
                font-size: 20px;
            }
            
            .form-group textarea {
                font-size: 13px;
                padding: 10px 12px;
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
            
            <a href="dashboard.php">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="profil.php">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </a>
            
            <a href="tentang.php" class="active">
                <i class="fas fa-info-circle"></i>
                <span>Tentang</span>
                <span class="badge"><?php echo $tentang ? '1' : '0'; ?></span>
            </a>
            
            <a href="pendidikan.php">
                <i class="fas fa-graduation-cap"></i>
                <span>Pendidikan</span>
            </a>
            
            <a href="pengalaman.php">
                <i class="fas fa-briefcase"></i>
                <span>Pengalaman</span>
            </a>
            
            <a href="kontak.php">
                <i class="fas fa-envelope"></i>
                <span>Kontak</span>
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
                <h1><i class="fas fa-info-circle"></i> Kelola Tentang</h1>
            </div>
            <div class="right">
                <div class="datetime">
                    <i class="fas fa-calendar-alt"></i>
                    <span id="currentDateTime"></span>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="content-box">
            <div class="content-header">
                <h2><i class="fas fa-edit"></i> Edit Halaman Tentang</h2>
                <span style="color: #888; font-size: 14px;">
                    <i class="fas fa-info-circle"></i> Kelola konten halaman tentang
                </span>
            </div>
            
            <div class="content-body">
                <!-- Messages -->
                <?php if($message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $message; ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>
                
                <!-- Mini Stats -->
                <div class="stats-mini">
                    <div class="stat-item">
                        <i class="fas fa-align-left"></i>
                        <span class="number"><?php echo $tentang && $tentang['deskripsi'] ? '✓' : '✗'; ?></span>
                        <div class="label">Deskripsi</div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-eye"></i>
                        <span class="number"><?php echo $visi_count; ?></span>
                        <div class="label">Visi</div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-bullseye"></i>
                        <span class="number"><?php echo $misi_count; ?></span>
                        <div class="label">Misi</div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-clock"></i>
                        <span class="number">
                            <?php 
                            if($tentang && $tentang['updated_at']) {
                                echo date('d/m/Y', strtotime($tentang['updated_at']));
                            } else {
                                echo '-';
                            }
                            ?>
                        </span>
                        <div class="label">Terakhir Update</div>
                    </div>
                </div>
                
                <!-- Form -->
                <form method="POST" action="" id="tentangForm">
                    <div class="form-group">
                        <label>Deskripsi <span class="required">*</span></label>
                        <textarea name="deskripsi" class="deskripsi" required 
                                  placeholder="Tulis deskripsi tentang diri Anda..."><?php echo htmlspecialchars($tentang['deskripsi'] ?? ''); ?></textarea>
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i> 
                            Deskripsi singkat tentang diri Anda untuk ditampilkan di halaman tentang
                        </div>
                        <div class="counter">
                            <span id="deskripsiCount">0</span> karakter
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Visi</label>
                        <textarea name="visi" class="visi-misi" 
                                  placeholder="Tuliskan visi Anda&#10;Pisahkan setiap poin dengan enter (baris baru)"><?php echo htmlspecialchars($tentang['visi'] ?? ''); ?></textarea>
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i> 
                            Tuliskan visi Anda, pisahkan setiap poin dengan baris baru
                        </div>
                        <div class="counter">
                            <span id="visiCount"><?php echo $visi_count; ?></span> poin visi
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Misi</label>
                        <textarea name="misi" class="visi-misi" 
                                  placeholder="Tuliskan misi Anda&#10;Pisahkan setiap poin dengan enter (baris baru)"><?php echo htmlspecialchars($tentang['misi'] ?? ''); ?></textarea>
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i> 
                            Tuliskan misi Anda, pisahkan setiap poin dengan baris baru
                        </div>
                        <div class="counter">
                            <span id="misiCount"><?php echo $misi_count; ?></span> poin misi
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <button type="reset" class="btn-reset">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                        <a href="dashboard.php" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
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
        
        // ========== CHARACTER COUNTER ==========
        const deskripsiTextarea = document.querySelector('textarea[name="deskripsi"]');
        const deskripsiCount = document.getElementById('deskripsiCount');
        
        deskripsiTextarea.addEventListener('input', function() {
            deskripsiCount.textContent = this.value.length;
        });
        deskripsiCount.textContent = deskripsiTextarea.value.length;
        
        // ========== VISI/MISI COUNTER ==========
        function countLines(textarea) {
            const value = textarea.value.trim();
            if (!value) return 0;
            return value.split('\n').filter(line => line.trim()).length;
        }
        
        const visiTextarea = document.querySelector('textarea[name="visi"]');
        const misiTextarea = document.querySelector('textarea[name="misi"]');
        const visiCount = document.getElementById('visiCount');
        const misiCount = document.getElementById('misiCount');
        
        visiTextarea.addEventListener('input', function() {
            visiCount.textContent = countLines(this);
        });
        
        misiTextarea.addEventListener('input', function() {
            misiCount.textContent = countLines(this);
        });
        
        // ========== AUTO-HIDE ALERTS ==========
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 5000);
        
        // ========== FORM VALIDATION ==========
        document.getElementById('tentangForm').addEventListener('submit', function(e) {
            const deskripsi = document.querySelector('textarea[name="deskripsi"]');
            if (deskripsi.value.trim() === '') {
                e.preventDefault();
                alert('Deskripsi harus diisi!');
                deskripsi.focus();
                return false;
            }
        });
        
        // ========== KEYBOARD SHORTCUTS ==========
        document.addEventListener('keydown', function(e) {
            // Ctrl + S = Save
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                document.getElementById('tentangForm').submit();
            }
            // Ctrl + B = Toggle Sidebar
            if (e.ctrlKey && e.key === 'b') {
                e.preventDefault();
                toggleSidebar();
            }
        });
        
        console.log('✅ Tentang page loaded');
        console.log('👤 User: <?php echo $_SESSION['username']; ?>');
        console.log('📝 Data:', <?php echo json_encode($tentang); ?>);
    </script>
</body>
</html>