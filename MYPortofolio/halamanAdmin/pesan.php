<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require "../fungsi.php";

$query = mysqli_query($koneksi,"SELECT * FROM kontak_portku ORDER BY id DESC");

$no = 1;

if(isset($_GET['hapus'])){

    if(hapusPesan($_GET['hapus']) > 0){

        echo "
        <script>

        alert('Pesan berhasil dihapus');

        document.location='pesan.php';

        </script>";

    }else{

        echo "
        <script>

        alert('Pesan gagal dihapus');

        document.location='pesan.php';

        </script>";

    }

}
if(isset($_GET['baca'])){

    bacaPesan($_GET['baca']);

    header("Location: pesan.php?lihat=".$_GET['baca']);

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

                <a href="./library.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-book-fill"></i> Library
                </a>
                <a href="./pesan.php" class="list-group-item list-group-item-action active" >
                    <i class="bi bi-chat-dots-fill"></i> Pesan
                </a>
                <a href="../logout.php" class="list-group-item list-group-item-action" >
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>


            </div>

        </div>

        <!-- Konten -->
        <div class="col-md-9 px-4 content">

            <section id="content">

                <table class="table table-hover align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php while($data=mysqli_fetch_assoc($query)) : ?>

                        <tr>

                            <td><?= $no++; ?></td>
                            <td><?= $data['nama']; ?></td>
                            <td><?= $data['email']; ?></td>
                            <td><?= substr($data['pesan'],0,35); ?>...</td>

                            <td>
                            <?= date('d-m-Y',strtotime($data['tanggal'])); ?>
                            </td>

                            <td>

                                <?php if($data['status']=="Baru"){ ?>
                                <span class="badge bg-warning text-dark"> Baru</span>
                                <?php }else{ ?>
                                <span class="badge bg-success"> Dibaca</span>
                                <?php } ?>

                            </td>

                            <td>

                                <a
                                href="?baca=<?= $data['id']; ?>"
                                class="btn btn-primary btn-sm">

                                <i class="bi bi-eye-fill"></i>

                                </a>

                                <a href="?hapus=<?= $data['id']; ?>"  class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus pesan ini?')">

                                <i class="bi bi-trash-fill"></i>

                                </a>

                            </td>

                        </tr>
                        <!--modal lihat-->
                        <div class="modal fade"id="lihat<?= $data['id']; ?>"
                            tabindex="-1" aria-hidden="true">

                            <div class="modal-dialog modal-lg">

                                <div class="modal-content">

                                    <div class="modal-header bg-primary text-white">

                                        <h5 class="modal-title">

                                        <i class="bi bi-chat-dots-fill"></i>

                                        Detail Pesan

                                        </h5>

                                        <button type="button" class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"> </button>

                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">

                                            <label class="fw-bold">Nama</label>

                                            <input type="text" class="form-control"
                                            value="<?= $data['nama']; ?>" readonly>

                                        </div>

                                        <div class="mb-3">
                                            <label class="fw-bold">Email</label>
                                            <input type="text" class="form-control" value="<?= $data['email']; ?>" readonly>
                                        </div>

                                        <div class="mb-3">

                                            <label class="fw-bold">Tanggal</label>

                                            <input type="text"  class="form-control"
                                            value="<?= date('d-m-Y',strtotime($data['tanggal'])); ?>" readonly>

                                        </div>

                                        <div class="mb-3">

                                            <label class="fw-bold">Pesan</label>

                                            <textarea class="form-control" rows="8"
                                            readonly><?= $data['pesan']; ?></textarea>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            

            </section>

        </div>

    </div>
</div>


<?php if(isset($_GET['lihat'])) : ?>

<script>

window.onload = function(){

    var modal = new bootstrap.Modal(
        document.getElementById('lihat<?= $_GET['lihat']; ?>')
    );

    modal.show();

}

</script>

<?php endif; ?>


<!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

   
  </body>
</html>