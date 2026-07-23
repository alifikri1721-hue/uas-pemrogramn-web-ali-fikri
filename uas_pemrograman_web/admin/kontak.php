<?php
include '../konfigurasi/koneksi.php';
include '../konfigurasi/sesi.php';
cek_login();

$message = '';
$error = '';
$edit_data = null;

// Ambil data untuk edit
if(isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $query = "SELECT * FROM kontak WHERE id=$id";
    $result = mysqli_query($koneksi, $query);
    $edit_data = mysqli_fetch_assoc($result);
    if(!$edit_data) {
        $error = 'Data tidak ditemukan!';
    }
}

// Hapus data
if(isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $check = mysqli_query($koneksi, "SELECT id FROM kontak WHERE id=$id");
    if(mysqli_num_rows($check) > 0) {
        $query = "DELETE FROM kontak WHERE id=$id";
        if(mysqli_query($koneksi, $query)) {
            $message = 'Data kontak berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus data: ' . mysqli_error($koneksi);
        }
    } else {
        $error = 'Data tidak ditemukan!';
    }
}

// Proses tambah/update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $jenis = mysqli_real_escape_string($koneksi, trim($_POST['jenis']));
    $nilai = mysqli_real_escape_string($koneksi, trim($_POST['nilai']));
    $icon = mysqli_real_escape_string($koneksi, trim($_POST['icon']));
    $label = mysqli_real_escape_string($koneksi, trim($_POST['label']));
    $urutan = (int)$_POST['urutan'];
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Validasi
    if(empty($jenis)) {
        $error = 'Jenis kontak harus dipilih!';
    } elseif(empty($nilai)) {
        $error = 'Nilai kontak harus diisi!';
    } else {
        // Jika icon kosong, gunakan icon default berdasarkan jenis
        if(empty($icon)) {
            $default_icons = [
                'email' => 'fa-envelope',
                'whatsapp' => 'fa-whatsapp',
                'instagram' => 'fa-instagram',
                'facebook' => 'fa-facebook',
                'youtube' => 'fa-youtube',
                'linkedin' => 'fa-linkedin',
                'twitter' => 'fa-twitter',
                'github' => 'fa-github',
                'telegram' => 'fa-telegram',
                'tiktok' => 'fa-tiktok',
                'phone' => 'fa-phone',
                'website' => 'fa-globe'
            ];
            $icon = $default_icons[$jenis] ?? 'fa-link';
        }
        
        if($id > 0) {
            // Update
            $query = "UPDATE kontak SET 
                jenis='$jenis',
                nilai='$nilai',
                icon='$icon',
                label='$label',
                urutan='$urutan',
                status='$status',
                updated_at=NOW()
                WHERE id=$id";
            $action = 'diperbarui';
        } else {
            // Insert
            $query = "INSERT INTO kontak (jenis, nilai, icon, label, urutan, status) 
                      VALUES ('$jenis', '$nilai', '$icon', '$label', '$urutan', '$status')";
            $action = 'ditambahkan';
        }
        
        if(mysqli_query($koneksi, $query)) {
            $message = "Data kontak berhasil $action!";
            $edit_data = null;
            header('Location: kontak.php?msg=success');
            exit();
        } else {
            $error = 'Gagal menyimpan: ' . mysqli_error($koneksi);
        }
    }
}

// Ambil semua data kontak
$query = "SELECT * FROM kontak ORDER BY urutan ASC, id ASC";
$result = mysqli_query($koneksi, $query);
$total_data = mysqli_num_rows($result);

// Ambil statistik
$query_stat = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as aktif,
    SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as nonaktif
    FROM kontak";
$stat_result = mysqli_query($koneksi, $query_stat);
$stats = mysqli_fetch_assoc($stat_result);

