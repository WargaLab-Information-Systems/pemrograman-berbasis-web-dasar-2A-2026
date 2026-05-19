<?php
include '../config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard/dashboard.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if (!empty($nama) && !empty($email) && !empty($password)) {
        if ($password !== $konfirmasi) {
            $error = "Konfirmasi password tidak cocok!";
        } else {
            $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ?");
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) > 0) {
                $error = "Email sudah terdaftar, gunakan email lain!";
            } else {
                mysqli_stmt_close($stmt);
                
                $pass_hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt_insert = mysqli_prepare($koneksi, "INSERT INTO users (nama_lengkap, email, password, role) VALUES (?, ?, ?, 'user')");
                mysqli_stmt_bind_param($stmt_insert, "sss", $nama, $email, $pass_hash);
                
                if (mysqli_stmt_execute($stmt_insert)) {
                    $success = "Akun berhasil dibuat! Silakan masuk.";
                } else {
                    $error = "Terjadi kesalahan pendaftaran.";
                }
                mysqli_stmt_close($stmt_insert);
            }
        }
    } else {
        $error = "Semua bidang wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pengaduan App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-400/50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl border border-gray-100 p-8 relative">
        <a href="../index.php" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl font-bold transition duration-200">&times;</a>

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-blue-600">Selamat Datang</h2>
            <p class="text-xs text-gray-400">Silakan daftar untuk membuat akun</p>
        </div>

        <?php if($error): ?>
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-lg font-medium"><?= $error ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-600 text-xs p-3 rounded-lg font-medium"><?= $success ?></div>
        <?php endif; ?>

        <form id="registerForm" action="register.php" method="POST" class="space-y-3" autocomplete="off">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" autocomplete="off" placeholder="Masukkan nama lengkap" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Email</label>
                <input type="email" id="email" name="email" autocomplete="off" placeholder="Masukkan email" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Password</label>
                <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Buat password" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Konfirmasi Password</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" autocomplete="new-password" placeholder="Konfirmasi password" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
            <button type="submit" class="w-full py-3 bg-blue-600 text-white font-bold text-sm rounded-lg hover:bg-blue-700 shadow-md transition duration-200 mt-2">Daftar</button>
        </form>

        <p class="text-center text-xs text-gray-500 mt-6">Sudah punya akun? <a href="login.php" class="text-blue-600 font-bold hover:underline">Masuk di sini</a></p>
    </div>

</body>
</html>