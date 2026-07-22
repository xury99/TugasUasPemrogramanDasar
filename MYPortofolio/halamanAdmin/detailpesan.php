<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require "../koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi,"UPDATE kontak_portku SET status='Dibaca' WHERE id='$id'");

$query = mysqli_query($koneksi,"SELECT * FROM kontak_portku WHERE id='$id'");

$data = mysqli_fetch_assoc($query);
?>
<!doctype html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <title>Detail Pesan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>

        body{ background:#f8f9fa;
        }
        .content{ margin-left:260px; padding:30px;
        }

    </style>

</head>

<body>

    <div class="content">

        <div class="container">

            <h2 class="fw-bold text-primary mb-4">

            <i class="bi bi-envelope-fill me-2"></i>

            Detail Pesan

            </h2>

            <div class="card shadow-sm rounded-4 border-0">

                <div class="card-body">

                    <div class="mb-3">

                        <label class="fw-bold">Nama</label>
                        <input
                        type="text"
                        class="form-control"
                        value="<?= $data['nama']; ?>"
                        readonly>

                    </div>

                    <div class="mb-3">

                        <label class="fw-bold">Email</label>
                        <input
                        type="text"
                        class="form-control"
                        value="<?= $data['email']; ?>"
                        readonly>

                    </div>

                    <div class="mb-3">

                        <label class="fw-bold">Tanggal</label>
                        <input
                        type="text"
                        class="form-control"
                        value="<?= date('d F Y H:i',strtotime($data['tanggal'])); ?>"
                        readonly>

                    </div>

                    <div class="mb-3">

                        <label class="fw-bold">Pesan</label>
                        <textarea
                        class="form-control"
                        rows="8"
                        readonly><?= $data['pesan']; ?></textarea>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>