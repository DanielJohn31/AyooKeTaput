<?php
include __DIR__ . "/../connection.php";

// Auto logout jika browser ditutup
ini_set('session.cookie_lifetime', 0);
ini_set('session.gc_maxlifetime', 0);
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Admin - Kunjungi Tapanuli Utara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style/dashboard.css">
    <link rel="stylesheet" href="style/main.css">
    <link rel="shortcut icon" href="assets/logo(1).png" type="image/x-icon">
</head>

<body>
    <div id="preloader">
        <div class="preloader-img">
            <img src="assets/logo(1).png" alt="">
        </div>
        <div class="spinner"></div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="hamburger" id="hamburger">
            <i class="fa-solid fa-bars"></i>
        </div>

        <h2><i class="fa-solid fa-grip"></i> Dashboard</h2>
        <div class="dashboard-image">
            <img src="assets/Logo_Pemkab_Tapanuli_Utara.png" alt="" class="pemkab-logo">
            <img src="assets/logo(2).png">
        </div>
        <ul>
            <li><a href="dashboard.php"><i class="fa-solid fa-map-location-dot"></i> Destination</a></li>
            <li><a href="dashboard.php?tab=news"><i class="fa-solid fa-newspaper"></i> News</a></li>
            <li><a href="dashboard.php?tab=hotel"><i class="fa-solid fa-hotel"></i> Hotel</a></li>
            <li><a href="#"><i class="fa-solid fa-gear"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>

    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- ===================== DESTINATION SECTION ===================== -->
        <?php if (!isset($_GET['tab']) || $_GET['tab'] == 'destination') { ?>

            <h2>Kelola Destinasi</h2>

            <?php
            $editMode = false;
            $editData = null;
            if (isset($_GET['edit'])) {
                $id = intval($_GET['edit']);
                $result = mysqli_query($koneksi, "SELECT * FROM destinasi WHERE id=$id");
                $editData = mysqli_fetch_assoc($result);
                $editMode = true;
            }
            ?>

            <!-- Form Tambah / Edit Destinasi -->
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editMode ? $editData['id'] : ''; ?>">

                <label>Destination:</label>
                <input type="text" name="nama" value="<?= $editMode ? htmlspecialchars($editData['nama']) : ''; ?>"
                    required>

                <label>Location:</label>
                <input type="text" name="lokasi" value="<?= $editMode ? htmlspecialchars($editData['lokasi']) : ''; ?>"
                    required>

                <label>Ticket Price:</label>
                <input type="number" name="harga" value="<?= $editMode ? $editData['harga'] : ''; ?>" required>

                <label>Description:</label>
                <textarea name="deskripsi"
                    required><?= $editMode ? htmlspecialchars($editData['deskripsi']) : ''; ?></textarea>

                <label>Picture:</label>
                <input type="file" name="gambar" accept="image/*">
                <?php if ($editMode && $editData['gambar']) { ?>
                    <br><img src="uploads/<?= $editData['gambar']; ?>" width="120">
                <?php } ?>

                <label>Embed Google Maps (iframe src):</label>
                <textarea name="maps" required><?= $editMode ? $editData['maps'] : ''; ?></textarea>

                <button type="submit" name="<?= $editMode ? 'update' : 'simpan'; ?>">
                    <?= $editMode ? 'Update' : 'Simpan'; ?>
                </button>
                <?php if ($editMode) { ?>
                    <a href="dashboard.php"><button type="button">Cancel</button></a>
                <?php } ?>
            </form>

            <!-- Tabel Destinasi -->
            <h2>Daftar Destinasi</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Picture</th>
                    <th>Maps</th>
                    <th>Action</th>
                </tr>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY id DESC");
                while ($d = mysqli_fetch_array($data)) {
                    echo "<tr>
                        <td>$no</td>
                        <td>" . htmlspecialchars($d['nama']) . "</td>
                        <td>" . htmlspecialchars($d['lokasi']) . "</td>
                        <td>Rp " . number_format($d['harga'], 0, ',', '.') . "</td>
                        <td style='max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;'>" . htmlspecialchars($d['deskripsi']) . "</td>
                        <td><img src='uploads/" . htmlspecialchars($d['gambar']) . "' width='100'></td>
                        <td><iframe src='" . htmlspecialchars($d['maps']) . "' loading='lazy'></iframe></td>
                        <td>
                            <a href='dashboard.php?edit=$d[id]'><button class='action-btn edit'>Edit</button></a>
                            <a href='dashboard.php?hapus=$d[id]' onclick=\"return confirm('Yakin ingin menghapus destinasi ini?');\"><button class='action-btn delete'>Hapus</button></a>
                        </td>
                    </tr>";
                    $no++;
                }
                ?>
            </table>

        <?php } ?>

        <!-- ===================== NEWS SECTION ===================== -->
        <?php if (isset($_GET['tab']) && $_GET['tab'] == 'news') { ?>

            <h2>Kelola Berita</h2>
            <?php
            $editModeNews = false;
            $editDataNews = null;
            if (isset($_GET['editNews'])) {
                $id = intval($_GET['editNews']);
                $resultNews = mysqli_query($koneksi, "SELECT * FROM news WHERE id=$id");
                $editDataNews = mysqli_fetch_assoc($resultNews);
                $editModeNews = true;
            }
            ?>

            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editModeNews ? $editDataNews['id'] : ''; ?>">

                <label>Judul Berita:</label>
                <input type="text" name="judul"
                    value="<?= $editModeNews ? htmlspecialchars($editDataNews['judul']) : ''; ?>" required>

                <label>Isi Berita:</label>
                <textarea name="isi" rows="6"
                    required><?= $editModeNews ? htmlspecialchars($editDataNews['isi']) : ''; ?></textarea>

                <label>Tanggal Berita:</label>
                <input type="datetime-local" name="tanggal"
                    value="<?= $editModeNews ? date('Y-m-d\TH:i', strtotime($editDataNews['tanggal'])) : ''; ?>" required>

                <label>Gambar Berita:</label>
                <input type="file" name="gambar" accept="image/*">
                <?php if ($editModeNews && $editDataNews['gambar']) { ?>
                    <br><img src="uploads/news/<?= $editDataNews['gambar']; ?>" width="120">
                <?php } ?>

                <button type="submit" name="<?= $editModeNews ? 'updateNews' : 'simpanNews'; ?>">
                    <?= $editModeNews ? 'Update Berita' : 'Tambah Berita'; ?>
                </button>
                <?php if ($editModeNews) { ?>
                    <a href="dashboard.php?tab=news"><button type="button">Batal</button></a>
                <?php } ?>
            </form>

            <h2>Daftar Berita</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Isi</th>
                    <th>Gambar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $no = 1;
                $dataNews = mysqli_query($koneksi, "SELECT * FROM news ORDER BY tanggal DESC");
                while ($d = mysqli_fetch_array($dataNews)) {
                    echo "<tr>
                        <td>$no</td>
                        <td>" . htmlspecialchars($d['judul']) . "</td>
                        <td style='max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;'>" . htmlspecialchars($d['isi']) . "</td>
                        <td><img src='uploads/news/" . htmlspecialchars($d['gambar']) . "' width='100'></td>
                        <td>" . date('d M Y H:i', strtotime($d['tanggal'])) . "</td>
                        <td>
                            <a href='dashboard.php?tab=news&editNews=$d[id]'><button class='action-btn edit'>Edit</button></a>
                            <a href='dashboard.php?tab=news&hapusNews=$d[id]' onclick=\"return confirm('Yakin ingin menghapus berita ini?');\"><button class='action-btn delete'>Hapus</button></a>
                        </td>
                    </tr>";
                    $no++;
                }
                ?>
            </table>
        <?php } ?>

        <!-- ===================== HOTEL SECTION ===================== -->
        <?php if (isset($_GET['tab']) && $_GET['tab'] == 'hotel') { ?>

            <h2>Kelola Hotel</h2>

            <?php
            $editModeHotel = false;
            $editDataHotel = null;
            if (isset($_GET['editHotel'])) {
                $id = intval($_GET['editHotel']);
                $resultHotel = mysqli_query($koneksi, "SELECT * FROM hotel WHERE id=$id");
                $editDataHotel = mysqli_fetch_assoc($resultHotel);
                $editModeHotel = true;
            }
            ?>

            <!-- Form Tambah / Edit Hotel -->
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editModeHotel ? $editDataHotel['id'] : ''; ?>">

                <label>Nama Hotel:</label>
                <input type="text" name="nama_hotel"
                    value="<?= $editModeHotel ? htmlspecialchars($editDataHotel['nama_hotel']) : ''; ?>" required>

                <label>Lokasi:</label>
                <input type="text" name="lokasi"
                    value="<?= $editModeHotel ? htmlspecialchars($editDataHotel['lokasi']) : ''; ?>" required>

                <label>Harga per Malam:</label>
                <input type="number" name="harga_per_malam"
                    value="<?= $editModeHotel ? $editDataHotel['harga_per_malam'] : ''; ?>" required>

                <label>Deskripsi:</label>
                <textarea name="deskripsi"
                    required><?= $editModeHotel ? htmlspecialchars($editDataHotel['deskripsi']) : ''; ?></textarea>

                <label>Area Akomodasi:</label>
                <input type="text" name="area_akomodasi"
                    value="<?= $editModeHotel ? htmlspecialchars($editDataHotel['area_akomodasi']) : ''; ?>" required>

                <label>Rating (Bintang 1–5):</label>
                <select name="rating" required>
                    <?php
                    $selectedRating = $editModeHotel ? $editDataHotel['rating'] : 0;
                    for ($i = 1; $i <= 5; $i++) {
                        $selected = ($i == $selectedRating) ? 'selected' : '';
                        echo "<option value='$i' $selected>$i ★</option>";
                    }
                    ?>
                </select>

                <label>Fasilitas Utama:</label>
                <textarea name="fasilitas_utama"
                    placeholder="Contoh: WiFi, Kolam Renang, Sarapan Gratis"><?= $editModeHotel ? htmlspecialchars($editDataHotel['fasilitas_utama']) : ''; ?></textarea>


                <label>Foto Hotel:</label>
                <input type="file" name="foto" accept="image/*">
                <?php if ($editModeHotel && $editDataHotel['foto']) { ?>
                    <br><img src="uploads/hotel/<?= $editDataHotel['foto']; ?>" width="120">
                <?php } ?>

                <button type="submit" name="<?= $editModeHotel ? 'updateHotel' : 'simpanHotel'; ?>">
                    <?= $editModeHotel ? 'Update Hotel' : 'Tambah Hotel'; ?>
                </button>
                <?php if ($editModeHotel) { ?>
                    <a href="dashboard.php?tab=hotel"><button type="button">Batal</button></a>
                <?php } ?>
            </form>

            <h2>Daftar Hotel</h2>
            <table>
                <tr>
                    <th>Nama Hotel</th>
                    <th>Lokasi</th>
                    <th>Area</th>
                    <th>Harga</th>
                    <th>Rating</th>
                    <th>Fasilitas</th>
                    <th>Deskripsi</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $no = 1;
                $dataHotel = mysqli_query($koneksi, "SELECT * FROM hotel ORDER BY id DESC");
                while ($d = mysqli_fetch_array($dataHotel)) {
                    echo "<tr>
                <td>$no</td>
                <td>" . htmlspecialchars($d['nama_hotel']) . "</td>
                <td>" . htmlspecialchars($d['lokasi']) . "</td>
                <td>Rp " . number_format($d['harga_per_malam'], 0, ',', '.') . "</td>
                <td style='max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;'>" . htmlspecialchars($d['deskripsi']) . "</td>
                <td><img src='uploads/hotel/" . htmlspecialchars($d['foto']) . "' width='100'></td>
                <td>" . htmlspecialchars($d['area_akomodasi']) . "</td>
<td>" . htmlspecialchars($d['rating']) . " ★</td>
<td style='max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;'>" . htmlspecialchars($d['fasilitas_utama']) . "</td>
                <td>
                    <a href='dashboard.php?tab=hotel&editHotel=$d[id]'><button class='action-btn edit'>Edit</button></a>
                    <a href='dashboard.php?tab=hotel&hapusHotel=$d[id]' onclick=\"return confirm('Yakin ingin menghapus hotel ini?');\"><button class='action-btn delete'>Hapus</button></a>
                </td>
            </tr>";
                    $no++;
                }
                ?>
            </table>

        <?php } ?>


    </div>

    <script src="script/main.js"></script>
    <script src="script/dashboard.js"></script>
