<?php
include 'konfigurasi/koneksi.php';
include 'konfigurasi/sesi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Febrian Ali Fikri</title>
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
        
        /* Jika sudah login */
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
        
        /* ========== HERO SECTION ========== */
        .hero {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            padding: 60px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            text-align: center;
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
        
        .profile-img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #764ba2;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(118, 75, 162, 0.3);
            transition: all 0.3s ease;
        }
        
        .profile-img:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(118, 75, 162, 0.4);
        }
        
        .hero h1 {
            color: #333;
            font-size: 36px;
            margin-bottom: 8px;
        }
        
        .hero .jabatan {
            color: #764ba2;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .hero .bio {
            color: #666;
            font-size: 16px;
            line-height: 1.8;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* ========== SOCIAL LINKS ========== */
        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        
        .social-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #f0f0f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #555;
            font-size: 18px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .social-links a:hover {
            background: #764ba2;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(118, 75, 162, 0.3);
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
            .hero {
                padding: 40px 30px;
            }
            
            .hero h1 {
                font-size: 30px;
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
            
            .hero {
                padding: 30px 20px;
            }
            
            .hero h1 {
                font-size: 26px;
            }
            
            .profile-img {
                width: 140px;
                height: 140px;
            }
        }
        
        @media (max-width: 480px) {
            .hero {
                padding: 25px 15px;
            }
            
            .hero h1 {
                font-size: 22px;
            }
            
            .hero .jabatan {
                font-size: 16px;
            }
            
            .hero .bio {
                font-size: 14px;
            }
            
            .profile-img {
                width: 120px;
                height: 120px;
            }
            
            .social-links a {
                width: 38px;
                height: 38px;
                font-size: 15px;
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
                    <li><a href="beranda.php" class="active">Beranda</a></li>
                    <li><a href="tentang.php">Tentang</a></li>
                    <li><a href="pendidikan.php">Pendidikan</a></li>
                    <li><a href="pengalaman.php">Pengalaman</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                </ul>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- Jika sudah login -->
                    <a href="admin/dashboard.php" class="btn-login-nav logged-in">
                        <span class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </span>
                        Dashboard
                    </a>
                <?php else: ?>
                    <!-- Jika belum login -->
                    <a href="admin/login.php" class="btn-login-nav">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </nav>
        
        <!-- ========== HERO SECTION ========== -->
        <div class="hero">
            <?php
            $query = "SELECT * FROM profil LIMIT 1";
            $result = mysqli_query($koneksi, $query);
            $profil = mysqli_fetch_assoc($result);
            ?>
            
            <?php if($profil && $profil['foto'] && file_exists($profil['foto'])): ?>
                <img src="<?php echo $profil['foto']; ?>" alt="Foto Profil" class="profile-img">
            <?php else: ?>
                <img src="https://ui-avatars.com/api/?name=Febrian+Ali+Fikri&size=200&background=764ba2&color=fff" alt="Avatar" class="profile-img">
            <?php endif; ?>
            
            <h1><?php echo $profil['nama_lengkap'] ?? 'Febrian Ali Fikri'; ?></h1>
            <p class="jabatan"><?php echo $profil['jabatan'] ?? 'Ketua Umum HMPS Pendidikan Informatika'; ?></p>
            <p class="bio"><?php echo $profil['bio'] ?? 'Mahasiswa aktif Universitas Hamzanwadi dengan dedikasi tinggi dalam pengembangan organisasi dan teknologi pendidikan.'; ?></p>
            
            <!-- Social Media Links dari database -->
            <div class="social-links">
                <?php
                $query_social = "SELECT * FROM kontak WHERE status = 1 ORDER BY urutan ASC LIMIT 5";
                $result_social = mysqli_query($koneksi, $query_social);
                
                if(mysqli_num_rows($result_social) > 0) {
                    while($social = mysqli_fetch_assoc($result_social)) {
                        $icon = $social['icon'] ?: 'fa-link';
                        $url = '#';
                        $target = '';
                        
                        switch($social['jenis']) {
                            case 'email':
                                $url = 'mailto:' . $social['nilai'];
                                break;
                            case 'whatsapp':
                                $url = 'https://wa.me/' . $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            case 'instagram':
                                $url = 'https://instagram.com/' . $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            case 'facebook':
                                $url = 'https://facebook.com/' . $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            case 'youtube':
                                $url = 'https://youtube.com/' . $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            case 'linkedin':
                                $url = 'https://linkedin.com/in/' . $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            case 'github':
                                $url = 'https://github.com/' . $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            case 'telegram':
                                $url = 'https://t.me/' . $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            case 'tiktok':
                                $url = 'https://tiktok.com/@' . $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            case 'website':
                                $url = $social['nilai'];
                                $target = ' target="_blank"';
                                break;
                            default:
                                $url = '#';
                        }
                        ?>
                        <a href="<?php echo $url; ?>" <?php echo $target; ?> title="<?php echo ucfirst($social['jenis']); ?>">
                            <i class="fab <?php echo $icon; ?>"></i>
                        </a>
                        <?php
                    }
                } else {
                    // Default social links
                    ?>
                    <a href="#" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    <a href="#" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                    <?php
                }
                ?>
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
        
        console.log('✅ Landing page loaded');
        <?php if(isset($_SESSION['user_id'])): ?>
            console.log('👤 User logged in: <?php echo $_SESSION['username']; ?>');
        <?php else: ?>
            console.log('👤 User not logged in');
        <?php endif; ?>
    </script>
</body>
</html>