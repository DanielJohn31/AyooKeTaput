<?php
include 'connection.php';

$search = mysqli_real_escape_string($koneksi, $_GET['query'] ?? '');

$query = "
    SELECT * FROM hotel 
    WHERE nama_hotel LIKE '%$search%' 
    OR lokasi LIKE '%$search%'  
    ORDER BY id DESC
";

$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    while ($d = mysqli_fetch_assoc($result)) {
        $foto = !empty($d['foto']) ? 'uploads/hotel/' . $d['foto'] : 'uploads/default.jpg';
        echo "
        <div class='destination-card'>
            <div class='destination-img'>
                <img src='" . htmlspecialchars($foto) . "' alt='" . htmlspecialchars($d['nama_hotel']) . "'>
            </div>
            <div class='destination-info'>
                <h3>" . htmlspecialchars($d['nama_hotel']) . "</h3>
                <p class='lokasi'><i class='fa-solid fa-location-dot'></i> " . htmlspecialchars($d['lokasi']) . "</p>
                <p class='deskripsi'>" . htmlspecialchars($d['deskripsi']) . "</p>
                
                <p class='area'>
                    <i class='fa-solid fa-map-location-dot'></i> 
                    <strong>Area:</strong> " . htmlspecialchars($d['area_akomodasi']) . "
                </p>

                <p class='rating'>
                    <strong>Rating:</strong> " . str_repeat("<i class='fa-solid fa-star'></i>", $d['rating']) . "
                    " . str_repeat("<i class='fa-regular fa-star'></i>", 5 - $d['rating']) . "
                </p>

                <p class='fasilitas'>
                    <i class='fa-solid fa-concierge-bell'></i> 
                    <strong>Fasilitas:</strong> " . htmlspecialchars($d['fasilitas_utama']) . "
                </p>

                <p class='harga'>
                    <i class='fa-solid fa-tag'></i> 
                    <strong>Rp " . number_format($d['harga_per_malam'], 0, ',', '.') . "</strong> / malam
                </p>
            </div>
        </div>
        ";
    }
} else {
    echo "<p style='text-align:center; color:#666; font-style:italic;'>Tidak ada hotel ditemukan.</p>";
}
?>