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


?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hotel</title>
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
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm mb-5" style="padding: 10px;">
                    <div class="card-body">
                        <h3 class="mb-4 text-center">Data Hotel Rumahku</h3>
                        <div class="text-end mb-3">
                            <a href="tambah_hotel.php" class="btn btn-success btn-sm">
                                <i class="fas fa-plus-circle"></i> Tambah Hotel
                            </a>
                        </div>
                        <table id="hotelTable" class="table table-striped table-hover">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Hotel</th>
                                    <th>Gambar Hotel</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Query untuk mendapatkan data hotel
                                $sql = "SELECT * FROM hotel";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    $no = 1;
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td class='text-center'>" . $no++ . "</td>";
                                        echo "<td>" . htmlspecialchars($row['nama_hotel']) . "</td>";
                                        echo "<td class='text-center'>
                                                <a href='#' data-bs-toggle='modal' data-bs-target='#imageModal" . $row['id_hotel'] . "'>
                                                    <img src='" . htmlspecialchars($row['gambar_hotel']) . "' alt='Gambar Hotel' style='width: 100px; height: auto;'>
                                                </a>
                                              </td>";
                                        echo "<td class='text-center'>
                                                    <a href='edit_hotel.php?id_hotel=" . $row['id_hotel'] . "' class='btn btn-warning btn-sm'>
                                                        <i class='fas fa-edit'></i> Edit
                                                    </a>
                                                    <button class='btn btn-danger btn-sm' onclick=\"confirmDelete(" . $row['id_hotel'] . ")\">
                                                        <i class='fas fa-trash-alt'></i> Hapus
                                                    </button>
                                                </td>";
                                        echo "</tr>";

                                        // Modal for image preview
                                        echo "<div class='modal fade' id='imageModal" . $row['id_hotel'] . "' tabindex='-1' aria-labelledby='imageModalLabel' aria-hidden='true'>
                                                <div class='modal-dialog'>
                                                    <div class='modal-content'>
                                                        <div class='modal-header'>
                                                            <h5 class='modal-title' id='imageModalLabel'>Gambar Hotel</h5>
                                                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                                                        </div>
                                                        <div class='modal-body text-center'>
                                                            <img src='" . htmlspecialchars($row['gambar_hotel']) . "' alt='Gambar Hotel' class='img-fluid'>
                                                        </div>
                                                        <div class='modal-footer'>
                                                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                              </div>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center'>Tidak ada data hotel.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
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
    <script>
    $(document).ready(function() {
        $('#hotelTable').DataTable();
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Kirim permintaan AJAX untuk menghapus data
                $.ajax({
                    url: 'delete_hotel.php', // File PHP untuk menangani penghapusan
                    type: 'POST',
                    data: {
                        id: id // Pastikan ID yang benar dikirim
                    },
                    success: function(response) {
                        // Menampilkan pesan sukses jika berhasil
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response, // Menampilkan pesan dari server
                            icon: 'success',
                            confirmButtonColor: '#3085d6',
                        }).then(() => {
                            location.reload(); // Memuat ulang halaman setelah data dihapus
                        });
                    },
                    error: function() {
                        // Menampilkan pesan error jika terjadi masalah saat menghapus data
                        Swal.fire({
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat menghapus data.',
                            icon: 'error',
                            confirmButtonColor: '#3085d6',
                        });
                    }
                });
            }
        });
    }
    </script>

</body>

</html>