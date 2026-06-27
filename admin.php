<?php
session_start(); // Memulai session


// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    // Jika belum login, arahkan ke halaman login
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

// Ambil username dari session
$username = $_SESSION['username'];

// Query untuk mengambil data pengguna berdasarkan username
$query = "SELECT username FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);

// Periksa apakah data ditemukan
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $username = $row['username']; // Menyimpan username pengguna
} else {
    $username = "Pengguna"; // Jika tidak ada data
}

// Query untuk menghitung jumlah hotel
$hotelQuery = "SELECT COUNT(*) AS total_hotel FROM hotel";
$hotelResult = mysqli_query($conn, $hotelQuery);
$hotelRow = mysqli_fetch_assoc($hotelResult);
$totalHotel = $hotelRow['total_hotel']; // Menyimpan jumlah hotel

// Query untuk mengambil nama hotel
$hotelListQuery = "SELECT nama_hotel FROM hotel";
$hotelListResult = mysqli_query($conn, $hotelListQuery);
$hotelList = [];
while ($row = mysqli_fetch_assoc($hotelListResult)) {
    $hotelList[] = $row['nama_hotel']; // Menyimpan nama hotel
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin</title>
    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Logo footer sosmed -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <!-- Link DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
    body {
        font-family: 'Rubik', sans-serif;
    }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">RumahKu Admin Service</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="data_hotel.php">Data Hotel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="data_kamar.php">Data Kamar</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <?php echo htmlspecialchars($username); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="login.php">Logout</a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Selamat Datang, <?php echo htmlspecialchars($username); ?></h1>
        <p class="mt-4">
            <i>Note : Klik Data Hotel pada navbar untuk melakukan crud Data Hotel</i> <br>
            <i>Note : Klik Data Kamar pada navbar untuk melakukan crud Data Kamar pada Data Hotel yang telah diisi</i>
        </p>
        <!-- Card untuk menampilkan jumlah hotel dengan ikon -->
        <div class="card mt-4" style="width: 18rem;">
            <div class="card-body">
                <h3 class="card-title">
                    <i class="fas fa-hotel"></i> Data Hotel
                </h3>
                <hr>
                <p class="card-text">Terdapat <?php echo $totalHotel; ?> hotel di database.</p>
                <!-- Tombol untuk membuka modal -->
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#hotelModal">
                    Lihat Daftar Hotel
                </button>
            </div>
        </div>
    </div>

    <!-- Modal untuk menampilkan daftar hotel -->
    <div class="modal fade" id="hotelModal" tabindex="-1" aria-labelledby="hotelModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="hotelModalLabel">Daftar Hotel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Daftar hotel -->
                    <ul class="list-group">
                        <?php foreach ($hotelList as $hotel): ?>
                        <li class="list-group-item"><?php echo htmlspecialchars($hotel); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <!-- SweetAlert2 Script -->

</body>

</html>