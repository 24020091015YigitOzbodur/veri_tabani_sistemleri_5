<?php
require_once 'db.php';

if (isset($_GET['cikar'])) {
    $sil = $db->prepare("DELETE FROM sepet WHERE id = ?");
    $sil->execute([$_GET['cikar']]);
    header("Location: sepet.php");
    exit;
}

if (isset($_GET['temizle'])) {
    $db->query("DELETE FROM sepet");
    header("Location: sepet.php");
    exit;
}

$siparis_basarili = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['siparis_tamamla'])) {
    $db->query("DELETE FROM sepet"); 
    $siparis_basarili = true;
}

$sepet_urunleri = $db->query("
    SELECT s.id as sepet_id, s.adet, u.urun_adi, u.fiyat, u.resim_url, (s.adet * u.fiyat) as ara_toplam 
    FROM sepet s 
    JOIN urunler u ON s.urun_id = u.id
")->fetchAll(PDO::FETCH_ASSOC);

$genel_toplam = 0;
foreach($sepet_urunleri as $urun) {
    $genel_toplam += $urun['ara_toplam'];
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sepetim - Yigit Teknoloji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">💻 Yigit Teknoloji</a>
        <a href="index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left"></i> Alışverişe Dön</a>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">🛒 Alışveriş Sepetim</h2>

    <?php if($siparis_basarili): ?>
        <div class="alert alert-success shadow-sm" role="alert">
            <h4 class="alert-heading"><i class="bi bi-check-circle-fill"></i> Siparişiniz Başarıyla Alındı!</h4>
            <p>Bizi tercih ettiğiniz için teşekkür ederiz. Ürünleriniz en kısa sürede kargoya verilecektir.</p>
            <hr>
            <a href="index.php" class="btn btn-success">Yeni Alışveriş Yap</a>
        </div>
    <?php else: ?>

        <?php if(count($sepet_urunleri) > 0): ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="ps-4">Ürün</th>
                                        <th scope="col">Fiyat</th>
                                        <th scope="col">Adet</th>
                                        <th scope="col">Toplam</th>
                                        <th scope="col" class="text-end pe-4">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($sepet_urunleri as $urun): ?>
                                    <tr>
                                        <td class="ps-4 d-flex align-items-center">
                                            <img src="<?= htmlspecialchars($urun['resim_url']) ?>" alt="Ürün" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            <span class="fw-semibold"><?= htmlspecialchars($urun['urun_adi']) ?></span>
                                        </td>
                                        <td>₺<?= number_format($urun['fiyat'], 2, ',', '.') ?></td>
                                        <td><span class="badge bg-secondary px-3 py-2 fs-6"><?= $urun['adet'] ?></span></td>
                                        <td class="fw-bold text-primary">₺<?= number_format($urun['ara_toplam'], 2, ',', '.') ?></td>
                                        <td class="text-end pe-4">
                                            <a href="?cikar=<?= $urun['sepet_id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3"></i> Kaldır</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white text-end py-3">
                            <a href="?temizle=1" class="btn btn-sm btn-link text-danger text-decoration-none" onclick="return confirm('Sepeti tamamen boşaltmak istediğinize emin misiniz?');">Sepeti Temizle</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Sipariş Özeti</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Ara Toplam</span>
                                <span>₺<?= number_format($genel_toplam, 2, ',', '.') ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Kargo</span>
                                <span class="text-success">Ücretsiz</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fs-5 fw-bold">Genel Toplam</span>
                                <span class="fs-5 fw-bold text-primary">₺<?= number_format($genel_toplam, 2, ',', '.') ?></span>
                            </div>
                            <form method="POST">
                                <button type="submit" name="siparis_tamamla" class="btn btn-dark w-100 btn-lg">Siparişi Tamamla</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Sepetiniz şu an boş.</h4>
                <p class="text-muted">Hemen alışverişe başlayıp birbirinden güçlü donanımları keşfedin!</p>
                <a href="index.php" class="btn btn-primary mt-2">Mağazaya Git</a>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

</body>
</html>