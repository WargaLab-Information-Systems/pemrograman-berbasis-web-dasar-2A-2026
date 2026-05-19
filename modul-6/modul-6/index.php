<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased min-h-screen flex flex-col justify-between">

    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <span class="text-xl font-bold text-blue-600">Pengaduan App</span>
            <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-600">
                <a href="#" class="hover:text-blue-600 transition duration-200">Beranda</a>
                <a href="#tentang" class="hover:text-blue-600 transition duration-200">Tentang</a>
                <a href="#kontak" class="hover:text-blue-600 transition duration-200">Kontak</a>
            </div>
            <div class="flex items-center space-x-3">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard/dashboard.php" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm transition duration-200">Dashboard</a>
                <?php else: ?>
                    <a href="auth/login.php" class="px-5 py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 font-medium text-sm transition duration-200">Masuk</a>
                    <a href="auth/register.php" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm transition duration-200">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 my-16 grid md:grid-cols-2 gap-12 items-center flex-grow">
        <div class="space-y-6">
            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold uppercase tracking-wider">Sistem Pengaduan Online</span>
            <h1 class="text-5xl font-extrabold tracking-tight text-gray-900 leading-tight">
                Pengaduan Anda,<br><span class="text-blue-600">Perubahan untuk Kita</span>
            </h1>
            <p class="text-gray-500 text-base leading-relaxed max-w-xl">
                Sampaikan keluhan, saran, atau masukan Anda dengan mudah, cepat, dan transparan. Kami siap mendengar dan menindaklanjuti setiap laporan Anda.
            </p>
            <div class="flex items-center space-x-4 pt-2">
                <a href="dashboard/dashboard.php?page=create" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-lg hover:bg-blue-700 transition duration-200 transform hover:-translate-y-0.5">Buat Pengaduan</a>
                <a href="dashboard/dashboard.php" class="px-6 py-3 bg-white text-gray-700 font-semibold rounded-lg border border-gray-200 hover:bg-gray-50 transition duration-200 shadow-sm">Lihat Pengaduan</a>
            </div>
        </div>
        <div class="flex justify-center">
            <div class="w-full max-w-md h-80 rounded-2xl overflow-hidden shadow-xl border border-gray-100 bg-white">
                <img src="assets/img/icon1.png" alt="Ilustrasi Pengaduan App" class="w-full h-full object-cover">
            </div>
        </div>
    </main>

    <section id="tentang" class="bg-white py-16 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-gray-900">Tentang Sistem Pengaduan</h2>
            <p class="text-gray-500 mt-2 max-w-xl mx-auto text-sm">Sistem ini dibuat untuk memudahkan Anda menyampaikan pengaduan secara online dan memastikan setiap laporan ditindaklanjuti.</p>
            <div class="grid md:grid-cols-4 gap-6 mt-12">
                <div class="p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition duration-200">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-bold shadow-md">✓</div>
                    <h3 class="font-bold text-gray-900 text-base">Mudah</h3>
                    <p class="text-xs text-gray-500 mt-2">Proses pengaduan yang sederhana dan dapat dilakukan kapan saja.</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition duration-200">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-bold shadow-md">👁</div>
                    <h3 class="font-bold text-gray-900 text-base">Transparan</h3>
                    <p class="text-xs text-gray-500 mt-2">Pantau status pengaduan Anda secara real-time dengan informasi jelas.</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition duration-200">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-bold shadow-md">⚡</div>
                    <h3 class="font-bold text-gray-900 text-base">Respons Cepat</h3>
                    <p class="text-xs text-gray-500 mt-2">Setiap pengaduan akan ditindaklanjuti oleh tim secepat mungkin.</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition duration-200">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-bold shadow-md">👥</div>
                    <h3 class="font-bold text-gray-900 text-base">Untuk Semua</h3>
                    <p class="text-xs text-gray-500 mt-2">Sistem ini dapat digunakan oleh seluruh masyarakat tanpa terkecuali.</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="kontak" class="bg-blue-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-8 text-sm">
            <div class="space-y-3">
                <h3 class="text-white font-bold text-lg">Pengaduan App</h3>
                <p class="text-xs text-gray-400">Sistem pengaduan online untuk membangun lingkungan yang lebih baik melalui partisipasi masyarakat.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Menu</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#" class="hover:text-white transition duration-200">Beranda</a></li>
                    <li><a href="#tentang" class="hover:text-white transition duration-200">Tentang</a></li>
                    <li><a href="#kontak" class="hover:text-white transition duration-200">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Tautan Cepat</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="dashboard/dashboard.php?page=create" class="hover:text-white transition duration-200">Buat Pengaduan</a></li>
                    <li><a href="dashboard/dashboard.php" class="hover:text-white transition duration-200">Lihat Pengaduan</a></li>
                    <li><a href="auth/login.php" class="hover:text-white transition duration-200">Masuk</a></li>
                    <li><a href="auth/register.php" class="hover:text-white transition duration-200">Daftar</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Kontak</h4>
                <p class="text-xs text-gray-400">Jl. Contoh No. 123, Kota Anda, Indonesia<br>Telp: (021) 1234 5678<br>Email: info@pengaduanapp.id</p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-8 pt-6 border-t border-blue-800 text-center text-xs text-gray-400">
            &copy; 2026 Pengaduan App. Semua hak dilindungi.
        </div>
    </footer>

</body>
</html>