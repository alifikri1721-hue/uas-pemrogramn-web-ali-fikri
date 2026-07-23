<?php
include 'konfigurasi/koneksi.php';
include 'konfigurasi/sesi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengalaman - Febrian Ali Fikri</title>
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
        
        /* ========== EXPERIENCE GRID ========== */
        .experience-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 25px;
        }
        
        .exp-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            transition: all 0.3s ease;
            border-top: 4px solid #764ba2;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }
        
        .exp-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            background: rgba(118, 75, 162, 0.05);
            border-radius: 0 0 0 80px;
        }
        
        .exp-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }
        
        .exp-card .exp-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .exp-card .exp-header .posisi {
            color: #764ba2;
            font-size: 20px;
            font-weight: 700;
        }
        
        .exp-card .exp-header .badge-jenis {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .exp-card .exp-header .badge-jenis.organisasi {
            background: #e3f2fd;
            color: #0d47a1;
        }
        
        .exp-card .exp-header .badge-jenis.pekerjaan {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .exp-card .exp-header .badge-jenis.relawan {
            background: #f3e5f5;
            color: #6a1b9a;
        }
        
        .exp-card .exp-header .badge-jenis.lainnya {
            background: #f5f5f5;
            color: #616161;
        }
        
        .exp-card .organisasi {
            color: #555;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .exp-card .organisasi i {
            color: #764ba2;
            margin-right: 8px;
        }
        
        .exp-card .lokasi {
            color: #888;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .exp-card .lokasi i {
            margin-right: 6px;
        }
        
        .exp-card .tahun {
            color: #888;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0f0f0;
            padding: 4px 14px;
            border-radius: 20px;
            margin-bottom: 12px;
        }
        
        .exp-card .tahun i {
            color: #764ba2;
        }
        
        .exp-card .deskripsi {
            color: #666;
            line-height: 1.7;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #eee;
        }
        
        .exp-card .status-badge {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .exp-card .status-badge.aktif {
            background: #fff3cd;
            color: #856404;
        }
        
        .exp-card .status-badge.selesai {
            background: #d4edda;
            color: #155724;
        }
        
        .exp-card .status-badge i {
            margin-right: 4px;
        }
        
        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #888;
            grid-column: 1 / -1;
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
            
            .experience-grid {
                grid-template-columns: 1fr;
            }
            
            .exp-card {
                padding: 20px;
            }
            
            .exp-card .exp-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 20px 15px;
            }
            
            .page-title h1 {
                font-size: 22px;
            }
            
            .exp-card .posisi {
                font-size: 17px;
            }
            
            .exp-card .organisasi {
                font-size: 14px;
            }
            
            .exp-card {
                padding: 15px;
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
                    <li><a href="pendidikan.php">Pendidikan</a></li>
                    <li><a href="pengalaman.php" class="active">Pengalaman</a></li>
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
                <h1><i class="fas fa-briefcase"></i> Pengalaman Organisasi</h1>
                <div class="title-line"></div>
            </div>
            
            <div class="experience-grid">
                <?php
                $query = "SELECT * FROM pengalaman ORDER BY tahun_mulai DESC, id DESC";
                $result = mysqli_query($koneksi, $query);
                
                if(mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $tahun = ($row['tahun_mulai'] ? $row['tahun_mulai'] : '') . 
                                ($row['tahun_selesai'] ? ' - ' . $row['tahun_selesai'] : ' - Sekarang');
                        
                        $status = $row['tahun_selesai'] ? 'selesai' : 'aktif';
                        $status_label = $row['tahun_selesai'] ? 'Selesai' : 'Aktif';
                        
                        $jenis = $row['jenis'] ? strtolower($row['jenis']) : 'lainnya';
                        $jenis_label = $row['jenis'] ?: 'Lainnya';
                ?>
                    <div class="exp-card">
                        <div class="exp-header">
                            <span class="posisi"><?php echo htmlspecialchars($row['posisi']); ?></span>
                            <span class="badge-jenis <?php echo $jenis; ?>">
                                <i class="fas <?php 
                                    echo $jenis == 'organisasi' ? 'fa-users' : 
                                        ($jenis == 'pekerjaan' ? 'fa-briefcase' : 
                                        ($jenis == 'relawan' ? 'fa-heart' : 'fa-tag')); 
                                ?>"></i>
                                <?php echo htmlspecialchars($jenis_label); ?>
                            </span>
                        </div>
                        
                        <div class="organisasi">
                            <i class="fas fa-building"></i> 
                            <?php echo htmlspecialchars($row['organisasi']); ?>
                        </div>
                        
                        <?php if($row['lokasi']): ?>
                            <div class="lokasi">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php echo htmlspecialchars($row['lokasi']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="tahun">
                            <i class="far fa-calendar-alt"></i> 
                            <?php echo $tahun; ?>
                            <span class="status-badge <?php echo $status; ?>">
                                <i class="fas <?php echo $status == 'selesai' ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
                                <?php echo $status_label; ?>
                            </span>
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
                    <div class="exp-card">
                        <div class="exp-header">
                            <span class="posisi">Ketua Umum</span>
                            <span class="badge-jenis organisasi">
                                <i class="fas fa-users"></i> Organisasi
                            </span>
                        </div>
                        
                        <div class="organisasi">
                            <i class="fas fa-building"></i> 
                            HMPS Pendidikan Informatika
                        </div>
                        
                        <div class="lokasi">
                            <i class="fas fa-map-marker-alt"></i> 
                            Universitas Hamzanwadi
                        </div>
                        
                        <div class="tahun">
                            <i class="far fa-calendar-alt"></i> 
                            2024 - Sekarang
                            <span class="status-badge aktif">
                                <i class="fas fa-clock"></i> Aktif
                            </span>
                        </div>
                        
                        <div class="deskripsi">
                            Memimpin organisasi HMPS Pendidikan Informatika dengan fokus pada pengembangan anggota 
                            dan program kerja yang inovatif. Bertanggung jawab dalam perencanaan strategis, 
                            koordinasi program, dan pengembangan kapasitas anggota.
                        </div>
                    </div>
                    
                    <div class="exp-card">
                        <div class="exp-header">
                            <span class="posisi">Wakil Ketua</span>
                            <span class="badge-jenis organisasi">
                                <i class="fas fa-users"></i> Organisasi
                            </span>
                        </div>
                        
                        <div class="organisasi">
                            <i class="fas fa-building"></i> 
                            Himpunan Mahasiswa Informatika
                        </div>
                        
                        <div class="lokasi">
                            <i class="fas fa-map-marker-alt"></i> 
                            Universitas Hamzanwadi
                        </div>
                        
                        <div class="tahun">
                            <i class="far fa-calendar-alt"></i> 
                            2023 - 2024
                            <span class="status-badge selesai">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                        </div>
                        
                        <div class="deskripsi">
                            Membantu ketua dalam menjalankan roda organisasi dan mengkoordinasikan berbagai program kerja. 
                            Bertanggung jawab dalam monitoring dan evaluasi program kerja serta pengembangan anggota.
                        </div>
                    </div>
                    
                    <div class="exp-card">
                        <div class="exp-header">
                            <span class="posisi">Koordinator Acara</span>
                            <span class="badge-jenis relawan">
                                <i class="fas fa-heart"></i> Relawan
                            </span>
                        </div>
                        
                        <div class="organisasi">
                            <i class="fas fa-building"></i> 
                            IT Festival 2024
                        </div>
                        
                        <div class="lokasi">
                            <i class="fas fa-map-marker-alt"></i> 
                            Universitas Hamzanwadi
                        </div>
                        
                        <div class="tahun">
                            <i class="far fa-calendar-alt"></i> 
                            2024
                            <span class="status-badge selesai">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                        </div>
                        
                        <div class="deskripsi">
                            Bertanggung jawab dalam perencanaan dan pelaksanaan acara IT Festival yang diikuti oleh 
                            ratusan peserta. Mengkoordinasikan tim panitia dan memastikan acara berjalan lancar.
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
        
        console.log('✅ Pengalaman page loaded');
        <?php if(isset($_SESSION['user_id'])): ?>
            console.log('👤 User logged in: <?php echo $_SESSION['username']; ?>');
        <?php else: ?>
            console.log('👤 User not logged in');
        <?php endif; ?>
    </script>
</body>
</html>