// Data jenis kontak dan icon default
$jenis_kontak = [
    'email' => 'fa-envelope',
    'whatsapp' => 'fa-whatsapp',
    'instagram' => 'fa-instagram',
    'facebook' => 'fa-facebook',
    'youtube' => 'fa-youtube',
    'linkedin' => 'fa-linkedin',
    'twitter' => 'fa-twitter',
    'github' => 'fa-github',
    'telegram' => 'fa-telegram',
    'tiktok' => 'fa-tiktok',
    'phone' => 'fa-phone',
    'website' => 'fa-globe'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kontak - Admin Panel</title>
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
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .form-section:hover {
            border-color: #764ba2;
        }
        
        .form-section .form-title {
            font-size: 16px;
            font-weight: 600;
            color: #764ba2;
            margin-bottom: 15px;
        }
        
        .form-section .form-title i {
            margin-right: 10px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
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
        .form-group select {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
            background: white;
            color: #333;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #764ba2;
            box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
        }
        
        .form-group select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23888' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
            cursor: pointer;
        }
        
        .form-group .icon-preview {
            display: inline-block;
            font-size: 24px;
            color: #764ba2;
            margin-right: 10px;
            min-width: 30px;
        }
        
        .form-group .icon-input-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group .icon-input-group input {
            flex: 1;
        }
        
        .form-group .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 8px;
        }
        
        .form-group .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #764ba2;
            cursor: pointer;
        }
        
        .form-group .checkbox-group label {
            margin-bottom: 0;
            cursor: pointer;
            font-weight: 400;
        }
        
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 35px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(118, 75, 162, 0.4);
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        /* ========== TABLE ========== */
        .table-wrapper {
            overflow-x: auto;
            margin-top: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table thead {
            background: #f8f9fa;
        }
        
        table th {
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
            font-size: 14px;
            vertical-align: middle;
        }
        
        table tbody tr:hover {
            background: #f8f9fa;
        }
        
        table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .badge-status {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-status.aktif {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-status.nonaktif {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-edit, .btn-delete {
            padding: 5px 14px;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }
        
        .btn-edit {
            background: #007bff;
        }
        
        .btn-edit:hover {
            background: #0056b3;
            transform: scale(1.05);
        }
        
        .btn-delete {
            background: #dc3545;
        }
        
        .btn-delete:hover {
            background: #c82333;
            transform: scale(1.05);
        }
        
        .btn-toggle {
            padding: 5px 14px;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
            background: #ffc107;
            color: #333;
        }
        
        .btn-toggle:hover {
            background: #e0a800;
            transform: scale(1.05);
        }
        
        .empty-data {
            text-align: center;
            padding: 40px 20px;
            color: #888;
        }
        
        .empty-data i {
            font-size: 50px;
            color: #ddd;
            margin-bottom: 15px;
            display: block;
        }
        
        .empty-data .sub-text {
            font-size: 14px;
            margin-top: 5px;
        }
        
        .icon-display {
            font-size: 22px;
            color: #764ba2;
            width: 40px;
            text-align: center;
            display: inline-block;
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
            }
            
            .form-group.full-width {
                grid-column: 1;
            }
            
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
            
            .form-section {
                padding: 15px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .form-actions .btn-submit,
            .form-actions .btn-cancel {
                width: 100%;
                justify-content: center;
            }
            
            .stats-mini {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            
            table {
                font-size: 13px;
            }
            
            table th, table td {
                padding: 8px 10px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn-edit, .btn-delete, .btn-toggle {
                font-size: 12px;
                padding: 4px 10px;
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
            
            .stats-mini {
                grid-template-columns: 1fr 1fr;
            }
            
            .stats-mini .stat-item .number {
                font-size: 20px;
            }
            
            .form-group input,
            .form-group select {
                font-size: 13px;
                padding: 8px 12px;
            }
            
            .table-wrapper {
                font-size: 12px;
            }
            
            table th, table td {
                padding: 6px 8px;
                font-size: 12px;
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
            
            <a href="kontak.php" class="active">
                <i class="fas fa-envelope"></i>
                <span>Kontak</span>
                <span class="badge active-badge"><?php echo $total_data; ?></span>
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
                <h1><i class="fas fa-envelope"></i> Kelola Kontak</h1>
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
                <h2><i class="fas fa-edit"></i> <?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Kontak</h2>
                <span style="color: #888; font-size: 14px;">
                    <i class="fas fa-info-circle"></i> Kelola informasi kontak
                </span>
            </div>
            
            <div class="content-body">
                <!-- Messages -->
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span>Data berhasil disimpan!</span>
                    </div>
                <?php endif; ?>
                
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
                        <i class="fas fa-database"></i>
                        <span class="number"><?php echo $stats['total'] ?? 0; ?></span>
                        <div class="label">Total Data</div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-check-circle" style="color: #28a745;"></i>
                        <span class="number"><?php echo $stats['aktif'] ?? 0; ?></span>
                        <div class="label">Aktif</div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-times-circle" style="color: #dc3545;"></i>
                        <span class="number"><?php echo $stats['nonaktif'] ?? 0; ?></span>
                        <div class="label">Nonaktif</div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-list"></i>
                        <span class="number"><?php echo $total_data; ?></span>
                        <div class="label">Jenis Kontak</div>
                    </div>
                </div>
                
                <!-- Form -->
                <div class="form-section">
                    <div class="form-title">
                        <i class="fas <?php echo $edit_data ? 'fa-edit' : 'fa-plus-circle'; ?>"></i>
                        <?php echo $edit_data ? 'Edit Data Kontak' : 'Tambah Data Kontak Baru'; ?>
                    </div>
                    
                    <form method="POST" action="" id="kontakForm">
                        <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? 0; ?>">
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Jenis Kontak <span class="required">*</span></label>
                                <select name="jenis" id="jenisKontak" required>
                                    <option value="">Pilih jenis kontak</option>
                                    <?php foreach($jenis_kontak as $key => $icon): ?>
                                        <option value="<?php echo $key; ?>" 
                                            <?php echo (isset($edit_data['jenis']) && $edit_data['jenis'] == $key) ? 'selected' : ''; ?>
                                            data-icon="<?php echo $icon; ?>">
                                            <?php echo ucfirst($key); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Nilai / Alamat <span class="required">*</span></label>
                                <input type="text" name="nilai" required 
                                       value="<?php echo htmlspecialchars($edit_data['nilai'] ?? ''); ?>" 
                                       placeholder="Contoh: username, email, atau nomor">
                                <div class="help-text">
                                    <i class="fas fa-info-circle"></i> 
                                    Masukkan username (untuk Instagram), email, atau nomor WhatsApp
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Label (Opsional)</label>
                                <input type="text" name="label" 
                                       value="<?php echo htmlspecialchars($edit_data['label'] ?? ''); ?>" 
                                       placeholder="Contoh: Email Pribadi, WhatsApp, dll">
                                <div class="help-text">
                                    <i class="fas fa-info-circle"></i> 
                                    Label yang akan ditampilkan (jika kosong akan menggunakan nama jenis)
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Icon <span class="required">*</span></label>
                                <div class="icon-input-group">
                                    <span id="iconPreview" class="icon-preview">
                                        <i class="fab <?php echo isset($edit_data['icon']) ? $edit_data['icon'] : 'fa-link'; ?>"></i>
                                    </span>
                                    <input type="text" name="icon" id="iconInput" 
                                           value="<?php echo htmlspecialchars($edit_data['icon'] ?? ''); ?>" 
                                           placeholder="fa-whatsapp" required>
                                </div>
                                <div class="help-text">
                                    <i class="fas fa-info-circle"></i> 
                                    Masukkan class Font Awesome (contoh: fa-whatsapp, fa-instagram, fa-envelope)
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Urutan Tampil</label>
                                <input type="number" name="urutan" 
                                       value="<?php echo $edit_data['urutan'] ?? 0; ?>" 
                                       min="0" max="100" placeholder="0">
                                <div class="help-text">
                                    <i class="fas fa-info-circle"></i> 
                                    Semakin kecil angka, semakin atas tampilannya
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Status</label>
                                <div class="checkbox-group">
                                    <input type="checkbox" name="status" id="status" 
                                           value="1" <?php echo (isset($edit_data['status']) && $edit_data['status'] == 1) ? 'checked' : ''; ?>>
                                    <label for="status">Aktif (ditampilkan di halaman kontak)</label>
                                </div>
                                <div class="help-text">
                                    <i class="fas fa-info-circle"></i> 
                                    Nonaktifkan jika kontak tidak ingin ditampilkan
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <?php if($edit_data): ?>
                                <a href="kontak.php" class="btn-cancel">
                                    <i class="fas fa-times"></i> Batal Edit
                                </a>
                            <?php endif; ?>
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i> 
                                <?php echo $edit_data ? 'Update Data' : 'Simpan Data'; ?>
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Daftar Kontak -->
                <h3 style="margin: 25px 0 15px 0; color: #333; font-size: 16px;">
                    <i class="fas fa-list"></i> Daftar Kontak
                    <span style="font-size: 13px; color: #888; font-weight: normal; margin-left: 10px;">
                        (Total: <?php echo $total_data; ?> data)
                    </span>
                </h3>
                
                <?php if($total_data > 0): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 60px;">Icon</th>
                                    <th>Jenis</th>
                                    <th>Label</th>
                                    <th>Nilai</th>
                                    <th>Urutan</th>
                                    <th>Status</th>
                                    <th style="width: 200px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <span class="icon-display">
                                                <i class="fab <?php echo $row['icon'] ?: 'fa-link'; ?>"></i>
                                            </span>
                                        </td>
                                        <td><strong><?php echo ucfirst($row['jenis']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['label'] ?: '-'); ?></td>
                                        <td>
                                            <?php if($row['jenis'] == 'email'): ?>
                                                <a href="mailto:<?php echo $row['nilai']; ?>" style="color: #764ba2; text-decoration: none;">
                                                    <?php echo htmlspecialchars($row['nilai']); ?>
                                                </a>
                                            <?php elseif($row['jenis'] == 'whatsapp'): ?>
                                                <a href="https://wa.me/<?php echo $row['nilai']; ?>" target="_blank" style="color: #25D366; text-decoration: none;">
                                                    <?php echo htmlspecialchars($row['nilai']); ?>
                                                </a>
                                            <?php elseif($row['jenis'] == 'instagram'): ?>
                                                <a href="https://instagram.com/<?php echo $row['nilai']; ?>" target="_blank" style="color: #E4405F; text-decoration: none;">
                                                    @<?php echo htmlspecialchars($row['nilai']); ?>
                                                </a>
                                            <?php else: ?>
                                                <?php echo htmlspecialchars($row['nilai']); ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $row['urutan'] ?? 0; ?></td>
                                        <td>
                                            <?php if($row['status'] == 1): ?>
                                                <span class="badge-status aktif">
                                                    <i class="fas fa-check-circle"></i> Aktif
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-status nonaktif">
                                                    <i class="fas fa-times-circle"></i> Nonaktif
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?edit=<?php echo $row['id']; ?>" class="btn-edit">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="?hapus=<?php echo $row['id']; ?>" class="btn-delete" 
                                                   onclick="return confirm('Yakin ingin menghapus data kontak ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-data">
                        <i class="fas fa-envelope"></i>
                        <p>Belum ada data kontak.</p>
                        <p class="sub-text">Silakan tambahkan data kontak menggunakan form di atas.</p>
                    </div>
                <?php endif; ?>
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
        
        // ========== ICON PREVIEW ==========
        const jenisSelect = document.getElementById('jenisKontak');
        const iconInput = document.getElementById('iconInput');
        const iconPreview = document.getElementById('iconPreview');
        
        // Update icon preview
        function updateIconPreview(iconClass) {
            if (iconClass) {
                // Pastikan menggunakan kelas fab (Font Awesome Brands)
                let icon = iconClass.trim();
                if (!icon.startsWith('fa-')) {
                    icon = 'fa-' + icon;
                }
                iconPreview.innerHTML = '<i class="fab ' + icon + '"></i>';
            } else {
                iconPreview.innerHTML = '<i class="fas fa-link"></i>';
            }
        }
        
        // Auto-fill icon when jenis selected
        jenisSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const icon = selectedOption.getAttribute('data-icon');
            if (icon && !iconInput.value) {
                iconInput.value = icon;
                updateIconPreview(icon);
            }
        });
        
        // Update preview on icon input change
        iconInput.addEventListener('input', function() {
            updateIconPreview(this.value);
        });
        
        // Initial icon preview
        if (iconInput.value) {
            updateIconPreview(iconInput.value);
        }
        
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
        document.getElementById('kontakForm').addEventListener('submit', function(e) {
            const jenis = document.getElementById('jenisKontak');
            const nilai = document.querySelector('input[name="nilai"]');
            const icon = document.getElementById('iconInput');
            
            if (!jenis.value) {
                e.preventDefault();
                alert('Jenis kontak harus dipilih!');
                jenis.focus();
                return false;
            }
            
            if (nilai.value.trim() === '') {
                e.preventDefault();
                alert('Nilai kontak harus diisi!');
                nilai.focus();
                return false;
            }
            
            if (icon.value.trim() === '') {
                e.preventDefault();
                alert('Icon harus diisi!');
                icon.focus();
                return false;
            }
        });
        
        // ========== KEYBOARD SHORTCUTS ==========
        document.addEventListener('keydown', function(e) {
            // Ctrl + S = Save
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                document.getElementById('kontakForm').submit();
            }
            // Ctrl + B = Toggle Sidebar
            if (e.ctrlKey && e.key === 'b') {
                e.preventDefault();
                toggleSidebar();
            }
        });
        
        console.log('✅ Kontak page loaded');
        console.log('👤 User: <?php echo $_SESSION['username']; ?>');
        console.log('📊 Total data: <?php echo $total_data; ?>');
    </script>
</body>
</html>