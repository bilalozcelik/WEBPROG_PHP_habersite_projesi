<?php
include('includes/db.php');
include('includes/header.php');
include('includes/navbar.php');

$haber_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sorgu = "SELECT h.*, k.kategori_adi, y.yazar_adsoyad FROM haber_tablo h 
          JOIN kategori_tablo k ON h.kategori_id = k.kategori_id
          JOIN yazar_tablo y ON h.yazar_id = y.yazar_id
          WHERE h.haber_id = $haber_id";

$sonuc = $db->query($sorgu);
$haber = $sonuc->fetch_assoc();

if (!$haber) {
    echo '<div class="alert alert-danger">Haber bulunamadı.</div>';
    include('includes/footer.php');
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <article class="bg-white p-4 shadow-sm rounded">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Anasayfa</a></li>
                    <li class="breadcrumb-item"><a href="index.php?kategori=<?php echo $haber['kategori_id']; ?>">
                            <?php echo $haber['kategori_adi']; ?>
                        </a></li>
                    <li class="breadcrumb-item active">
                        <?php echo $haber['haber_baslik']; ?>
                    </li>
                </ol>
            </nav>

            <?php if (!empty($haber['haber_resim'])): ?>
                <img src="uploads/<?php echo $haber['haber_resim']; ?>" class="img-fluid rounded shadow-sm mb-4 w-100"
                    style="max-height: 500px; object-fit: cover;">
            <?php endif; ?>

            <h1 class="display-4 mb-3">
                <?php echo $haber['haber_baslik']; ?>
            </h1>

            <div class="d-flex justify-content-between align-items-center mb-4 text-muted border-bottom pb-3">
                <div>
                    <strong>Yazar:</strong>
                    <?php echo $haber['yazar_adsoyad']; ?>
                </div>
                <div>
                    <strong>Tarih:</strong>
                    <?php echo date('d.m.Y H:i', strtotime($haber['haber_tarih'])); ?>
                </div>
            </div>

            <div class="haber-icerik mt-4" style="line-height: 1.8; font-size: 1.1rem;">
                <?php echo nl2br($haber['haber_icerik']); ?>
            </div>

            <div class="mt-5 border-top pt-4">
                <a href="index.php" class="btn btn-secondary">← Geri Dön</a>
            </div>
        </article>
    </div>
</div>

<?php include('includes/footer.php'); ?>