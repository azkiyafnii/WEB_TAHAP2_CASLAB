<?php include 'config.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM tp WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $Judul = $_POST['Judul'];
    $sub_judul = $_POST['sub_judul'];
    $kategori = $_POST['kategori'];
    $Tanggal = $_POST['Tanggal'];
    $Deadline = $_POST['Deadline'];
    $Deskripsi = $_POST['Deskripsi'];

    $update = "UPDATE table_user SET Judul='$Judul', sub_judul='$sub_judul', kategori='$kategori', Tanggal='$Tanggal', Deadline='$Deadline', Deskripsi='$Deskripsi' WHERE id='$id'";
    mysqli_query($conn, $update) or die(mysqli_error($conn));


    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins';
        }

        .navbar {
            background: #0a0f1a;
        }

        .navbar-brand {
            color: white;
        }

        .card {
            border-radius: 12px;
        }

        .btn-update {
            background: #3DC1D3;
            color: white;
        }

        .btn-kembali {
            background: grey;
            color: white;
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
            <h3>Update Tugas Pendahuluan</h3>
            <form method="POST">

                <div class="mb-3">
                    <label>Judul</label>
                    <input class="form-control" type="text" name="judul" value="<?= $data['Judul']?>">
                </div>

                <div class="mb-3">
                    <label>Sub-Judul</label>
                    <input class="form-control" type="text" name="sub-judul"value="<?= $data['Sub-Judul']?>">
                </div>

                <div class="mb-3">
                    <label>kategori</label>
                    <input class="form-control" type="text" name="kategori" value="<?= $data['kategori']?>">
                </div>

                <div class="mb-3">
                    <label>Tanggal</label>
                    <input class="form-control" type="text" name="Tanggal" value="<?= $data['Tanggal']?>">
                </div>

                <div class="mb-3">
                    <label>Deadline</label>
                    <input class="form-control" type="text" name="Deadline" value="<?= $data['Deadline']?>">
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <input class="form-control" type="text" name="Deskripsi" value="<?= $data['Deskripsi']?>">
                </div>

                <button name="submit" class="btn btn-update">Update</button>
                <a href="read.php" class="btn btn-kembali">Kembali</a>

            </form>
        </div>
    </div>
</body>

</html>