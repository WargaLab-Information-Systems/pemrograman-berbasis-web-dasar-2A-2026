<?php
function prosesFrameworks(string $raw): array {
    return array_values(array_filter(array_map('trim', explode(',', $raw))));
}

function sanitize(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}

$errors = [];
$output = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawFW      = $_POST['frameworks']  ?? '';
    $pengalaman = $_POST['pengalaman']  ?? '';
    $tools      = $_POST['tools']       ?? [];
    $minat      = $_POST['minat']       ?? '';
    $skillLevel = $_POST['skill_level'] ?? '';

    if (!trim($rawFW))      $errors[] = 'Framework/Tools wajib diisi.';
    if (!trim($pengalaman)) $errors[] = 'Cerita pengalaman wajib diisi.';
    if (!$minat)            $errors[] = 'Minat bidang wajib dipilih.';
    if (!$skillLevel)       $errors[] = 'Tingkat skill wajib dipilih.';

    if (!$errors) {
        $fw = prosesFrameworks($rawFW);
        $output = [
            'frameworks'  => $fw,
            'pengalaman'  => sanitize($pengalaman),
            'tools'       => array_map('sanitize', $tools),
            'minat'       => sanitize($minat),
            'skill_level' => sanitize($skillLevel),
            'skill_msg'   => count($fw) > 2
                ? '<div class="flex items-center gap-3 mt-4 px-5 py-3 rounded-xl border border-green-300 bg-green-50 text-green-800 font-bold text-sm"><span>🚀</span><span>Skill Anda cukup luas di bidang development!</span></div>'
                : '',
        ];
    }
}

