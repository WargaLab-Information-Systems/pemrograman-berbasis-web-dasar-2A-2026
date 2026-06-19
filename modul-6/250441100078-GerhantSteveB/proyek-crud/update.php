<?php
require_once 'config/koneksi.php';
include_once 'views/header.php';

if ($_SESSION['role'] !== 'admin') {
    echo "<div class='bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl text-sm mb-6'>Akses Ilegal!</div>";
    include_once 'views/footer.php';
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT * FROM hardware WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<div class='bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl text-sm mb-6'>Item tidak ditemukan.</div>";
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

    $stmt = $conn->prepare("UPDATE hardware SET nama_komponen=?, merk=?, kategori=?, stok=?, harga=?, tanggal_masuk=? WHERE id=?");
    $stmt->bind_param("sssiisi", $nama_komponen, $merk, $kategori, $stok, $harga, $tanggal_masuk, $id);

    if ($stmt->execute()) {
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<div class='bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl text-sm mb-4'>Gagal memperbarui data.</div>";
    }
    $stmt->close();
}
?>

<div class="max-w-xl mx-auto bg-slate-800 border border-slate-700 rounded-xl shadow-xl overflow-hidden">
    <div class="border-b border-slate-700 bg-slate-800/50 px-6 py-4">
        <h5 class="text-base font-bold text-amber-400 flex items-center"><i class="fa-solid fa-pen-to-square mr-2"></i> Edit Spesifikasi Hardware</h5>
    </div>
    <div class="p-6">
        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Nama Komponen / Hardware</label>
                <input type="text" name="nama_komponen" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500" value="<?=enc($data['nama_komponen'])?>" required>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Brand / Merk</label>
                    <input type="text" name="merk" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500" value="<?=enc($data['merk'])?>" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="kategori" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500" required>
                        <option value="CPU" <?= $data['kategori'] == 'CPU' ? 'selected' : '' ?>>CPU</option>
                        <option value="GPU" <?= $data['kategori'] == 'GPU' ? 'selected' : '' ?>>GPU</option>
                        <option value="RAM" <?= $data['kategori'] == 'RAM' ? 'selected' : '' ?>>RAM</option>
                        <option value="Storage" <?= $data['kategori'] == 'Storage' ? 'selected' : '' ?>>Storage</option>
                        <option value="Motherboard" <?= $data['kategori'] == 'Motherboard' ? 'selected' : '' ?>>Motherboard</option>
                        <option value="PSU" <?= $data['kategori'] == 'PSU' ? 'selected' : '' ?>>PSU</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Jumlah Stok</label>
                    <input type="number" name="stok" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500" min="0" value="<?=enc($data['stok'])?>" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Harga Satuan (Rp)</label>
                    <input type="number" name="harga" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500" min="1000" value="<?=enc($data['harga'])?>" required>
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500" value="<?=enc($data['tanggal_masuk'])?>" required>
            </div>
            
            <div class="flex justify-between items-center pt-4 border-t border-slate-700/60">
                <a href="index.php" class="text-xs font-medium text-slate-400 hover:text-white px-4 py-2 border border-slate-700 rounded-lg transition">Batal</a>
                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs px-5 py-2.5 rounded-lg shadow transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<?php include_once 'views/footer.php'; ?>