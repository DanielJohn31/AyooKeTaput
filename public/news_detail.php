<?php
include __DIR__ . "/../connection.php";
$id = intval($_GET['id']);
$data = mysqli_query($koneksi, "SELECT * FROM news WHERE id=$id");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($d['judul']); ?> - Kunjungi Tapanuli Utara</title>
    <link rel="stylesheet" href="style/main.css">
    <link rel="stylesheet" href="style/news.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" href="assets/logo(1).png" type="image/x-icon">
</head>

<body>
    <section id="news-detail" style="padding:50px 10%;">
        <h1><?= htmlspecialchars($d['judul']); ?></h1>
        <small><i class="fa-solid fa-calendar-days"></i> <?= date('d M Y H:i', strtotime($d['tanggal'])); ?></small>
        <br><br>
        <?php if ($d['gambar']) { ?>
            <img src="uploads/news/<?= $d['gambar']; ?>" alt="" style="max-width:100%; border-radius:12px;">
            <br><br>
        <?php } ?>
        <p style="font-size:1.1rem; line-height:1.8;"><?= nl2br($d['isi']); ?></p>
        <br>
        <a href="news.php" class="btn-detail">← Kembali ke Daftar Berita</a>
    </section>
</body>
<script src="script/main.js"></script>

</html>



