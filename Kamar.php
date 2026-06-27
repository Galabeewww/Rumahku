<?php
if (!isset($_GET['id_hotel'])) {
    header('Location: Home.php');
    exit();
}

require_once('./koneksi.php');

$id_hotel = $_GET['id_hotel'];
$kamarStmt = $conn->prepare("
    SELECT
        k.id_kamar,
        k.tipe_kamar,
        k.gambar_kamar,
        k.deskripsi,
        k.harga
    FROM kamar k
    WHERE k.id_hotel = ?
");
$kamarStmt->bind_param("i", $id_hotel);
$kamarStmt->execute();
$kamarData = $kamarStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$kamarStmt->close();

// Prepare the SQL query to fetch hotel data for the specific id_hotel
$getOneHotel = $conn->prepare("
    SELECT
        id_hotel,
        nama_hotel,
        gambar_hotel
    FROM hotel
    WHERE id_hotel = ?
");
$getOneHotel->bind_param("i", $id_hotel);
$getOneHotel->execute();
$hotel = $getOneHotel->get_result()->fetch_assoc(); // Fetch single row as associative array
$getOneHotel->close();

$getAllHotel = "SELECT id_hotel, nama_hotel, gambar_hotel FROM hotel";
$hotels = $conn->query($getAllHotel)->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <title>RumahKu Apartment and Service</title>
    <link rel="stylesheet" href="CSS/JardinExc.css">
</head>

<body>

    <!-- Home -->
    <div id="home" class="home">
        <div class="menu-home">
            <img src="Logo/LogoRmk.png" class="logo-rmk" alt="Logo Rmk">
            <nav>
                <ul>
                    <li><a href="Home.php#Home">HOME</a></li>
                    <li><a href="Home.php#catalogue">CATALOGUE</a></li>
                    <li><a href="Home.php#aboutus">ABOUT US</a></li>
                    <li><a href="Home.php#service">SERVICE</a></li>
                    <li><a href="Home.php#location">LOCATION</a></li>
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
                <div class="foto kartu1">
                </div>
                <div class="foto kartu2">
                </div>
                <div class="foto kartu3">
                </div>
                <div class="foto kartu4">
                </div>
            </div>
        </div>
    </div>

    <!-- Katalog -->
    <section id="catalogue" class="katalog">
        <div class="container swiper" style="width: 100%">
            <div class="katalog-geser">
                <ul class="katalog-list swiper-wrapper">
                    <?php foreach ($hotels as $hd): ?>
                    <li class="katalog-item swiper-slide">
                        <a href="<?= 'Kamar.php?id_hotel=' . $hd['id_hotel'] ?>" class="katalog-deskripsi">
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


    <!-- Jardin Exclusive -->
    <section id="kamar">
        <div class="container">
            <h3 class="title"><?= $hotel['nama_hotel'] ?></h3>
            <div class="products-container">
                <?php foreach ($kamarData as $d): ?>
                <div class="product" data-name="<?= 'e-' . $d['id_kamar'] ?>">
                    <img src="<?= $d['gambar_kamar'] ?>" alt="<?= $d['tipe_kamar'] ?>">
                    <h3><?= $d['tipe_kamar'] ?></h3>
                    <div class="price">Start From <?= 'Rp.' . number_format($d['harga']) ?></div>
                </div>
                <?php endforeach ?>
            </div>
        </div>

        <div class="products-preview">
            <?php foreach ($kamarData as $d): ?>
            <div class="preview" data-target="<?= 'e-' . $d['id_kamar'] ?>">
                <i class="fas fa-times"></i>
                <img src="<?= $d['gambar_kamar'] ?>" alt="<?= $d['tipe_kamar'] ?>">

                <p> <?= $d['deskripsi'] ?></p>
                <div class="price">Start From <?= 'Rp.' . number_format($d['harga']) ?></div>
                <div class="buttons">
                    <a href="https://wa.me/6281324838508?text=Haiii%2C%20Terima%20Kasih%20sudah%20menggunakan%20layanan%20RumahKu%20Property%20Management%20and%20Service%0A%0A%0AMau%20pesan%20kamar%20%3F%20bagi%20pelanggan%20yang%20ingin%20reservasi%20yuk%20isi%20data%20diri%20untuk%20proses%20booking%0A%0ANama%3A%0ANo.%20HP%3A%0AAlamat%3A%0ALokasi%20Apartment%20%3A%0ATipe%20Kamar%3A%0ATanggal%20check-in%3A%0ATanggal%C2%A0check-out%3A"
                        target="_blank">Book Via WhatsApp
                        Now</a>
                    <!-- <a href="#" class="buy">Book Now</a> -->
                </div>
            </div>
            <?php endforeach ?>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script src="JavaScript/JardinExc.js"></script>


</body>

</html>