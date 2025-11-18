<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajahi Tapanuli Utara</title>
    <link rel="stylesheet" href="style/main.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Momo+Trust+Display&display=swap');

        html,
        body {
            height: 100%;
            margin: 0;
            font-family: "lato", sans-serif;
        }

        .about-map {
            height: 10vh;
            margin-top: 10px;
            background-color: #ffffff55;
        }

        .about-map h1 {
            font-family: "Momo Trust Display", sans-serif;
            font-weight: 400;
            font-size: 45px;
        }

        .about-map h1,
        h3 {
            justify-content: center;
            display: flex;

        }

        #map {
            height: 80vh;
            width: 100%;
        }

        .container {
            display: flex;
            height: 80vh;
            width: 100%;
            overflow: hidden;
        }

        #map {
            flex: 1;
        }

        .info-panel {
            width: 0;
            background: #fff;
            box-shadow: -2px 0 8px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            transition: width 0.4s ease;
            display: flex;
            flex-direction: column;
        }

        .info-panel.open {
            width: 360px;
        }

        .info-header {
            background: #000000ff;
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            font-size: 18px;
        }

        .info-content {
            padding: 15px;
            overflow-y: auto;
        }

        .info-content img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .info-content p {
            font-size: 14px;
            color: #444;
            line-height: 1.6;
            text-align: justify;
        }

        .close-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
            align-self: center;
        }

        /* Hover efek */
        path.leaflet-interactive {
            transition: transform 0.25s ease, filter 0.25s ease;
        }

        path.leaflet-interactive:hover {
            filter: drop-shadow(0px 0px 6px #ffffffff);
        }

        @media (max-width: 768px) {
            .about-map {
                height: 20vh;
            }

            .about-map h1,
            h3 {
                text-align: center;
            }

            #map {
                height: 60vh;
            }
        }
    </style>
</head>

