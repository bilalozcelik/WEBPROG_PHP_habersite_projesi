<?php
class Haberler
{
    public $baglanti;
    private $uploadDir = "../uploads/";
    private $maxSize = 2097152; // 2MB

    public function __construct()
    {
        global $db;
        $this->baglanti = $db;
    }

    private function resimYukle($file)
    {
        if (isset($file) && $file['error'] == 0) {
            if ($file['size'] > $this->maxSize) {
                return ["error" => "Dosya boyutu çok büyük (Maks 2MB)."];
            }

            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                return ["error" => "Geçersiz dosya formatı (JPG, PNG, WEBP desteklenir)."];
            }

            $newName = uniqid() . "." . $ext;
            $target = $this->uploadDir . $newName;

            if (move_uploaded_file($file['tmp_name'], $target)) {
                return ["success" => $newName];
            } else {
                return ["error" => "Dosya yüklenirken bir hata oluştu."];
            }
        }
        return null;
    }

    public function haberEkle($post, $file = null)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $resim = null;
        if ($file) {
            $uploadResult = $this->resimYukle($file);
            if (isset($uploadResult['error'])) {
                echo "<div class='alert alert-danger'>" . $uploadResult['error'] . "</div>";
                return;
            }
            $resim = $uploadResult['success'];
        }

        $kategori_id = $_POST['kategoriid'];
        $haber_baslik = $_POST['haberbaslik'];
        $haber_icerik = $_POST['habericerik'];
        $yazar_id = $_SESSION['yazar_id'];

        $sorgu = "INSERT INTO haber_tablo(kategori_id, haber_baslik, haber_icerik, yazar_id, haber_resim) 
                  VALUES('$kategori_id', '$haber_baslik', '$haber_icerik', '$yazar_id', '$resim')";

        $sonuc = $this->baglanti->query($sorgu);
        if ($sonuc == true) {
            header("Location:haberler.php");
        } else {
            echo "Kayıt işlemi başarısız!" . $this->baglanti->error;
        }
    }

    public function haberListe()
    {
        $sorgu = "SELECT * FROM haber_tablo ORDER BY haber_tarih DESC";
        $veri = $this->baglanti->query($sorgu);
        if ($veri && $veri->num_rows > 0) {
            $haberler = array();
            while ($kayit = $veri->fetch_assoc()) {
                $haberler[] = $kayit;
            }
            return $haberler;
        } else {
            return array();
        }
    }

    public function haberSil($id)
    {
        $haber = $this->haberSec($id);
        if ($haber && !empty($haber['haber_resim'])) {
            $file = $this->uploadDir . $haber['haber_resim'];
            if (file_exists($file)) {
                unlink($file);
            }
        }

        $sorgu = "DELETE FROM haber_tablo WHERE haber_id = '$id'";
        $sonuc = $this->baglanti->query($sorgu);
        if ($sonuc == true) {
            header("Location:haberler.php");
        } else {
            echo "Haber silinemedi.";
        }
    }

    public function haberSec($id)
    {
        $sorgu = "SELECT * FROM haber_tablo WHERE haber_id = '$id'";
        $sonuc = $this->baglanti->query($sorgu);
        if ($sonuc && $sonuc->num_rows > 0) {
            $haber = $sonuc->fetch_assoc();
            return $haber;
        } else {
            return null;
        }
    }

    public function haberDuzenle($post, $file = null)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $haber_id = $_POST['id'];
        $currentHaber = $this->haberSec($haber_id);
        $resim = $currentHaber['haber_resim'];

        if ($file && $file['error'] == 0) {
            $uploadResult = $this->resimYukle($file);
            if (isset($uploadResult['error'])) {
                echo "<div class='alert alert-danger'>" . $uploadResult['error'] . "</div>";
                return;
            }

            // Delete old image
            if (!empty($resim)) {
                $oldFile = $this->uploadDir . $resim;
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }
            $resim = $uploadResult['success'];
        } elseif (isset($post['resimkaldir'])) {
            // Remove image if checkbox is checked and no new file uploaded
            if (!empty($resim)) {
                $oldFile = $this->uploadDir . $resim;
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }
            $resim = null;
        }

        $kategori_id = $_POST['kategoriid'];
        $haber_baslik = $_POST['haberbaslik'];
        $haber_icerik = $_POST['habericerik'];
        $yazar_id = $_SESSION['yazar_id'];

        if (!empty($haber_id) && !empty($post)) {
            $sorgu = "UPDATE haber_tablo SET kategori_id = '$kategori_id',
            haber_baslik = '$haber_baslik',
            haber_icerik = '$haber_icerik',
            yazar_id = '$yazar_id',
            haber_resim = '$resim'
            WHERE haber_id = $haber_id";

            $sonuc = $this->baglanti->query($sorgu);
            if ($sonuc == true) {
                header("Location:haberler.php");
            } else {
                echo "Güncelleme yapılamadı!." . $this->baglanti->error;
            }
        }
    }
}