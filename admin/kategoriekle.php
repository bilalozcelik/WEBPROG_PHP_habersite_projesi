<?php
include('../includes/auth.php');
include('../includes/header.php');
include('../includes/navbaradmin.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kategori_adi = $_POST['kategoriadi'];
    $sorgu = "INSERT INTO kategori_tablo (kategori_adi) VALUES ('$kategori_adi')";
    if ($db->query($sorgu)) {
        header("Location: kategoriler.php");
    } else {
        echo "Hata:" . $db->error;
    }
}
?>
<form action="kategoriekle.php" method="post">
    <div class="form-group mb-3">
        <label>Kategori Adı</label>
        <input type="text" class="form-control" name="kategoriadi">
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
</form>
<?php include('../includes/footer.php'); ?>