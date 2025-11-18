<?php
$languages = $_GET['lang'] ?? 'id';
if (!file_exists("languages/$languages.php")) {
    $language = 'id';
}
require __DIR__ . "/languages/" . $languages . ".php";

$languages = $_GET['lang'] ?? 'id';

$flags = [
    'id' => 'assets/Flag_of_Indonesia.svg.png',
    'en' => 'assets/Flag_of_the_United_kingdom_(3-5).svg.png',
    'jpn' => 'assets/Flag_of_Japan.svg.png',
    'kr' => 'assets/Flag_of_South_Korea.svg.png',
    'cn' => "assets/Flag_of_the_People's_Republic_of_China.svg.png",
    'gr' => 'assets/Flag_of_Germany.svg.png',
    'nt' => 'assets/Flag_of_the_Netherlands.svg.png',
    'th' => 'assets/Flag_of_Thailand.svg.png'
];

$current_flag = $flags[$languages] ?? $flags['id'];

function activeLang($code, $current)
{
    return $code === $current ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="<?= $language ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang["title-news"] ?></title>
    <link rel="stylesheet" href="style/main.css">
    <link rel="stylesheet" href="style/slider.css">
    <link rel="stylesheet" href="style/news.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="shortcut icon" href="assets/logo(2).png" type="image/x-icon">
</head>

<body>
    <div id="preloader">
        <div class="preloader-img">
            <img src="assets/logo(1).png" alt="">
        </div>
        <div class="spinner"></div>
    </div>

    <nav class="navbar-scroll">
        <div class="nav-header">
            <div class="nav-image">
                <a href="https://maps.app.goo.gl/LqrJSmdQLaKsZ83H7">
                    <img src="assets/logo(2).png" alt="" class="taput-logo" id="logo">
                </a>
            </div>

            <ul class="navbar" id="navbar">
                <li class="navbar-list"><a href="index.php?lang=<?= $languages ?>"><?= $lang["nav_home"]; ?></a></li>

                <li class="navbar-list dropdown">
                    <a href="destination.php?lang=<?= $languages ?>"><?= $lang["nav_destination"]; ?> <i
                            class="fa-solid fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><i class="fa-solid fa-umbrella-beach"></i><a href="#"><?= $lang["nav_nature"]; ?></a></li>
                        <li><i class="fa-solid fa-plant-wilt"></i><a href="#"><?= $lang["nav_agro"]; ?></a></li>
                        <li><i class="fa-solid fa-bowl-food"></i><a href="#"><?= $lang["nav_culinary"]; ?></a></li>
                    </ul>
                </li>

                <li class="navbar-list dropdown">
                    <a href="#"><i class="fa-solid fa-caret-down"></i>#AyoKeTAPUT</a>
                    <ul class="dropdown-menu">
                        <li><i class="fa-solid fa-hotel"></i><a href="#"><?= $lang["nav_hotel"]; ?></a></li>
                        <li><i class="fa-solid fa-utensils"></i><a href="#"><?= $lang["nav_restaurant"]; ?></a></li>
                        <li><i class="fa-solid fa-car"></i><a href="#"><?= $lang["nav_rental"]; ?></a></li>
                        <li><i class="fa-solid fa-money-bill"></i><a href="#"><?= $lang["nav_money"]; ?></a></li>
                        <li><i class="fa-solid fa-plane"></i><a href="#"><?= $lang["nav_tour"]; ?></a></li>
                    </ul>
                </li>

                <li class="navbar-list"><i class="fa-solid fa-newspaper"></i>
                    <a href="news.php?lang=<?= $languages ?>"><?= $lang["nav_news"]; ?></a>
                </li>
                <li class="navbar-list"><a href="about.php?lang=<?= $languages ?>"><?= $lang["nav_about"]; ?></a></li>

                <li class="mobile-icons">
                    <div class="icon-group">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <i class="fa-solid fa-bookmark"></i>
                        <a href="login.php" target="_blank"><i class="fa-solid fa-user"></i></a>
                    </div>
                </li>
            </ul>

            <li class="navbar-list dropdown">
                <a href="?lang=<?= $languages ?>" class="main-languages">
                    <img src="<?= $current_flag ?>" alt="<?= strtoupper($languages) ?>">
                </a>
                <ul class="languages dropdown-menu">
                    <li class="<?= activeLang('id', $language) ?>">
                        <a href="?lang=id"><img src="<?= $flags['id'] ?>" alt="ID"> ID</a>
                    </li>
                    <li class="<?= activeLang('en', $language) ?>">
                        <a href="?lang=en"><img src="<?= $flags['en'] ?>" alt="EN"> EN</a>
                    </li>
                    <li class="<?= activeLang('jpn', $languages) ?>">
                        <a href="?lang=jpn"><img src="<?= $flags['jpn'] ?>" alt="JPN"> JP</a>
                    </li>
                    <li class="<?= activeLang('kr', $languages) ?>">
                        <a href="?lang=kr"><img src="<?= $flags['kr'] ?>" alt="KR"> KR</a>
                    </li>
                    <li class="<?= activeLang('cn', $languages) ?>">
                        <a href="?lang=cn"><img src="<?= $flags['cn'] ?>" alt="CN"> CN</a>
                    </li>
                    <li class="<?= activeLang('gr', $languages) ?>">
                        <a href="?lang=gr"><img src="<?= $flags['gr'] ?>" alt="GR"> GR</a>
                    </li>
                    <li class="<?= activeLang('nt', $languages) ?>">
                        <a href="?lang=nt"><img src="<?= $flags['nt'] ?>" alt="NT"> NT</a>
                    </li>
                    <li class="<?= activeLang('th', $languages) ?>">
                        <a href="?lang=th"><img src="<?= $flags['th'] ?>" alt="TH"> TH</a>
                    </li>
                </ul>
            </li>

            <ul class="nav-icon desktop-icons">
                <li><i class="fa-solid fa-bookmark"></i></li>
                <li><a href="login.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>

            <div class="hamburger" id="hamburger">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </nav>

    <div class="overlay" id="overlay"></div>

    <section id="home">
        <div class="slider">
            <div class="slides">
                <div class="slide actives"><img src="assets/3.png" alt=""></div>
                <div class="slide"><img src="assets/2.png" alt=""></div>
                <div class="slide"><img src="assets/4.png" alt=""></div>
                <div class="slide"><img src="assets/5.png" alt=""></div>
                <div class="slide"><img src="assets/6.png" alt=""></div>
                <div class="slide"><img src="assets/7.png" alt=""></div>
                <div class="slide"><img src="assets/8.png" alt=""></div>
                <div class="slide"><img src="assets/9.png" alt=""></div>
            </div>
            <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
            <button class="next" onclick="moveSlide(1)">&#10095;</button>
        </div>
    </section>

    <!-- ===== SECTION NEWS ===== -->
    <section id="news">
        <h1 class="section-title"><?= $lang["section-title-news"] ?></h1>
        <div class="news-section">
            <?php
            include __DIR__ . "/../connection.php";
            $data = mysqli_query($koneksi, "SELECT * FROM news ORDER BY tanggal DESC");
            if (mysqli_num_rows($data) == 0) {
                echo "<p style='text-align:center; width:100%;'>" . $lang["empty-news"] . "</p>";
            }

            while ($d = mysqli_fetch_array($data)) {
                ?>
                <div class="news-card">
                    <h2><?= htmlspecialchars($d['judul']); ?></h2>
                    <?php if (!empty($d['gambar'])): ?>
                        <img src="uploads/news/<?= htmlspecialchars($d['gambar']); ?>"
                            alt="<?= htmlspecialchars($d['judul']); ?>">
                    <?php else: ?>
                        <img src="assets/no-image.png" alt="No Image">
                    <?php endif; ?>
                    <p><?= nl2br(substr($d['isi'], 0, 150)); ?>...</p>
                    <div class="news-meta">
                        <small><i class="fa-solid fa-calendar-days"></i>
                            <?= date("d M Y", strtotime($d['tanggal'])); ?></small>
                    </div>
                    <a href="news_detail.php?id=<?= $d['id']; ?>" class="btn-detail">Lihat Selengkapnya</a>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer>
        <div class="footer-top">
            <div class="footer-image">
                <img src="assets/Logo_Pemkab_Tapanuli_Utara.png" alt="">
                <img src="assets/logo(1).png" alt="">
                <img src="assets/AyoKeTaput.png" alt="">
            </div>
            <div class="footer-list">
                <ul class="footer">
                    <li><a href="index.php?lang=<?= $language ?>"><?= $lang["nav_home"]; ?></a></li>
                    <li><a href="destination.php?lang=<?= $language ?>"><?= $lang["nav_destination"]; ?></a></li>
                    <li><a href="#"><?= $lang["nav_taput"]; ?></a></li>
                    <li><a href="news.php?lang=<?= $language ?>"><?= $lang["nav_news"]; ?></a></li>
                    <li><a href="about.php?lang=<?= $language ?>"><?= $lang["nav_about"]; ?></a></li>
                </ul>
            </div>
        </div>
        <small><?= $lang["footer_rights"]; ?></small>
    </footer>

    <script src="script/main.js"></script>
    <script src="script/slider.js"></script>
</body>

</html>