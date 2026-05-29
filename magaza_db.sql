-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 29 May 2026, 16:31:13
-- Sunucu sürümü: 8.0.45
-- PHP Sürümü: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `magaza_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sepet`
--

DROP TABLE IF EXISTS `sepet`;
CREATE TABLE IF NOT EXISTS `sepet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `urun_id` int DEFAULT NULL,
  `adet` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `urun_id` (`urun_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `urunler`
--

DROP TABLE IF EXISTS `urunler`;
CREATE TABLE IF NOT EXISTS `urunler` (
  `id` int NOT NULL AUTO_INCREMENT,
  `urun_adi` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `fiyat` decimal(10,2) NOT NULL,
  `stok` int NOT NULL,
  `resim_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Tablo döküm verisi `urunler`
--

INSERT INTO `urunler` (`id`, `urun_adi`, `kategori`, `fiyat`, `stok`, `resim_url`) VALUES
(1, 'HP Victus 16 Oyuncu Laptopu', 'Bilgisayar', 35000.00, 10, 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=500'),
(2, 'NVIDIA GeForce RTX 4060 8GB', 'Ekran Kartı', 12500.00, 25, 'https://images.unsplash.com/photo-1591488320449-011701bb6704?w=500'),
(3, 'Intel Core i5-14500HX', 'İşlemci', 8500.00, 15, 'intel.jpg'),
(4, '32GB DDR5 5600MHz RAM', 'Bellek', 4200.00, 40, 'https://images.unsplash.com/photo-1562976540-1502c2145186?w=500'),
(5, 'BenQ Zowie 24\" 240Hz 0.5ms Monitör', 'Monitör', 14500.00, 8, 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=500'),
(6, 'Logitech G Pro X Superlight Mouse', 'Ekipman', 3800.00, 20, 'mouse.png'),
(7, 'Razer BlackWidow V4 Mekanik Klavye', 'Ekipman', 4500.00, 15, 'razer.jpg'),
(8, 'HyperX Cloud III Oyuncu Kulaklığı', 'Ekipman', 3200.00, 12, 'hyperx.jpg');

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `sepet`
--
ALTER TABLE `sepet`
  ADD CONSTRAINT `sepet_ibfk_1` FOREIGN KEY (`urun_id`) REFERENCES `urunler` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
