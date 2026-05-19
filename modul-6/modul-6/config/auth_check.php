<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function cek_akses($role_wajib = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
    if ($role_wajib && $_SESSION['role'] !== $role_wajib) {
        header("Location: ../dashboard/dashboard.php");
        exit();
    }
}
?>