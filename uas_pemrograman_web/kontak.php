<?php
include 'konfigurasi/koneksi.php';
include 'konfigurasi/sesi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Febrian Ali Fikri</title>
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
        
        /* ========== CONTACT GRID ========== */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .contact-card {
            background: #f8f9fa;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            border-bottom: 4px solid #764ba2;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }
        
        .contact-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(118, 75, 162, 0.03);
            border-radius: 50%;
        }
        
        .contact-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }
        
        .contact-card .icon-wrapper {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 28px;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(118, 75, 162, 0.3);
        }
        
        .contact-card:hover .icon-wrapper {
            transform: scale(1.1) rotate(-5deg);
        }
        
        .contact-card .label {
            color: #888;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        
        .contact-card .value {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            word-break: break-all;
        }
        
        .contact-card .value a {
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            padding: 2px 8px;
            border-radius: 5px;
        }
        
        .contact-card .value a:hover {
            color: #764ba2;
            background: rgba(118, 75, 162, 0.08);
        }
        
        .contact-card .value a.whatsapp-link {
            color: #25D366;
        }
        
        .contact-card .value a.whatsapp-link:hover {
            background: rgba(37, 211, 102, 0.1);
        }
        
        .contact-card .value a.email-link {
            color: #ea4335;
        }
        
        .contact-card .value a.email-link:hover {
            background: rgba(234, 67, 53, 0.1);
        }
        
        .contact-card .value a.instagram-link {
            color: #E4405F;
        }
        
        .contact-card .value a.instagram-link:hover {
            background: rgba(228, 64, 95, 0.1);
        }
        
        /* ========== CONTACT FORM ========== */
        .contact-form-section {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-top: 30px;
            border: 2px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .contact-form-section:hover {
            border-color: #764ba2;
        }
        
        .contact-form-section h3 {
            color: #764ba2;
            margin-bottom: 20px;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .contact-form-section h3 i {
            font-size: 26px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 5px;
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
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
            background: white;
            color: #333;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #764ba2;
            box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-group .input-icon {
            position: relative;
        }
        
        .form-group .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 16px;
        }
        
        .form-group .input-icon input {
            padding-left: 45px;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 45px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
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
        
        /* ========== ALERT ========== */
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
            
            .contact-grid {
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }
            
            .contact-card {
                padding: 20px 15px;
            }
            
            .contact-card .icon-wrapper {
                width: 50px;
                height: 50px;
                font-size: 22px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-group.full-width {
                grid-column: 1;
            }
            
            .contact-form-section {
                padding: 20px;
            }
            
            .contact-form-section h3 {
                font-size: 18px;
            }
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 20px 15px;
            }
            
            .page-title h1 {
                font-size: 22px;
            }
            
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .contact-card .value {
                font-size: 14px;
            }
            
            .btn-submit {
                width: 100%;
                justify-content: center;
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
                    <li><a href="pengalaman.php">Pengalaman</a></li>
                    <li><a href="kontak.php" class="active">Kontak</a></li>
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
                <h1><i class="fas fa-envelope"></i> Hubungi Saya</h1>
                <div class="title-line"></div>
            </div>
            
            <?php
            // Proses form kontak
            $form_message = '';
            $form_error = '';
            if(isset($_POST['submit'])) {
                $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
                $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
                $subjek = mysqli_real_escape_string($koneksi, trim($_POST['subjek']));
                $pesan = mysqli_real_escape_string($koneksi, trim($_POST['pesan']));
                
                // Validasi
                if(empty($nama)) {
                    $form_error = 'Nama harus diisi!';
                } elseif(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $form_error = 'Email tidak valid!';
                } elseif(empty($pesan)) {
                    $form_error = 'Pesan harus diisi!';
                } else {
                    // Simpan ke database atau kirim email
                    // Untuk demo, kita tampilkan pesan sukses
                    $form_message = 'Pesan berhasil dikirim! Terima kasih atas pesannya.';
                    
                    // Reset form
                    $_POST = array();
                }
            }
            ?>
            
            <!-- Contact Cards -->
            <div class="contact-grid">
                <?php
                $query = "SELECT * FROM kontak WHERE status = 1 ORDER BY urutan ASC, id ASC";
                $result = mysqli_query($koneksi, $query);
                
                if(mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $icon = $row['icon'] ?: 'fa-link';
                        $label = $row['label'] ?: ucfirst($row['jenis']);
                        $value = htmlspecialchars($row['nilai']);
                        $url = '#';
                        $link_class = '';
                        $target = '';
                        
                        switch($row['jenis']) {
                            case 'email':
                                $url = 'mailto:' . $value;
                                $link_class = 'email-link';
                                break;
                            case 'whatsapp':
                                $url = 'https://wa.me/' . $value;
                                $target = ' target="_blank"';
                                $link_class = 'whatsapp-link';
                                break;
                            case 'instagram':
                                $url = 'https://instagram.com/' . $value;
                                $target = ' target="_blank"';
                                $link_class = 'instagram-link';
                                break;
                            case 'facebook':
                                $url = 'https://facebook.com/' . $value;
                                $target = ' target="_blank"';
                                break;
                            case 'youtube':
                                $url = 'https://youtube.com/' . $value;
                                $target = ' target="_blank"';
                                break;
                            case 'linkedin':
                                $url = 'https://linkedin.com/in/' . $value;
                                $target = ' target="_blank"';
                                break;
                            case 'github':
                                $url = 'https://github.com/' . $value;
                                $target = ' target="_blank"';
                                break;
                            case 'telegram':
                                $url = 'https://t.me/' . $value;
                                $target = ' target="_blank"';
                                break;
                            case 'tiktok':
                                $url = 'https://tiktok.com/@' . $value;
                                $target = ' target="_blank"';
                                break;
                            case 'website':
                                $url = $value;
                                $target = ' target="_blank"';
                                break;
                            case 'phone':
                                $url = 'tel:' . $value;
                                break;
                            default:
                                $url = '#';
                        }
                        ?>
                        <div class="contact-card">
                            <div class="icon-wrapper">
                                <i class="fab <?php echo $icon; ?>"></i>
                            </div>
                            <div class="label"><?php echo $label; ?></div>
                            <div class="value">
                                <a href="<?php echo $url; ?>" <?php echo $target; ?> class="<?php echo $link_class; ?>">
                                    <?php 
                                    if($row['jenis'] == 'instagram') {
                                        echo '@' . $value;
                                    } else {
                                        echo $value;
                                    }
                                    ?>
                                </a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    // Default contact cards
                    ?>
                    <div class="contact-card">
                        <div class="icon-wrapper">
                            <i class="fab fa-envelope"></i>
                        </div>
                        <div class="label">Email</div>
                        <div class="value">
                            <a href="mailto:febrian@example.com" class="email-link">febrian@example.com</a>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="icon-wrapper">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="label">WhatsApp</div>
                        <div class="value">
                            <a href="https://wa.me/6281234567890" target="_blank" class="whatsapp-link">0812-3456-7890</a>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="icon-wrapper">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <div class="label">Instagram</div>
                        <div class="value">
                            <a href="https://instagram.com/febrian" target="_blank" class="instagram-link">@febrian</a>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="icon-wrapper">
                            <i class="fab fa-linkedin"></i>
                        </div>
                        <div class="label">LinkedIn</div>
                        <div class="value">
                            <a href="https://linkedin.com/in/febrian" target="_blank">Febrian Ali Fikri</a>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-section">
                <h3>
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </h3>
                
                <?php if($form_message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $form_message; ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if($form_error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $form_error; ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="contactForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nama Lengkap <span class="required">*</span></label>
                            <div class="input-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" name="nama" required placeholder="Masukkan nama Anda" 
                                       value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Email <span class="required">*</span></label>
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" required placeholder="Masukkan email Anda" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <label>Subjek</label>
                            <div class="input-icon">
                                <i class="fas fa-tag"></i>
                                <input type="text" name="subjek" placeholder="Masukkan subjek pesan" 
                                       value="<?php echo isset($_POST['subjek']) ? htmlspecialchars($_POST['subjek']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <label>Pesan <span class="required">*</span></label>
                            <textarea name="pesan" required placeholder="Tulis pesan Anda di sini..."><?php echo isset($_POST['pesan']) ? htmlspecialchars($_POST['pesan']) : ''; ?></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" name="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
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
        
        // ========== FORM VALIDATION ==========
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            const nama = document.querySelector('input[name="nama"]');
            const email = document.querySelector('input[name="email"]');
            const pesan = document.querySelector('textarea[name="pesan"]');
            
            if (nama.value.trim() === '') {
                e.preventDefault();
                alert('Nama harus diisi!');
                nama.focus();
                return false;
            }
            
            if (email.value.trim() === '') {
                e.preventDefault();
                alert('Email harus diisi!');
                email.focus();
                return false;
            }
            
            if (!email.validity.valid) {
                e.preventDefault();
                alert('Format email tidak valid!');
                email.focus();
                return false;
            }
            
            if (pesan.value.trim() === '') {
                e.preventDefault();
                alert('Pesan harus diisi!');
                pesan.focus();
                return false;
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
        
        console.log('✅ Kontak page loaded');
        <?php if(isset($_SESSION['user_id'])): ?>
            console.log('👤 User logged in: <?php echo $_SESSION['username']; ?>');
        <?php else: ?>
            console.log('👤 User not logged in');
        <?php endif; ?>
    </script>
</body>
</html>