<?php
require_once 'Inventaris.php';

$toko = new Inventaris();
$listBarang = $toko->tampilData();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Inventaris Hardware</title>
</head>
<body>
    <div class="container">
        <h1>Data Inventaris Hardware</h1>
        <div class="grid-container">
            <?php
            foreach ($listBarang as $barang) {
            ?>
                <div class="card">
                    <img src="<?= $barang['gambar']; ?>" alt="<?= $barang['nama_barang']; ?>">
                    <div class="card-body">
                        <div>
                            <span class="card-category"><?= $barang['kategori']; ?></span>
                            <h3 class="card-title"><?= $barang['nama_barang']; ?></h3>
                        </div>
                        
                        <div class="card-footer">
                            <span class="price">Rp <?= number_format($barang['harga'], 0, ',', '.'); ?></span>
                            <span class="stock">Stok: <?= $barang['stok']; ?></span>
                        </div>
                    </div>
                </div>
            <?php 
            }
            ?>
        </div>
    </div>

</body>
</html>