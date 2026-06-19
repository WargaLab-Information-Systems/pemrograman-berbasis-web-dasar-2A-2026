<?php
function tampilkanData($label, $data) {
    return "<tr><td class='label-column'><strong>$label</strong></td><td>$data</td></tr>";
}

$show_result = false;
$pesan_skill = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['framework']) && !empty($_POST['cerita'])) { 
        $show_result = true;
        
        $framework_array = explode(",", $_POST['framework']);
        if (count($framework_array) > 2) {
            $pesan_skill = "Skill Anda cukup luas di bidang development!";
        }
    } else {
        echo "<script>alert('Semua input wajib diisi!');</script>";
    }
}
?>

<!DOCTYPE html>         
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <style>
        :root {
            --primary: #4a90e2;
            --secondary: #673ab7;
            --accent: #00d2ff;
            --bg: #f0f4f8;
            --text: #2c3e50;
        }

        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            line-height: 1.6; 
            background: var(--bg); 
            color: var(--text);
            margin: 0;
            padding: 40px 20px;
        }

        .container { 
            max-width: 850px; 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            margin: auto; 
        }

        /* Profile Header */
        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }

        h2 { 
            color: var(--secondary); 
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        h2::after, h2::before {
            content: "";
            height: 2px;
            width: 50px;
            background: linear-gradient(to right, transparent, var(--primary));
        }

        /* Table Styling */
        table { 
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0;
            margin-bottom: 30px; 
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e1e8ed;
        }

        th { 
            background: linear-gradient(135deg, var(--primary), var(--secondary)); 
            color: white; 
            padding: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        td { 
            padding: 15px; 
            border-bottom: 1px solid #e1e8ed; 
        }

        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f8fbff; }

        .label-column { width: 30%; background: #fcfcfc; color: #555; }

        /* Form Styling */
        form { 
            display: grid; 
            gap: 20px; 
            background: #fdfdfd; 
            padding: 30px; 
            border-radius: 15px; 
            border: 1px solid #eee;
        }

        label { font-weight: 600; color: #444; margin-bottom: -10px; }

        input[type="text"], textarea, select {
            padding: 12px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .checkbox-group, .radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            background: #fff;
            padding: 10px;
            border-radius: 8px;
        }

        /* Button Styling */
        .btn { 
            background: linear-gradient(135deg, var(--primary), var(--secondary)); 
            color: white; 
            padding: 15px; 
            border: none; 
            cursor: pointer; 
            border-radius: 8px; 
            font-size: 1rem;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(103, 58, 183, 0.3);
        }

        /* Result Box */
        .result-box { 
            margin-top: 40px; 
            border-radius: 15px;
            background: #f6fff9;
            border: 2px solid #2ecc71; 
            padding: 25px; 
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .nav-link {
            display: inline-block;
            margin-top: 30px;
            text-decoration: none;
            color: var(--primary);
            font-weight: bold;
            transition: color 0.3s;
        }

        .nav-link:hover { color: var(--secondary); }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-header">
            <h2>Profil Developer</h2>
        </div>

        <table>
            <thead>
                <tr><th>Data Pribadi</th><th>Informasi</th></tr>
            </thead>
            <tbody>
                <tr><td class="label-column"><strong>Nama</strong></td><td>Gerhant Steve Bhatara</td></tr>
                <tr><td class="label-column"><strong>ID Developer</strong></td><td>DEV-2026-001</td></tr>
                <tr><td class="label-column"><strong>Lahir</strong></td><td>Ponorogo, 04 Juli 2005</td></tr>
                <tr><td class="label-column"><strong>Email</strong></td><td>gerhantsteve.batara@gmail.com</td></tr>
                <tr><td class="label-column"><strong>WhatsApp</strong></td><td>082229858521</td></tr>
            </tbody>
        </table>

        <h2>Input Data Tambahan</h2>
        <form method="POST">
            <label>Framework/Tools (Pisahkan dengan koma):</label>
            <input type="text" name="framework" required placeholder="Contoh: Laravel, React, Tailwind">
            
            <label>Cerita Pengalaman:</label>
            <textarea name="cerita" rows="4" required placeholder="Ceritakan proyek yang pernah kamu buat..."></textarea>

            <label>Tools Penunjang:</label>
            <div class="checkbox-group">
                <label style="font-weight: normal;"><input type="checkbox" name="tools[]" value="VS Code"> VS Code</label>
                <label style="font-weight: normal;"><input type="checkbox" name="tools[]" value="GitHub"> GitHub</label>
                <label style="font-weight: normal;"><input type="checkbox" name="tools[]" value="Figma"> Figma</label>
            </div>

            <label>Minat Bidang:</label>
            <div class="radio-group">
                <label style="font-weight: normal;"><input type="radio" name="minat" value="Frontend" checked> Frontend</label>
                <label style="font-weight: normal;"><input type="radio" name="minat" value="Backend"> Backend</label>
                <label style="font-weight: normal;"><input type="radio" name="minat" value="Fullstack"> Fullstack</label>
            </div>

            <label>Tingkat Skill:</label>
            <select name="skill">
                <option value="Dasar">Dasar (Beginner)</option>
                <option value="Cukup">Cukup (Intermediate)</option>
                <option value="Profesional">Profesional (Expert)</option>
            </select>

            <button type="submit" class="btn">PROSES DATA & SIMPAN</button>
        </form>

        <?php if ($show_result): ?>
            <div class="result-box">
                <h3 style="color: #27ae60; margin-top: 0;">✅ Hasil Analisis Input:</h3>
                <table>
                    <?php 
                        echo tampilkanData("Frameworks", $_POST['framework']);
                        echo tampilkanData("Minat", $_POST['minat']);
                        echo tampilkanData("Tingkat Skill", $_POST['skill']);
                        if (!empty($_POST['tools'])) {
                            echo tampilkanData("Tools", implode(", ", $_POST['tools']));
                        }
                    ?>
                </table>
                <p><strong>Refleksi Pengalaman:</strong><br> <em>"<?php echo nl2br($_POST['cerita']); ?>"</em></p>
                <p style="font-size: 1.1rem; color: #2980b9; font-weight: bold;"><?php echo $pesan_skill; ?></p>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center;">
            <a href="timeline.php" class="nav-link">Lihat Perjalanan Belajar (Timeline) →</a>
        </div>
    </div>
</body>
</html>