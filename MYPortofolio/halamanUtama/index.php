<?php
require '../fungsi.php';

if(isset($_POST["kirim"])){

    if(tambahKontak($_POST)>0){

        echo "
        <script>

        alert('Pesan berhasil dikirim');

        window.location='index.php';

        </script>";

    }else{

        echo "
        <script>

        alert('Pesan gagal dikirim');

        </script>";

    }

}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
   
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html{scroll-behavior: smooth;}
        body{background:#ffffff;}
       /* Navbar */
        .navbar{height: 70px;}
        .navbar-nav{
      font-size: 1.2rem;} 
      .nav-item a:hover{background-color: #324ff6b9;color: rgb(255, 255, 255);border-radius: 15px;}
      .jumbotron { background-color: #cfe1fe; text-align: center;
       padding-top: 10rem; width: 100%; overflow: hidden;}
      .jumbotron .rounded-circle { border: 5px solid #52555b;height: auto;} 
      
      #projects {
          background-color: #ffffff;
          padding-top: 5rem;
          padding-bottom: 300px;
      }
      #projects .card {
          background-color: #cfe1fe;
          border: none;
          border-radius: 10px;
          box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
          transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
      #projects .card:hover {
          transform: translateY(-10px);
          box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      }   
      #projects .card img {
          border-top-left-radius: 10px;
          border-top-right-radius: 10px;
          height: 200px;
          object-fit: cover;
      }
      #projects .card-body {
          padding: 1.5rem;
          display: flex;
          flex-direction: column;
      }   
      #projects .card-title {
          font-size: 1.5rem;
          font-weight: bold;
          margin-bottom: 0.5rem;
      }   
      #projects .card-text {
          font-size: 1rem;
          color: #555;
      }
      #projects .btn {
          background-color: #289df0;
          color: white;
          border: none;
          border-radius: 5px;
          padding: 0.5rem 1rem;
          transition: background-color 0.3s ease;
      }
      #projects .btn:hover {
          background-color: #1d51ff6b;
          color: white;
      }   

      #contact {
          background-color: #cfe1fe;
          padding-top: 99px;
          padding-bottom: 5rem ;
          
      }

      .row.justify-content-center .col-md-6 {
          max-width: 700px;
          margin: 10px auto;
          padding: 15px 20px;
          border:#ffffff solid 1px;
          border-radius: 10px;
          background-color: #ffffff;
          box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      }

      footer {
          background-color: #289df0;
          color: white;
          padding: 1rem 0;
      }

      /*responsive*/
      @media (max-width: 768px) {
          .container h1 {
              font-size: 1.5rem;
          }
          .jumbotron {
              padding-top: 5rem;
          }
          .jumbotron .rounded-circle {
              width: 250px;
              height: auto;

          }
          .conten {
              width: 100%;
          }
          .col-lg-6 {
              width: 100%;
              margin: 0 auto;
              padding: 10px ;
              margin-top: 0px;

          }
          .col-lg-6 h1 {
              font-size: 1.5rem;
          }
          .btn {
              width: 50px;
              height: 20px;
              padding: 0;
              font-size: 0.8rem;

          }
          #projects .card img {
              height: auto;
              width: 100%;
          }
          #projects .card {
              height: auto;
              width: 100%;
              padding: 5px;
              box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
              border: 1px solid #dee2e6;
          }
          #projects .card-body {
              padding: 1rem;
          }
          #projects .card-title {
              font-size: 1.2rem;
          }
          #projects .card-text {
              font-size: 0.9rem;
          }
          #projects .btn {
              height: 30px;
              width: 80px;
              font-size: 10px;
              padding: 0.4rem 0.8rem;
              text-align: center;
          }
          #contact {
              height: auto;
              width: 100%;
              padding-top: 50px;
              padding-bottom: 2rem;

          }
          #contact .row.justify-content-center .col-md-6 {
              width: 90%;
              padding: 10px;
              border: #ffffff solid 1px;
              border-radius: 10px;
              background-color: #ffffff;
              box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
          }
          #contact .row.justify-content-center .col-md-6 h2 {
              font-size: 1.5rem;
          }
          #contact .row.justify-content-center .col-md-6 p {
              font-size: 0.9rem;
          }
          #contact .row.justify-content-center .col-md-6 a {
              font-size: 0.9rem;
          }
          #contact .row.justify-content-center .col-md-6 a:hover {
              background-color: #1d51ff6b;
              color: white;
          }
          #contact .btn {
              height: 30px;
              width: 80px;
              font-size: 10px;
          
          }
        }
    </style>

    <title>Portfolio | WawanSaputra</title>
  </head>
  <body id="home" style="overflow-x: hidden;">
    <!-- Navbar -->

    <nav class=" navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
      <div class="container">
        <a class="navbar-brand" href="#"><h1>PortKU</h1></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link text-white" aria-current="page" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#projects">Projects</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#contact">Contact</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Akhir Navbar -->


    <!-- JumboTron -->

    <div class="jumbotron">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 text-center">
            <img src="../Img/poto.png" alt="Foto Profil" class="rounded-circle mb-4 " width="250" height="300">
              <h1 class="display-5 fw-bold">Wawan Saputra</h1>
              <a href="../login.php" class="btn btn-outline-primary">
                    Tentang Saya
                </a>
            </div>
            <div class=" col-lg-6">

              <p class="about-text" id="about-text"><h2>Halo👋</h2>
                <h3>Selamat Datang di Portofolio Saya<br>
                Saya seorang mahasiswa di Universitas Hamzanwadi<br>
                Saya mengembangkan website dan aplikasi Android sederhana,<br>
                silahkan klik tombol di bawah nama saya untuk mengetahui lebih lanjut tentang saya.</h3></p>

                
            </div>
        </div>      
        </div>
        

          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#ffffff" fill-opacity="1" d="M0,128L30,138.7C60,149,120,171,180,160C240,149,300,107,360,112C420,117,480,171,540,192C600,213,660,203,720,202.7C780,203,840,213,900,192C960,171,1020,117,1080,112C1140,107,1200,149,1260,160C1320,171,1380,149,1410,138.7L1440,128L1440,320L1410,320C1380,320,1320,320,1260,320C1200,320,1140,320,1080,320C1020,320,960,320,900,320C840,320,780,320,720,320C660,320,600,320,540,320C480,320,420,320,360,320C300,320,240,320,180,320C120,320,60,320,30,320L0,320Z"></path></svg>
        </div>
      
    </div>

    <!-- Akhir JumboTron -->

    <!-- Projects -->
    <section id="projects">
      <div class="container">
        <div class="row">
          <div class="col text-center mt-5 mb-5">
            <h2>My Projects</h2>
          </div>
        </div>
        <div class="row justify-content-center">
          <!-- Project cards will go here -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                <img src="../Img/multimedia.jpeg" class="card-img-top" alt="poto">
                <div class="card-body flex-column d-flex">
                    <h5 class="card-title">Project Multimedia</h5>
                    <p class="card-text">Project ini merupakan hasil dari pengembangan multimedia yang saya kerjakan selama perkuliahan untuk memenuhi tugas akhir dari mata kuliah Multimedia.</p>
                    <a href="#project1" class="btn btn-primary mt-auto" data-bs-toggle="modal" data-bs-target="#project1">View Details</a>
                </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 ">
                <div class="card h-100">
                <img src="../Img/latihan.png" class="card-img-top" alt="Project 2">
                <div class="card-body flex-column d-flex">
                    <h5 class="card-title">Project Website</h5>
                    <p class="card-text">Project ini merupakan hasil dari latihan membuat website sederhana menggunakan HTML, dan CSS pada saat semester awal untuk meningkatkan kemampuan saya.</p>
                    <a href="#project2" class="btn btn-primary mt-auto" data-bs-toggle="modal" data-bs-target="#project2">View Details</a>
                </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                <img src="../Img/iconapk.png" class="card-img-top" alt="Project 3">
                <div class="card-body flex-column d-flex">
                    <h5 class="card-title">Project Aplikasi mobile</h5>
                    <p class="card-text">Project ini di buat menggunakan promt yang saya buat di chat GPT dan di kembangkan lebih lanjut oleh bolt.new, setelah menjadi web saya membuatnya menjadi aplikasi mobile menggunakan aplikasi Website 2 APK Builder Pro. Project ini juga merupakan tugas akhir dari mata kuliah aplikasi mobile.</p>
                    <a href="#project3" class="btn btn-primary mt-auto" data-bs-toggle="modal" data-bs-target="#project3">View Details</a>
                </div>
                </div>
            </div>
        </div>
      </div>
    
    </section>
    <!-- Akhir Projects -->
    <!-- Modal Project 1 -->
    <div class="modal fade"
    id="project1"
    tabindex="-1">

      <div class="modal-dialog modal-lg">

        <div class="modal-content">

          <div class="modal-header">

            <h5 class="modal-title"> Project Multimedia </h5>

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
            </button>

          </div>

          <div class="modal-body text-center">

            <img src="../img/multimedia.jpeg" alt="Project Multimedia" class="img-fluid rounded">
            <img src="../img/materi.jpeg"     alt="Project Multimedia" class="img-fluid rounded">
            <img src="../img/definisi.jpeg"   alt="Project Multimedia" class="img-fluid rounded">
            <img src="../img/komponen.jpeg"   alt="Project Multimedia" class="img-fluid rounded">
            <img src="../img/quiz.jpeg"       alt="Project Multimedia" class="img-fluid rounded">
            <img src="../img/isiquiz.jpeg"    alt="Project Multimedia" class="img-fluid rounded">

          </div>

        </div>

      </div>

    </div>
    <!--akhir Modal Project 1 -->
    <!-- Modal Project 2 -->
    <div class="modal fade" id="project2" tabindex="-1">

      <div class="modal-dialog modal-lg">

        <div class="modal-content">

          <div class="modal-header">

            <h5 class="modal-title"> Project Latihan Website </h5>

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
            </button>

          </div>

          <div class="modal-body text-center">

            <img src="../img/latihan.png" alt="Project Latihan Website" class="img-fluid rounded">
            <img src="../img/latihan2.png" alt="Project Latihan Website" class="img-fluid rounded">
            <img src="../img/latihan3.png" alt="Project Latihan Website" class="img-fluid rounded">

          </div>

        </div>

      </div>

    </div>
    <!-- Akhir Modal Project 2 -->
    <!-- Modal Project 3 -->
    <div class="modal fade" id="project3" tabindex="-1">

      <div class="modal-dialog modal-lg">

        <div class="modal-content">

          <div class="modal-header">

            <h5 class="modal-title">Project Aplikasi Mobile</h5>

            <button type="button"class="btn-close"data-bs-dismiss="modal" aria-label="Close"></button>

          </div>

          <div class="modal-body text-center">

            <img src="../img/dasboard1.jpg" alt="Project Biodata" class="img-fluid rounded">
            <img src="../img/dasboard2.jpg" alt="Project Biodata"class="img-fluid rounded">
            <img src="../img/dasboard3.jpg" alt="Project Biodata" class="img-fluid rounded">
            <img src="../img/materiAtas.jpg" alt="Project Biodata" class="img-fluid rounded">
            <img src="../img/materiBawah.jpg" alt="Project Biodata" class="img-fluid rounded">
            <img src="../img/kuisMateri.jpg" alt="Project Biodata" class="img-fluid rounded">
            <img src="../img/kuisMateri1.jpg" alt="Project Biodata" class="img-fluid rounded">
            <img src="../img/kuisGabungan.jpg" alt="Project Biodata" class="img-fluid rounded">
            <img src="../img/kuisGabungan1.jpg" alt="Project Biodata" class="img-fluid rounded">
            <img src="../img/nilai.jpg" alt="Project Biodata" class="img-fluid rounded">

          </div>

        </div>
        
      </div>
      

    </div>


    <!-- Contact -->
    <section id="contact">
      <div class="container">
        <div class="row">
          <div class="col text-center mb-5">
            <h2>Contact Me</h2>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-md-6">
            <form method="post">
              <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Your Name">
              </div>
              <div class="mb-3">
                <label for="email"  class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Your Email">
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="pesan" rows="5" placeholder="Your Message"></textarea>
              </div>
              <button type="submit" name="kirim" class="btn btn-primary">Send Message</button>
            </form>
          </div>
        </div>
      </div>
 
    </section>
    <!-- Akhir Contact -->
    <!-- footer -->
    <footer class="text-center text-start">
      <div class="container p-4">
        <p>Created with ❤️ by <a href="https://www.instagram.com/w4wan_99/" class="text-white fw-bold">@WawanSaputra</a></p>
      </div>
    </footer>

    <!-- Option 1: Bootstrap Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

   
  </body>
</html>