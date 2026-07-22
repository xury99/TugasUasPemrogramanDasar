<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION['peran'] != "admin") {
    header("Location: ../login.php");
    exit;
}
require "../fungsi.php";

$profil = tampilProfil();

if(isset($_POST['simpan'])){

    if(updateProfil($_POST) > 0){

        echo "
        <script>
            alert('Profil berhasil diperbarui');
            document.location.href='./halamanAdmin.php';
        </script>
        ";

    }else{

        echo "
        <script>
            alert('Tidak ada perubahan data');
        </script>
        ";

    }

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
            <div class="text-center my-4">
                <h5 class="fw-bold text-muted">Administrator</h5>
            </div>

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
                <a href="./pesan.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-chat-dots-fill"></i> Pesan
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
              <form method="post" enctype="multipart/form-data">
                 <input type="hidden" name="id" value="<?= $profil['id']; ?>">


                <div class="row align-items-center">
                    <h2 class="fw-bold text-primary mb-4">
                        <i class="bi bi-person-circle"></i> Biodata
                    </h2>

                    <!-- Foto -->
                    <div class="col-md-4 text-center">

                       <img src="../Img/<?= $profil['foto']; ?>"
                            class="img-fluid rounded-circle border border-4 border-dark mb-3"
                            style="width:220px;height:220px;object-fit:cover;">

                        <input type="file"
                            class="form-control mb-3"
                            name="foto">

                        <input type="text"
                            class="form-control mb-2"
                            name="nama"
                            placeholder="Nama Lengkap"
                            value="<?= $profil['nama']; ?>">

                    </div>

                    <!-- Biodata -->
                    <div class="col-md-8">

                       

                        <div class="row">
                            
                            <!--tempat, tanggal lahir -->
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">
                                <i class="bi bi-calendar-event-fill"></i>
                                Tempat, Tanggal Lahir
                                </label>

                                <input type="text" class="form-control" name="ttl" value="<?= $profil['ttl']; ?>">

                            </div>

                            <!--jenis kelamin-->
                           <div class="col-md-6 mb-3">

                                <label class="fw-bold">
                                    <i class="bi bi-gender-male"></i>
                                    Jenis Kelamin
                                </label>
                                <div class="mt-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jk" value="Laki-laki" <?= $profil['jk']=='Laki-laki' ? 'checked' : ''; ?>>
                                        <label class="form-check-label">
                                        Laki-laki
                                        </label>

                                    </div>

                                    <div class="form-check form-check-inline">

                                        <input class="form-check-input" type="radio" name="jk"
                                        value="Perempuan" <?= $profil['jk']=='Perempuan' ? 'checked' : ''; ?>>
                                        <label class="form-check-label">
                                        Perempuan
                                        </label>

                                    </div>

                                </div>

                            </div>

                            <!--agama-->
                            <div class="col-md-6 mb-3">

                                <label class="fw-bold">

                                    <i class="bi bi-moon-stars-fill"></i>

                                    Agama

                                </label>

                                <select class="form-select" name="agama">

                                    <option value="Islam"
                                    <?= $profil['agama']=='Islam' ? 'selected' : ''; ?>>
                                    Islam
                                    </option>

                                    <option value="Kristen"
                                    <?= $profil['agama']=='Kristen' ? 'selected' : ''; ?>>
                                    Kristen
                                    </option>

                                    <option value="Katolik"
                                    <?= $profil['agama']=='Katolik' ? 'selected' : ''; ?>>
                                    Katolik
                                    </option>

                                    <option value="Hindu"
                                    <?= $profil['agama']=='Hindu' ? 'selected' : ''; ?>>
                                    Hindu
                                    </option>

                                    <option value="Buddha"
                                    <?= $profil['agama']=='Buddha' ? 'selected' : ''; ?>>
                                    Buddha
                                    </option>

                                    <option value="Konghucu"
                                    <?= $profil['agama']=='Konghucu' ? 'selected' : ''; ?>>
                                    Konghucu
                                    </option>

                                </select>

                            </div>

                            <!--pekerjaan-->
                            <div class="col-md-6 mb-3">

                                <label class="fw-bold">
                                    <i class="bi bi-briefcase-fill"></i>
                                    Status
                                </label>

                                <select class="form-select" name="status">

                                <option>Mahasiswa</option>
                                <option>Bekerja</option>
                                <option>Freelancer</option>

                                </select>

                            </div>

                            <!--universitas-->
                           <div class="col-md-6 mb-3">

                                <label class="fw-bold">
                                <i class="bi bi-mortarboard-fill"></i>
                                Universitas
                                </label>
                                <input type="text" class="form-control" name="universitas" value="<?= $profil['universitas']; ?>">

                            </div>

                            <!--program studi-->
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">
                                <i class="bi bi-book-fill"></i>
                                Program Studi
                                </label>
                                <input type="text" class="form-control" name="jurusan" value="<?= $profil['jurusan']; ?>">

                            </div>

                            <!--alamat-->
                           <div class="col-12 mb-4">

                                <label class="fw-bold">
                                <i class="bi bi-geo-alt-fill"></i>
                                Alamat
                                </label>
                                <textarea class="form-control" rows="3" name="alamat"><?= $profil['alamat']; ?></textarea>

                            </div>

                        </div>
                        

                    </div>
                    
                    <!-- Tentang Saya -->
                    <div class="col-12 mt-4">

                        <h3 class="fw-bold text-primary mb-3">
                        <i class="bi bi-file-earmark-person-fill"></i>
                        Tentang Saya
                        </h3>
                        <textarea class="form-control" rows="8" name="tentang"><?= $profil['tentang']; ?></textarea>

                    </div>

                    <!--simpan-->
                    <div class="text-end mt-4">

                        <button type="submit" name="simpan" class="btn btn-primary px-4">
                        <i class="bi bi-save"></i>
                        Simpan Perubahan
                        </button>

                    </div>

                </div>
              </form>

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