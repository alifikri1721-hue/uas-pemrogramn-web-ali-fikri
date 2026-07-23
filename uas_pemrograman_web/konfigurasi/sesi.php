<?php
session_start();

function cek_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../admin/masuk.php');
        exit();
    }
}

function cek_logout() {
    if (isset($_SESSION['user_id'])) {
        header('Location: dashboard.php');
        exit();
    }
}
?>