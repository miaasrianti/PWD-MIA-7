<?php
require_once 'config.php';
require_once 'classes/Buku.php';

$buku = new Buku();
$data_buku = $buku->getAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku Perpustakaan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h1>Daftar Buku Perpustakaan</h1>

<div class="container">
    <div class="cards">
        <?php foreach ($data_buku as $b): ?>
            <div class="card">
                <h2><?= $b['judul']; ?></h2>
                <p><strong>Penulis:</strong> <?= $b['penulis']; ?></p>
                <p><strong>Tahun:</strong> <?= $b['tahun']; ?></p>
                <p><strong>Stok:</strong> <?= $b['stok']; ?></p>
                <p><?= $b['deskripsi']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>