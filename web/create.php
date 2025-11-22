<?php include 'config.php';

if (isset($_POST['submit'])) {
    $Judul = $_POST['Judul'];
    $sub_judul = $_POST['sub_judul'];
    $kategori = $_POST['kategori'];
    $Tanggal = $_POST['Tanggal'];
    $Deadline = $_POST['Deadline'];
    $Deskripsi = $_POST['Deskripsi'];

    mysqli_query($conn, "INSERT INTO tp(Judul, sub_judul, kategori, Tanggal, Deadline, Deskripsi) VALUES('$Judul','$sub_judul', '$kategori', '$Tanggal', '$Deadline', '$Deskripsi')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aslab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins';
        }

        .navbar {
            background: #0d2747;
        }

        .navbar-brand {
            color: white;
        }

        .btn-simpan {
            background-color: #3DC1D3;
            color: white;
            border-radius: 5px;
        }

        .btn-kembali {
            background-color: grey;
            color: white;
            border-radius: 5px;
        }

        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand">ASLAB MANAGEMENT</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card p-4 shadow-sm">
            <h3>Tambah Tugas Pendahuluan</h3>
            <form method="POST">

                <div class="mb-3">
                    <label>Judul</label>
                    <input class="form-control" type="text" name="judul" id="judul" required>
                </div>

                <div class="mb-3">
                    <label>Sub-Judul</label>
                    <input class="form-control" type="text" name="sub-judul" id="sub-judul" required>
                </div>

                <div class="mb-3">
                    <label>kategori</label>
                    <input class="form-control" type="text" name="kategori" id="kategori" required>
                </div>

                <div class="mb-3">
                    <label>Tanggal</label>
                    <input class="form-control" type="text" name="Tanggal" id="Tanggal" required>
                </div>

                <div class="mb-3">
                    <label>Deadline</label>
                    <input class="form-control" type="text" name="Deadline" id="Deadline" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <input class="form-control" type="text" name="Deskripsi" id="Deskripsi" required>
                </div>

                <button name="submit" class="btn btn-simpan">Simpan</button>
                <a href="index.php" class="btn btn-kembali">Kembali</a>
            </form>
        </div>
    </div>
</body>

</html>