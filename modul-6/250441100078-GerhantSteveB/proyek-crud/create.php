<?php
require_once 'config/koneksi.php';
include_once 'views/header.php';

if ($_SESSION['role'] !== 'admin') {
    echo "<div class='bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl text-sm mb-6'><i class='fa-solid fa-circle-xmark mr-2'></i>Akses Ditolak! Anda bukan Admin.</div>";
    include_once 'views/footer.php';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_komponen = trim($_POST['nama_komponen']);
    $merk          = trim($_POST['merk']);
    $kategori      = $_POST['kategori'];
    $stok          = intval($_POST['stok']);
    $harga         = intval($_POST['harga']);
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $user_id       = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO hardware (nama_komponen, merk, kategori, stok, harga, tanggal_masuk, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiisi", $nama_komponen, $merk, $kategori, $stok, $harga, $tanggal_masuk, $user_id);

    if ($stmt->execute()) {
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<div class='bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl text-sm mb-4'>Gagal menyimpan komponen.</div>";
    }
    $stmt->close();
}
?>

<div class="max-w-xl mx-auto bg-slate-800 border border-slate-700 rounded-xl shadow-xl overflow-hidden">
    <div class="border-b border-slate-700 bg-slate-800/50 px-6 py-4">
        <h5 class="text-base font-bold text-sky-400 flex items-center"><i class="fa-solid fa-square-plus mr-2"></i> Tambah Komponen Gudang</h5>
    </div>
    <div class="p-6">
        <form action="" method="POST" id="techForm" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Nama Komponen / Hardware</label>
                <input type="text" name="nama_komponen" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-500" placeholder="Contoh: Core i7-7700 K" required>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Brand / Merk</label>
                    <input type="text" name="merk" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-500" placeholder="Intel, ASUS, dll." required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="kategori" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-500" required>
                        <option value="">-- Pilih --</option>
                        <option value="CPU">CPU</option>
                        <option value="GPU">GPU</option>
                        <option value="RAM">RAM</option>
                        <option value="Storage">Storage</option>
                        <option value="Motherboard">Motherboard</option>
                        <option value="PSU">PSU</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Jumlah Stok</label>
                    <input type="number" name="stok" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-500" min="0" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Harga Satuan (Rp)</label>
                    <input type="number" name="harga" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-500" min="1000" required>
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Tanggal Masuk Gudang</label>
                <input type="date" name="tanggal_masuk" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-500" value="<?=date('Y-m-d')?>" required>
            </div>
            
            <div class="flex justify-between items-center pt-4 border-t border-slate-700/60">
                <a href="index.php" class="text-xs font-medium text-slate-400 hover:text-white px-4 py-2 border border-slate-700 rounded-lg transition"><i class="fa-solid fa-arrow-left mr-1"></i> Kembali</a>
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold text-xs px-5 py-2.5 rounded-lg shadow transition">Simpan ke Gudang</button>
            </div>
        </form>
    </div>
</div>

<script>
// Validasi Sederhana Browser via HTML5 Constraint
document.getElementById('techForm').addEventListener('submit', function (e) {
    if (!this.checkValidity()) {
        e.preventDefault();
        alert('Harap isi seluruh formulir dengan benar!');
    }
});
</script>
<?php include_once 'views/footer.php'; ?>