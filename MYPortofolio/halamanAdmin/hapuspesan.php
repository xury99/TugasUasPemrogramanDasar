<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require "../koneksi.php";

// Pastikan parameter id ada
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $hapus = mysqli_query($koneksi, "DELETE FROM kontak_portku WHERE id = $id");

    if ($hapus) {
        echo "
        <script>
            alert('Pesan berhasil dihapus!');
            window.location='pesan.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Pesan gagal dihapus!');
            window.location='pesan.php';
        </script>";
    }

} else {

    header("Location: pesan.php");
    exit;
}
?>