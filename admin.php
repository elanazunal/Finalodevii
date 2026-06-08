<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["user"] ?? "";
    $pass = $_POST["pass"] ?? "";

    if ($user === "admin" && $pass === "admin") {
        $_SESSION["admin"] = "yes";
    } else {
        header("Location: admin-login.php?error=1");
        exit;
    }
}

if (!isset($_SESSION["admin"]) || $_SESSION["admin"] !== "yes") {
    header("Location: admin-login.php");
    exit;
}

if (isset($_GET["deleteall"])) {
    $pdo->query("DELETE FROM appointments");
    header("Location: admin.php");
    exit;
}

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $delete = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
    $delete->execute([$id]);
    header("Location: admin.php");
    exit;
}

if (isset($_GET["approve"])) {
    $id = $_GET["approve"];
    $update = $pdo->prepare("UPDATE appointments SET status='Onaylandı' WHERE id=?");
    $update->execute([$id]);
    header("Location: admin.php");
    exit;
}

if (isset($_GET["cancel"])) {
    $id = $_GET["cancel"];
    $update = $pdo->prepare("UPDATE appointments SET status='İptal' WHERE id=?");
    $update->execute([$id]);
    header("Location: admin.php");
    exit;
}

$appointments = $pdo->query("
    SELECT * FROM appointments 
    ORDER BY appointment_date ASC, appointment_time ASC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LİYUZA Admin Panel</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="admin-body">

<div class="admin-header">
    <h1>LİYUZA Admin Panel</h1>

    <div class="admin-actions">
        <a 
            class="delete-all"
            href="admin.php?deleteall=1"
            onclick="return confirm('Tüm randevular silinsin mi?')"
        >
            Tümünü Sil
        </a>

        <a href="logout.php">Çıkış</a>
    </div>
</div>

<div class="panel">

    <div class="top-info">
        <div class="info-card">
            <h3>Toplam Randevu</h3>
            <p><?= count($appointments) ?></p>
        </div>

        <div class="info-card">
            <h3>Bugünün Tarihi</h3>
            <p><?= date("d.m.Y") ?></p>
        </div>

        <div class="info-card">
            <h3>Çalışma Saati</h3>
            <p>09:00 - 18:00</p>
        </div>
    </div>

    <?php if(count($appointments) == 0): ?>

        <div class="empty">
            Henüz randevu bulunmuyor.
        </div>

    <?php else: ?>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>Ad Soyad</th>
                    <th>Telefon</th>
                    <th>İşlem Türü</th>
                    <th>Tarih</th>
                    <th>Saat</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>

                <?php foreach($appointments as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r["full_name"]) ?></td>
                        <td><?= htmlspecialchars($r["phone"]) ?></td>
                        <td><?= htmlspecialchars($r["service"]) ?></td>
                        <td><?= htmlspecialchars($r["appointment_date"]) ?></td>
                        <td><?= htmlspecialchars($r["appointment_time"]) ?></td>

                        <td>
                            <?php if($r["status"] == "Bekliyor"): ?>
                                <span class="status waiting">Bekliyor</span>
                            <?php elseif($r["status"] == "Onaylandı"): ?>
                                <span class="status approved">Onaylandı</span>
                            <?php else: ?>
                                <span class="status cancelled">İptal</span>
                            <?php endif; ?>
                        </td>

                        <td class="action-buttons">
                            <a class="delete" href="admin.php?delete=<?= $r["id"] ?>" onclick="return confirm('Randevu silinsin mi?')">Sil</a>
                            <a class="approve" href="admin.php?approve=<?= $r["id"] ?>">Onayla</a>
                            <a class="cancel" href="admin.php?cancel=<?= $r["id"] ?>">İptal</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
