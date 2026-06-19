<?php 
require_once 'config/koneksi.php';
include_once 'views/header.php'; 

$query = "SELECT * FROM hardware ORDER BY id DESC";
$result = $conn->query($query);
?>

<div class="flex flex-col sm:flex-row justify-between sm:items-center mb-6 gap-4">
    <div>
        <h2 class="text-2xl font-bold text-sky-400 tracking-tight">Gudang PC Hardware</h2>
        <p class="text-xs text-slate-400 mt-0.5">Manajemen inventori peripheral dan komponen komputer</p>
    </div>
    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="create.php" class="inline-flex items-center justify-center bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg shadow-lg shadow-sky-500/20 transition duration-200">
            <i class="fa-solid fa-circle-plus mr-2"></i> Tambah Komponen
        </a>
    <?php endif; ?>
</div>

<div class="bg-slate-800 border border-slate-700 rounded-xl shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-700/50 text-sky-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-700">
                    <th class="py-3.5 px-5">Nama Komponen</th>
                    <th class="py-3.5 px-5">Brand / Merk</th>
                    <th class="py-3.5 px-5">Kategori</th>
                    <th class="py-3.5 px-5">Jumlah Stok</th>
                    <th class="py-3.5 px-5">Harga Satuan</th>
                    <th class="py-3.5 px-5">Tanggal Masuk</th>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <th class="py-3.5 px-5 text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/60 text-sm text-slate-300">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <?php
                        $kat = $row['kategori'];
                        $badge = 'bg-slate-700 text-slate-300';
                        if ($kat == 'CPU') $badge = 'bg-red-500/10 text-red-400 border border-red-500/20';
                        elseif ($kat == 'GPU') $badge = 'bg-green-500/10 text-green-400 border border-green-500/20';
                        elseif ($kat == 'RAM') $badge = 'bg-purple-500/10 text-purple-400 border border-purple-500/20';
                        elseif ($kat == 'Storage') $badge = 'bg-amber-500/10 text-amber-400 border border-amber-500/20';
                        elseif ($kat == 'Motherboard') $badge = 'bg-pink-500/10 text-pink-400 border border-pink-500/20';
                        elseif ($kat == 'PSU') $badge = 'bg-slate-400/10 text-slate-400 border border-slate-400/20';
                    ?>
                    <tr class="hover:bg-slate-700/30 transition duration-150">
                        <td class="py-4 px-5 font-bold text-white"><?=enc($row['nama_komponen'])?></td>
                        <td class="py-4 px-5 text-slate-400"><?=enc($row['merk'])?></td>
                        <td class="py-4 px-5"><span class="px-2.5 py-1 text-xs font-medium rounded-md <?=$badge?>"><?=$kat?></span></td>
                        <td class="py-4 px-5">
                            <?php if($row['stok'] <= 3): ?>
                                <span class="text-red-400 font-bold text-xs bg-red-500/10 px-2 py-1 rounded border border-red-500/20 inline-flex items-center">
                                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?=enc($row['stok'])?> unit (Kritis)
                                </span>
                            <?php else: ?>
                                <span class="text-green-400 font-medium"><?=enc($row['stok'])?> unit</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-5 font-semibold text-sky-400">Rp <?=number_format($row['harga'], 0, ',', '.')?></td>
                        <td class="py-4 px-5 text-xs text-slate-400"><?=date('d M Y', strtotime($row['tanggal_masuk']))?></td>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <td class="py-4 px-5 text-center space-x-1">
                                <a href="update.php?id=<?=$row['id']?>" class="inline-flex items-center text-xs bg-amber-500/10 hover:bg-amber-500 text-amber-400 hover:text-slate-900 border border-amber-500/30 font-medium px-2.5 py-1.5 rounded transition">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                </a>
                                <a href="delete.php?id=<?=$row['id']?>" class="inline-flex items-center text-xs bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/30 font-medium px-2.5 py-1.5 rounded transition" onclick="return confirm('Hapus hardware ini?')">
                                    <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?=($_SESSION['role'] === 'admin') ? 7 : 6?>" class="text-center text-slate-500 py-10">
                            <i class="fa-solid fa-box-open text-3xl mb-3 block text-slate-600"></i>
                            Gudang masih kosong. Belum ada item hardware terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once 'views/footer.php'; ?>