<?php
include 'konfigurasi/koneksi.php';
include 'konfigurasi/sesi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - Febrian Ali Fikri</title>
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
            backdrop-filter: blur(10px);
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
        
        .about-section {
            margin-bottom: 40px;
        }
        
        .about-section .about-text {
            color: #555;
            line-height: 1.9;
            font-size: 16px;
            text-align: justify;
            padding: 0 10px;
        }
        
        .about-section .about-text p {
            margin-bottom: 15px;
        }
        
        .about-section .about-text .highlight {
            color: #764ba2;
            font-weight: 600;
        }
        
        .vision-mission {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        
        .card {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            border-left: 5px solid #764ba2;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(118, 75, 162, 0.15);
        }
        
        .card h3 {
            color: #764ba2;
            margin-bottom: 20px;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .card h3 i {
            font-size: 28px;
        }
        
        .card ul {
            list-style: none;
            padding: 0;
        }
        
        .card ul li {
            padding: 10px 0;
            padding-left: 30px;
            position: relative;
            color: #555;
            line-height: 1.6;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .card ul li:last-child {
            border-bottom: none;
        }
        
        .card ul li::before {
            content: "✓";
            color: #764ba2;
            position: absolute;
            left: 0;
            font-weight: bold;
            font-size: 18px;
        }
        
        .card.mission {
            border-left-color: #667eea;
        }
        
        .card.mission h3 {
            color: #667eea;
        }
        
        .card.mission ul li::before {
            color: #667eea;
        }
        
        /* ========== STATS ========== */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 40px;
            padding-top: 40px;
            border-top: 2px solid #f0f0f0;
        }
        
        .stat-item {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .stat-item:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        
        .stat-item .number {
            font-size: 32px;
            font-weight: 700;
            color: #764ba2;
            display: block;
        }
        
        .stat-item .label {
            color: #888;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .stat-item i {
            font-size: 30px;
            color: #764ba2;
            margin-bottom: 10px;
            display: block;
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
        @media (max-width: 992px) {
            .vision-mission {
                grid-template-columns: 1fr;
            }
            
            .stats-section {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .content {
                padding: 30px 25px;
            }
        }
        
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
                padding: 25px 18px;
            }
            
            .page-title h1 {
                font-size: 28px;
            }
            
            .stats-section {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 20px 15px;
            }
            
            .page-title h1 {
                font-size: 24px;
            }
            
            .stats-section {
                grid-template-columns: 1fr;
            }
            
            .card {
                padding: 20px;
            }
            
            .card h3 {
                font-size: 18px;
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
                    <li><a href="tentang.php" class="active">Tentang</a></li>
                    <li><a href="pendidikan.php">Pendidikan</a></li>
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
                <h1><i class="fas fa-user-circle"></i> Tentang Saya</h1>
                <div class="title-line"></div>
            </div>
            
            <?php
            $query = "SELECT * FROM tentang LIMIT 1";
            $result = mysqli_query($koneksi, $query);
            $tentang = mysqli_fetch_assoc($result);
            ?>
            
            <div class="about-section">
                <div class="about-text">
                    <?php if($tentang && $tentang['deskripsi']): ?>
                        <?php 
                        $deskripsi = nl2br($tentang['deskripsi']);
                        $deskripsi = str_replace('Febrian Ali Fikri', '<span class="highlight">Febrian Ali Fikri</span>', $deskripsi);
                        $deskripsi = str_replace('HMPS Pendidikan Informatika', '<span class="highlight">HMPS Pendidikan Informatika</span>', $deskripsi);
                        $deskripsi = str_replace('Universitas Hamzanwadi', '<span class="highlight">Universitas Hamzanwadi</span>', $deskripsi);
                        echo $deskripsi;
                        ?>
                    <?php else: ?>
                        <p>Halo! Saya <span class="highlight">Febrian Ali Fikri</span>, seorang mahasiswa aktif di 
                        <span class="highlight">Universitas Hamzanwadi</span> dengan komitmen tinggi terhadap 
                        pengembangan organisasi kemahasiswaan, khususnya di bidang pendidikan informatika.</p>
                        
                        <p>Sebagai <span class="highlight">Ketua Umum HMPS Pendidikan Informatika</span>, 
                        saya berdedikasi untuk memajukan organisasi dan memberikan kontribusi positif bagi 
                        mahasiswa. Saya percaya bahwa melalui kolaborasi dan inovasi, kita dapat menciptakan 
                        lingkungan belajar yang lebih baik dan memberdayakan generasi muda untuk menjadi 
                        pemimpin masa depan.</p>
                        
                        <p>Dengan latar belakang di bidang teknologi dan manajemen, saya selalu berusaha 
                        mengintegrasikan nilai-nilai kepemimpinan dengan kemajuan teknologi untuk menciptakan 
                        dampak yang berkelanjutan bagi masyarakat akademik.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="vision-mission">
                <div class="card">
                    <h3><i class="fas fa-eye"></i> Visi</h3>
                    <ul>
                        <?php if($tentang && $tentang['visi']): ?>
                            <?php 
                            $visi_items = explode("\n", trim($tentang['visi']));
                            foreach($visi_items as $item):
                                if(trim($item)):
                            ?>
                                <li><?php echo htmlspecialchars(trim($item)); ?></li>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        <?php else: ?>
                            <li>Menjadikan HMPS Pendidikan Informatika sebagai organisasi yang unggul dan inovatif di bidang teknologi pendidikan</li>
                            <li>Menciptakan generasi pemimpin yang berintegritas dan berkompeten di bidang informatika</li>
                            <li>Membangun ekosistem pembelajaran yang kolaboratif dan berkelanjutan</li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="card mission">
                    <h3><i class="fas fa-bullseye"></i> Misi</h3>
                    <ul>
                        <?php if($tentang && $tentang['misi']): ?>
                            <?php 
                            $misi_items = explode("\n", trim($tentang['misi']));
                            foreach($misi_items as $item):
                                if(trim($item)):
                            ?>
                                <li><?php echo htmlspecialchars(trim($item)); ?></li>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        <?php else: ?>
                            <li>Mengembangkan potensi anggota melalui pelatihan dan workshop berkualitas</li>
                            <li>Menyelenggarakan kegiatan yang bermanfaat bagi mahasiswa dan masyarakat</li>
                            <li>Membangun kerjasama strategis dengan berbagai pihak untuk kemajuan bersama</li>
                            <li>Mendorong inovasi dan kreativitas dalam pengembangan teknologi pendidikan</li>
                            <li>Menjunjung tinggi nilai-nilai integritas, profesionalisme, dan kebersamaan</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Statistik -->
            <div class="stats-section">
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <span class="number">50+</span>
                    <span class="label">Anggota Aktif</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-calendar-check"></i>
                    <span class="number">15+</span>
                    <span class="label">Program Kerja</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-trophy"></i>
                    <span class="number">10+</span>
                    <span class="label">Prestasi</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-handshake"></i>
                    <span class="number">20+</span>
                    <span class="label">Kerjasama</span>
                </div>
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
        
        console.log('✅ Tentang page loaded');
        <?php if(isset($_SESSION['user_id'])): ?>
            console.log('👤 User logged in: <?php echo $_SESSION['username']; ?>');
        <?php else: ?>
            console.log('👤 User not logged in');
        <?php endif; ?>
    </script>
</body>
</html>