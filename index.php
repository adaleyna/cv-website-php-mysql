<?php
// Veritabanı Bağlantı Ayarları
$host = 'localhost';
$db   = 'cv_db';
$user = 'root'; 
$pass = '';     
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

// Verileri Çekme Sorguları
$info = $pdo->query("SELECT * FROM general_info LIMIT 1")->fetch();
// İstenilen özel sorgu:
$jobs = $pdo->query("SELECT * FROM jobs ORDER BY id DESC")->fetchAll();
$education = $pdo->query("SELECT * FROM education ORDER BY id DESC")->fetchAll();
$skills = $pdo->query("SELECT * FROM skills")->fetchAll();
$hobbies = $pdo->query("SELECT * FROM hobbies")->fetchAll();
$certificates = $pdo->query("SELECT * FROM certificates ORDER BY year DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($info['full_name']) ?> - Özgeçmiş</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; color: #333; line-height: 1.6; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        h2 { color: #3498db; margin-top: 30px; font-size: 1.2em; }
        .contact-info { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 30px; font-weight: bold; color: #555; }
        .section-item { margin-bottom: 15px; }
        .section-item h3 { margin: 0 0 5px 0; color: #2c3e50; font-size: 1.1em; }
        .section-item span { color: #7f8c8d; font-size: 0.9em; }
        ul { padding-left: 20px; }
        li { margin-bottom: 8px; }
    </style>
</head>
<body>

<div class="container">
    <!-- Genel Bilgiler -->
    <header>
        <h1><?= htmlspecialchars($info['full_name']) ?></h1>
        <div class="contact-info">
            <div>📍 <?= htmlspecialchars($info['city']) ?></div>
            <div>✉️ <?= htmlspecialchars($info['email']) ?></div>
            <div>📞 <?= htmlspecialchars($info['phone']) ?></div>
        </div>
    </header>

    <!-- Eğitim Bilgileri -->
    <section>
        <h2>Eğitim Bilgileri</h2>
        <?php foreach ($education as $edu): ?>
            <div class="section-item">
                <h3><?= htmlspecialchars($edu['institution']) ?></h3>
                <div><?= htmlspecialchars($edu['department']) ?> <span>(<?= htmlspecialchars($edu['years']) ?>)</span></div>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- İş Bilgileri -->
    <section>
        <h2>İş ve Deneyim Bilgileri</h2>
        <?php foreach ($jobs as $job): ?>
            <div class="section-item">
                <h3><?= htmlspecialchars($job['title']) ?></h3>
                <div><?= htmlspecialchars($job['company']) ?> <span>(<?= htmlspecialchars($job['years']) ?>)</span></div>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- Bilgisayar Bilgisi -->
    <section>
        <h2>Bilgisayar Bilgisi & Yetenekler</h2>
        <ul>
            <?php foreach ($skills as $skill): ?>
                <li><?= htmlspecialchars($skill['skill_name']) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Sertifikalar -->
    <section>
        <h2>Sertifikalar</h2>
        <ul>
            <?php foreach ($certificates as $cert): ?>
                <li><?= htmlspecialchars($cert['cert_name']) ?> <span>(<?= htmlspecialchars($cert['year']) ?>)</span></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Hobiler -->
    <section>
        <h2>Hobiler</h2>
        <ul>
            <?php foreach ($hobbies as $hobby): ?>
                <li><?= htmlspecialchars($hobby['hobby_name']) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

</body>
</html>