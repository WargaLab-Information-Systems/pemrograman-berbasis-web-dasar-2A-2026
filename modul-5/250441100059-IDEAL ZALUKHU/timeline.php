<?php
$timeline = [
    ['tahun'=>'2025',
    'judul'=>'Tahun Masuk Kuliah',
    'detail'=>'Saya resmi menjadi mahasiswa Sistem Informasi di Universitas Trunojoyo Madura pada tahun 2025. Hari pertama kuliah saya belajar Algoritma & Pemrograman membuka mata bahwa coding bukan hanya mengetik, tapi berpikir secara logis dan sistematis.',
    'highlight'=>false],
    
    ['tahun'=>'2026',
    'judul'=>'Mulai Belajar HTML dan CSS',
    'detail'=>'Saya pertama kali belajar HTML dan CSS itu dengan menonton tutorial dari Youtube. project pertama saya itu membuat halaman web pertama yaitu profil diri sederhana dengan desain CSS sederhana.',
    'highlight'=>false],
    
    ['tahun'=>'2026',
    'judul'=>'Belajar JavaScript dan PHP Dasar',
    'detail'=>'Mulai memahami logika pemrograman lebih dalam. DOM manipulation dengan JavaScript dan form dinamis dengan PHP menjadi fondasi penting perjalanan ini.',
    'highlight'=>true],
    
    ['tahun'=>'2026',
    'judul'=>'Proyek Pertama Membuat Website Profil Desa',
    'detail'=>'Proyek pertama saya adalah membuat website profil desa sederhana menggunakan HTML dan Framework CSS yaitu Tailwind CSS.',
    'highlight'=>false],
    
    ['tahun'=>'2026',
    'judul'=>'Belajar Tailwind CSS',
    'detail'=>'Terjun ke ekosistem framework modern. Laravel mengajarkan pola MVC yang bersih, sementara Vue.js membuat antarmuka menjadi responsif dan hidup.',
    'highlight'=>true],
    
    ['tahun'=>'2026',
    'judul'=>'Aktif di GitHub',
    'detail'=>'Mulai membangun portofolio di GitHub, membuat repositori publik.',
    'highlight'=>false],
    
    ['tahun'=>'2025',
    'judul'=>'Magang dan Freelance Pertama',
    'detail'=>'Mendapat klien freelance pertama adalah pengalaman berharga bagi saya, karena pertama kali saya diminta untuk membuat website oleh klien. Klien meminta untuk membuat website portofolio sederhana.',
    'highlight'=>false],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Timeline Belajar</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  body { font-family: 'DM Sans', sans-serif; }
  html { scroll-behavior: smooth; }

  .timeline-card {
    cursor: pointer;
    user-select: none;
  }
  .timeline-card:active {
    background-color: #eaf6ed !important;
    box-shadow: 0 0 0 2px #bbf7d0;
  }
  .timeline-card.highlight:active {
    background: linear-gradient(135deg, #d4edda, #eaf6ed) !important;
    box-shadow: 0 0 0 2px #4ade80;
  }
</style>
</head>
<body class="bg-[#f6fbf7] text-[#1e3a2a] min-h-screen">

<nav class="bg-white border-b border-green-100 px-8 sticky top-0 z-50 shadow-lg">
  <div class="max-w-[760px] mx-auto flex items-center justify-between h-14">
    <div class="font-bold text-lg text-green-700">Developer | Profile</div>
    <div class="flex gap-2">
      <?php foreach ([['index.php','Profil'],['timeline.php','Timeline'],['blog.php','Blog']] as [$h,$l]): ?>
      <a href="<?= $h ?>" class="text-sm font-semibold text-green-500 px-3 py-1.5 no-underline">
        <?= $l ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</nav>

<div class="text-center px-8 pt-16 pb-20"
     style="background:linear-gradient(140deg,#166534 0%,#16a34a 55%,#34d068 100%)">
  <h1 class="font-extrabold text-white leading-tight" style="font-size:clamp(1.8rem,4vw,3rem)">
    Timeline Perjalanan<br>Belajar Coding
  </h1>
</div>

<div class="max-w-[760px] mx-auto px-6 pt-10 pb-20 flex flex-col gap-4">

  <?php foreach ($timeline as $item): ?>
  <?php $hl = $item['highlight']; ?>

  <div class="timeline-card <?= $hl ? 'highlight' : '' ?> rounded-2xl px-6 py-5 border shadow-sm
    <?= $hl ? 'border-green-200' : 'bg-white border-green-100' ?>"
    <?= $hl ? 'style="background:linear-gradient(135deg,#fff,#f4fbf6)"' : '' ?>>

    <div class="flex items-center gap-3 mb-2">
      <div class="flex-1 font-bold text-[#0f2415]"><?= htmlspecialchars($item['judul']) ?></div>

      <?php if ($hl): ?>
        <span class="text-[11px] font-bold text-white rounded-full px-3 py-0.5 tracking-wide"
              style="background:linear-gradient(135deg,#4ade80,#15803d)"><?= $item['tahun'] ?></span>
              
      <?php else: ?>
        <span class="text-[11px] font-semibold bg-[#f6fbf7] text-[#4d7a5c] border border-green-200 rounded-full px-3 py-0.5"><?= $item['tahun'] ?></span>
      <?php endif; ?>
    </div>

    <p class="text-sm leading-relaxed text-[#4d7a5c] m-0">
      <?= htmlspecialchars($item['detail']) ?>
    </p>

  </div>

  <?php endforeach; ?>

</div>

<footer class="text-center py-6 text-xs text-slate-400 border-t border-green-100 bg-white">
  &copy; 2026 Ideal Zalukhu &nbsp;·&nbsp; Developer 2026 &nbsp;·&nbsp; Sumatra
</footer>

</body>
</html>