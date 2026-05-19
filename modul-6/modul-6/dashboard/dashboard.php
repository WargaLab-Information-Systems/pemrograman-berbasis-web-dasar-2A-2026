<?php
include '../config/koneksi.php';
include '../config/auth_check.php';
cek_akses();

$role = $_SESSION['role'];
$uid = $_SESSION['user_id'];

if ($role === 'admin') {
    $total_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan");
    $pending_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE status='pending'");
    $proses_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE status='diproses'");
    $selesai_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE status='selesai'");
} else {
    $total_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE user_id = $uid");
    $pending_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE user_id = $uid AND status='pending'");
    $proses_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE user_id = $uid AND status='diproses'");
    $selesai_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE user_id = $uid AND status='selesai'");
}

$total = mysqli_fetch_assoc($total_q)['total'];
$pending = mysqli_fetch_assoc($pending_q)['total'];
$proses = mysqli_fetch_assoc($proses_q)['total'];
$selesai = mysqli_fetch_assoc($selesai_q)['total'];

$sub_page = '../pengaduan/read.php';
if (isset($_GET['page'])) {
    if ($_GET['page'] == 'read') $sub_page = '../pengaduan/read.php';
    if ($_GET['page'] == 'create' && $role === 'user') $sub_page = '../pengaduan/create.php';
    if ($_GET['page'] == 'update' && $role === 'admin') $sub_page = '../pengaduan/update.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pengaduan App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased flex min-h-screen items-start">

    <div class="w-64 bg-blue-900 text-white flex flex-col justify-between min-h-screen sticky top-0 shadow-xl flex-shrink-0">
        <div class="p-6">
            <div class="flex items-center space-x-3 mb-8">
                <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.68-.26-1.38-.41-2.09-.44a12.822 12.822 0 0 0-5.32 1.13 1.056 1.056 0 0 1-1.43-.98V5.45A1.056 1.056 0 0 1 2.97 4.5c2.315-.815 4.803-1.127 7.37-.9 2.567-.227 5.055.085 7.37.9a1.056 1.056 0 0 1 .73.98v8.66c0 .484-.33.91-.8 1.018a14.456 14.456 0 0 0-4.32 1.742l-2.92 2.92a.75.75 0 0 1-1.28-.53v-3.41ZM20.25 9v.008H20.25V9Zm.007 2.25h-.006V11.25h.006V11.25Zm-.007 2.25h.007V13.5h-.007v.008Z" />
                </svg>
                <span class="text-lg font-bold tracking-wider">Pengaduan App</span>
            </div>
            
            <nav class="space-y-1">
                <a href="dashboard.php?page=read" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition duration-200 <?= (!isset($_GET['page']) || $_GET['page']=='read' || $_GET['page']=='update') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-800' ?>">
                    Dashboard
                </a>

                <?php if ($role === 'user'): ?>
                    <a href="dashboard.php?page=create" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition duration-200 <?= (isset($_GET['page']) && $_GET['page']=='create') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-800' ?>">
                        Buat Pengaduan
                    </a>
                <?php endif; ?>
            </nav>
        </div>
        
        <div class="p-6">
            <a href="../auth/logout.php" class="w-full flex items-center justify-center space-x-2 px-4 py-2.5 border border-white rounded-lg text-sm font-medium transition duration-200 hover:bg-white/10">
                <span>Keluar</span>
                <span class="text-white font-bold">&rarr;</span>
            </a>
        </div>
    </div>

    <div class="flex-1 p-8 space-y-6 min-w-0">
        
        <div class="flex items-center justify-between border-b border-gray-200 pb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard <?= $role === 'admin' ? 'Admin' : 'User' ?></h1>
            </div>
            <div class="flex items-center space-x-2 bg-white px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 shadow-sm">
                <span>Halo, <?= sandi($_SESSION['nama']) ?></span>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
                <p class="text-2xl font-extrabold text-blue-600"><?= $total ?></p>
                <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mt-1">Total Pengaduan</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
                <p class="text-2xl font-extrabold text-amber-500"><?= $pending ?></p>
                <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mt-1">Diterima</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
                <p class="text-2xl font-extrabold text-indigo-600"><?= $proses ?></p>
                <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mt-1">Diproses</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
                <p class="text-2xl font-extrabold text-emerald-600"><?= $selesai ?></p>
                <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mt-1">Selesai</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <?php include $sub_page; ?>
        </div>

    </div>

</body>
</html>