<body>
    <div class="about-map">
        <h1>ENJOY NEIGHBORHOOD</h1>
        <h3>Telling you all information around North Tapanuli Area</h3>
    </div>
    <br>
    <div class="container">
        <div id="map"></div>

        <div class="info-panel" id="infoPanel">
            <div class="info-header" id="infoTitle">Pilih Kecamatan</div>
            <div class="info-content" id="infoContent">
                <p>Klik salah satu kecamatan pada peta untuk melihat deskripsinya.</p>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // 🔹 Inisialisasi peta
        var map = L.map('map').setView([2.0, 99.1], 10);
        map.dragging.disable();
        map.touchZoom.disable();
        map.doubleClickZoom.disable();
        map.scrollWheelZoom.disable();
        map.boxZoom.disable();
        map.keyboard.disable();
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 10,
            minZoom: 10,
            dragging: false,
            scrollWheelZoom: false,
            doubleClickZoom: false,
            boxZoom: false,
            keyboard: false,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var dataKecamatan = {
            "TARUTUNG": {
                deskripsi: "Tarutung merupakan ibu kota Kabupaten Tapanuli Utara. Dikenal sebagai kota wisata rohani dengan Salib Kasih yang ikonik.",
                gambar: "assets/kecamatan/tarutung.png"
            },
            "SIBORONG-BORONG": {
                deskripsi: "Kecamatan dengan Bandara Silangit, gerbang utama menuju Danau Toba, dikelilingi panorama perbukitan dan sawah.",
                gambar: "assets/kecamatan/siborongborong.jpg"
            },
            "ADIANKOTING": {
                deskripsi: "Daerah pertanian yang subur dan menjadi jalur utama antara Tarutung dan Siborongborong.",
                gambar: "assets/kecamatan/adiankoting.jpg"
            },
            "SIATAS BARITA": {
                deskripsi: "Dikenal dengan udara sejuk dan pemandangan alam yang indah di ketinggian pegunungan.",
                gambar: "assets/kecamatan/siatas_barita.jpg"
            },
            "PARMONANGAN": {
                deskripsi: "Kecamatan yang kaya dengan hasil hutan dan panorama lembah yang mempesona.",
                gambar: "assets/kecamatan/parmonangan.jpg"
            },
            "SIPAHUTAR": {
                deskripsi: "Sipahutar adalah sebuah kecamatan yang berada di Kabupaten Tapanuli Utara, Provinsi Sumatera Utara, Indonesia. Ibu kota kecamatan ini terletak di Desa Sipahutar I.",
                gambar: "assets/kecamatan/sipahutar.jpg"
            },
            "SIPOHOLON": {
                deskripsi: "Sipoholon merupakan salah satu daerah bona pasogit atau kampung halaman bagi mereka suku bangsa Batak khususnya keturunan Raja Naipospos (Sibagariang-Hutauruk-Simanungkalit-Situmeang-Marbun)",
                gambar: "assets/kecamatan/sipoholon.jpg"
            },
            "SIATAS BARITA": {
                deskripsi: "Kecamatan ini merupakan pemekaran dari kecamatan Tarutung. Ditetapkan sebagai Kecamatan persiapan tanggal 9 September 2002, Camat Persiapan adalah Ir. Marco Panggabean dan ditetapkan sebagai kecamatan Defenitif pada tanggal 27 Desember 2002 oleh Bupati Tapanuli Utara, Dr. RE Nainggolan, M.M. dengan melantik Camat Defenitif Pertama Ir. Marco Panggabean.",
                gambar: "assets/kecamatan/siatas barita.jpg"
            },
            "PURBA TUA": {
                deskripsi: "Purba Tua (ditulis juga sebagai Purbatua) adalah sebuah kecamatan di Kabupaten Tapanuli Utara, provinsi Sumatera Utara, Indonesia. Ibu kota kecamatan ini berada di desa Parsaoran Janji Angkola.",
                gambar: "assets/kecamatan/purba tua.jpg"
            },
            "PAHAE JULU": {
                deskripsi: "Kecamatan yang kaya dengan hasil hutan dan panorama lembah yang mempesona.",
                gambar: "assets/kecamatan/parmonangan.jpg"
            },
            "PAHAE JAE": {
                deskripsi: "Kecamatan yang kaya dengan hasil hutan dan panorama lembah yang mempesona.",
                gambar: "assets/kecamatan/parmonangan.jpg"
            },
            "PAGARAN": {
                deskripsi: "Kecamatan yang kaya dengan hasil hutan dan panorama lembah yang mempesona.",
                gambar: "assets/kecamatan/parmonangan.jpg"
            },
            "GAROGA": {
                deskripsi: "Kecamatan yang kaya dengan hasil hutan dan panorama lembah yang mempesona.",
                gambar: "assets/kecamatan/parmonangan.jpg"
            },
            "MUARA": {
                deskripsi: "Kecamatan yang kaya dengan hasil hutan dan panorama lembah yang mempesona.",
                gambar: "assets/kecamatan/parmonangan.jpg"
            },
            "PANGARIBUAN": {
                deskripsi: "Kecamatan yang kaya dengan hasil hutan dan panorama lembah yang mempesona.",
                gambar: "assets/kecamatan/parmonangan.jpg"
            },
        };

        function showInfo(nama, data) {
            const panel = document.getElementById('infoPanel');
            const title = document.getElementById('infoTitle');
            const content = document.getElementById('infoContent');

            panel.classList.add('open');
            title.textContent = nama;
            content.innerHTML = `
        <img src="${data.gambar}" alt="${nama}">
        <p>${data.deskripsi}</p>
        <button class="close-btn" onclick="closeInfo()">Tutup</button>
      `;
        }

        function closeInfo() {
            document.getElementById('infoPanel').classList.remove('open');
        }

        fetch('tapanuli_utara_kecamatan.geojson')
            .then(res => res.json())
            .then(data => {
                var geojson = L.geoJSON(data, {
                    style: {
                        color: '#000000ff',
                        weight: 1.5,
                        fillColor: '#3ca223ff',
                        fillOpacity: 1
                    },
                    onEachFeature: function (feature, layer) {
                        var nama = feature.properties.NAMOBJ;
                        var info = dataKecamatan[nama?.toUpperCase()];

                        layer.on('mouseover', function (e) {
                            e.target.setStyle({
                                weight: 3,
                                fillColor: '#34871fff',
                                fillOpacity: 1
                            });
                            e.target._path.style.transformOrigin = 'center';
                            e.target._path.style.transform = 'scale(1.0)';
                            e.target.bringToFront();
                        });

                        layer.on('mouseout', function (e) {
                            geojson.resetStyle(e.target);
                            e.target._path.style.transform = 'scale(1)';
                        });

                        layer.on('click', function () {
                            if (info) {
                                showInfo(nama, info);
                            } else {
                                showInfo(nama, {
                                    deskripsi: "Belum ada informasi untuk kecamatan ini.",
                                    gambar: "assets/default.jpg"
                                });
                            }
                        });
                    }
                }).addTo(map);
            });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>

</body>

</html>