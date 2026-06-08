<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LİYUZA Admin Giriş</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-body">

<div class="login-card">

    <div class="logo-icon">L</div>

    <h1>LİYUZA Admin</h1>
    <p class="subtitle">Randevu yönetim paneli</p>

    <?php if(isset($_GET["error"])): ?>
        <div class="error-box">
            Kullanıcı adı veya şifre hatalı.
        </div>
    <?php endif; ?>

    <form method="POST" action="admin.php">
        <input type="text" name="user" placeholder="Kullanıcı adı" required>
        <input type="password" name="pass" placeholder="Şifre" required>
        <button type="submit">Giriş Yap</button>
    </form>

    <a class="back-link" href="index.php">← Siteye dön</a>

</div>

</body>
</html>
