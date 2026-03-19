<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Haber Portalı</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Anasayfa</a>
                </li>
                <?php
                $kat_sorgu = "SELECT DISTINCT k.* FROM kategori_tablo k 
                             INNER JOIN haber_tablo h ON k.kategori_id = h.kategori_id";
                $kat_veri = $db->query($kat_sorgu);
                if ($kat_veri) {
                    while ($kat = $kat_veri->fetch_assoc()) {
                        echo '<li class="nav-item">
                                <a class="nav-link" href="index.php?kategori=' . $kat['kategori_id'] . '">' . $kat['kategori_adi'] . '</a>
                              </li>';
                    }
                }
                ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="admin/login.php">Yazar Girişi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container container-content">