# 🛒 Donanım Mağazası ve E-Ticaret Sepet Sistemi

Bu proje, bir e-ticaret sitesinin temel yapıtaşı olan "Sepet Uygulaması"nın Full-Stack (PHP & MySQL) mimarisiyle sıfırdan geliştirilmiş halidir. Kullanıcılar donanım ürünlerini inceleyebilir, sepete ekleyebilir, adet güncelleyebilir ve dinamik hesaplamalarla siparişi tamamlayabilir.

## 🚀 Projenin Özellikleri
* **Dinamik Vitrin:** Veritabanından çekilen ürünlerin Bootstrap 5 kart yapısıyla listelenmesi.
* **Sepet Yönetimi:** Ürünlerin sepete eklenmesi, miktar kontrolü, sepetten ürün çıkarma ve sepeti tamamen temizleme (CRUD işlemleri).
* **İlişkisel Veri Yönetimi (SQL JOIN):** Sepet tablosu ile Ürünler tablosunun birleştirilerek ara toplam ve genel toplamların anlık hesaplanması.
* **Sipariş Tamamlama:** Sepetin onaylanarak siparişin sonuçlandırılması.

## 🛠️ Kullanılan Teknolojiler
* **Back-end:** PHP
* **Veritabanı:** MySQL (PDO Kullanılarak)
* **Front-end:** HTML5, CSS3, Bootstrap 5

## ⚙️ Kurulum
1. Proje dosyalarını WampServer veya XAMPP'in `www` / `htdocs` klasörüne atın.
2. phpMyAdmin üzerinden `magaza_db` adında boş bir veritabanı oluşturun.
3. Proje dizinindeki `magaza_db.sql` dosyasını bu veritabanına içe aktarın (Import).
4. `http://localhost/magaza/index.php` adresinden projeyi çalıştırın.

## 📸 Ekran Görüntüleri
<img width="1908" height="913" alt="SS1" src="https://github.com/user-attachments/assets/c5eb0e29-c8ce-43da-8dac-fa4c7c49e0c9" />
<img width="1914" height="914" alt="SS2" src="https://github.com/user-attachments/assets/72a9ed38-8e0c-4ef8-a8fb-a3d490f15a7f" />
<img width="1914" height="908" alt="SS3" src="https://github.com/user-attachments/assets/e1f41bc2-f4c4-4d89-9f2b-3629b96a5355" />


