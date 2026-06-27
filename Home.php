<?php
include 'koneksi.php';

$hotelSql = "SELECT
    id_hotel,
    nama_hotel,
    gambar_hotel
FROM hotel";
$hotelData = $conn->query($hotelSql)->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward" />
    <!-- Link SwiperJS CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Logo footer sosmed -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
    <title>RumahKu Apartment and Service</title>
    <link rel="stylesheet" href="CSS/Home.css" />
</head>

<body>
    <!-- Home -->
    <div id="home" class="home">
        <div class="menu-home">
            <img src="Logo/LogoRmk.png" class="logo-rmk" alt="Logo Rmk" />
            <nav>
                <ul>
                    <li><a href="#home">HOME</a></li>
                    <li><a href="#catalogue">CATALOGUE</a></li>
                    <li><a href="#aboutus">ABOUT US</a></li>
                    <li><a href="#service">OUR SERVICE</a></li>
                    <li><a href="#location">LOCATION</a></li>
                </ul>
            </nav>
        </div>

        <div class="home-judul">
            <div class="col">
                <h1>RumahKu Property Management and Service</h1>
                <p>One stop solution for your flats!</p>
                <button type="button">Hit Us Up</button>
            </div>

            <div class="col">
                <div class="foto kartu1"></div>
                <div class="foto kartu2"></div>
                <div class="foto kartu3"></div>
                <div class="foto kartu4"></div>
            </div>
        </div>
    </div>

    <!-- Katalog -->
    <section id="catalogue" class="katalog">
        <div class="container swiper" style="width: 100%">
            <div class="katalog-geser">
                <ul class="katalog-list swiper-wrapper">
                    <?php foreach ($hotelData as $hd): ?>
                    <li class="katalog-item swiper-slide">
                        <a href="<?= 'Kamar.php?id_hotel=' . $hd['id_hotel'] ?>#kamar" class="katalog-deskripsi">
                            <img src="<?= $hd['gambar_hotel'] ?>" class="katalog-gambar" alt="<?= $hd['nama_hotel'] ?>">
                            <center>
                                <p class="badge jardin s"><?= $hd['nama_hotel'] ?></p>
                                <h2 class="katalog-isi"></h2>
                            </center>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <div class="swiper-pagination"></div>
                <div class="swiper-slide-button swiper-button-prev"></div>
                <div class="swiper-slide-button swiper-button-next"></div>
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section id="aboutus" class="sosmed">
        <div class="sosmed-konten">
            <div class="sosmed-deskripsi">
                <h1>
                    Kunjungi <br />
                    Social Media Kami
                </h1>
                <p>Informasi unit, video room tour, dan penawaran spesial ditayangkan eksklusif di akun kami.</p>
                <div class="sosmed-logo">
                    <a href="https://www.instagram.com/rumahku.group?igsh=bzRwdXMxYWcxaXll"><img src="Logo/Ig1.png"
                            alt="TikTok" /></a>
                    <a href="https://www.tiktok.com/@rumahku.group?_t=8pDT1AZGjCx&_r=1"><img src="Logo/Tiktok1.png"
                            alt="Instagram" /></a>
                </div>
            </div>
            <div class="sosmed-foto">
                <img src="Logo/phone.png" alt="Foto Sosmed" />
            </div>
        </div>
    </section>

    <!-- Service -->
    <section id="service" class="service">
        <div class="service-konten">
            <div class="service-deskripsi">
                <h1>Fitur lainnya di RumahKu</h1>
                <h2>Property Management & Services</h2>
                <p>
                    Kami menyediakan : <br />
                    1. Jasa Laundry <br />
                    2. Jasa Cleaning Unit <br />
                    3. Jasa Perbaikan <br />
                    4. Jasa Cuci Mobil <br />
                    5. Jasa Pindahan
                </p>
                <button class="service-tombol">Selengkapnya</button>
            </div>
            <div class="service-logo">
                <img src="Logo/Apart.png" alt="Service" />
                <img src="Logo/Ac.png" alt="Service" />
                <img src="Logo/Carwash.png" alt="Service" />
                <img src="Logo/Hanger.png" alt="Service" />
            </div>
        </div>
    </section>

    <!-- OTA -->
    <section class="ota">
        <div class="ota-konten">
            <h1>
                Kami Tersedia di <br />
                <span>Online Travel Agency</span> favoritmu!
            </h1>
            <div class="ota-logo">
                <img src="Logo/Airbnb.png" alt="OTA" />
                <img src="Logo/Tiketcom.png" alt="OTA" />
                <img src="Logo/Traveloka.png" alt="OTA" />
            </div>
        </div>
    </section>

    <!-- Maps -->
    <section id="location" class="maps">
        <iframe src="https://www.google.com/maps/d/u/0/embed?mid=1gMIarWByGgjjaskW_rykevpvLbUwZb4&ehbc=2E312F"
            title="Maps Rmk"></iframe>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-konten">
            <div class="baris">
                <div class="footer-col">
                    <h4>About Us</h4>
                    <ul>
                        <li>Rumahku group telah melayani tamu sejak tahun 2018. Mengelola properti dan menyediakan
                            tempat istirahat nyaman merupakan prioritas kami.</li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="#home">Property Management</a></li>
                        <li><a href="#catalogue">Apartment Rental</a></li>
                        <li><a href="LaFavilla.html#villa">Villa Rental</a></li>
                        <li><a href="#service">Maintenance</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Visit Us</h4>
                    <ul>
                        <li><a href="JardinStd.html#jardinstd">Apartment Jardin Cihampelas Standart</a></li>
                        <li><a href="JardinExc.html#jardinexc">Apartment Jardin Cihampelas Exclusive</a></li>
                        <li><a href="Gateway.html#gateway">Apartment Gateway Pasteur</a></li>
                        <li><a href="LaFavilla.html#villa">Villa</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <div class="footer-sosmed">
                        <ul>
                            <li>
                                <a href="https://www.instagram.com/rumahku.group?igsh=bzRwdXMxYWcxaXll"
                                    aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.tiktok.com/@rumahku.group?_t=8pDT1AZGjCx&_r=1"
                                    aria-label="Tiktok"><i class="fab fa-tiktok"></i></a>
                                <a href="#"><i class="fab fa-whatsapp" aria-label="Whatsapp"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-copyright">
            <p>&copy; 2024 Rumahku Group</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script src="JavaScript/Home.js"></script>
</body>

</html>