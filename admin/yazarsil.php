<?php
include('../includes/auth.php');
if (isset($_GET['id'])) {
    $sorgu = "DELETE FROM yazar_tablo WHERE yazar_id='" . $_GET["id"] . "'";
    if ($db->query($sorgu) === true) {
        header("location: yazarlar.php");
        exit();
    } else {
        echo "Kayıt silinemedi :" . $db->error;
    }
}
?>