<?php
$artikel = [
    1 => [
        "judul" => "Belajar HTML Pertama Kali",
        "tgl" => "12 Oktober 2024",
        "isi" => "Awalnya bingung dengan tag-tag yang banyak, tapi setelah mencoba membuat struktur sederhana, saya mulai tertarik dengan web development.",
        "img" => "html3.png",
        "kategori" => "Frontend"
    ],
    2 => [
        "judul" => "Error Pertama di PHP",
        "tgl" => "05 Februari 2025",
        "isi" => "Lupa tanda titik koma (;) membuat saya pusing selama satu jam. Pengalaman ini mengajarkan saya untuk lebih teliti dalam debugging.",
        "img" => "php3.png",
        "kategori" => "Backend"
    ],
    3 => [
        "judul" => "Eksplorasi Basis Data SQL",
        "tgl" => "04 Mei 2026",
        "isi" => "Minggu ini saya belajar tentang Query Join. Ternyata menghubungkan antar tabel di database itu seperti menyusun puzzle, sangat memuaskan saat data yang dicari berhasil tampil!",
        "img" => "sql3.png",
        "kategori" => "Database"
    ]
];

$quotes = [
    "Coding adalah seni memecahkan masalah.",
    "Jangan takut error, takutlah jika tidak mencoba.",
    "Bisa karena terbiasa, hebat karena terus belajar.",
    "Satu baris kode hari ini adalah investasi masa depan."
];
$random_quote = $quotes[array_rand($quotes)];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Blog</title>
    <style>
        :root {
            --primary: #4a90e2;
            --secondary: #673ab7;
            --bg: #f0f4f8;
            --text: #2c3e50;
        }

        body { 
            font-family: 'Segoe UI', Roboto, sans-serif; 
            background: var(--bg); 
            margin: 0; 
            display: flex; 
            min-height: 100vh;
        }
        
        /* Sidebar Styling */
        .sidebar { 
            width: 25%; 
            background: #2c3e50; 
            color: white; 
            padding: 40px 20px; 
            box-shadow: 4px 0 15px rgba(0,0,0,0.1); 
            position: sticky; 
            top: 0; 
            height: 100vh;
            box-sizing: border-box;
        }

        .sidebar h3 { 
            font-size: 1.4rem;
            margin-bottom: 30px;
            text-align: center;
            letter-spacing: 1px;
            background: linear-gradient(to right, var(--primary), #a29bfe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            border-bottom: 1px solid #3e4f5f;
            padding-bottom: 15px;
        }

        .sidebar a { 
            color: #bdc3c7; 
            text-decoration: none; 
            display: block; 
            margin-bottom: 12px; 
            padding: 12px 15px; 
            border-radius: 10px; 
            transition: all 0.3s; 
            font-size: 0.95rem;
        }

        .sidebar a:hover { 
            background: rgba(255,255,255,0.05); 
            color: var(--primary); 
            transform: translateX(8px); 
        }

        .sidebar a.active { 
            background: linear-gradient(135deg, var(--primary), var(--secondary)); 
            color: white; 
            box-shadow: 0 4px 12px rgba(103, 58, 183, 0.3);
        }

        /* Content Styling */
        .content { 
            width: 75%; 
            padding: 60px; 
            box-sizing: border-box;
        }

        .quote-box { 
            background: white; 
            border-left: 5px solid var(--primary); 
            padding: 25px; 
            font-style: italic; 
            border-radius: 0 15px 15px 0; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
            margin-bottom: 40px; 
            color: #555;
            font-size: 1.1rem;
        }
        
        .article-card { 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .badge { 
            background: linear-gradient(135deg, var(--primary), var(--secondary)); 
            color: white; 
            padding: 6px 16px; 
            border-radius: 20px; 
            font-size: 11px; 
            text-transform: uppercase; 
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 15px; 
            display: inline-block; 
        }
        
        h2 { color: var(--text); margin-top: 10px; font-size: 2rem; }
        small { color: #95a5a6; display: block; margin-bottom: 25px; font-weight: 500; }
        
        .img-container {
            overflow: hidden;
            border-radius: 15px;
            margin: 25px 0;
            border: 1px solid #f0f0f0;
        }

        img { 
            width: 100%; 
            height: auto; 
            display: block;
            transition: transform 0.5s; 
        }

        img:hover { transform: scale(1.05); }

        .article-text { 
            font-size: 1.15rem; 
            line-height: 1.8; 
            color: #4a5568; 
            margin-bottom: 30px;
        }

        .btn-ref { 
            display: inline-block; 
            background: linear-gradient(135deg, var(--primary), var(--secondary)); 
            color: white; 
            text-decoration: none; 
            padding: 14px 28px; 
            border-radius: 12px; 
            font-size: 15px; 
            font-weight: bold;
            transition: 0.3s; 
            box-shadow: 0 4px 15px rgba(103, 58, 183, 0.2);
        }

        .btn-ref:hover { 
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(103, 58, 183, 0.4);
        }

        .nav-footer { 
            margin-top: 50px; 
            border-top: 2px solid #e1e8ed; 
            padding-top: 25px; 
            text-align: center;
        }

        .nav-footer a { 
            color: var(--primary); 
            text-decoration: none; 
            font-weight: bold; 
            margin: 0 10px;
            transition: 0.3s;
        }

        .nav-footer a:hover { color: var(--secondary); }

        /* Welcome Screen */
        .welcome-screen {
            text-align: center;
            margin-top: 100px;
        }
        .welcome-screen h1 { color: var(--secondary); font-size: 2.5rem; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>📂 ARSIP BLOG</h3>
        <?php foreach ($artikel as $id => $data): ?>
            <?php $activeClass = (isset($_GET['id']) && $_GET['id'] == $id) ? 'active' : ''; ?>
            <a href="blog.php?id=<?php echo $id; ?>" class="<?php echo $activeClass; ?>">
                • <?php echo $data['judul']; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="content">
        <div class="quote-box">
            "<?php echo $random_quote; ?>"
        </div>

        <?php if (isset($_GET['id']) && isset($artikel[$_GET['id']])): 
            $selected = $artikel[$_GET['id']];
        ?>
            <div class="article-card">
                <span class="badge"><?php echo $selected['kategori']; ?></span>
                <h2><?php echo $selected['judul']; ?></h2>
                <small>📅 Diposting pada: <?php echo $selected['tgl']; ?></small>
                
                <div class="img-container">
                    <img src="img/<?php echo $selected['img']; ?>" alt="Ilustrasi Belajar">
                </div>
                
                <p class="article-text">
                    <?php echo $selected['isi']; ?>
                </p>
                
                <a href="https://w3schools.com" target="_blank" class="btn-ref">Baca Dokumentasi Lengkap &rarr;</a>
            </div>
        <?php else: ?>
            <div class="welcome-screen">
                <h1>Halo, Gerhant Steve!</h1>
                <p style="color: #7f8c8d; font-size: 1.2rem;">Pilih salah satu arsip di sidebar untuk membaca pengalaman coding saya.</p>
                <img src="https://cdn-icons-png.flaticon.com/512/2014/2014382.png" style="width: 150px; opacity: 0.3; margin-top: 20px;">
            </div>
        <?php endif; ?>

        <div class="nav-footer">
            <a href="timeline.php">← Kembali ke Timeline</a>
            <span style="color: #ccc;">|</span>
            <a href="index.php">Ke Profil Utama</a>
        </div>
    </div>
</body>
</html>