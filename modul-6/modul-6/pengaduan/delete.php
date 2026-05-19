<?php
include '../config/koneksi.php';
include '../config/auth_check.php';
cek_akses();

if (isset($_GET['id'])) {
    $id_del = intval($_GET['id']);
    $role = $_SESSION['role'];
    $uid = $_SESSION['user_id'];

    if ($role === 'admin') {
        $del_stmt = mysqli_prepare($koneksi, "DELETE FROM pengaduan WHERE id = ?");
        mysqli_stmt_bind_param($del_stmt, "i", $id_del);
    } else {
        $del_stmt = mysqli_prepare($koneksi, "DELETE FROM pengaduan WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($del_stmt, "ii", $id_del, $uid);
    }
    
    mysqli_stmt_execute($del_stmt);
    mysqli_stmt_close($del_stmt);
}

header("Location: ../dashboard/dashboard.php?page=read");
exit();
?>