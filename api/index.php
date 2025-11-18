<?php

$languages = $_GET['lang'] ?? 'id';
if (!file_exists("languages/$languages.php")) {
    $language = 'id';
}
require __DIR__ . "/../languages/" . $languages . ".php";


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
<html lang="<?= $languages ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>#AyoKeTAPUT - <?= $lang["title"]; ?></title>
    <link rel="stylesheet" href="style/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="style/slider.css">
    <link rel="shortcut icon" href="assets/logo(2).png" type="image/x-icon">
</head>

<body>
    <div id="preloader">
        <div class="preloader-img">
            <img src="assets/logo(1).png" alt="" loading="lazy">
        </div>
        <div class="spinner"></div>
    </div>

    <nav class="navbar-scroll">
        <div class="nav-header">
            <div class="nav-image">
                <a href="https://maps.app.goo.gl/LqrJSmdQLaKsZ83H7">
                    <img src="assets/logo(2).png" alt="" class="taput-logo" id="logo" loading="lazy">
                </a>
            </div>

            <ul class="navbar" id="navbar">
                <li i class="navbar-list"><a href="index.php?lang=<?= $languages ?>"><?= $lang["nav_home"]; ?></a></li>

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
                    <a href="#">#AyoKeTAPUT <i class="fa-solid fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><i class="fa-solid fa-hotel"></i><a href="hotel.php"><?= $lang["nav_hotel"]; ?></a></li>
                        <li><i class="fa-solid fa-utensils"></i><a
                                href="restaurant.php"><?= $lang["nav_restaurant"]; ?></a></li>
                        <li><i class="fa-solid fa-car"></i><a href="rental.php"><?= $lang["nav_rental"]; ?></a></li>
                        <li><i class="fa-solid fa-money-bill"></i><a href="money.php"><?= $lang["nav_money"]; ?></a>
                        </li>
                        <li><i class="fa-solid fa-plane"></i><a href="tour.php"><?= $lang["nav_tour"]; ?></a></li>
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

            <div class="language-section">
                <li class="navbar-list dropdown">
                    <a href="?lang=<?= $languages ?>" class="main-languages">
                        <img src="<?= $current_flag ?>" alt="<?= strtoupper($languages) ?>" loading="lazy">
                    </a>
                    <ul class="languages dropdown-menu">
                        <li class="<?= activeLang('id', $language) ?>">
                            <a href="?lang=id"><img src="<?= $flags['id'] ?>" alt="ID" loading="lazy"> ID</a>
                        </li>
                        <li class="<?= activeLang('en', $language) ?>">
                            <a href="?lang=en"><img src="<?= $flags['en'] ?>" alt="EN" loading="lazy"> EN</a>
                        </li>
                        <li class="<?= activeLang('jpn', $languages) ?>">
                            <a href="?lang=jpn"><img src="<?= $flags['jpn'] ?>" alt="JPN" loading="lazy"> JP</a>
                        </li>
                        <li class="<?= activeLang('kr', $languages) ?>">
                            <a href="?lang=kr"><img src="<?= $flags['kr'] ?>" alt="KR" loading="lazy"> KR</a>
                        </li>
                        <li class="<?= activeLang('cn', $languages) ?>">
                            <a href="?lang=cn"><img src="<?= $flags['cn'] ?>" alt="CN" loading="lazy"> CN</a>
                        </li>
                        <li class="<?= activeLang('gr', $languages) ?>">
                            <a href="?lang=gr"><img src="<?= $flags['gr'] ?>" alt="GR" loading="lazy"> GR</a>
                        </li>
                        <li class="<?= activeLang('nt', $languages) ?>">
                            <a href="?lang=nt"><img src="<?= $flags['nt'] ?>" alt="NT" loading="lazy"> NT</a>
                        </li>
                        <li class="<?= activeLang('th', $languages) ?>">
                            <a href="?lang=th"><img src="<?= $flags['th'] ?>" alt="TH" loading="lazy"> TH</a>
                        </li>
                    </ul>
                </li>
            </div>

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

    <!-- Slider -->
    <section id="home">
        <div class="slider">
            <div class="slides">
                <div class="slide actives"><img src="assets/slide2-desktop.png" alt="" loading="lazy"></div>
                <div class="slide"><img src="assets/slide1-desktop.png" alt="" loading="lazy"></div>
                <div class="slide"><img src="assets/slide3-desktop.png" alt="" loading="lazy"></div>
                <div class="slide"><img src="assets/slide4-desktop.png" alt="" loading="lazy"></div>
                <div class="slide"><img src="assets/slide5-desktop.png" alt="" loading="lazy"></div>
                <div class="slide"><img src="assets/slide6-desktop.png" alt="" loading="lazy"></div>
                <div class="slide"><img src="assets/slide7-desktop.png" alt="" loading="lazy"></div>
                <div class="slide"><img src="assets/slide8-desktop.png" alt="" loading="lazy"></div>
                <div class="slide"><img src="assets/slide9-desktop.png" alt="" loading="lazy"></div>
            </div>
            <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
            <button class="next" onclick="moveSlide(1)">&#10095;</button>
        </div>
    </section>

    <section class="experience-section fade-side" id="experience-section">
        <div class="experience-text">
            <h2><?= $lang["experience"]; ?></h2>
        </div>
    </section>

    <!-- About -->
    <section id="about-home" class="about fade-in">
        <div class="about-wrap">
            <div class="about_home">
                <div class="img-about_home">
                    <img src="assets/salibkasih.png" alt="" loading="lazy">
                    <h3><?= $lang["about_title"]; ?></h3>
                </div>
            </div>
            <div class="about-bottom">
                <p><?= $lang["about_desc"]; ?></p>
                <img src="assets/Logo.png" alt="" loading="lazy">
            </div>
        </div>
    </section>

    <section id="quote-section" class="quote-container">
        <div class="quote-content">
            <h2 class="quote-text slide-blur"><?= $lang["quote_text"]; ?></h2>
            <p class="quote-author fade-zoom">"Aek Godang, Aek Laut Dos Ni Roha Sibahenna Saut"</p>
        </div>
    </section>

    <?php include __DIR__ . '/../api/map.php'; ?>

    <section id="gallery-section">
        <h2 class="gallery-title"><?= $lang["gallery_title"]; ?></h2>
        <div class="gallery-container">
            <div class="gallery-card"> <img src="assets/Sipaholon.jpg" alt="Wisata Alam Taput" loading="lazy">
                <div class="gallery-info">Air Panas Sipaholon, Sipaholon</div>
            </div>
            <div class="gallery-card"> <img src="assets/TuguAritonang.jpg" alt="Air Terjun Sigura-gura" loading="lazy">
                <div class="gallery-info">Tugu Aritonang, Muara</div>
            </div>
            <div class="gallery-card"> <img src="assets/Sibandang.jpg" alt="Bukit Doa Tarutung" loading="lazy">
                <div class="gallery-info">Pulau Sibandang, Muara</div>
            </div>
            <div class="gallery-card"> <img src="assets/MenaraPandang.jpg" alt="Huta Ginjang" loading="lazy">
                <div class="gallery-info">Menara Pandang, Tarutung</div>
            </div>
        </div>
        <div class="gallery-container">
            <div class="gallery-card"> <img src="assets/QuensFarm.PNG" alt="Wisata Alam Taput" loading="lazy">
                <div class="gallery-info">Quens Farm</div>
            </div>
            <div class="gallery-card"> <img src="assets/AekBatu.png" alt="Air Terjun Sigura-gura" loading="lazy">
                <div class="gallery-info">Aek Batu Manarus</div>
            </div>
            <div class="gallery-card"> <img src="assets/AirSoda.JPEG" alt="Bukit Doa Tarutung" loading="lazy">
                <div class="gallery-info">Air Soda Parbubu</div>
            </div>
            <div class="gallery-card"> <img src="assets/SalibKasih.png" alt="Huta Ginjang" loading="lazy">
                <div class="gallery-info">Salib Kasih, Tarutung</div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-top">
            <div class="footer-image">
                <img src="assets/Logo_Pemkab_Tapanuli_Utara.png" alt="" loading="lazy">
                <img src="assets/logo(1).png" alt="" loading="lazy">
                <img src="assets/AyoKeTaput.png" alt="" loading="lazy">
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