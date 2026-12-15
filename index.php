<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>

    <link rel="icon" href="img/logo.png" />

    <link 
    rel="stylesheet" 
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />

    <!-- CSS tambahan UTS -->
    <style>
        html {
            scroll-behavior: smooth;
        }

        #article,
        #schedule,
        #gallery,
        #profile {
            scroll-margin-top: 75px;
        }

        .schedule-card {
            height: 100%;
            border-radius: 5px;
            overflow: hidden;
        }

        .schedule-day {
            padding: 8px;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        .schedule-item {
            padding: 12px 5px;
            font-size: 12px;
            text-align: center;
            border-bottom: 1px solid #eeeeee;
        }

        .schedule-item:last-child {
            border-bottom: none;
        }

        /* Profile */
        #profile {
            background-color: #f8f9fa;
            text-align: left;
        }

        .profile-photo {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 50%;
        }

        .profile-card {
            background-color: white;
            border: none;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .profile-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .profile-job {
            color: #6c757d;
            font-size: 14px;
        }

        .profile-table {
            width: 100%;
        }

        .profile-table th {
            text-align: right;
            vertical-align: middle;
            font-size: 14px;
            width: 30%;
        }

        .profile-table td:nth-child(2) {
            text-align: left;
            vertical-align: middle;
            width: 5%;
        }

        .profile-table td:nth-child(3) {
            text-align: left;
            vertical-align: middle;
            font-size: 14px;
            width: 65%;
        }

        @media (max-width: 768px) {
        #profile {
            text-align: center;
        }

        .profile-table th,
        .profile-table td {
            font-size: 11px;
        }
    }
    /* Theme Switcher */
    body {
        background-color: white;
        color: #212529;
        transition: background-color 0.3s, color 0.3s;
    }

    /* Dark Theme */
    body.dark-theme {
        background-color: #212529;
        color: #f8f9fa;
    }

    /* Navbar tetap putih saat Dark Mode */
    body.dark-theme .navbar {
        background-color: #f8f9fa !important;
    }

    body.dark-theme .navbar-brand,
    body.dark-theme .nav-link,
    body.dark-theme .navbar-toggler {
        color: #212529 !important;
    }

    body.dark-theme .navbar-toggler-icon {
        filter: none;
    }

    body.dark-theme #hero,
    body.dark-theme #gallery {
        background-color: #343a40 !important;
        color: white;
    }

    body.dark-theme #article,
    body.dark-theme #schedule,
    body.dark-theme #profile {
        background-color: #212529 !important;
        color: white;
    }

    body.dark-theme .card,
    body.dark-theme .profile-card {
        background-color: #343a40;
        color: white;
    }

    body.dark-theme .card-footer {
        background-color: #495057;
        color: white;
    }

    body.dark-theme .text-body-secondary,
    body.dark-theme .profile-job {
        color: #ced4da !important;
    }

    body.dark-theme .schedule-item {
        border-color: #495057;
    }

    body.dark-theme footer {
        background-color: #343a40;
        color: white;
    }
    /* Theme Switcher Button */
    .theme-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border: none;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 15px;
        cursor: pointer;
    }

    /* Dark Button */
    .dark-btn {
        background-color: #212529;
    }

    /* Light Button */
    .light-btn {
        background-color: #dc3545;
    }

    /* Hover Button */
    .theme-btn:hover {
        opacity: 0.85;
    }
    </style>
  </head>

  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">My Daily Journal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#article">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule">Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php" target="_blank">Login</a>
                    </li>
                </ul>
                <!-- Theme Switcher -->
                <div class="d-flex align-items-center gap-1 ms-lg-3 mb-2 mb-lg-0">
                    <button id="darkBtn" class="theme-btn dark-btn" title="Dark">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>

                    <button id="lightBtn" class="theme-btn light-btn" title="Light">
                        <i class="bi bi-sun-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- nav end -->
    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center">
                <img src="img/banner.jpg" class="img-fluid" width="300" />
                <div>
                    <h1 class="fw-bold display-4">Create Memories, Save Memories, Everyday</h1>
                    <h4 class="lead display-6">Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali</h4>
                    <span id="tanggal"></span>
                    <span id="jam"></span>
                </div>
            </div>
        </div>
    </section>
    <!-- hero end -->
     
    <!-- article begin -->
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <?php
            $sql = "SELECT * FROM article ORDER BY tanggal DESC";
            $hasil = $conn->query($sql); 

            print_r($hasil);
            while($row = $hasil->fetch_assoc()){ 
            ?>
            <!-- col begin -->
            <div class="col">
            <div class="card h-100">
                <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
                <div class="card-body">
                <h5 class="card-title"><?= $row['judul']?></h5>
                <p class="card-text">
                    <?= $row['isi']?>
                </p>
                </div>
                <div class="card-footer">
                <small class="text-body-secondary"
                    ><?= $row['tanggal']?></small
                >
                </div>
            </div>
            </div> 
            <!-- col end --> 
            <?php
            }
            ?>
            </div>
        </div>
    </section>
    <!-- article end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5 bg-light">
        <div class="container">

            <h1 class="fw-bold display-5 pb-3">
                Jadwal Kuliah & Kegiatan Mahasiswa
            </h1>

            <div class="row row-cols-1 row-cols-md-4 g-3 text-start">

                <!-- Senin -->
                <div class="col">
                    <div class="card schedule-card">
                        <div class="schedule-day bg-primary">Senin</div>

                        <div class="card-body p-2">
                            <div class="schedule-item">
                                <strong>08:40 - 10:20</strong>
                                <div>Technopreneurship</div>
                                <div>Ruang H.3.2</div>
                            </div>

                            <div class="schedule-item">
                                <strong>10:20 - 12:00</strong>
                                <div>Basis Data</div>
                                <div>Ruang D.3.M</div>
                            </div>

                            <div class="schedule-item">
                                <strong>12:30 - 15:00</strong>
                                <div>Sistem Operasi</div>
                                <div>Ruang H.3.2</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Selasa -->
                <div class="col">
                    <div class="card schedule-card">
                        <div class="schedule-day bg-success">Selasa</div>

                        <div class="card-body p-2">
                            <div class="schedule-item">
                                <strong>12:30 - 15.00</strong>
                                <div>Rekayasa Perangkat Lunak</div>
                                <div>Ruang H.3.10</div>
                            </div>

                            <div class="schedule-item">
                                <strong>18:30 - 20:10</strong>
                                <div>Pendidikan Kewarganegaraan</div>
                                <div>Online</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rabu -->
                <div class="col">
                    <div class="card schedule-card">
                        <div class="schedule-day bg-danger">Rabu</div>

                        <div class="card-body p-2">
                            <div class="schedule-item">
                                <strong>09:30 - 12:00</strong>
                                <div>Probabilitas dan Statistika</div>
                                <div>Ruang H.4.3</div>
                            </div>

                            <div class="schedule-item">
                                <strong>12:30 - 14.10</strong>
                                <div>Keterampilan Interpersonal</div>
                                <div>Ruang H.5.14</div>
                            </div>

                            <div class="schedule-item">
                                <strong>14.10 - 15:50</strong>
                                <div>Pemrograman Berbasis Web</div>
                                <div>Ruang D.2.K</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kamis -->
                <div class="col">
                    <div class="card schedule-card">
                        <div class="schedule-day bg-warning text-dark">Kamis</div>

                        <div class="card-body p-2">
                            <div class="schedule-item">
                                <strong>09:30 - 12:00</strong>
                                <div>Logika Informatika</div>
                                <div>Ruang G.2.4</div>
                            </div>

                            <div class="schedule-item">
                                <strong>12:30 - 14:10</strong>
                                <div>Basis Data</div>
                                <div>Ruang H.5.4</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jumat -->
                <div class="col">
                    <div class="card schedule-card">
                        <div class="schedule-day bg-info">Jumat</div>

                        <div class="card-body p-2">
                            <div class="schedule-item">
                                <strong>16:00 - 18:00</strong>
                                <div>Rapat Koordinasi Kamadiksi</div>
                                <div>Ruang G.3.7 R.Rapat</div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Sabtu -->
                <div class="col">
                    <div class="card schedule-card">
                        <div class="schedule-day bg-dark">Sabtu</div>

                        <div class="card-body d-flex justify-content-center align-items-center">
                            <p class="mb-0 text-center">Tidak Ada Jadwal</p>
                        </div>
                    </div>
                </div>

                <!-- Minggu -->
                <div class="col">
                    <div class="card schedule-card">
                        <div class="schedule-day bg-dark">Minggu</div>

                        <div class="card-body d-flex justify-content-center align-items-center">
                            <p class="mb-0 text-center">Tidak Ada Jadwal</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- schedule end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Gallery</h1>
            <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                    <img src="img/duo sekre.png" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="img/kamadiksi new.jpeg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="img/kwt.png" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="img/stuban.png" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="img/periode 2.png" class="d-block w-100" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>
    <!-- gallery end -->


    <!-- profile begin -->
    <section id="profile" class="p-5 bg-light">
        <div class="container">

            <h1 class="fw-bold display-5 pb-3">
                Profil Mahasiswa
            </h1>

            <div class="row align-items-center justify-content-center g-4">

                <!-- Foto Profile -->
                <div class="col-12 col-md-3 text-center">
                    <img
                        src="img/foto profil.jpeg"
                        class="profile-photo"
                        alt="Foto Profil"
                    />
                </div>

                <!-- Data Diri -->
                <div class="col-12 col-md-7">
                    <div class="card profile-card">
                        <div class="card-body text-center p-4">

                            <h5 class="profile-name">
                                Auralia Zahra Oktavianti
                            </h5>

                            <p class="profile-job mb-4">
                                Mahasiswa Teknik Informatika
                            </p>

                            <div class="table-responsive">
                                <table class="table table-borderless profile-table mb-0">
                                    <tbody>
                                        <tr>
                                            <th>NIM</th>
                                            <td>:</td>
                                            <td>A11.2025.16365</td>
                                        </tr>
                                        <tr>
                                            <th>Program Studi</th>
                                            <td>:</td>
                                            <td>Teknik Informatika</td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td>:</td>
                                            <td>111202516365@mhs.dinus.ac.id</td>
                                        </tr>
                                        <tr>
                                            <th>Telepon</th>
                                            <td>:</td>
                                            <td>088806845223</td>
                                        </tr>
                                        <tr>
                                            <th>Alamat</th>
                                            <td>:</td>
                                            <td>Jl. Jangli Tlawah I No.15, Candisari, Semarang</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- profile end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
        <div>
            <i class="bi bi-instagram"></i>
            <i class="bi bi-twitter"></i>
            <i class="bi bi-whatsapp"></i>
        </div>
        <div>
            Auralia Zahra O. &copy; 2023
        </div>
    </footer>
    <!-- footer end -->

    <!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
        function tampilWaktu() {
            const waktu = new Date();
            
            const tanggal = waktu.getDate();
            const bulan = waktu.getMonth();
            const tahun = waktu.getFullYear();
            const jam = waktu.getHours();
            const menit = waktu.getMinutes();
            const detik = waktu.getSeconds();

            const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

            const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
            const jam_full = jam + ":" + menit + ":" + detik;

            document.getElementById("tanggal").innerHTML = tanggal_full;
            document.getElementById("jam").innerHTML = jam_full;
        }

        setInterval(tampilWaktu, 1000);
    </script>
    <script type="text/javascript"> 
        const backToTop = document.getElementById("backToTop");

        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                backToTop.classList.remove("d-none");
                backToTop.classList.add("d-block");
            } else {
                backToTop.classList.remove("d-block");
                backToTop.classList.add("d-none");
            }
        });

        backToTop.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
        // Theme Switcher
        const darkBtn = document.getElementById("darkBtn");
        const lightBtn = document.getElementById("lightBtn");

        // Mengubah ke Dark Theme
        darkBtn.addEventListener("click", function () {
            document.body.classList.add("dark-theme");
        });

        // Mengubah ke Light Theme
        lightBtn.addEventListener("click", function () {
            document.body.classList.remove("dark-theme");
        });
    </script>
    </body>
</html>