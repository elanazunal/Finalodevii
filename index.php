<?php
require_once "config.php";

$msg = "";

$selectedDate = $_GET["date"] ?? date("Y-m-d");
$selectedService = $_GET["service"] ?? "";

$hours = [
    "09:00:00", "10:00:00", "11:00:00", "12:00:00", "13:00:00",
    "14:00:00", "15:00:00", "16:00:00", "17:00:00", "18:00:00"
];

$fullSlots = [];

if ($selectedDate && $selectedService) {
    $stmt = $pdo->prepare("
        SELECT appointment_time 
        FROM appointments 
        WHERE appointment_date = ? 
        AND service = ?
    ");
    $stmt->execute([$selectedDate, $selectedService]);
    $fullSlots = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $service = $_POST["service"];
    $date = $_POST["date"];
    $time = $_POST["time"];

    $today = date("Y-m-d");

    if ($date < $today) {
        $msg = "❌ Geçmiş tarihe randevu alınamaz.";
    } elseif (date("w", strtotime($date)) == 0) {
        $msg = "❌ Pazar günü kapalıyız.";
    } else {
        $check = $pdo->prepare("
            SELECT id FROM appointments 
            WHERE appointment_date = ? 
            AND appointment_time = ? 
            AND service = ?
        ");
        $check->execute([$date, $time, $service]);

        if ($check->fetch()) {
            $msg = "❌ Bu işlem için seçilen saat dolu.";
        } else {
            try {
                $insert = $pdo->prepare("
                    INSERT INTO appointments
                    (full_name, phone, service, appointment_date, appointment_time, status)
                    VALUES (?, ?, ?, ?, ?, 'Bekliyor')
                ");
                $insert->execute([$name, $phone, $service, $date, $time]);
                $msg = "success";
            } catch (PDOException $e) {
                $msg = "❌ Bu işlem için seçilen saat dolu.";
            }
        }
    }
}

$services = [
    "Saç Tasarım",
    "Makyaj",
    "Cilt Bakımı",
    "Kaş & Kirpik",
    "Epilasyon",
    "Tırnak"
];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LİYUZA Güzellik Merkezi</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="navbar">
    <div class="logo">
        <div class="logo-icon">L</div>
        <div>
            <strong>LİYUZA</strong>
            <span>Güzellik Merkezi</span>
        </div>
    </div>

    <nav>
        <a href="#galeri">Galeri</a>
        <a href="#yorumlar">Yorumlar</a>
        <a href="#randevu">Randevu</a>
        <a href="#konum">Konum</a>
        <a href="admin-login.php">Admin</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <span class="badge">Premium Beauty Studio</span>
        <h1>LİYUZA</h1>
        <p>Güzelliğin zarif, modern ve profesyonel hali.</p>
        <a href="#randevu" class="main-btn">Randevu Al</a>
    </div>
</section>

<section id="galeri" class="section fade">
    <div class="gallery-header">
        <h2>Galeri</h2>
        <p>LİYUZA Güzellik Merkezi çalışmalarımız</p>
    </div>

    <div class="instagram-gallery">

        <div class="photo-card">
            <img src="assets/img/3.jpg" alt="Saç Tasarım">
            <div class="overlay">
                <h3>Saç Tasarım</h3>
                <p>Modern kesim ve profesyonel bakım</p>
            </div>
        </div>

        <div class="photo-card">
            <img src="assets/img/4.jpg" alt="Makyaj">
            <div class="overlay">
                <h3>Makyaj</h3>
                <p>Özel günlere profesyonel dokunuş</p>
            </div>
        </div>

        <div class="photo-card">
            <img src="assets/img/6.jpg" alt="Cilt Bakımı">
            <div class="overlay">
                <h3>Cilt Bakımı</h3>
                <p>Canlandırıcı bakım uygulamaları</p>
            </div>
        </div>

        <div class="photo-card">
            <img src="assets/img/9.jpg" alt="Kaş ve Kirpik">
            <div class="overlay">
                <h3>Kaş & Kirpik</h3>
                <p>Doğal ve belirgin görünüm</p>
            </div>
        </div>

        <div class="photo-card">
            <img src="assets/img/7.jpg" alt="Epilasyon">
            <div class="overlay">
                <h3>Epilasyon</h3>
                <p>Konforlu ve profesyonel hizmet</p>
            </div>
        </div>

        <div class="photo-card">
            <img src="assets/img/2.jpg" alt="Tırnak">
            <div class="overlay">
                <h3>Tırnak</h3>
                <p>Şık, temiz ve zarif tasarımlar</p>
            </div>
        </div>

    </div>
</section>

<section class="wide-photo fade">
    <div>
        <h2>LİYUZA Dokunuşu</h2>
        <p>Modern güzellik merkezi deneyimini profesyonel hizmetle birleştiriyoruz.</p>
    </div>
</section>

<section id="yorumlar" class="comments-section fade">
    <h2>Müşteri Yorumları</h2>

    <div class="comments-slider">
        <div class="comment-track">

            <div class="comment-card">
                <p>“İlk defa geldiğim bir salondu ama sonuç inanılmaz güzeldi.”</p>
                <span>— Elif K.</span>
            </div>

            <div class="comment-card">
                <p>“Ortam çok kaliteli ve çalışanlar aşırı ilgiliydi.”</p>
                <span>— Zeynep T.</span>
            </div>

            <div class="comment-card">
                <p>“Randevu sistemi çok pratik, beklemeden işlemimi yaptırdım.”</p>
                <span>— Melisa A.</span>
            </div>

            <div class="comment-card">
                <p>“Kesinlikle tekrar geleceğim. Çok memnun kaldım.”</p>
                <span>— Dilan Y.</span>
            </div>

            <div class="comment-card">
                <p>“İlk defa geldiğim bir salondu ama sonuç inanılmaz güzeldi.”</p>
                <span>— Elif K.</span>
            </div>

            <div class="comment-card">
                <p>“Ortam çok kaliteli ve çalışanlar aşırı ilgiliydi.”</p>
                <span>— Zeynep T.</span>
            </div>

        </div>
    </div>
</section>

<section id="randevu" class="section fade">
    <h2>Randevu Oluştur</h2>
    <p class="section-desc">09:00 - 18:00 arası saatlik randevu alınabilir. Pazar günleri kapalıdır.</p>

    <div class="appointment-box">

        <?php if ($msg == "success"): ?>
            <div class="success-popup" id="successPopup">
                <div class="success-box">
                    <div class="success-icon">✓</div>
                    <h3>Randevu Oluşturuldu</h3>
                    <p>Randevunuz başarıyla oluşturuldu.</p>
                    <button type="button" onclick="closePopup()">Tamam</button>
                </div>
            </div>
        <?php elseif ($msg): ?>
            <div class="message"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" id="nameInput" placeholder="Ad Soyad" required>
            <input type="tel" name="phone" id="phoneInput" placeholder="Telefon +90" required>

            <select name="service" id="serviceInput" required onchange="updateSlots()">
                <option value="">İşlem Seçiniz</option>

                <?php foreach ($services as $serviceOption): ?>
                    <option 
                        value="<?= htmlspecialchars($serviceOption) ?>"
                        <?= $selectedService == $serviceOption ? "selected" : "" ?>
                    >
                        <?= htmlspecialchars($serviceOption) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input 
                type="date" 
                name="date" 
                id="dateInput"
                value="<?= htmlspecialchars($selectedDate) ?>"
                onchange="updateSlots()"
                required
            >

            <select name="time" required>
                <option value="">Saat Seçiniz</option>

                <?php foreach ($hours as $h): ?>
                    <?php if ($selectedService != "" && in_array($h, $fullSlots)): ?>
                        <option disabled>❌ <?= $h ?> - DOLU</option>
                    <?php else: ?>
                        <option value="<?= $h ?>">✅ <?= $h ?> - BOŞ</option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>

            <button type="submit">Randevu Oluştur</button>
        </form>
    </div>
</section>

<section id="konum" class="map-section fade">
    <h2>Konumumuz</h2>
    <p class="section-desc">LİYUZA Güzellik Merkezi konum bilgisi</p>

    <div class="map-box">
        <iframe
            src="https://www.google.com/maps?q=Istanbul&output=embed"
            width="100%"
            height="420"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
        </iframe>
    </div>
</section>

<footer class="footer">
    <div class="socials">
        <a href="https://instagram.com/liyuzabeauty" target="_blank">📸</a>
        <a href="https://tiktok.com" target="_blank">🎵</a>
        <a href="https://wa.me/905000000000" target="_blank">💬</a>
    </div>

    <p>© 2026 LİYUZA Güzellik Merkezi</p>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
