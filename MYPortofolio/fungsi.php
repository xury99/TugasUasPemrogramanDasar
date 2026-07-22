<?php
require "koneksi.php";
//fungsi login
function login($akun){
    global $koneksi;
    $username = mysqli_real_escape_string($koneksi, $akun['username']);
    $password = mysqli_real_escape_string($koneksi, $akun['password']);

    //cek username 
    $cekLoginUser = "SELECT username, password, peran FROM rg_portku WHERE username = '$username'";
    $hasilCekLoginUser = mysqli_query($koneksi, $cekLoginUser);

    if(mysqli_num_rows($hasilCekLoginUser) != 1){ 
        return -1; //usernamenya salah
    }else{
        //cek password
        $cekPassword = mysqli_fetch_assoc($hasilCekLoginUser);  
        if(password_verify($password, $cekPassword['password'])){
            if($cekPassword['peran'] == 'pengunjung'){
                return 1;
            }else{
                return 2;
            }
        }else{
            return 0; //username benar, password salah
        }
    }
}

//fungsi untuk menambahkan data kontak
function tambahKontak($data)
{
    global $koneksi;

    $nama = mysqli_real_escape_string($koneksi, $data['nama']);
    $email = mysqli_real_escape_string($koneksi, $data['email']);
    $pesan = mysqli_real_escape_string($koneksi, $data['pesan']);

    $tanggal = date('Y-m-d H:i:s');
    $status = "Baru";

    mysqli_query($koneksi, "INSERT INTO kontak_portku
    (nama, email, pesan, tanggal, status)
    VALUES
    (
        '$nama',
        '$email',
        '$pesan',
        '$tanggal',
        '$status'
    )");

    return mysqli_affected_rows($koneksi);
}

//tampilkan profil
function tampilProfil()
{
    global $koneksi;

    $query = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");

    return mysqli_fetch_assoc($query);
}
//update data
function updateProfil($data)
{
    global $koneksi;

    $id           = $data['id'];
    $nama         = mysqli_real_escape_string($koneksi, $data['nama']);
    $ttl          = mysqli_real_escape_string($koneksi, $data['ttl']);
    $jk           = mysqli_real_escape_string($koneksi, $data['jk']);
    $agama        = mysqli_real_escape_string($koneksi, $data['agama']);
    $status       = mysqli_real_escape_string($koneksi, $data['status']);
    $universitas  = mysqli_real_escape_string($koneksi, $data['universitas']);
    $jurusan      = mysqli_real_escape_string($koneksi, $data['jurusan']);
    $alamat       = mysqli_real_escape_string($koneksi, $data['alamat']);
    $tentang      = mysqli_real_escape_string($koneksi, $data['tentang']);

    $query = "UPDATE profil SET
                nama='$nama',
                ttl='$ttl',
                jk='$jk',
                agama='$agama',
                status='$status',
                universitas='$universitas',
                jurusan='$jurusan',
                alamat='$alamat',
                tentang='$tentang'
              WHERE id='$id'";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

//Tampilikan data Hobi
function tampilHobi()
{
    global $koneksi;

    $query = mysqli_query($koneksi, "SELECT * FROM hobi ORDER BY id ASC");

    $rows = [];

    while($row = mysqli_fetch_assoc($query)){
        $rows[] = $row;
    }

    return $rows;
}
//tambahkan hobi
function tambahHobi($data)
{
    global $koneksi;

    $icon = mysqli_real_escape_string($koneksi, $data['icon']);
    $judul = mysqli_real_escape_string($koneksi, $data['judul']);
    $deskripsi_singkat = mysqli_real_escape_string($koneksi, $data['deskripsi_singkat']);
    $judul_hover = mysqli_real_escape_string($koneksi, $data['judul_hover']);
    $deskripsi1 = mysqli_real_escape_string($koneksi, $data['deskripsi1']);
    $deskripsi2 = mysqli_real_escape_string($koneksi, $data['deskripsi2']);

    $query = "INSERT INTO hobi
     (icon, judul, deskripsi_singkat, judul_hover, deskripsi1, deskripsi2)
    VALUES
    ('$icon','$judul','$deskripsi_singkat','$judul_hover','$deskripsi1','$deskripsi2')";

    mysqli_query($koneksi,$query);

    return mysqli_affected_rows($koneksi);
}
//edit hobi
function editHobi($data)
{
    global $koneksi;

    $id = $data['id'];
    $icon = mysqli_real_escape_string($koneksi, $data['icon']);
    $judul = mysqli_real_escape_string($koneksi, $data['judul']);
    $deskripsi_singkat = mysqli_real_escape_string($koneksi, $data['deskripsi_singkat']);
    $judul_hover = mysqli_real_escape_string($koneksi, $data['judul_hover']);
    $deskripsi1 = mysqli_real_escape_string($koneksi, $data['deskripsi1']);
    $deskripsi2 = mysqli_real_escape_string($koneksi, $data['deskripsi2']);

    $query = "UPDATE hobi SET
                icon='$icon',
                judul='$judul',
                deskripsi_singkat='$deskripsi_singkat',
                judul_hover='$judul_hover',
                deskripsi1='$deskripsi1',
                deskripsi2='$deskripsi2'
              WHERE id='$id'";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}
//hapus hobi
function hapusHobi($id)
{
    global $koneksi;

    mysqli_query($koneksi, "DELETE FROM hobi WHERE id = $id");

    return mysqli_affected_rows($koneksi);
}

//Aktivitass
function tampilAktivitas()
{
    global $koneksi;

    $query = mysqli_query($koneksi, "SELECT * FROM tbl_aktivitas ORDER BY id DESC");

    $data = [];

    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    return $data;
}
//tambah aktivitas
function tambahAktivitas($data)
{
    global $koneksi;

    $icon = mysqli_real_escape_string($koneksi, $data['icon']);
    $judul = mysqli_real_escape_string($koneksi, $data['judul']);
    $kategori = mysqli_real_escape_string($koneksi, $data['kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $data['deskripsi']);

    mysqli_query($koneksi,"INSERT INTO tbl_aktivitas(icon, judul, kategori, deskripsi)
    VALUES(
        '$icon',
        '$judul',
        '$kategori',
        '$deskripsi'
    )");

    return mysqli_affected_rows($koneksi);
}
//edit aktivitas
function editAktivitas($data)
{
    global $koneksi;

    $id = $data['id'];

    $icon = mysqli_real_escape_string($koneksi,$data['icon']);
    $judul = mysqli_real_escape_string($koneksi,$data['judul']);
    $kategori = mysqli_real_escape_string($koneksi,$data['kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi,$data['deskripsi']);

    mysqli_query($koneksi,"UPDATE tbl_aktivitas SET

        icon='$icon',
        judul='$judul',
        kategori='$kategori',
        deskripsi='$deskripsi'

        WHERE id='$id'
    ");

    return mysqli_affected_rows($koneksi);
}
//hapus aktivitas
function hapusAktivitas($id)
{
    global $koneksi;

    mysqli_query($koneksi,"DELETE FROM tbl_aktivitas WHERE id='$id'");

    return mysqli_affected_rows($koneksi);
}
//tampilkan library
function tampilLibrary()
{
    global $koneksi;

    $query = mysqli_query($koneksi, "SELECT * FROM tbl_library ORDER BY id DESC");

    $data = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    return $data;
}
//tambah library
function tambahLibrary($data)
{
    global $koneksi;

    $icon = mysqli_real_escape_string($koneksi, $data['icon']);
    $nama = mysqli_real_escape_string($koneksi, $data['nama']);
    $deskripsi = mysqli_real_escape_string($koneksi, $data['deskripsi']);

    mysqli_query($koneksi, "INSERT INTO tbl_library
    (icon,nama,deskripsi)
    VALUES
    (
        '$icon',
        '$nama',
        '$deskripsi'
    )");

    return mysqli_affected_rows($koneksi);
}
//edit library
function editLibrary($data)
{
    global $koneksi;

    $id = $data['id'];

    $icon = mysqli_real_escape_string($koneksi, $data['icon']);
    $nama = mysqli_real_escape_string($koneksi, $data['nama']);
    $deskripsi = mysqli_real_escape_string($koneksi, $data['deskripsi']);

    mysqli_query($koneksi, "UPDATE tbl_library SET

        icon='$icon',
        nama='$nama',
        deskripsi='$deskripsi'

        WHERE id='$id'
    ");

    return mysqli_affected_rows($koneksi);
}
//hapus library
function hapusLibrary($id)
{
    global $koneksi;

    mysqli_query($koneksi, "DELETE FROM tbl_library WHERE id='$id'");

    return mysqli_affected_rows($koneksi);
}
//pesan
function hapusPesan($id)
{
    global $koneksi;

    mysqli_query($koneksi,"DELETE FROM kontak_portku WHERE id='$id'");

    return mysqli_affected_rows($koneksi);
}
//lihat pesan
function bacaPesan($id)
{
    global $koneksi;

    mysqli_query($koneksi, "UPDATE kontak_portku
                            SET status='Dibaca'
                            WHERE id='$id'");

    return mysqli_affected_rows($koneksi);
}
?>