</body>

</html>

<?php
// ====== CRUD DESTINASI ======
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $lokasi = $_POST['lokasi'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $maps = $_POST['maps'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "uploads/";
    if (!is_dir($folder))
        mkdir($folder, 0777, true);

    if ($gambar != "")
        move_uploaded_file($tmp, $folder . $gambar);

    mysqli_query($koneksi, "INSERT INTO destinasi (nama, lokasi, harga, deskripsi, gambar, maps) VALUES ('$nama','$lokasi','$harga','$deskripsi','$gambar','$maps')");
    echo "<script>alert('Destinasi berhasil ditambahkan!'); window.location='dashboard.php';</script>";
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $lokasi = $_POST['lokasi'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $maps = $_POST['maps'];

    $gambarQuery = "";
    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $folder = "uploads/";
        move_uploaded_file($tmp, $folder . $gambar);
        $gambarQuery = ", gambar='$gambar'";
    }

    mysqli_query($koneksi, "UPDATE destinasi SET nama='$nama', lokasi='$lokasi', harga='$harga', deskripsi='$deskripsi', maps='$maps' $gambarQuery WHERE id=$id");
    echo "<script>alert('Destinasi berhasil diupdate!'); window.location='dashboard.php';</script>";
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM destinasi WHERE id=$id");
    echo "<script>alert('Destinasi berhasil dihapus!'); window.location='dashboard.php';</script>";
}

// ====== CRUD NEWS ======
if (isset($_POST['simpanNews'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "uploads/news/";
    if (!is_dir($folder))
        mkdir($folder, 0777, true);

    if ($gambar != "")
        move_uploaded_file($tmp, $folder . $gambar);

    mysqli_query($koneksi, "INSERT INTO news (judul, isi, gambar, tanggal) VALUES ('$judul','$isi','$gambar','$tanggal')");
    echo "<script>alert('Berita berhasil ditambahkan!'); window.location='dashboard.php?tab=news';</script>";
}

if (isset($_POST['updateNews'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];

    $gambarQuery = "";
    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $folder = "uploads/news/";
        move_uploaded_file($tmp, $folder . $gambar);
        $gambarQuery = ", gambar='$gambar'";
    }

    mysqli_query($koneksi, "UPDATE news SET judul='$judul', isi='$isi', tanggal='$tanggal' $gambarQuery WHERE id=$id");
    echo "<script>alert('Berita berhasil diupdate!'); window.location='dashboard.php?tab=news';</script>";
}

if (isset($_GET['hapusNews'])) {
    $id = intval($_GET['hapusNews']);
    mysqli_query($koneksi, "DELETE FROM news WHERE id=$id");
    echo "<script>alert('Berita berhasil dihapus!'); window.location='dashboard.php?tab=news';</script>";
}

// ====== CRUD HOTEL ======
if (isset($_POST['simpanHotel'])) {
    $nama = $_POST['nama_hotel'];
    $lokasi = $_POST['lokasi'];
    $harga = $_POST['harga_per_malam'];
    $deskripsi = $_POST['deskripsi'];
    $area = $_POST['area_akomodasi'];
    $rating = $_POST['rating'];
    $fasilitas = $_POST['fasilitas_utama'];
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $folder = "uploads/hotel/";
    if (!is_dir($folder))
        mkdir($folder, 0777, true);

    if ($foto != "")
        move_uploaded_file($tmp, $folder . $foto);


    mysqli_query($koneksi, "INSERT INTO hotel (nama_hotel, lokasi, area_akomodasi, deskripsi, harga_per_malam, rating, fasilitas_utama, foto)
                        VALUES ('$nama','$lokasi','$area','$deskripsi','$harga','$rating','$fasilitas','$foto')");

    echo "<script>alert('Hotel berhasil ditambahkan!'); window.location='dashboard.php?tab=hotel';</script>";
}

if (isset($_POST['updateHotel'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_hotel'];
    $lokasi = $_POST['lokasi'];
    $harga = $_POST['harga_per_malam'];
    $deskripsi = $_POST['deskripsi'];
    $area = $_POST['area_akomodasi'];
    $rating = $_POST['rating'];
    $fasilitas = $_POST['fasilitas_utama'];
    $fotoQuery = "";
    if ($_FILES['foto']['name'] != "") {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $folder = "uploads/hotel/";
        move_uploaded_file($tmp, $folder . $foto);
        $fotoQuery = ", foto='$foto'";
    }

    mysqli_query($koneksi, "UPDATE hotel SET 
    nama_hotel='$nama',
    lokasi='$lokasi',
    area_akomodasi='$area',
    deskripsi='$deskripsi',
    harga_per_malam='$harga',
    rating='$rating',
    fasilitas_utama='$fasilitas'
    $fotoQuery
    WHERE id=$id");

    echo "<script>alert('Hotel berhasil diupdate!'); window.location='dashboard.php?tab=hotel';</script>";
}

if (isset($_GET['hapusHotel'])) {
    $id = intval($_GET['hapusHotel']);
    mysqli_query($koneksi, "DELETE FROM hotel WHERE id=$id");
    echo "<script>alert('Hotel berhasil dihapus!'); window.location='dashboard.php?tab=hotel';</script>";
}


?>