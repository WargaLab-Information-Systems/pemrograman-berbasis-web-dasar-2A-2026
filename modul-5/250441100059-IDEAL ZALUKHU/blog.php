<?php
$articles = [
    'html-pertama' => [
        'judul'      => 'Belajar HTML Pertama Kali',
        'tanggal'    => '10 Maret 2026',
        'preview'    => 'Pertama kali saya belajar HTML',
        'isi'        => 'Saya pertama kali belajar HTML itu dengan menonton sebuah tutorial di YouTube, yang saya tonton berulang kali. Pertama kali melihat tag <html>, <head>, dan <body> terasa gak paham sama sekali karena bahasanya itu asing di mata saya.',
        'gambar'     => 'img/uploads/belajar.jpg',
        'link'       => 'https://developer.mozilla.org/id/docs/Learn/HTML',
        'link_label' => 'MDN Web Docs — Panduan Belajar HTML',
    ],
    'error-pertama' => [
        'judul'      => 'Error Pertama kali',
        'tanggal'    => '10 Maret 2026',
        'preview'    => 'Satu titik koma yang hilang menghancurkan satu jam kerja',
        'isi'        => 'Saya pernah menghabiskan waktu lima jam hanya untuk mencari bug dan memperbaiki sintaks yang error, dari kesalahan tersebut saya belajar bahwa seorang programmer itu harus punya ketelitian dalam menulis sintaks dan menjadi seorang programmer itu tidaklah mudah',
        'gambar'     => 'img/uploads/error.png',
        'link'       => 'https://javascript.info/debugging-chrome',
        'link_label' => 'JavaScript.info — Panduan Debugging',
    ],
    'proyek-pertama' => [
        'judul'      => 'Proyek Pertama Saya',
        'tanggal'    => ' 28 Maret 2026',
        'preview'    => 'Membuat Website profil desa',
        'isi'        => 'Proyek pertama saya, yang pernah saya buat yaitu membuat website profil desa sederhana dan landing page menggunakan HTML dan CSS.',
        'gambar'     => 'img/uploads/belajar.jpg',
        'link'       => 'https://www.php.net/manual/id/getting-started.php',
        'link_label' => 'PHP Manual — Getting Started',
    ],
    'laravel-journey' => [
        'judul'      => 'Belajar framework',
        'tanggal'    => '01 April 2026',
        'preview'    => 'Belajar framework pertama kali',
        'isi'        => 'Setelah berbulan-bulan belajar HTML dan CSS dasar, saya juga mulai mencoba menggunakan framework CSS yaitu Tailwind CSS. Menurut saya menggunakan tailwind CSS lebih mudah karerna sintaks nya itu sudah dicostum, jadi lebih mudah untuk di aplikasikan di tag HTML tanpa menulis sintaks yang panjang. ',
        'gambar'     => 'img/uploads/belajar.jpg',
        'link'       => 'https://laravel.com/docs',
        'link_label' => 'Laravel Official Documentation',
    ],
    'freelance-journey' => [
        'judul'      => 'Pengalaman Freelance Pertama',
        'tanggal'    => '8 Juni 2025',
        'preview'    => 'Klien pertama, invoice pertama, dan pelajaran berharga tentang komunikasi...',
        'isi'        => 'Mendapat klien freelance pertama adalah pengalaman berharga bagi saya, karena pertama kali saya diminta untuk membuat website oleh klien. Klien meminta untuk membuat website portofolio sederhana.',
        'gambar'     => 'img/uploads/belajar.jpg',
        'link'       => 'https://upwork.com',
        'link_label' => 'Upwork — Platform Freelance Global',
    ],
];

$quotes = [
    ['text' => 'Kode yang bagus adalah kode yang bisa dipahami oleh developer lain, bukan hanya komputer.',
    'by' => 'Robert C. Martin'],
    ['text' => 'Setiap expert dulunya adalah seorang pemula. Jangan pernah takut untuk memulai.',
    'by' => 'Helen Hayes'],
    ['text' => 'Programming bukan tentang apa yang kamu tahu, tapi tentang apa yang bisa kamu cari tahu.',
    'by' => 'Chris Pine'],
    ['text' => 'Satu-satunya cara belajar programming yang baru adalah dengan menulis program.',
    'by' => 'Brian Kernighan'],
    ['text' => 'Pertama, selesaikan masalahnya. Lalu, baru tulis kodenya.',
    'by' => 'John Johnson'],
    ['text' => 'Bugs are not a problem to be dreaded; they are a teacher in disguise.',
    'by' => 'Unknown Dev'],
];
$rq = $quotes[array_rand($quotes)];

$slug    = $_GET['artikel'] ?? null;
$current = (isset($slug, $articles[$slug])) ? $articles[$slug] : null;

