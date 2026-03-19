<?php
include('includes/db.php');
include('includes/header.php');
include('includes/navbar.php');

$kategori_id = isset($_GET['kategori']) ? $_GET['kategori'] : null;

$sorgu = "SELECT h.*, k.kategori_adi FROM haber_tablo h 
          JOIN kategori_tablo k ON h.kategori_id = k.kategori_id";

if ($kategori_id) {
    $sorgu .= " WHERE h.kategori_id = $kategori_id";
}

$sorgu .= " ORDER BY h.haber_tarih DESC";
$haberler = $db->query($sorgu);
?>

<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">
            <?php echo $kategori_id ? "Kategori Haberleri" : "Son Haberler"; ?>
        </h2>
    </div>
</div>

<div class="row">
    <?php if ($haberler->num_rows > 0): ?>
        <?php while ($haber = $haberler->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <?php if (!empty($haber['haber_resim'])): ?>
                        <img src="uploads/<?php echo $haber['haber_resim']; ?>" class="card-img-top"
                            style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                            style="height: 200px;">
                            <span class="small font-italic">Görsel Yok</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">
                            <?php echo $haber['kategori_adi']; ?>
                        </span>
                        <h5 class="card-title">
                            <?php echo $haber['haber_baslik']; ?>
                        </h5>
                        <p class="card-text text-muted">
                            <?php
                            $limit = 150;
                            $icerik = strip_tags($haber['haber_icerik']);
                            if (strlen($icerik) > $limit) {
                                echo substr($icerik, 0, $limit) . "...";
                            } else {
                                echo $icerik;
                            }
                            ?>
                        </p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="haber_detay.php?id=<?php echo $haber['haber_id']; ?>"
                            class="btn btn-outline-primary btn-sm">Devamını Oku</a>
                        <small class="text-muted float-end">
                            <?php echo date('d.m.Y', strtotime($haber['haber_tarih'])); ?>
                        </small>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Henüz haber eklenmemiş.</div>
        </div>
    <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>