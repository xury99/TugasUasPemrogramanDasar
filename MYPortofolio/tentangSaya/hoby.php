<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require "../fungsi.php";

$hobi = tampilHobi();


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
        .hobby-card{

    position: relative;
    overflow: hidden;
    min-height: 280px;
    transition: .4s;
    cursor: pointer;
    }
    .default-content{
        transition: .4s;
    }
    .hover-content{
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        padding: 25px;
        background: white;
        opacity: 0;
        transform: translateY(20px);
        transition: .4s;
    }
    .hobby-card:hover{
        transform: translateY(-8px);
        box-shadow:0 15px 30px rgba(0,0,0,.15);
    }
    .hobby-card:hover .default-content{
        opacity:0;
    }
    .hobby-card:hover .hover-content{
        opacity:1;
        transform:translateY(0);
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

                    <a href="./index.php" class="list-group-item list-group-item-action"  >
                        <i class="bi bi-person-fill"></i> Profil
                    </a>

                    <a href="#hobby" class="list-group-item list-group-item-action active" >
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

                <section id="hobby">

                    <h2 class="fw-bold text-primary mb-4">
                        <i class="bi bi-heart-fill"></i>
                        Hobi
                    </h2>

                    <div class="row g-4 ">

                        <!-- Coding -->
                        <?php foreach($hobi as $row): ?>

                            <div class="col-md-6">
                                <div class="card hobby-card shadow-sm border-0 rounded-4">
                                    <div class="card-body">
                                        <div class="default-content text-center">
                                            <i class="<?= $row['icon']; ?> display-4 text-primary"></i>

                                            <h4 class="mt-3">
                                                <?= $row['judul']; ?>
                                            </h4>

                                            <p class="text-muted">
                                                <?= $row['deskripsi_singkat']; ?>
                                            </p>

                                        </div>

                                        <div class="hover-content">

                                            <h5 class="fw-bold text-primary mb-3">
                                                <?= $row['judul_hover']; ?>
                                            </h5>

                                            <p>
                                                <?= $row['deskripsi1']; ?>
                                            </p>

                                            <p>
                                                <?= $row['deskripsi2']; ?>
                                            </p>
                                            

                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>

                </section>

            </div>

        </div>
    </div>


<!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

   
  </body>
</html>