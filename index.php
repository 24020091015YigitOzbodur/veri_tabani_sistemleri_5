<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sepete_ekle'])) {
    $urun_id = $_POST['urun_id'];
    
    $kontrol = $db->prepare("SELECT * FROM sepet WHERE urun_id = ?");
    $kontrol->execute([$urun_id]);
    $sepette_var = $kontrol->fetch(PDO::FETCH_ASSOC);

    if ($sepette_var) {
        $guncelle = $db->prepare("UPDATE sepet SET adet = adet + 1 WHERE urun_id = ?");
        $guncelle->execute([$urun_id]);
    } else {
        $ekle = $db->prepare("INSERT INTO sepet (urun_id, adet) VALUES (?, 1)");
        $ekle->execute([$urun_id]);
    }
    
    header("Location: index.php");
    exit;
}

$urunler = $db->query("SELECT * FROM urunler")->fetchAll(PDO::FETCH_ASSOC);

$sepet_sorgu = $db->query("SELECT SUM(adet) as toplam FROM sepet")->fetch(PDO::FETCH_ASSOC);
$sepet_sayisi = $sepet_sorgu['toplam'] ? $sepet_sorgu['toplam'] : 0;
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yigit Teknoloji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">💻 Yigit Teknoloji</a>
        <div class="d-flex">
            <a href="sepet.php" class="btn btn-outline-light d-flex align-items-center">
                <i class="bi bi-cart3 me-2"></i> Sepetim 
                <span class="badge bg-danger ms-2 rounded-pill"><?= $sepet_sayisi ?></span>
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Öne Çıkan Donanımlar</h2>
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        
        <?php foreach($urunler as $urun): ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <img src="<?= htmlspecialchars($urun['resim_url']) ?>" class="card-img-top" alt="Ürün" style="height: 200px; object-fit: cover;">
                
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary mb-2" style="width: fit-content;"><?= htmlspecialchars($urun['kategori']) ?></span>
                    <h6 class="card-title text-truncate"><?= htmlspecialchars($urun['urun_adi']) ?></h6>
                    <h5 class="text-primary mt-auto">₺<?= number_format($urun['fiyat'], 2, ',', '.') ?></h5>
                </div>
                
                <div class="card-footer bg-white border-0 pb-3">
                    <form method="POST">
                        <input type="hidden" name="urun_id" value="<?= $urun['id'] ?>">
                        <button type="submit" name="sepete_ekle" class="btn btn-dark w-100">
                            <i class="bi bi-cart-plus"></i> Sepete Ekle
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</div>

</body>
</html>