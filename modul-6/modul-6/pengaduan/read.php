<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['user_id'])) { exit("Akses Ditolak"); }

$role = $_SESSION['role'];
$uid = $_SESSION['user_id'];

if (isset($_GET['view_id'])):
    $id_laporan = intval($_GET['view_id']);
    
    $query = "SELECT p.*, u.nama_lengkap, u.email FROM pengaduan p JOIN users u ON p.user_id = u.id WHERE p.id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_laporan);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$data || ($role !== 'admin' && intval($data['user_id']) !== intval($uid))) {
        echo "<script>window.location.href='dashboard.php?page=read';</script>";
        exit();
    }

    $status_classes = [
        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
        'diterima' => 'bg-blue-50 text-blue-700 border-blue-200',
        'diproses' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200'
    ];
    $cls = $status_classes[$data['status']] ?? 'bg-gray-100';
?>
<div class="space-y-4 max-w-2xl mx-auto">
    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
        <h2 class="text-base font-bold text-gray-900">Detail Pengaduan</h2>
        <a href="dashboard.php?page=read" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition duration-200">&larr; Kembali</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm">
        <div class="p-5 bg-gray-50/50 border-b border-gray-100 flex justify-between items-start">
            <div>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-2 py-0.5 rounded">Kategori: <?= $data['kategori'] ?></span>
                <h3 class="text-base font-bold text-gray-900 mt-2"><?= sandi($data['judul']) ?></h3>
            </div>
            <span class="px-2.5 py-1 text-[10px] font-bold rounded-full capitalize border <?= $cls ?>"><?= $data['status'] ?></span>
        </div>

        <div class="p-5 space-y-4 text-xs">
            <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg border border-gray-100">
                <div>
                    <span class="text-gray-400 font-semibold uppercase text-[9px]">Pelapor</span>
                    <p class="font-bold text-gray-800 mt-0.5"><?= sandi($data['nama_lengkap']) ?></p>
                    <p class="text-gray-500 text-[10px]"><?= sandi($data['email']) ?></p>
                </div>
                <div>
                    <span class="text-gray-400 font-semibold uppercase text-[9px]">Tanggal Pengaduan</span>
                    <p class="text-gray-700 font-bold mt-0.5"><?= date('d M Y, H:i \W\I\B', strtotime($data['created_at'])) ?></p>
                </div>
            </div>

            <div>
                <span class="text-gray-400 font-semibold uppercase tracking-wider text-[10px]">Deskripsi Laporan Pengaduan</span>
                <div class="text-gray-700 mt-1.5 leading-relaxed bg-white border border-gray-100 p-4 rounded-lg text-sm text-left whitespace-pre-wrap">
                    <?= sandi($data['isi_pengaduan']) ?>
                </div>
            </div>
        </div>

        <?php if ($role === 'admin'): ?>
            <div class="p-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                <a href="dashboard.php?page=update&id=<?= $data['id'] ?>" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-xs transition duration-200 shadow-sm">Ubah Status Laporan &rarr;</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php

else:
    if ($role === 'admin') {
        $sql = "SELECT p.*, u.nama_lengkap FROM pengaduan p JOIN users u ON p.user_id = u.id ORDER BY p.id DESC";
    } else {
        $sql = "SELECT p.*, u.nama_lengkap FROM pengaduan p JOIN users u ON p.user_id = u.id WHERE p.user_id = $uid ORDER BY p.id DESC";
    }
    $result = mysqli_query($koneksi, $sql);
?>
<div class="space-y-4">
    <h2 class="text-base font-bold text-gray-900">Daftar Pengaduan Terbaru</h2>

    <div class="overflow-x-auto border border-gray-100 rounded-xl">
        <table class="w-full text-left border-collapse text-xs bg-white">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 font-bold text-gray-600 uppercase tracking-wider">
                    <th class="p-4 w-12">No</th>
                    <th class="p-4">Judul Keluhan</th>
                    <?php if($role === 'admin'): ?><th class="p-4">Pelapor</th><?php endif; ?>
                    <th class="p-4">Status</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4 text-center w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700 font-medium">
                <?php 
                $no = 1;
                if(mysqli_num_rows($result) > 0):
                    while($row = mysqli_fetch_assoc($result)):
                        $badge = 'bg-gray-100 text-gray-600';
                        if($row['status'] == 'pending') $badge = 'bg-amber-50 text-amber-700 border-amber-200';
                        if($row['status'] == 'diterima') $badge = 'bg-blue-50 text-blue-700 border-blue-200';
                        if($row['status'] == 'diproses') $badge = 'bg-indigo-50 text-indigo-700 border-indigo-200';
                        if($row['status'] == 'selesai') $badge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                ?>
                <tr class="hover:bg-gray-50/50 transition duration-200">
                    <td class="p-4 text-gray-400 font-bold"><?= $no++ ?></td>
                    <td class="p-4 font-bold text-gray-900"><?= sandi($row['judul']) ?></td>
                    <?php if($role === 'admin'): ?><td class="p-4 text-gray-600"><?= sandi($row['nama_lengkap']) ?></td><?php endif; ?>
                    <td class="p-4"><span class="capitalize px-2 py-0.5 rounded-full text-[10px] font-bold border <?= $badge ?>"><?= $row['status'] ?></span></td>
                    <td class="p-4 text-gray-500"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td class="p-4 text-center space-x-3 text-[11px]">
                        <a href="dashboard.php?page=read&view_id=<?= $row['id'] ?>" class="text-blue-600 hover:text-blue-800 font-bold hover:underline transition duration-200">Lihat</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data pengaduan ini?')" class="text-red-500 hover:text-red-700 font-bold hover:underline transition duration-200">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-400 font-medium">Belum ada berkas data laporan pengaduan masuk.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>