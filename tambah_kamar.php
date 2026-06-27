<?php

session_start(); // Memulai session

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    // Jika belum login, arahkan ke halaman login
    header('Location: login.php');
    exit;
}


// Koneksi ke database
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


// Inisialisasi pesan dan jenis alert
$message = "";
$alert_type = "";

// Proses input data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_hotel = $_POST['id_hotel'];
    $nama_hotel = $_POST['nama_hotel'];
    $tipe_kamar = $_POST['tipe_kamar'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    // Proses upload gambar
    if (isset($_FILES['gambar_kamar']) && $_FILES['gambar_kamar']['error'] === UPLOAD_ERR_OK) {
        $gambar_kamar = $_FILES['gambar_kamar'];
        $gambar_name = time() . '-' . basename($gambar_kamar['name']);
        $gambar_tmp_name = $gambar_kamar['tmp_name'];
        $gambar_target = 'uploads_kamar/' . $gambar_name;

        // Pastikan file yang diupload adalah gambar
        $imageFileType = strtolower(pathinfo($gambar_target, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'png', 'jpeg', 'gif'];
        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($gambar_tmp_name, $gambar_target)) {
                // Query untuk menyimpan data kamar beserta gambar
                $query = "INSERT INTO kamar (id_hotel, nama_hotel, tipe_kamar, deskripsi, harga, gambar_kamar) 
                          VALUES ($id_hotel, '$nama_hotel', '$tipe_kamar', '$deskripsi', '$harga', '$gambar_target')";

                if (mysqli_query($conn, $query)) {
                    $message = "Data kamar berhasil disimpan!";
                    $alert_type = "success";
                } else {
                    $message = "Gagal menyimpan data kamar: " . mysqli_error($conn);
                    $alert_type = "error";
                }
            } else {
                $message = "Gagal mengupload gambar!";
                $alert_type = "error";
            }
        } else {
            $message = "Hanya gambar dengan ekstensi JPG, JPEG, PNG, atau GIF yang diperbolehkan!";
            $alert_type = "error";
        }
    } else {
        // Query untuk menyimpan data kamar tanpa gambar
        $query = "INSERT INTO kamar (id_hotel, nama_hotel, tipe_kamar, deskripsi, harga) 
                  VALUES ($id_hotel, '$nama_hotel', '$tipe_kamar', '$deskripsi', '$harga')";

        if (mysqli_query($conn, $query)) {
            $message = "Data kamar berhasil disimpan!";
            $alert_type = "success";
        } else {
            $message = "Gagal menyimpan data kamar: " . mysqli_error($conn);
            $alert_type = "error";
        }
    }
}

// Ambil daftar hotel dari tabel hotel
$query_hotel = "SELECT id_hotel, nama_hotel FROM hotel";
$result_hotel = mysqli_query($conn, $query_hotel);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Kamar</title>
    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            <div class="col-md-6">
                <div class="card shadow-sm mb-5">
                    <div class="card-header text-center">
                        <h4 class="mt-3">Tambah Data Kamar</h4>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="id_hotel" class="form-label">Nama Hotel</label>
                                <select class="form-select" id="id_hotel" name="id_hotel" required>
                                    <option value="">-- Pilih Hotel --</option>
                                    <?php
                                    // Fetch data hotel dan masukkan id_hotel sebagai value
                                    while ($row = mysqli_fetch_assoc($result_hotel)) {
                                        echo "<option value='{$row['id_hotel']}' data-nama-hotel='{$row['nama_hotel']}'>{$row['nama_hotel']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="nama_hotel" class="form-label">Nama Hotel (Otomatis)</label>
                                <input type="text" class="form-control" id="nama_hotel" name="nama_hotel" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="tipe_kamar" class="form-label">Tipe Kamar</label>
                                <input type="text" class="form-control" id="tipe_kamar" name="tipe_kamar" required>
                            </div>
                            <div class="mb-3">
                                <label for="gambar_kamar" class="form-label">Gambar Kamar</label>
                                <input type="file" class="form-control" id="gambar_kamar" name="gambar_kamar">
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"
                                    required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="text" class="form-control" id="harga" name="harga" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="data_kamar.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($message)): ?>
    <script>
    Swal.fire({
        title: '<?php echo ucfirst($alert_type); ?>',
        text: '<?php echo $message; ?>',
        icon: '<?php echo $alert_type; ?>',
        confirmButtonText: 'OK'
    }).then((result) => {
        if (result.isConfirmed && '<?php echo $alert_type; ?>' === 'success') {
            window.location.href = 'data_kamar.php'; // Redirect setelah konfirmasi
        }
    });
    </script>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript untuk mengisi otomatis nama hotel -->
    <script>
    document.getElementById('id_hotel').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const namaHotel = selectedOption.getAttribute('data-nama-hotel');
        document.getElementById('nama_hotel').value = namaHotel || '';
    });
    </script>
</body>

</html>