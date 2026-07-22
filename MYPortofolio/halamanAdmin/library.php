<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require "../fungsi.php";

$library = tampilLibrary();

// Tambah
if(isset($_POST['tambah'])){

    if(tambahLibrary($_POST) > 0){

        echo "
        <script>
            alert('Library berhasil ditambahkan');
            document.location='library.php';
        </script>";

    }else{

        echo "
        <script>
            alert('Library gagal ditambahkan');
        </script>";

    }

}

// Edit
if(isset($_POST['update'])){

    if(editLibrary($_POST) > 0){

        echo "
        <script>
            alert('Library berhasil diubah');
            document.location='library.php';
        </script>";

    }else{

        echo "
        <script>
            alert('Data tidak berubah');
            document.location='library.php';
        </script>";

    }

}

// Hapus
if(isset($_GET['hapus'])){

    if(hapusLibrary($_GET['hapus']) > 0){

        echo "
        <script>
            alert('Library berhasil dihapus');
            document.location='library.php';
        </script>";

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
        .text-purple{
            color:#7952B3;
        }

        .card{
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-8px);
            box-shadow:0 12px 25px rgba(0,0,0,0.15)!important;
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

                <a href="./halamanAdmin.php" class="list-group-item list-group-item-action"  >
                    <i class="bi bi-person-fill"></i> Profil
                </a>

                <a href="./hoby.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-heart-fill"></i> Hobi
                </a>

                <a href="./aktivitas.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-calendar-check"></i> Aktivitas
                </a>

                <a href="./library.php" class="list-group-item list-group-item-action active" >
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

        <section id="library">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2 class="fw-bold text-primary mb-0">
                    <i class="bi bi-journal-code"></i>
                    Library & Tools
                </h2>

                <button
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambah">

                    <i class="bi bi-plus-circle"></i>
                    Tambah Library

                </button>

            </div>

            <div class="row g-4">

                <?php foreach($library as $row): ?>

                    <div class="col-md-4">

                        <div class="card shadow-sm border-0 rounded-4 h-100 text-center">

                            <div class="card-body">

                                <i class="<?= $row['icon']; ?> display-3 text-primary"></i>

                                <h4 class="mt-3">

                                    <?= $row['nama']; ?>

                                </h4>

                                <p class="text-muted">

                                    <?= $row['deskripsi']; ?>

                                </p>

                                <div class="mt-3">

                                    <button
                                        class="btn btn-primary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#edit<?= $row['id']; ?>">

                                        <i class="bi bi-pencil-square"></i>
                                        Edit

                                    </button>

                                    <a
                                        href="?hapus=<?= $row['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">

                                        <i class="bi bi-trash"></i>
                                        Hapus

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Modal Edit -->
                    <div class="modal fade"
                        id="edit<?= $row['id']; ?>"
                        tabindex="-1"
                        aria-hidden="true">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <form method="POST">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= $row['id']; ?>">

                                    <div class="modal-header bg-primary text-white">

                                        <h5 class="modal-title">
                                            Edit Library
                                        </h5>

                                        <button
                                            type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label>Icon</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="icon"
                                                value="<?= $row['icon']; ?>">
                                        </div>

                                        <div class="mb-3">
                                            <label>Nama</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="nama"
                                                value="<?= $row['nama']; ?>">
                                        </div>

                                        <div class="mb-3">
                                            <label>Deskripsi</label>
                                            <textarea
                                                class="form-control"
                                                rows="4"
                                                name="deskripsi"><?= $row['deskripsi']; ?></textarea>
                                        </div>

                                    </div>

                                    <div class="modal-footer">

                                        <button
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">

                                            Batal

                                        </button>

                                        <button
                                            class="btn btn-primary"
                                            type="submit"
                                            name="update">

                                            Update

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

                
            </div>

        </section>

    </div>

    </div>
</div>
<!-- Modal Tambah Library -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header bg-primary text-white">

                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle"></i>
                        Tambah Library
                    </h5>

                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Icon Bootstrap</label>
                        <input
                            type="text"
                            class="form-control"
                            name="icon"
                            placeholder="Contoh : bi-filetype-html"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Library</label>
                        <input
                            type="text"
                            class="form-control"
                            name="nama"
                            placeholder="Contoh : HTML5"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea
                            class="form-control"
                            name="deskripsi"
                            rows="4"
                            placeholder="Masukkan deskripsi library..."
                            required></textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        name="tambah"
                        class="btn btn-primary">

                        <i class="bi bi-save"></i>
                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

   
  </body>
</html>