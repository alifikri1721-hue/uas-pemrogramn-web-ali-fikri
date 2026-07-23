<?php
include '../konfigurasi/koneksi.php';
include '../konfigurasi/sesi.php';
cek_login();

$message = '';
$error = '';
$edit_data = null;

// Ambil data profil untuk ditampilkan
$query = "SELECT * FROM profil LIMIT 1";
$result = mysqli_query($koneksi, $query);
$profil = mysqli_fetch_assoc($result);

// Proses update profil
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
    $jabatan = mysqli_real_escape_string($koneksi, trim($_POST['jabatan']));
    $bio = mysqli_real_escape_string($koneksi, trim($_POST['bio']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $no_telepon = mysqli_real_escape_string($koneksi, trim($_POST['no_telepon']));
    $alamat = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));
    $website = mysqli_real_escape_string($koneksi, trim($_POST['website']));
    
    // Validasi
    if(empty($nama_lengkap)) {
        $error = 'Nama lengkap harus diisi!';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($email)) {
        $error = 'Format email tidak valid!';
    } else {
        // Upload foto
        $foto = $profil['foto'] ?? '';
        if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $target_dir = "../unggahan/profil/";
            if(!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            // Validasi file
            $file_type = mime_content_type($_FILES['foto']['tmp_name']);
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if(!in_array($file_type, $allowed_types)) {
                $error = 'Format file tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.';
            } elseif($_FILES['foto']['size'] > $max_size) {
                $error = 'Ukuran file terlalu besar! Maksimal 5MB.';
            } else {
                // Hapus foto lama jika ada
                if(!empty($profil['foto']) && file_exists('../' . $profil['foto'])) {
                    unlink('../' . $profil['foto']);
                }
                
                $foto_name = time() . '_' . basename($_FILES['foto']['name']);
                $target_file = $target_dir . $foto_name;
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                    $foto = 'unggahan/profil/' . $foto_name;
                } else {
                    $error = 'Gagal mengupload foto!';
                }
            }
        }
        
        // Jika tidak ada error, simpan ke database
        if(empty($error)) {
            if($profil) {
                // Update
                $query = "UPDATE profil SET 
                    nama_lengkap='$nama_lengkap',
                    jabatan='$jabatan',
                    bio='$bio',
                    email='$email',
                    no_telepon='$no_telepon',
                    alamat='$alamat',
                    website='$website',
                    foto='$foto',
                    updated_at=NOW()
                    WHERE id=" . $profil['id'];
            } else {
                // Insert
                $query = "INSERT INTO profil (nama_lengkap, jabatan, bio, email, no_telepon, alamat, website, foto) 
                          VALUES ('$nama_lengkap', '$jabatan', '$bio', '$email', '$no_telepon', '$alamat', '$website', '$foto')";
            }
            
            if(mysqli_query($koneksi, $query)) {
                $message = 'Profil berhasil disimpan!';
                // Refresh data
                $result = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");
                $profil = mysqli_fetch_assoc($result);
            } else {
                $error = 'Gagal menyimpan profil: ' . mysqli_error($koneksi);
            }
        }
    }
}

