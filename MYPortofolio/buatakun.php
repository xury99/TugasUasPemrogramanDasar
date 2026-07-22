<?php

include "koneksi.php";

if(isset($_POST['daftar'])){
    $nama       = trim($_POST['nama'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['confirm_password'] ?? '';

    if($password !== $konfirmasi){
        echo "<script>
                alert('Konfirmasi password tidak sama');
                window.location='buatakun.php';
              </script>";
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // cek username dengan prepared statement (OO style)
    $stmt = $koneksi->prepare("SELECT id FROM rg_portku WHERE username = ?");
    if(!$stmt){
      echo "<script>
          alert('Query error: " . addslashes($koneksi->error) . "');
          window.location='buatakun.php';
          </script>";
      exit;
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && mysqli_num_rows($result) > 0){
        echo "<script>
                alert('Username sudah digunakan');
                window.location='buatakun.php';
              </script>";
        exit;
    }

    // insert dengan prepared statement (OO style)
    $stmt = $koneksi->prepare("INSERT INTO rg_portku (nama,email,username,password) VALUES (?,?,?,?)");
    if(!$stmt){
      echo "<script>
          alert('Query error: " . addslashes($koneksi->error) . "');
          window.location='buatakun.php';
          </script>";
      exit;
    }
    $stmt->bind_param("ssss", $nama, $email, $username, $passwordHash);
    if(!$stmt->execute()){
      echo "<script>
              alert('DB error: " . addslashes($stmt->error) . "');
              window.location='buatakun.php';
            </script>";
      exit;
    }

    if($stmt->affected_rows > 0){
        echo "<script>
                alert('Registrasi berhasil');
                window.location='login.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Terjadi kesalahan, coba lagi');
                window.location='buatakun.php';
              </script>";
        exit;
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun PortKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background-color: #f4f4f4; }
        .navbar-nav{
        font-size: 1.2rem;} 
        .nav-item a:hover{background-color: #1d51ff6b;color: white;
        border-radius: 5px;}
        .container {margin-top:20px; display: flex; justify-content: center; align-items: center;}
        .login-box { background: #cfe1fe; padding: 40px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); width: 50%; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { width: 100%; padding: 12px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #5568d3; }
        .alert { background: #ff6b6b; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
        p { text-align: center; margin-top: 15px; }
        a { color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar navbar-dark bg-primary">
        <div class="container-fluid position-relative">
          <a class="navbar-brand" href="#">PortKU</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
              </li>
            </ul>
          </div>
        </div>
    </nav>
    <div class="container ">
        <div class="login-box">
            <h2> buat Akun PortKU</h2>
            
            <form method="POST">
                <input type="text" name="nama" placeholder="Nama Lengkap" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" name="daftar">Daftar</button>
            </form>
            <p> Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>
    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>