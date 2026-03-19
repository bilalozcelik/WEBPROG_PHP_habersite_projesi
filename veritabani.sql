-- Veritabanı oluşturma
CREATE DATABASE IF NOT EXISTS `haberler_db` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `haberler_db`;

-- `kategori_tablo` tablosu
CREATE TABLE IF NOT EXISTS `kategori_tablo` (
  `kategori_id` int(11) NOT NULL AUTO_INCREMENT,
  `kategori_adi` varchar(255) NOT NULL,
  PRIMARY KEY (`kategori_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- `yazar_tablo` tablosu
CREATE TABLE IF NOT EXISTS `yazar_tablo` (
  `yazar_id` int(11) NOT NULL AUTO_INCREMENT,
  `yazar_eposta` varchar(255) NOT NULL,
  `yazar_sifre` varchar(255) NOT NULL,
  `yazar_adsoyad` varchar(255) NOT NULL,
  PRIMARY KEY (`yazar_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- `haber_tablo` tablosu
CREATE TABLE IF NOT EXISTS `haber_tablo` (
  `haber_id` int(11) NOT NULL AUTO_INCREMENT,
  `kategori_id` int(11) NOT NULL,
  `yazar_id` int(11) NOT NULL,
  `haber_baslik` varchar(255) NOT NULL,
  `haber_icerik` text NOT NULL,
  `haber_resim` varchar(255) DEFAULT NULL,
  `haber_tarih` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`haber_id`),
  KEY `kategori_id` (`kategori_id`),
  KEY `yazar_id` (`yazar_id`),
  CONSTRAINT `fk_haber_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_tablo` (`kategori_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_haber_yazar` FOREIGN KEY (`yazar_id`) REFERENCES `yazar_tablo` (`yazar_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