// Hapus foto profil
if(isset($_GET['hapus_foto']) && $profil && !empty($profil['foto'])) {
    if(file_exists('../' . $profil['foto'])) {
        unlink('../' . $profil['foto']);
    }
    $query = "UPDATE profil SET foto='' WHERE id=" . $profil['id'];
    if(mysqli_query($koneksi, $query)) {
        $message = 'Foto profil berhasil dihapus!';
        $result = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");
        $profil = mysqli_fetch_assoc($result);
    } else {
        $error = 'Gagal menghapus foto!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil - Admin Panel</title>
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
        
        /* ========== FORM ========== */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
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
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 11px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
            background: #fafafa;
            color: #333;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #764ba2;
            background: white;
            box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-group input[type="file"] {
            padding: 10px;
            background: white;
            border: 2px dashed #e5e7eb;
            cursor: pointer;
        }
        
        .form-group input[type="file"]:hover {
            border-color: #764ba2;
        }
        
        /* ========== PHOTO UPLOAD ========== */
        .photo-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 2px dashed #e5e7eb;
        }
        
        .photo-section .current-photo {
            margin-bottom: 15px;
        }
        
        .photo-section .current-photo img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .photo-section .current-photo .no-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 50px;
            color: #aaa;
            border: 4px solid white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .photo-section .photo-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }
        
        .photo-section .photo-actions .btn-remove-photo {
            background: #dc3545;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .photo-section .photo-actions .btn-remove-photo:hover {
            background: #c82333;
            transform: scale(1.05);
        }
        
        .photo-section .file-input-wrapper {
            position: relative;
            display: inline-block;
        }
        
        .photo-section .file-input-wrapper input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .photo-section .file-input-wrapper .btn-upload {
            background: #764ba2;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .photo-section .file-input-wrapper .btn-upload:hover {
            background: #5a3a7a;
            transform: scale(1.05);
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
            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .form-group.full-width {
                grid-column: 1;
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
            
            .photo-section .current-photo img,
            .photo-section .current-photo .no-photo {
                width: 120px;
                height: 120px;
            }
            
            .form-group input,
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
            
            <a href="profil.php" class="active">
                <i class="fas fa-user"></i>
                <span>Profil</span>
                <span class="badge"><?php echo $profil ? '1' : '0'; ?></span>
            </a>
            
            <a href="tentang.php">
                <i class="fas fa-info-circle"></i>
                <span>Tentang</span>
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
                <h1><i class="fas fa-user"></i> Kelola Profil</h1>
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
                <h2><i class="fas fa-user-edit"></i> Edit Profil</h2>
                <span style="color: #888; font-size: 14px;">
                    <i class="fas fa-info-circle"></i> Kelola informasi profil Anda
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
                
                <!-- Form -->
                <form method="POST" action="" enctype="multipart/form-data" id="profilForm">
                    <div class="form-grid">
                        <!-- Kolom Kiri -->
                        <div>
                            <div class="form-group">
                                <label>Nama Lengkap <span class="required">*</span></label>
                                <input type="text" name="nama_lengkap" required 
                                       value="<?php echo htmlspecialchars($profil['nama_lengkap'] ?? ''); ?>" 
                                       placeholder="Masukkan nama lengkap">
                            </div>
                            
                            <div class="form-group">
                                <label>Jabatan</label>
                                <input type="text" name="jabatan" 
                                       value="<?php echo htmlspecialchars($profil['jabatan'] ?? ''); ?>" 
                                       placeholder="Contoh: Ketua Umum HMPS Pendidikan Informatika">
                            </div>
                            
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" 
                                       value="<?php echo htmlspecialchars($profil['email'] ?? ''); ?>" 
                                       placeholder="email@example.com">
                            </div>
                            
                            <div class="form-group">
                                <label>No. Telepon</label>
                                <input type="text" name="no_telepon" 
                                       value="<?php echo htmlspecialchars($profil['no_telepon'] ?? ''); ?>" 
                                       placeholder="0812-3456-7890">
                            </div>
                            
                            <div class="form-group">
                                <label>Alamat</label>
                                <input type="text" name="alamat" 
                                       value="<?php echo htmlspecialchars($profil['alamat'] ?? ''); ?>" 
                                       placeholder="Alamat lengkap">
                            </div>
                            
                            <div class="form-group">
                                <label>Website / Portfolio</label>
                                <input type="url" name="website" 
                                       value="<?php echo htmlspecialchars($profil['website'] ?? ''); ?>" 
                                       placeholder="https://example.com">
                            </div>
                        </div>
                        
                        <!-- Kolom Kanan -->
                        <div>
                            <div class="form-group">
                                <label>Foto Profil</label>
                                <div class="photo-section">
                                    <div class="current-photo">
                                        <?php if(!empty($profil['foto']) && file_exists('../' . $profil['foto'])): ?>
                                            <img src="../<?php echo $profil['foto']; ?>" alt="Foto Profil" id="photoPreview">
                                        <?php else: ?>
                                            <div class="no-photo">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="photo-actions">
                                        <div class="file-input-wrapper">
                                            <button type="button" class="btn-upload">
                                                <i class="fas fa-upload"></i> Upload Foto
                                            </button>
                                            <input type="file" name="foto" id="fotoInput" accept="image/*">
                                        </div>
                                        
                                        <?php if(!empty($profil['foto'])): ?>
                                            <a href="?hapus_foto=1" class="btn-remove-photo" 
                                               onclick="return confirm('Yakin ingin menghapus foto profil?')">
                                                <i class="fas fa-trash"></i> Hapus Foto
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="help-text">
                                        <i class="fas fa-info-circle"></i> 
                                        Format: JPG, PNG, GIF, WEBP. Maksimal 5MB
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Bio / Deskripsi Diri</label>
                                <textarea name="bio" rows="6" placeholder="Tulis bio atau deskripsi tentang diri Anda"><?php echo htmlspecialchars($profil['bio'] ?? ''); ?></textarea>
                                <div class="help-text">
                                    <i class="fas fa-info-circle"></i> 
                                    Deskripsi singkat tentang diri Anda untuk ditampilkan di halaman beranda
                                </div>
                            </div>
                        </div>
                        
                        <!-- Full Width - Bio -->
                        <div class="form-group full-width">
                            <!-- Kosong, bio sudah di atas -->
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Simpan Profil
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
        
        // ========== PHOTO PREVIEW ==========
        document.getElementById('fotoInput').addEventListener('change', function(e) {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photoPreview');
                    if (preview) {
                        preview.src = e.target.result;
                    } else {
                        // Jika tidak ada preview, buat baru
                        const photoSection = document.querySelector('.photo-section .current-photo');
                        const noPhoto = photoSection.querySelector('.no-photo');
                        if (noPhoto) {
                            noPhoto.innerHTML = `<img src="${e.target.result}" alt="Foto Profil" id="photoPreview" style="width:150px;height:150px;border-radius:50%;object-fit:cover;border:4px solid white;box-shadow:0 5px 20px rgba(0,0,0,0.1);">`;
                        }
                    }
                }
                reader.readAsDataURL(file);
            }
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
        document.getElementById('profilForm').addEventListener('submit', function(e) {
            const nama = document.querySelector('input[name="nama_lengkap"]');
            if (nama.value.trim() === '') {
                e.preventDefault();
                alert('Nama lengkap harus diisi!');
                nama.focus();
                return false;
            }
            
            const email = document.querySelector('input[name="email"]');
            if (email.value && !email.validity.valid) {
                e.preventDefault();
                alert('Format email tidak valid!');
                email.focus();
                return false;
            }
        });
        
        // ========== KEYBOARD SHORTCUTS ==========
        document.addEventListener('keydown', function(e) {
            // Ctrl + S = Save
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                document.getElementById('profilForm').submit();
            }
            // Ctrl + B = Toggle Sidebar
            if (e.ctrlKey && e.key === 'b') {
                e.preventDefault();
                toggleSidebar();
            }
        });
        
        console.log('✅ Profil page loaded');
        console.log('👤 User: <?php echo $_SESSION['username']; ?>');
    </script>
</body>
</html>