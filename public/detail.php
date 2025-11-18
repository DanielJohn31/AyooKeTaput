<?php
include __DIR__ . "/../connection.php";


if (!isset($_GET['id'])) {
    echo "Destinasi tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($koneksi, "SELECT * FROM destinasi WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Destinasi tidak ada di database!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $data['nama']; ?> - Detail Destinasi</title>
    <link rel="stylesheet" href="style/main.css">
    <link rel="stylesheet" href="style/destination.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="shortcut icon" href="assets/logo(1).png" type="image/x-icon">
</head>

<body>
    <div id="preloader">
        <div class="preloader-img">
            <img src="assets/logo(1).png" alt="">
        </div>
        <div class="spinner"></div>
    </div>

    <!-- Detail Section -->
    <section class="detail-section">
        <div class="detail-card">
            <h1><?= $data['nama']; ?></h1>
            <img src="uploads/<?= $data['gambar']; ?>" alt="<?= $data['nama']; ?>">
            <p><i class="fa-solid fa-location-dot"></i> Lokasi: <?= $data['lokasi']; ?></p>
            <p><i class="fa-solid fa-ticket"></i> Harga Tiket: Rp <?= number_format($data['harga'], 0, ',', '.'); ?></p>
            <p><i class="fa-solid fa-align-left"></i> Deskripsi:</p>
            <p><?= nl2br($data['deskripsi']); ?></p>


            <div class="maps-frame">
                <iframe src="<?= $data['maps']; ?>" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <a href="destination.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-top">
            <div class="footer-image">
                <a href="">
                    <div class="dinas">
                        <img src="assets/Logo_Pemkab_Tapanuli_Utara.png" alt="">
                    </div>
                    <a href="">
                        <div class="dinas">
                            <img src="assets/logo(1).png" alt="">
                        </div>
                    </a>
                    <a href=""><img src="assets/AyoKeTaput.png" alt=""></a>
            </div>

            <div class="footer-list">
                <ul class="footer">
                    <li class="footer-lists"><a href="">BERANDA</a></li>
                    <li class="footer-lists"><a href="destination.php">DESTINASI</a></li>
                    <li class="footer-lists"><a href="">#AyoKeTAPUT</a></li>
                    <li class="footer-lists"><a href="news.php">BERITA</a></li>
                    <li class="footer-lists"><a href="">TENTANG KAMI</a></li>
                </ul>
            </div>
        </div>
        <!-- <div class="footer-contact">
            <p>Hubungi Kami:</p>
            <p>Jl. Guru Mangaloksa No.18, Simanungkalit, Kec. Sipoholon, Kabupaten Tapanuli Utara, Sumatera Utara 22452
            </p>
            <p>(0633) 20448</p>
            <p>@dinaspariwisatatuput.com</p>
        </div> -->
        <small>© 2025-2026, #AyoKeTAPUT. All Rights Reserved.</small>
    </footer>

    <script src="script/main.js"></script>
</body>

</html>