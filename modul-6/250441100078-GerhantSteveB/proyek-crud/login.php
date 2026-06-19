<?php
session_start();
require_once 'config/koneksi.php';
$error = '';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            header("Location: index.php");
            exit();
        } else { $error = "Password salah."; }
    } else { $error = "Username tidak terdaftar."; }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TECH-GUDANG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-950 text-slate-100 flex items-center justify-center min-h-screen p-4" style="font-family: 'Inter', sans-serif;">

<div class="w-full max-w-md">
    <div class="text-center mb-6">
        <h1 class="text-3xl font-black tracking-tight text-sky-400 flex items-center justify-center space-x-2">
            <i class="fa-solid fa-microchip"></i>
            <span>TECH<span class="text-white font-light">GUDANG</span></span>
        </h1>
        <p class="text-xs text-slate-500 mt-1">Sistem Inventori Peripherals & Komponen</p>
    </div>

    <div class="bg-slate-800 border border-slate-700/80 rounded-2xl shadow-2xl p-6 md:p-8">
        <h3 class="text-xl font-bold text-white text-center mb-6">Sign In</h3>

        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-lg text-xs flex items-center mb-4">
                <i class="fa-solid fa-circle-exclamation mr-2"></i> <?=$error?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="username" class="w-full bg-slate-900 border border-slate-700 rounded-lg pl-10 pr-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-500" placeholder="Masukkan username" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" class="w-full bg-slate-900 border border-slate-700 rounded-lg pl-10 pr-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-500" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-slate-950 font-bold text-sm py-2.5 rounded-lg shadow-lg shadow-sky-500/10 transition mt-6">
                Masuk Sistem <i class="fa-solid fa-right-to-bracket ml-1"></i>
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-6">Belum punya akun? <a href="register.php" class="text-sky-400 font-semibold hover:underline">Registrasi Akun</a></p>
    </div>
</div>

</body>
</html>