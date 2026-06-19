<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fungsi helper untuk mencegah XSS
function enc($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>