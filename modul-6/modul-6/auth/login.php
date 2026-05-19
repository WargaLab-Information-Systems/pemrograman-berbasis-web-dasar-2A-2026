<?php
include '../config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard/dashboard.php");
    exit();
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $stmt = mysqli_prepare($koneksi, "SELECT id, nama_lengkap, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                header("Location: ../dashboard/dashboard.php");
                exit();
            }
        }
        $error = "Email atau Password salah!";
        mysqli_stmt_close($stmt);
    } else {
        $error = "Harap isi semua kolom input!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Pengaduan App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-400/50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl border border-gray-100 p-8 relative">
        <a href="../index.php" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl font-bold transition duration-200">&times;</a>

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-blue-600">Selamat Datang</h2>
            <p class="text-xs text-gray-400">Silakan masuk untuk melanjutkan</p>
        </div>

        <?php if($error): ?>
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-lg font-medium"><?= $error ?></div>
        <?php endif; ?>

        <form id="loginForm" action="login.php" method="POST" class="space-y-4" autocomplete="off">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Email</label>
                <input type="email" id="email" name="email" autocomplete="off" placeholder="Masukkan email" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Password</label>
                <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Masukkan password" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
            </div>
            <button type="submit" class="w-full py-3 bg-blue-600 text-white font-bold text-sm rounded-lg hover:bg-blue-700 shadow-md transition duration-200 active:scale-95">Masuk</button>
        </form>

        <p class="text-center text-xs text-gray-500 mt-6">Belum punya akun? <a href="register.php" class="text-blue-600 font-bold hover:underline">Daftar di sini</a></p>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>