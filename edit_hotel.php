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


if (isset($_GET['id_hotel'])) {
    $id = $_GET['id_hotel'];

    // Ambil data hotel berdasarkan ID
    $sql = "SELECT * FROM hotel WHERE id_hotel = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $hotel = $result->fetch_assoc();
    } else {
        echo "<script>
                alert('Data tidak ditemukan!');
                window.location.href = 'data_hotel.php';
              </script>";
        exit;
    }
}

$message = "";
$alert_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_hotel = $_POST['nama_hotel'];

    // Periksa apakah ada gambar baru
    if ($_FILES['gambar_hotel']['name']) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["gambar_hotel"]["name"]);
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($image_file_type, $allowed_types)) {
            $message = "Hanya file JPG, JPEG, PNG, & GIF yang diizinkan!";
            $alert_type = "error";
        } elseif (move_uploaded_file($_FILES["gambar_hotel"]["tmp_name"], $target_file)) {
            // Update dengan gambar baru
            $sql = "UPDATE hotel SET nama_hotel = '$nama_hotel', gambar_hotel = '$target_file' WHERE id_hotel = $id";
        }
    } else {
        // Update tanpa mengganti gambar
        $sql = "UPDATE hotel SET nama_hotel = '$nama_hotel' WHERE id_hotel = $id";
    }

    // Eksekusi query untuk tabel hotel
    if ($conn->query($sql) === TRUE) {
        // Tambahkan query untuk memperbarui nama_hotel pada tabel kamar
        $update_kamar_sql = "UPDATE kamar SET nama_hotel = '$nama_hotel' WHERE id_hotel = $id";

        if ($conn->query($update_kamar_sql) === TRUE) {
            $message = "Data berhasil diupdate!";
            $alert_type = "success";
        } else {
            $message = "Terjadi kesalahan saat memperbarui data kamar: " . $conn->error;
            $alert_type = "error";
        }
    } else {
        $message = "Terjadi kesalahan: " . $conn->error;
        $alert_type = "error";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Hotel</title>
    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Logo footer sosmed -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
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
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h4 class="mt-3">Edit Data Hotel</h4>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="nama_hotel" class="form-label">Nama Hotel</label>
                                <input type="text" class="form-control" id="nama_hotel" name="nama_hotel"
                                    value="<?= htmlspecialchars($hotel['nama_hotel']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="gambar_hotel" class="form-label">Gambar Hotel</label><br>
                                <img src="<?= htmlspecialchars($hotel['gambar_hotel']) ?>" alt="Gambar Hotel"
                                    style="width: 100px; height: auto; margin-bottom: 10px;"><br>
                                <input type="file" class="form-control" id="gambar_hotel" name="gambar_hotel">
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="data_hotel.php" class="btn btn-secondary">Batal</a>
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
        if (result.isConfirmed) {
            window.location.href = 'data_hotel.php'; // Redirect after confirmation
        }
    });
    </script>
    <?php endif; ?>

</body>

</html>