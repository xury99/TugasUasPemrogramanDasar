<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require "../fungsi.php";

$profil = tampilProfil();

if ($_SESSION['peran'] != "pengunjung") {
    header("Location: ../login.php");
    exit;
}

?>
<!doctype html>
<html lang="en" >
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        html{
        scroll-behavior: smooth;}
        body{
        background:#ffffff;
        }
        .container-fluid{
        margin-top:70px;
        }

       /* Navbar */
        .navbar{
            height: 70px;
        }

        /* Sidebar */
        .sidebar{
            position: fixed;
            top: 70px;
            left: 0;
            width: 220px;
            height: calc(100vh - 70px);
            background: #eef5ff;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow-y: auto;
        }
        section{
            scroll-margin-top: 80px;
        }
        #biodata{
            margin-top: 20px;
        }
        #biodata h2{
            margin-bottom: 20px;
            text-align: center;
        }
        .profile-img{
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid black;
            display: block;
            margin: 0 auto;
        }

        /* Tombol Sidebar */
        .sidebar .list-group-item{
            margin-bottom: 12px;
            border: none;
            border-radius: 10px;
        }

        .sidebar .list-group-item:hover{
            background: #0d6efd;
            color: white;
        }

        /* Konten */
        .content{
            margin: 5px 15px 20px 300px;
            height: calc(100vh - 70px);
            padding: 20px;
        }
        
    </style>


    <title>Portfolio | WawanSaputra</title>
  </head>
  <body id="home">
    <!-- Navbar -->

    <nav class=" navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><h1>PortKU</h1></a>
        </div>
    </nav>

    <!-- Akhir Navbar -->

   <div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">

            <div class="list-group mt-4">

                <a href="#biodata" class="list-group-item list-group-item-action active"  >
                    <i class="bi bi-person-fill"></i> Profil
                </a>

                <a href="./hoby.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-heart-fill"></i> Hobi
                </a>

                <a href="./aktivitas.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-calendar-check"></i> Aktivitas
                </a>

                <a href="./library.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-book-fill"></i> Library
                </a>
                <a href="../logout.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>


            </div>

        </div>

        <!-- Konten -->
        <div class="col-md-9 px-4 content">

        <section id="biodata">

        <div class="card shadow border-0 rounded-4">

            <div class="card-body p-4">

                <div class="row align-items-center">
                    <h2 class="fw-bold text-primary mb-4">
                        <i class="bi bi-person-circle"></i> Biodata
                    </h2>

                    <!-- Foto -->
                    <div class="col-md-4 text-center">

                        <img src="../Img/<?= $profil['foto']; ?>"
                             class="img-fluid rounded-circle border border-4 border-dark"
                             style="width:220px;height:220px;object-fit:cover;">
                        <h3 class="fw-bold"><?= $profil['nama']; ?></h3>

                    </div>

                    <!-- Biodata -->
                    <div class="col-md-8">

                       

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <i class="bi bi-calendar-event-fill text-dark"></i>
                                <strong>Tempat,Tanggal Lahir</strong><br>
                                <?= $profil['ttl']; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <i class="bi bi-gender-male text-dark"></i>
                                <strong> Jenis Kelamin</strong><br>
                                <?= $profil['jk']; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <i class="bi bi-moon-stars-fill text-dark"></i>
                                <strong> Agama</strong><br>
                                 <?= $profil['agama'];?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <i class="bi bi-briefcase-fill text-dark"></i>
                                <strong> Setatus </strong><br>
                                <?= $profil['status']; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <i class="bi bi-mortarboard-fill text-dark"></i>
                                <strong> Universitas</strong><br>
                               <?= $profil['universitas']; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <i class="bi bi-code-slash text-dark"></i>
                                <strong> Program Studi</strong><br>
                               <?= $profil['jurusan']; ?>"
                            </div>

                            <div class="col-12">
                                <i class="bi bi-geo-alt-fill text-dark"></i>
                                <strong> Alamat</strong><br>
                               <?= $profil['alamat']; ?>
                            </div>

                        </div>
                        

                    </div>
                    
                    <!-- Tentang Saya -->
                    <div class=" col-12 mt-4">

                            <h3 class="fw-bold text-primary mb-3">
                                <i class="bi bi-file-earmark-person-fill"></i>
                                Tentang Saya
                            </h3>

                            <p class="text-muted" style="text-align: justify; line-height: 1.8;">
                               <?= $profil['tentang']; ?>
                            </p>


                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

    </div>
</div>


<!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

   
  </body>
</html>