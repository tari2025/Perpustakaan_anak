<?php
include 'koneksi.php';

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil data kategori
$result = mysqli_query($conn, "SELECT * FROM categories");

// Cek query berhasil
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wonderland Kids Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Comic Sans MS', 'Comic Neue', cursive;
            min-height: 100vh;
        }
        .header {
            background: rgba(255,255,255,0.95);
            border-radius: 0 0 40px 40px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        .header h1 { color: #FF6B6B; font-size: 2rem; }
        .kategori-card {
            background: white;
            border-radius: 30px;
            padding: 30px 15px;
            text-align: center;
            transition: 0.3s;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .kategori-card:hover {
            transform: scale(1.05) translateY(-10px);
        }
        .kategori-icon { font-size: 4rem; display: block; }
        .btn-besar { padding: 12px 25px; border-radius: 50px; margin: 5px; }
    </style>
</head>
<body>

<div class="header">
    <h1>📚 Wonderland Kids Library</h1>
    <p>Perpustakaan Digital Ramah Anak | Baca & Dengar Cerita Seru!</p>
    <div>
        <a href="index.php" class="btn btn-warning btn-besar">🏠 Home</a>
        <a href="reward.php" class="btn btn-success btn-besar">⭐ Reward</a>
    </div>
</div>

<div class="container">
    <h2 class="text-center text-white mb-4">📖 Pilih Kategori Buku</h2>
    
    <div class="row g-4">
        <?php 
        $icons = ['🐻', '👸', '🚀', '📖', '🔢', '🎨', '⭐', '🎮'];
        $i = 0;
        
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) { 
        ?>
        <div class="col-6 col-md-3">
            <a href="buku.php?kategori=<?php echo $row['id_category']; ?>" class="text-decoration-none">
                <div class="kategori-card">
                    <span class="kategori-icon"><?php echo $icons[$i % count($icons)]; ?></span>
                    <h3><?php echo htmlspecialchars($row['nama_category']); ?></h3>
                    <small class="text-muted">👆 Klik untuk lihat buku</small>
                </div>
            </a>
        </div>
        <?php 
            $i++; 
            } 
        } else { 
        ?>
        <div class="col-12 text-center">
            <div class="alert alert-warning">
                <h4>⚠️ Belum ada kategori buku</h4>
                <p>Silahkan buat database terlebih dahulu di phpMyAdmin.</p>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script>
// Suara selamat datang
if ('speechSynthesis' in window) {
    setTimeout(() => {
        const msg = new SpeechSynthesisUtterance('Halo! Selamat datang di Wonderland Kids Library. Yuk pilih buku seru!');
        msg.lang = 'id-ID';
        msg.rate = 0.9;
        window.speechSynthesis.speak(msg);
    }, 500);
}
</script>

</body>
</html>