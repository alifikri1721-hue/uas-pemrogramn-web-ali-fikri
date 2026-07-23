<?php
include 'konfigurasi/koneksi.php';
include 'konfigurasi/sesi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendidikan - Febrian Ali Fikri</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* ========== NAVIGATION ========== */
        nav {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 15px 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 20px;
            z-index: 100;
        }
        
        nav .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
        }
        
        nav .nav-brand i {
            font-size: 28px;
            color: #a78bfa;
        }
        
        nav .nav-brand span {
            font-size: 20px;
            font-weight: 700;
        }
        
        nav .nav-brand small {
            font-size: 12px;
            opacity: 0.7;
            font-weight: 400;
            display: block;
        }
        
        nav .nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 10px;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            padding: 8px 18px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        nav ul li a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        nav ul li a.active {
            background: rgba(255,255,255,0.25);
            box-shadow: 0 4px 15px rgba(255,255,255,0.2);
        }
        
        /* ========== LOGIN BUTTON ========== */
        .btn-login-nav {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 22px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-login-nav:hover {
            background: white;
            color: #764ba2;
            border-color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,255,255,0.3);
        }
        
        .btn-login-nav i {
            font-size: 14px;
        }
        
        .btn-login-nav.logged-in {
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,255,255,0.2);
        }
        
        .btn-login-nav.logged-in:hover {
            background: rgba(255,255,255,0.25);
            color: white;
        }
        
        .btn-login-nav .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: white;
            margin-right: 2px;
        }
        
        /* ========== MOBILE MENU TOGGLE ========== */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 5px;
        }
        
        /* ========== CONTENT ========== */
        .content {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            animation: fadeInUp 0.6s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .page-title {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }
        
        .page-title h1 {
            color: #333;
            font-size: 36px;
            font-weight: 700;
        }
        
        .page-title h1 i {
            color: #764ba2;
            margin-right: 15px;
        }
        
        .page-title .title-line {
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 15px auto 0;
            border-radius: 2px;
        }
        
        /* ========== TIMELINE ========== */
        .timeline {
            position: relative;
            padding-left: 50px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, #667eea, #764ba2);
            border-radius: 2px;
        }
        
        .edu-item {
            background: #f8f9fa;
            padding: 25px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            position: relative;
            transition: all 0.3s ease;
            border-left: 4px solid #764ba2;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }
        
        .edu-item:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        
        .edu-item::before {
            content: '';
            position: absolute;
            left: -42px;
            top: 30px;
            width: 20px;
            height: 20px;
            background: #764ba2;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0 0 3px #764ba2;
            transition: all 0.3s ease;
        }
        
        .edu-item:hover::before {
            transform: scale(1.2);
            background: #667eea;
            box-shadow: 0 0 0 3px #667eea;
        }
        
        .edu-item .edu-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 8px;
        }
        
        .edu-item h3 {
            color: #764ba2;
            font-size: 20px;
            font-weight: 700;
        }
        
        .edu-item .institusi {
            color: #555;
            font-size: 16px;
            font-weight: 600;
        }
        
        .edu-item .tahun {
            color: #888;
            font-size: 14px;
            margin: 5px 0 10px 0;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0f0f0;
            padding: 4px 14px;
            border-radius: 20px;
        }
        
        .edu-item .tahun i {
            color: #764ba2;
        }
        
        .edu-item .deskripsi {
            color: #666;
            line-height: 1.7;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        
        .edu-item .badge-status {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .edu-item .badge-status.lulus {
            background: #d4edda;
            color: #155724;
        }
        
        .edu-item .badge-status.aktif {
            background: #fff3cd;
            color: #856404;
        }
        
        .edu-item .nilai-akhir {
            display: inline-block;
            background: #764ba2;
            color: white;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .edu-item .tingkat-badge {
            display: inline-block;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            background: #e8eaf6;
            color: #283593;
        }
        
        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #888;
        }
        
        .empty-state i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 15px;
            display: block;
        }
        
        .empty-state h3 {
            color: #555;
            margin-bottom: 10px;
        }
        
        /* ========== FOOTER ========== */
        .footer {
            text-align: center;
            color: white;
            margin-top: 40px;
            padding: 20px;
            opacity: 0.9;
        }
        
        .footer p {
            font-size: 14px;
        }
        
        .footer .footer-links {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .footer .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s ease;
        }
        
        .footer .footer-links a:hover {
            color: white;
        }
        
        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            nav {
                padding: 12px 18px;
                flex-wrap: wrap;
            }
            
            nav .nav-brand span {
                font-size: 16px;
            }
            
            nav .nav-brand small {
                display: none;
            }
            
            .menu-toggle {
                display: block;
            }
            
            nav .nav-menu {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 10px;
                padding-top: 15px;
                border-top: 1px solid rgba(255,255,255,0.1);
                margin-top: 15px;
            }
            
            nav .nav-menu.open {
                display: flex;
            }
            
            nav ul {
                flex-direction: column;
                width: 100%;
                gap: 5px;
            }
            
            nav ul li a {
                display: block;
                padding: 10px 15px;
                text-align: center;
            }
            
            .btn-login-nav {
                width: 100%;
                justify-content: center;
                padding: 10px;
            }
            
            .content {
                padding: 30px 20px;
            }
            
            .page-title h1 {
                font-size: 28px;
            }
            
            .timeline {
                padding-left: 30px;
            }
            
            .timeline::before {
                left: 8px;
            }
            
            .edu-item::before {
                left: -32px;
                width: 16px;
                height: 16px;
            }
            
            .edu-item {
                padding: 18px 20px;
            }
            
            .edu-item .edu-header {
                flex-direction: column;
            }
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 20px 15px;
            }
            
            .page-title h1 {
                font-size: 22px;
            }
            
            .edu-item h3 {
                font-size: 17px;
            }
            
            .edu-item .institusi {
                font-size: 14px;
            }
            
            .edu-item {
                padding: 15px;
            }
            
            .timeline {
                padding-left: 20px;
            }
            
            .edu-item::before {
                left: -25px;
                width: 14px;
                height: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- ========== NAVIGATION ========== -->
        <nav>
            <a href="beranda.php" class="nav-brand">
                <i class="fas fa-user-circle"></i>
                <div>
                    <span>Portofolio</span>
                    <small>Febrian Ali Fikri</small>
                </div>
            </a>
            
            <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="nav-menu" id="navMenu">
                <ul>
                    <li><a href="beranda.php">Beranda</a></li>
                    <li><a href="tentang.php">Tentang</a></li>
                    <li><a href="pendidikan.php" class="active">Pendidikan</a></li>
                    <li><a href="pengalaman.php">Pengalaman</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                </ul>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="admin/dashboard.php" class="btn-login-nav logged-in">
                        <span class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </span>
                        Dashboard
                    </a>
                <?php else: ?>
                    <a href="admin/login.php" class="btn-login-nav">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </nav>

        <!-- ========== CONTENT ========== -->
        <div class="content">
            <div class="page-title">
                <h1><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h1>
                <div class="title-line"></div>
            </div>
            
            <div class="timeline">
                <?php
                $query = "SELECT * FROM pendidikan ORDER BY tahun_masuk DESC, id DESC";
                $result = mysqli_query($koneksi, $query);
                
                if(mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $tahun = ($row['tahun_masuk'] ? $row['tahun_masuk'] : '') . 
                                ($row['tahun_lulus'] ? ' - ' . $row['tahun_lulus'] : ' - Sekarang');
                        
                        $status = $row['tahun_lulus'] ? 'lulus' : 'aktif';
                        $status_label = $row['tahun_lulus'] ? 'Lulus' : 'Aktif';
                ?>
                    <div class="edu-item">
                        <div class="edu-header">
                            <div>
                                <h3><?php echo htmlspecialchars($row['jurusan'] ?: 'Pendidikan'); ?></h3>
                                <div class="institusi">
                                    <i class="fas fa-university"></i> 
                                    <?php echo htmlspecialchars($row['institusi']); ?>
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                                <?php if($row['tingkat']): ?>
                                    <span class="tingkat-badge"><?php echo htmlspecialchars($row['tingkat']); ?></span>
                                <?php endif; ?>
                                <span class="badge-status <?php echo $status; ?>">
                                    <i class="fas <?php echo $status == 'lulus' ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
                                    <?php echo $status_label; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="tahun">
                            <i class="far fa-calendar-alt"></i> 
                            <?php echo $tahun; ?>
                            <?php if($row['nilai_akhir']): ?>
                                <span style="margin-left: 10px; color: #764ba2;">
                                    <i class="fas fa-star"></i> <?php echo htmlspecialchars($row['nilai_akhir']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if($row['deskripsi']): ?>
                            <div class="deskripsi">
                                <?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php 
                    }
                } else {
                    // Data default jika belum ada di database
                ?>
                    <div class="edu-item">
                        <div class="edu-header">
                            <div>
                                <h3>Pendidikan Informatika</h3>
                                <div class="institusi">
                                    <i class="fas fa-university"></i> 
                                    Universitas Hamzanwadi
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                                <span class="tingkat-badge">S1</span>
                                <span class="badge-status aktif">
                                    <i class="fas fa-clock"></i> Aktif
                                </span>
                            </div>
                        </div>
                        
                        <div class="tahun">
                            <i class="far fa-calendar-alt"></i> 
                            2022 - Sekarang
                        </div>
                        
                        <div class="deskripsi">
                            Mahasiswa aktif semester 6 dengan fokus pada pengembangan sistem informasi dan manajemen organisasi. 
                            Aktif dalam berbagai kegiatan kemahasiswaan dan organisasi.
                        </div>
                    </div>
                    
                    <div class="edu-item">
                        <div class="edu-header">
                            <div>
                                <h3>Ilmu Pengetahuan Alam</h3>
                                <div class="institusi">
                                    <i class="fas fa-university"></i> 
                                    SMA Negeri 1
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                                <span class="tingkat-badge">SMA</span>
                                <span class="badge-status lulus">
                                    <i class="fas fa-check-circle"></i> Lulus
                                </span>
                            </div>
                        </div>
                        
                        <div class="tahun">
                            <i class="far fa-calendar-alt"></i> 
                            2019 - 2022
                            <span style="margin-left: 10px; color: #764ba2;">
                                <i class="fas fa-star"></i> 88.5
                            </span>
                        </div>
                        
                        <div class="deskripsi">
                            Lulus dengan predikat baik, aktif dalam berbagai organisasi dan kegiatan ekstrakurikuler 
                            seperti OSIS dan pramuka.
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- ========== FOOTER ========== -->
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> Portofolio Febrian Ali Fikri - HMPS Pendidikan Informatika Universitas Hamzanwadi</p>
            <div class="footer-links">
                <a href="beranda.php">Beranda</a>
                <a href="tentang.php">Tentang</a>
                <a href="pendidikan.php">Pendidikan</a>
                <a href="pengalaman.php">Pengalaman</a>
                <a href="kontak.php">Kontak</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="admin/dashboard.php" style="color: #a78bfa;">Dashboard</a>
                <?php else: ?>
                    <a href="admin/login.php">Login Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // ========== MOBILE MENU TOGGLE ==========
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');
        
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('open');
            const icon = this.querySelector('i');
            if (navMenu.classList.contains('open')) {
                icon.className = 'fas fa-times';
            } else {
                icon.className = 'fas fa-bars';
            }
        });
        
        // ========== CLOSE MENU ON LINK CLICK (Mobile) ==========
        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    navMenu.classList.remove('open');
                    document.querySelector('#menuToggle i').className = 'fas fa-bars';
                }
            });
        });
        
        // ========== CLOSE MENU ON RESIZE ==========
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768 && navMenu.classList.contains('open')) {
                navMenu.classList.remove('open');
                document.querySelector('#menuToggle i').className = 'fas fa-bars';
            }
        });
        
        console.log('✅ Pendidikan page loaded');
        <?php if(isset($_SESSION['user_id'])): ?>
            console.log('👤 User logged in: <?php echo $_SESSION['username']; ?>');
        <?php else: ?>
            console.log('👤 User not logged in');
        <?php endif; ?>
    </script>
</body>
</html>