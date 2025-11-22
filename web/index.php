<?php include 'config.php' ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        .read-more-btn {
            background-color: #0A3D62;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
        }

        .read-more-btn:hover {
            background-color: #F9D342;
            color: black;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #0A1D37;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">IFLAB</a>
            <button class="navbar-toggler" type="button" data-bs-toggler="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>

                    <!-- dropdown menu (tentang IFLAB) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Tentang IFLAB</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Sumber Daya</a></li>
                            <li><a class="dropdown-item" href="#">Kegiatan & Foto</a></li>
                            <li><a class="dropdown-item" href="#">Organisasi</a></li>
                            <li><a class="dropdown-item" href="#">Sejarah</a></li>
                        </ul>
                    </li>

                    <!-- dropdown menu (layanan) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Layanan</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Jadwal</a></li>
                            <li><a class="dropdown-item" href="#">Nilai</a></li>
                            <li><a class="dropdown-item" href="#">Pengumuman & Informasi</a></li>
                        </ul>
                    </li>


                    <!-- dropdown menu (Member) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Member</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Kaur & Laboran</a></li>
                            <li><a class="dropdown-item" href="#">Asisten Praktikum</a></li>
                            <li><a class="dropdown-item" href="#">Asisten Laboratorium</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="#">FeedBack</a></li>

                    <li class="nav-item"><a class="nav-link" href="#">Gallery</a></li>
                </ul>

                <div class="d-flex">
                    <a href="create.php" class="btn btn-warning fw-bold">Tambah Tugas</a>
                </div>

            </div>
        </div>
    </nav>

    <div style="margin-top: 90px;"></div>

    <div class="container mt-4">
        <div>
            <h3>Tugas Pendahuluan</h3>
        </div>
    </div>

    <div class="row justify-content-center">

        <!--card 1-->
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold"> TP MODUL 5: PBO</h5>
                    <p class="text-muted">
                        Selamat memasuki minggu ke-5 Praktikum PBO📚✨ Jangan lupa menyelesaikan tugas pendahuluan...
                    </p>
                    <a href="#" class="btn mt-auto read-more-btn">Read More</a>
                </div>
            </div>
        </div>

        <!--card 2-->
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold"> Tugas Pengantar Modul 3: Pemrograman Web [IT] </h5>
                    <p class="text-muted">
                        Selamat memasuki minggu ke-3 Praktikum WEBPRO IT👊 Wajib menyelesaikan tugas pendahuluan...
                    </p>
                    <a href="#" class="btn mt-auto read-more-btn">Read More</a>
                </div>
            </div>
        </div>

        <!--card 3-->
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold"> TP MOD 4 DASAR PEMROGRAMAN BERORIENTASI OBJEK [DPBO]</h5>
                    <p class="text-muted">
                        Jangan lupa kerjakan tugas pendahuluan...
                    </p>
                    <a href="read.php" class="btn mt-auto read-more-btn">Read More</a>
                </div>
            </div>
        </div>
    </div>

    </div>
</body>

</html>