$slugs = array_keys($articles);
$ci    = $slug ? array_search($slug, $slugs) : false;
$prev  = ($ci !== false && $ci > 0) ? $slugs[$ci - 1] : null;
$next  = ($ci !== false && $ci < count($slugs) - 1) ? $slugs[$ci + 1] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blog Developer</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: {
        sans: ['"DM Sans"', 'sans-serif'],
      },
      colors: {
        'off':    '#f6fbf7',
        'light':  '#eaf6ed',
        'light2': '#d4edda',
        'g100':   '#bbf7d0',
        'g300':   '#4ade80',
        'g400':   '#22c55e',
        'g500':   '#16a34a',
        'g600':   '#15803d',
        'g700':   '#166534',
        'text-dark': '#0f2415',
        'body-c':    '#1e3a2a',
        'muted':     '#4d7a5c',
        'borderc':   '#c9e8d0',
        'borderl':   '#dff2e3',
      },
      boxShadow: {
        'sm-g':  '0 2px 10px rgba(22,101,52,.07)',
        'md-g':  '0 8px 32px rgba(22,101,52,.12)',
        'btn':   '0 4px 16px rgba(22,101,52,.22)',
        'ring-g':'0 0 0 2px rgba(74,222,128,.2)',
      },
      gridTemplateColumns: {
        'blog': '320px 1fr',
      },
    }
  }
}
</script>
<style>

.hero-pattern::before{
  content:'';position:absolute;inset:0;
  background-image:radial-gradient(circle,rgba(255,255,255,.06) 1px,transparent 1px);
  background-size:28px 28px;pointer-events:none;
}

.sidebar-title::after{
  content:'';flex:1;height:1px;background:#c9e8d0;
}

