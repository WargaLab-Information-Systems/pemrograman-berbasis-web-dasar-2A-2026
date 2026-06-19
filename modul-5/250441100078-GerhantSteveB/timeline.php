<?php
$timeline_data = [
    ["tahun" => 2023, "event" => "Masuk Kuliah Sistem Informasi", "icon" => "🎓"],
    ["tahun" => 2024, "event" => "Belajar Dasar HTML & CSS", "icon" => "🎨"],
    ["tahun" => 2025, "event" => "Mengenal PHP dan Database MySQL", "icon" => "🐘"],
    ["tahun" => 2026, "event" => "Proyek Web CRUD Pertama", "icon" => "💻"],
    ["tahun" => 2027, "event" => "Target Lulus & Kerja di Tech Company", "icon" => "🚀"]
];

function formatTahun($tahun) {
    if ($tahun == 2026) {
        return "<span class='year-badge active'>$tahun</span>";
    }
    return "<span class='year-badge'>$tahun</span>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timeline</title>
    <style>
        :root {
            --primary: #4a90e2;
            --secondary: #673ab7;
            --success: #2ecc71;
            --bg: #f8f9fa;
        }

        body { 
            font-family: 'Segoe UI', Roboto, sans-serif; 
            background: var(--bg); 
            margin: 0; 
            display: flex; 
            justify-content: center; 
            padding: 50px 20px; 
            color: #333;
        }

        .wrapper { max-width: 600px; width: 100%; }

        h2 { 
            text-align: center; 
            color: var(--secondary); 
            margin-bottom: 40px; 
            font-size: 2rem;
            letter-spacing: 1px;
        }

        /* Timeline Core Styling */
        .timeline { 
            position: relative; 
            padding: 0; 
            list-style: none; 
        }

        /* Garis Tengah Vertikal */
        .timeline::before { 
            content: ''; 
            position: absolute; 
            left: 20px; 
            top: 0; 
            bottom: 0; 
            width: 4px; 
            background: linear-gradient(to bottom, var(--primary), var(--secondary)); 
            border-radius: 2px;
        }

        .timeline-item { 
            margin-bottom: 40px; 
            position: relative; 
            padding-left: 60px; 
            transition: 0.3s;
        }

        /* Titik Indikator */
        .timeline-item::before { 
            content: ''; 
            position: absolute; 
            left: 13px; 
            top: 5px; 
            width: 18px; 
            height: 18px; 
            background: white; 
            border: 4px solid var(--primary); 
            border-radius: 50%; 
            z-index: 1;
            box-shadow: 0 0 10px rgba(74, 144, 226, 0.3);
        }

        /* Card Event */
        .event-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid #eee;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .event-card:hover {
            transform: translateX(10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-color: var(--primary);
        }

        .icon-box {
            font-size: 1.8rem;
            background: #f0f7ff;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        /* Badge Tahun */
        .year-badge {
            font-weight: bold;
            font-size: 0.9rem;
            background: #eee;
            padding: 3px 12px;
            border-radius: 20px;
            color: #666;
            margin-bottom: 8px;
            display: inline-block;
        }

        .year-badge.active {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            box-shadow: 0 3px 8px rgba(230, 126, 34, 0.4);
        }

        .event-text {
            font-size: 1.1rem;
            margin: 0;
            color: #2c3e50;
            font-weight: 500;
        }

        /* Navigasi */
        .nav-links { 
            margin-top: 50px; 
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn { 
            text-decoration: none; 
            background: white; 
            color: var(--secondary); 
            padding: 12px 25px; 
            border-radius: 10px; 
            font-size: 0.95em; 
            font-weight: bold;
            border: 2px solid var(--secondary);
            transition: 0.3s;
        }

        .btn:hover { 
            background: var(--secondary); 
            color: white; 
            box-shadow: 0 5px 15px rgba(103, 58, 183, 0.2);
        }

        .btn-primary {
            background: var(--secondary);
            color: white;
        }

        .btn-primary:hover {
            background: #512da8;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Perjalanan Coding Saya</h2>
        
        <ul class="timeline">
            <?php foreach ($timeline_data as $item): ?>
                <li class="timeline-item">
                    <?php echo formatTahun($item['tahun']); ?>
                    <div class="event-card">
                        <div class="icon-box">
                            <?php echo $item['icon']; ?>
                        </div>
                        <p class="event-text"><?php echo $item['event']; ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="nav-links">
            <a href="index.php" class="btn">← Profil</a>
            <a href="blog.php" class="btn btn-primary">Blog Developer →</a>
        </div>
    </div>
</body>
</html>