$profil = [
    'Nama'             => 'Ideal Zalukhu',
    'ID Developer'     => 'Developer',
    'Kota / Tgl Lahir' => 'Dahana, 19 Januari 2004',
    'Email'            => 'zalukhuideal@gmail.com',
    'No. WhatsApp'     => '+62 822-7236-5377',
];
$sv = $_POST['skill_level'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Developer</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    html { scroll-behavior: smooth; }

</style>
</head>
<body class="bg-white min-h-screen text-green-900 font-sans">

<nav class="bg-white border-b border-green-100 px-8 sticky top-0 z-50 shadow-sm">
    <div class="max-w-3xl mx-auto flex items-center justify-between h-14">
        <div class="font-bold text-lg text-green-700">Developer | Profile</div>
        <div class="flex gap-2">
            <?php foreach ([['index.php','Profil'],['timeline.php','Timeline'],['blog.php','Blog']] as [$h,$l]): ?>
            <a href="<?= $h ?>" class="text-sm font-semibold text-green-500 px-3 py-1.5"><?= $l ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</nav>

<div class="relative overflow-hidden bg-gradient-to-br from-green-800 via-green-600 to-green-400 py-20 text-center">
    <h1 class="relative text-4xl md:text-5xl font-bold text-white leading-tight">
        Profil Interaktif<br>Developer Pemula
    </h1>
</div>

<div class="max-w-3xl mx-auto px-6 py-10 pb-20 space-y-6">

    <div class="bg-white border border-green-100 rounded-2xl p-8 shadow-sm">
        <p class="font-bold text-green-700 mb-5">Biodata Developer</p>
        <table class="w-full border-collapse">
            <?php foreach ($profil as $k => $v): ?>
            <tr class="border-b border-green-50 last:border-0">
                <td class="py-3 px-2 text-sm text-slate-500 w-2/5"><?= $k ?></td>
                <td class="py-3 px-2 font-semibold text-green-900"><?= htmlspecialchars($v) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="bg-white border border-green-100 rounded-2xl p-8 shadow-sm">
        <p class="font-bold text-green-700 mb-5">Form Isian Skill</p>

        <?php if ($errors): ?>
        <div class="bg-red-50 border border-red-300 rounded-xl px-5 py-4 mb-5">
            <?php foreach ($errors as $e): ?>
            <p class="text-red-600 text-sm">⚠ <?= $e ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="#output" class="grid gap-5">

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-slate-600" for="fw">Framework / Tools yang Dikuasai</label>
                <input type="text" id="fw" name="frameworks"
                    placeholder="Contoh: Tailwind CSS, Bootstrap, Laravel..."
                    value="<?= htmlspecialchars($_POST['frameworks'] ?? '') ?>"
                    class="border-2 border-green-200 rounded-xl text-sm px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200">
                <span class="text-xs text-slate-500">Pisahkan dengan koma (,)</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-slate-600" for="pengalaman">Cerita Pengalaman</label>
                <textarea id="pengalaman" name="pengalaman" rows="4"
                    placeholder="Ceritakan pengalaman seru kamu membangun sesuatu..."
                    class="border-2 border-green-200 rounded-xl text-sm px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 resize-y"><?= htmlspecialchars($_POST['pengalaman'] ?? '') ?></textarea>
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold text-slate-600">Tools Penunjang</label>
                <div class="flex flex-wrap gap-2">
                <?php foreach (['VS Code','GitHub','Figma','Postman','Docker','Notion','Linux Terminal','TablePlus'] as $t): ?>
                <label class="flex items-center gap-2 border-2 border-green-200 rounded-xl px-4 py-2 cursor-pointer text-sm font-medium text-green-800 select-none">
                    <input type="checkbox" name="tools[]" value="<?= $t ?>" <?= in_array($t, $_POST['tools'] ?? []) ? 'checked' : '' ?> class="accent-green-600">
                    <?= $t ?>
                </label>
                <?php endforeach; ?>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold text-slate-600">Minat Bidang</label>
                <div class="flex flex-wrap gap-2">
                <?php foreach (['Frontend','Backend','Fullstack'] as $m): ?>
                <label class="flex items-center gap-2 border-2 border-green-200 rounded-xl px-4 py-2 cursor-pointer text-sm font-medium text-green-800 select-none">
                    <input type="radio" name="minat" value="<?= $m ?>" <?= ($sv === $m || ($_POST['minat'] ?? '') === $m) ? 'checked' : '' ?> class="accent-green-600">
                    <?= $m ?>
                </label>
                <?php endforeach; ?>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-slate-600" for="sl">Tingkat Skill Coding</label>
                <select id="sl" name="skill_level"
                    class="border-2 border-green-200 rounded-xl text-sm px-4 py-3 outline-none  ">
                    <option value="">Pilih Tingkat Skill</option>
                    <?php foreach (['Dasar','Cukup','Profesional'] as $l): ?>
                    <option value="<?= $l ?>" <?= $sv === $l ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <button type="submit"
                    class="bg-green-600 text-white font-bold text-sm px-8 py-3.5 rounded-xl border-none">
                    Tampilkan Data
                </button>
            </div>

        </form>
    </div>

    <?php if ($output): ?>
    <div id="output">
        <div class="bg-white border-2 border-green-200 rounded-2xl p-8 shadow-sm">
            <p class="font-bold text-green-700 mb-4">Hasil Input</p>
            <?= $output['skill_msg'] ?>

            <table class="w-full border-collapse mt-5">
        
                <tbody>
                    <tr class="border-b border-green-50">
                        <td class="px-4 py-3 text-sm font-semibold text-green-600">Frameworks / Tools</td>
                        <td class="px-4 py-3 text-sm">
                            <?php foreach ($output['frameworks'] as $f): ?>
                            <span class="inline-block text-green-600 border border-green-200 text-xs font-semibold px-3 py-0.5 m-0.5"><?= htmlspecialchars($f) ?></span>
                            <?php endforeach; ?>
                            
                        </td>
                    </tr>
                    <tr class="border-b border-green-50">
                        <td class="px-4 py-3 text-sm font-semibold text-green-600">Tools Penunjang</td>
                        <td class="px-4 py-3 text-sm">
                            <?php if ($output['tools']): ?>
                                <?php foreach ($output['tools'] as $t): ?>
                                <span class="inline-block text-green-600 border border-green-200 text-xs font-semibold px-3 py-0.5 m-0.5"><?= $t ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-green-400">tidak dipilih</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr class="border-b border-green-50">
                        <td class="px-4 py-3 text-sm font-semibold text-green-600">Minat Bidang</td>
                        <td class="px-4 py-3 text-sm text-green-600"><?= $output['minat'] ?></td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 text-sm font-semibold text-green-600">Tingkat Skill</td>
                        <td class="px-4 py-3 text-sm text-green-600"><?= $output['skill_level'] ?></td>
                    </tr>
                </tbody>
            </table>

            <hr class="border-green-100 my-6">
            <p class="font-bold text-green-700 mb-3">Cerita Pengalaman</p>
            <div class="bg-green-50 border-green-400 px-6 py-4 text-sm leading-relaxed text-green-800 italic">
                <?= nl2br($output['pengalaman']) ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<footer class="text-center py-7 text-xs text-slate-400 border-t border-green-100 bg-white">
    &copy; 2026 Ideal Zalukhu &nbsp;·&nbsp; Developer 2026 &nbsp;·&nbsp; Sumatra
</footer>

</body>
</html>