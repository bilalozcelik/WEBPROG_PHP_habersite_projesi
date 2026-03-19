<?php
include('../includes/auth.php'); 

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = $db->real_escape_string($_POST['yazareposta']);
    $pass = $db->real_escape_string($_POST['yazarsifre']);

    $res = $db->query("SELECT * FROM yazar_tablo WHERE yazar_eposta='$mail' AND yazar_sifre='$pass'");
    $u = $res->fetch_assoc();

    if ($u) {
        $_SESSION['user'] = $u['yazar_eposta'];
        $_SESSION['yazar_id'] = $u['yazar_id'];
        $_SESSION['yazaradsoyad'] = $u['yazar_adsoyad'];

        header("Location: index.php");
        exit();
    } else {
        $error = "E-posta adresi veya şifre hatalı.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Yazar Girişi</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .login-card { border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row min-vh-100 align-items-center justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card p-4">
                    <div class="text-center mb-4"><h3 class="fw-bold">Yazar girişi</h3></div>
                    <?php if ($error): ?> <div class="alert alert-danger small"><?php echo $error; ?></div> <?php endif; ?>
                    <form action="login.php" method="post">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">E-posta</label>
                            <input type="email" name="yazareposta" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Şifre</label>
                            <input type="password" name="yazarsifre" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Giriş Yap</button>
                            <a href="../index.php" class="btn btn-link btn-sm text-secondary">Anasayfaya Dön</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>