.art-card.is-active{
  border-color:#22c55e;
  background:linear-gradient(135deg,#fff,#f4fbf6);
  box-shadow:0 0 0 2px rgba(74,222,128,.2),0 8px 32px rgba(22,101,52,.12);
}

@media(max-width:768px){
  .page-grid{grid-template-columns:1fr}
  .main-col{border-top:1px solid #c9e8d0;padding-top:2rem;border-left:none!important;padding-left:0!important}
}
</style>
</head>
<body class="bg-off text-body-c font-sans min-h-screen" style="background:#f6fbf7;color:#1e3a2a">

<nav class="bg-white border-b border-borderl px-8 sticky top-0 z-[100] shadow-sm-g">
  <div class="max-w-[1140px] mx-auto flex items-center justify-between h-[58px]">

    <div class="font-bold text-lg flex items-center gap-[.45rem] text-green-700">
      Developer | Profile
    </div>

    <div class="flex gap-[.3rem]">
      <?php foreach ([['index.php','Profil'],['timeline.php','Timeline'],['blog.php','Blog']] as [$href,$label]): ?>
      <a href="<?= $href ?>"
         class="text-sm font-semibold text-green-500 px-3 py-1.5">
        <?= $label ?>
      </a>
      <?php endforeach; ?>
    </div>

  </div>
</nav>

<div class="hero-pattern relative overflow-hidden text-center px-8 pt-16 pb-20"
     style="background:linear-gradient(140deg,#166534 0%,#16a34a 55%,#34d068 100%)">
  <h1 class="font-extrabold text-white leading-[1.12] mb-[.6rem]"
      style="font-size:clamp(1.8rem,3.5vw,2.7rem)">
    Blog Reflektif<br>Developer
  </h1>
</div>

<div class="page-grid max-w-[1140px] mx-auto px-6 pt-10 pb-20 grid gap-8 items-start"
     style="grid-template-columns:320px 1fr">

  <aside>
    <div class="sidebar-title flex items-center gap-2 text-[.78rem] font-bold uppercase tracking-[.1em] mb-4"
         style="color:#4d7a5c">Artikel</div>

    <div class="flex flex-col gap-[.6rem] mb-[1.8rem]">
      <?php foreach ($articles as $s => $art): ?>
      <a href="?artikel=<?= urlencode($s) ?>#detail"
        class="art-card block no-underline bg-white border border-borderl rounded-[14px] px-[1.1rem] py-4
        <?= $slug === $s ? 'is-active' : '' ?>">
        <div class="text-[.72rem] mb-[.3rem]" style="color:#4d7a5c"><?= htmlspecialchars($art['tanggal']) ?></div>
        <div class="font-bold text-[.88rem] leading-[1.3] mb-[.3rem]" style="color:#0f2415"><?= htmlspecialchars($art['judul']) ?></div>
        <div class="text-[.77rem] leading-[1.5]" style="color:#4d7a5c"><?= htmlspecialchars(mb_substr($art['preview'], 0, 60)) ?>...</div>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="sidebar-title flex items-center gap-2 text-[.78rem] font-bold uppercase tracking-[.1em] mb-4 mt-2"
         style="color:#4d7a5c">Kutipan Hari Ini</div>

    <div class="bg-white border border-borderl rounded-[14px] px-[1.2rem] py-[1.1rem] mb-6">
      <div class="text-[.72rem] font-semibold uppercase tracking-[.08em] mb-[.6rem]" style="color:#15803d">Motivasi</div>
      <div class="italic text-[.88rem] leading-[1.7] mb-[.4rem]" style="color:#1e3a2a">
        "<?= htmlspecialchars($rq['text']) ?>"
      </div>
      <div class="text-[.75rem] font-medium" style="color:#4d7a5c">— <?= htmlspecialchars($rq['by']) ?></div>
    </div>

  </aside>

  <main class="main-col border-l border-borderc pl-[2.2rem]" id="detail">

    <?php if ($current): ?>
    <div>

      <div class="inline-block bg-light text-[.72rem] font-semibold px-[.65rem] py-[.2rem] rounded-full border border-g100 tracking-[.06em] mb-[.8rem]"
           style="color:#15803d">artikel</div>

      <h1 class="font-extrabold leading-[1.2] mb-[.5rem]"
          style="font-size:clamp(1.3rem,2.5vw,1.9rem);color:#0f2415">
        <?= htmlspecialchars($current['judul']) ?>
      </h1>

      <div class="text-[.78rem] mb-[1.6rem]" style="color:#4d7a5c">
        <?= htmlspecialchars($current['tanggal']) ?>
      </div>

      <div class="rounded-[14px] overflow-hidden border border-borderl bg-light h-[190px] w-[400px] flex items-center justify-center mb-[1.6rem] shadow-sm-g">
        <img src="<?= htmlspecialchars($current['gambar']) ?>"
             alt="<?= htmlspecialchars($current['judul']) ?>"
             class="w-full block object-cover max-h-[250px] opacity-90"
             onerror="this.parentElement.innerHTML='<div class=\'w-full min-h-[190px] flex flex-col items-center justify-center gap-2 text-[.82rem]\' style=\'color:#4d7a5c\'><p><?= addslashes(htmlspecialchars($current['judul'])) ?></p></div>'">
      </div>

      <p class="text-base leading-[1.9] mb-[1.8rem]" style="color:#1e3a2a">
        <?= nl2br(htmlspecialchars($current['isi'])) ?>
      </p>

      <a href="<?= htmlspecialchars($current['link']) ?>"
         target="_blank" rel="noopener"
         class="inline-flex items-center gap-[.4rem] no-underline bg-light border-[1.5px] border-g100 rounded-[9px]
                px-[1.1rem] py-[.65rem] text-[.82rem] font-semibold mb-[1.8rem]"
         style="color:#166534">
        <?= htmlspecialchars($current['link_label']) ?>
      </a>

      <div class="grid grid-cols-2 gap-[.8rem] pt-6 border-t border-borderl">

        <?php if ($prev): ?>
        <a href="?artikel=<?= urlencode($prev) ?>#detail"
           class="no-underline bg-white border border-borderl rounded-[14px] px-[1.1rem] py-[.9rem]">
          <div class="text-[.72rem] mb-[.3rem]" style="color:#4d7a5c">Sebelumnya</div>
          <div class="text-[.85rem] font-bold leading-[1.3]" style="color:#0f2415"><?= htmlspecialchars($articles[$prev]['judul']) ?></div>
        </a>
        <?php else: ?><div></div><?php endif; ?>

        <?php if ($next): ?>
        <a href="?artikel=<?= urlencode($next) ?>#detail"
           class="no-underline bg-white border border-borderl rounded-[14px] px-[1.1rem] py-[.9rem] text-right">
          <div class="text-[.72rem] mb-[.3rem]" style="color:#4d7a5c">Selanjutnya</div>
          <div class="text-[.85rem] font-bold leading-[1.3]" style="color:#0f2415"><?= htmlspecialchars($articles[$next]['judul']) ?></div>
        </a>
        <?php else: ?><div></div><?php endif; ?>

      </div>
    </div>

    <?php else: ?>
  
    <div class="flex flex-col items-center justify-center min-h-[420px] text-center" style="color:#4d7a5c">
      <div class="text-[4rem] opacity-[.35] mb-4">📖</div>
      <div class="text-[1.15rem] font-bold mb-2" style="color:#0f2415">Pilih artikel untuk dibaca</div>
      <div class="text-[.82rem] leading-[1.7]">Klik salah satu judul di sebelah kiri<br>untuk menampilkan isi artikel di sini</div>
    </div>
    <?php endif; ?>

  </main>

</div>

<footer class="text-center py-7 text-xs text-slate-500 border-t border-green-100 bg-white mt-6">
    &copy; 2026 Ideal Zalukhu &nbsp;·&nbsp; Developer 2026 &nbsp;·&nbsp; Sumatra
</footer>

</body>
</html>