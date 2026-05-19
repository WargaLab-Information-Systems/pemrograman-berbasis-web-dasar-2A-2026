<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin' || !isset($_GET['id'])) { exit("Akses Ditolak"); }

$id_laporan = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['proses_update'])) {
    $status_baru = $_POST['status_baru'];
    $up_stmt = mysqli_prepare($koneksi, "UPDATE pengaduan SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($up_stmt, "si", $status_baru, $id_laporan);
    mysqli_stmt_execute($up_stmt);
    mysqli_stmt_close($up_stmt);
    echo "<script>window.location.href='dashboard.php?page=read&view_id=".$id_laporan."';</script>";
    exit();
}

$query_edit = "SELECT judul FROM pengaduan WHERE id = ?";
$stmt_edit = mysqli_prepare($koneksi, $query_edit);
mysqli_stmt_bind_param($stmt_edit, "i", $id_laporan);
mysqli_stmt_execute($stmt_edit);
$res_edit = mysqli_stmt_get_result($stmt_edit);
$data_edit = mysqli_fetch_assoc($res_edit);
mysqli_stmt_close($stmt_edit);
?>
<div class="max-w-md mx-auto space-y-4">
    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
        <h2 class="text-base font-bold text-gray-900">Ubah Status Laporan (Berkas Terpisah)</h2>
        <a href="dashboard.php?page=read&view_id=<?= $id_laporan ?>" class="text-xs text-blue-600 font-bold hover:underline">&larr; Batal</a>
    </div>

    <form action="dashboard.php?page=update&id=<?= $id_laporan ?>" method="POST" class="bg-gray-50 p-6 rounded-xl border border-gray-200 space-y-4 text-xs">
        <input type="hidden" name="proses_update" value="1">
        <div>
            <span class="text-gray-400 font-medium">Judul Laporan:</span>
            <p class="text-sm font-bold text-gray-800 mt-0.5"><?= sandi($data_edit['judul']) ?></p>
        </div>
        <div>
            <label class="block font-bold text-gray-600 uppercase mb-1">Pilih Status Baru</label>
            <select name="status_baru" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 font-semibold">
                <option value="pending">Pending</option>
                <option value="diterima">Diterima</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-xs transition duration-200 shadow-sm w-full">Simpan Perubahan</button>
    </form>
</div>