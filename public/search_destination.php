<?php
include __DIR__ . "/../connection.php";

$q = isset($_GET['q']) ? mysqli_real_escape_string($koneksi, $_GET['q']) : '';

if ($q == '') {
    $query = "SELECT * FROM destinasi ORDER BY id DESC";
} else {
    $query = "SELECT * FROM destinasi 
              WHERE nama LIKE '%$q%' 
              OR deskripsi LIKE '%$q%' 
              OR lokasi LIKE '%$q%' 
              ORDER BY id DESC";
}

$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    while ($d = mysqli_fetch_assoc($result)) {
        echo '
        <div class="dest-card">
            <h2>' . htmlspecialchars($d['nama']) . '</h2>
            <img src="uploads/' . htmlspecialchars($d['gambar']) . '" alt="' . htmlspecialchars($d['nama']) . '">
            <p>' . nl2br(substr($d['deskripsi'], 0, 150)) . '...</p>
            <a href="detail.php?id=' . $d['id'] . '" class="btn-detail">Lihat Detail</a>
            <div class="maps-frame">
                <iframe src="' . $d['maps'] . '" loading="lazy"></iframe>
            </div>
        </div>';
    }
} else {
    echo "<p style='text-align:center; width:100%;'>Tidak ada destinasi ditemukan.</p>";
}
?>