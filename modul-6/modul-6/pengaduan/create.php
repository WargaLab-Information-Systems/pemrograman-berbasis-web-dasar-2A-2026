<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['user_id'])) { exit("Akses Ditolak"); }

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST['judul']);
    $kategori = $_POST['kategori'];
    $isi = trim($_POST['isi_pengaduan']);
    $uid = $_SESSION['user_id'];

    if (!empty($judul) && !empty($kategori) && !empty($isi)) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO pengaduan (user_id, judul, isi_pengaduan, kategori) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $uid, $judul, $isi, $kategori);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>window.location.href='dashboard.php?page=read';</script>";
            exit();
        } else {
            $msg = "Gagal memproses pengajuan aduan baru.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $msg = "Harap isi seluruh formulir secara lengkap!";
    }
}
?>
<div class="max-w-xl mx-auto space-y-4">
    <div>
        <h2 class="text-base font-bold text-gray-900">Buat Pengaduan</h2>
        <p class="text-xs text-gray-400">Silakan isi keluhan Anda secara mendetail di bawah ini.</p>
    </div>

    <?php if($msg): ?>
        <div class="p-3 bg-red-50 border border-red-200 text-red-600 text-xs font-medium rounded-lg"><?= $msg ?></div>
    <?php endif; ?>

    <form action="dashboard.php?page=create" method="POST" class="space-y-4 text-xs">
        <div>
            <label class="block font-bold text-gray-600 uppercase mb-1">Judul Keluhan</label>
            <input type="text" name="judul" required placeholder="Masukkan judul pengaduan" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
        </div>
        <div>
            <label class="block font-bold text-gray-600 uppercase mb-1">Kategori</label>
            <select name="kategori" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200">
                <option value="fasilitas">Fasilitas</option>
                <option value="akademik">Akademik</option>
                <option value="sistem">Sistem</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>
        <div>
            <label class="block font-bold text-gray-600 uppercase mb-1">Isi Pengaduan</label>
            <textarea name="isi_pengaduan" rows="5" required placeholder="Jelaskan pengaduan Anda secara detail..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none focus:border-blue-500 focus:bg-white transition duration-200 leading-relaxed"></textarea>
        </div>
        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-xs transition duration-200 shadow-sm">Kirim Pengaduan</button>
        </div>
    </form>
</div>