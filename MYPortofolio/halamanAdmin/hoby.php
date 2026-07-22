<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require "../fungsi.php";
//tampilkan hobi
$hobi = tampilHobi();
//tambahkan hobi
if(isset($_POST['tambah'])){

    if(tambahHobi($_POST) > 0){

        echo "
        <script>
            alert('Hobi berhasil ditambahkan');
            document.location='./hoby.php';
        </script>";

    }else{

        echo "
        <script>
            alert('Hobi gagal ditambahkan');
        </script>";

    }

}
//edit hobi
if(isset($_POST['update'])){

    if(editHobi($_POST) > 0){

        echo "
        <script>
            alert('Hobi berhasil diubah');
            document.location='hoby.php';
        </script>";

    }else{

        echo "
        <script>
            alert('Data tidak berubah');
            document.location='hoby.php';
        </script>";

    }

}
if(isset($_GET['hapus'])){

    if(hapusHobi($_GET['hapus']) > 0){

        echo "
        <script>

            alert('Hobi berhasil dihapus');

            document.location='hoby.php';

        </script>";

    }else{

        echo "
        <script>

            alert('Hobi gagal dihapus');

            document.location='hoby.php';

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
                <div class="text-center my-4">
                    <h5 class="fw-bold text-muted">Administrator</h5>
                </div>

                <div class="list-group mt-4">

                    <a href="./halamanAdmin.php" class="list-group-item list-group-item-action"  >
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

                <section id="hobby">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h2 class="fw-bold text-primary mb-0">
                            <i class="bi bi-heart-fill"></i>
                            Hobi
                        </h2>

                        <button
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambah">

                            <i class="bi bi-plus-circle"></i>
                            Tambah Hobi

                        </button>

                    </div>
                    <div class="row g-4 ">

                        <!-- hobi-->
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
                                            <div class="d-flex justify-content-center gap-2 mt-4">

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
                                            onclick="return confirm('Yakin ingin menghapus hobi ini?')">

                                            <i class="bi bi-trash"></i>

                                            Hapus

                                            </a>

                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal Edit -->
                            <div class="modal fade" id="edit<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">

                                <div class="modal-dialog modal-lg">

                                    <div class="modal-content">

                                        <form method="POST">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= $row['id']; ?>">

                                            <div class="modal-header bg-primary text-white">

                                                <h5 class="modal-title">

                                                    Edit Hobi

                                                </h5>

                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">

                                                    <label>Icon</label>

                                                    <input
                                                        type="text"
                                                        name="icon"
                                                        class="form-control"
                                                        value="<?= $row['icon']; ?>">

                                                </div>

                                                <div class="mb-3">

                                                    <label>Judul</label>

                                                    <input
                                                        type="text"
                                                        name="judul"
                                                        class="form-control"
                                                        value="<?= $row['judul']; ?>">

                                                </div>

                                                <div class="mb-3">

                                                    <label>Deskripsi Singkat</label>

                                                    <textarea
                                                        name="deskripsi_singkat"
                                                        class="form-control"
                                                        rows="3"><?= $row['deskripsi_singkat']; ?></textarea>

                                                </div>

                                                <div class="mb-3">

                                                    <label>Judul Hover</label>

                                                    <input
                                                        type="text"
                                                        name="judul_hover"
                                                        class="form-control"
                                                        value="<?= $row['judul_hover']; ?>">

                                                </div>

                                                <div class="mb-3">

                                                    <label>Deskripsi 1</label>

                                                    <textarea
                                                        name="deskripsi1"
                                                        class="form-control"
                                                        rows="3"><?= $row['deskripsi1']; ?></textarea>

                                                </div>

                                                <div class="mb-3">

                                                    <label>Deskripsi 2</label>

                                                    <textarea
                                                        name="deskripsi2"
                                                        class="form-control"
                                                        rows="3"><?= $row['deskripsi2']; ?></textarea>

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

                                                    <i class="bi bi-pencil-square"></i>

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

    <!-- Modal Tambah Hobi -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <form method="POST">

                    <div class="modal-header bg-primary text-white">

                        <h5 class="modal-title">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Hobi
                        </h5>

                        <button type="button"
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
                                placeholder="Contoh : bi-code-slash"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input
                                type="text"
                                class="form-control"
                                name="judul"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea
                                class="form-control"
                                name="deskripsi_singkat"
                                rows="3"
                                required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Judul Hover</label>
                            <input
                                type="text"
                                class="form-control"
                                name="judul_hover"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi 1</label>
                            <textarea
                                class="form-control"
                                name="deskripsi1"
                                rows="3"
                                required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi 2</label>
                            <textarea
                                class="form-control"
                                name="deskripsi2"
                                rows="3"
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