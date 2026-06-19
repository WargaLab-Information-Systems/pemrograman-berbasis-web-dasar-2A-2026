<?php
require_once 'config/koneksi.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (!empty($username) && !empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashed_password, $role);

        if ($stmt->execute()) {
            $success = "Registrasi sukses! Silakan menuju halaman <a href='login.php' class='text-purple-400 font-bold underline'>Login</a>.";
        } else { $error = "Username sudah terdaftar."; }
        $stmt->close();
    } else { $error = "Semua kolom pendaftaran wajib diisi!"; }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | TECH-GUDANG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-950 text-slate-100 flex items-center justify-center min-h-screen p-4" style="font-family: 'Inter', sans-serif;">

<div class="w-full max-w-md">
    <div class="text-center mb-6">
        <h1 class="text-3xl font-black tracking-tight text-purple-400 flex items-center justify-center space-x-2">
            <i class="fa-solid fa-shield-halved"></i>
            <span>TECH<span class="text-white font-light">REGISTRY</span></span>
        </h1>
        <p class="text-xs text-slate-500 mt-1">Pendaftaran Autentikasi Pengguna</p>
    </div>

    <div class="bg-slate-800 border border-slate-700/80 rounded-2xl shadow-2xl p-6 md:p-8">
        <h3 class="text-xl font-bold text-white text-center mb-6">Create Account</h3>

        <?php if($error): ?> <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-lg text-xs mb-4"><i class="fa-solid fa-circle-xmark mr-2"></i><?=$error?></div> <?php endif; ?>
        <?php if($success): ?> <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-3 rounded-lg text-xs mb-4"><i class="fa-solid fa-circle-check mr-2"></i><?=$success?></div> <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Username</label>
                <input type="text" name="username" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-purple-500" placeholder="Minimal 4 karakter" required minlength="4">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Password</label>
                <input type="password" name="password" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-purple-500" placeholder="Minimal 6 karakter" required minlength="6">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Tingkat Otoritas (Role)</label>
                <select name="role" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-purple-500" required>
                    <option value="user">User (Hanya Baca)</option>
                    <option value="admin">Admin (Akses Modifikasi)</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-purple-500 hover:bg-purple-600 text-slate-950 font-bold text-sm py-2.5 rounded-lg shadow-lg shadow-purple-500/10 transition mt-6">
                Daftarkan Anggota <i class="fa-solid fa-user-plus ml-1"></i>
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-6">Sudah terdaftar? <a href="login.php" class="text-purple-400 font-semibold hover:underline">Masuk Aplikasi</a></p>
    </div>
</div>

</body>
</html>