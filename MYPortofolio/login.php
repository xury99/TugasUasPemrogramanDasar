<?php
//setel session
session_start();


if(isset($_SESSION['login'])){
    if($_SESSION['peran'] == 'admin'){
        header("location: halamanAdmin/halamanAdmin.php");
    }else{
        header("location: tentangSaya/index.php");
    }
}
require "fungsi.php";

$pesan ="";

if(isset($_POST['login'])){

    $hasil = login($_POST);

    if($hasil == 1){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $_POST['username'];
        $_SESSION['peran'] = "pengunjung";

        echo "<script>
            alert('Login Berhasil');
            location.href='tentangSaya/index.php';
        </script>";

    }elseif($hasil == 2){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $_POST['username'];
        $_SESSION['peran'] = "admin";

        echo "<script>
            alert('Login Berhasil');
            location.href='halamanAdmin/halamanAdmin.php';
        </script>";

    }elseif($hasil == -1){

        echo "<script>alert('Username tidak terdaftar');</script>";

    }else{

        echo "<script>alert('Password salah');</script>";

    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PortKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background-color: #f4f4f4; }
        .navbar-nav{
        font-size: 1.2rem;} 
        .nav-item a:hover{background-color: #324ff6b9;color: white;
        border-radius: 15px;}
        .container { display: flex; justify-content: center; align-items: center; }
        .login-box { background: #cfe1fe; padding: 40px 50px; margin: 100px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); width: 50%; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { width: 100%; padding: 12px; background: #123dff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2c44cf; }
        .alert { background: #ff6b6b; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
        p { text-align: center; margin-top: 15px; }
        a { color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar navbar-dark bg-primary shadow-sm fixed-top">
        <div class="container">
          <a class="navbar-brand" href="#"><h1>PortKU</h1></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="./halamanUtama/index.php">Home</a>
              </li>
            </ul>
          </div>
        </div>
    </nav>
    <div class="container ">
        <div class="login-box">
            <h2> Login Akun PortKU</h2>
            
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Masuk</button>
            </form>
            <p>Belum punya akun? <a href="./buatakun.php">Daftar di sini</a></p>
        </div>
    </div>





    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

</body>
</html>