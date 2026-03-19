<?php
include('../includes/auth.php');
if (isset($_GET['id'])) {
    $sorgu = "DELETE FROM kategori_tablo WHERE kategori_id='" . $_GET["id"] . "'";
    if ($db->query($sorgu)) {
        header("location: kategoriler.php");
        exit();
    } else {
        echo "Kayıt silinemedi :" . $db->error;
    }
}
?>