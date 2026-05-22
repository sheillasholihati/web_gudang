<?php
include "koneksi.php";
$action = $_GET['action']; // isi action adalah login
if($action == "login")
{
    session_start();
    $username = $_POST['username'];
    $password = $_POST['password'];

    // menyeleksi data admin dengan username dan password yang sesuai
    $data = mysqli_query($koneksi, "select * from user where username='$username' and password='$password'");
    $data2 = mysqli_query($koneksi, "select * from tb_customer where email_customer='$username' and pass_customer='$password'");
    $data3 = mysqli_query($koneksi, "select * from tb_supplier where email_supplier='$username' and pass_supplier='$password'");

    $hasil = mysqli_fetch_row($data);
    $hasil2 = mysqli_fetch_row($data2);
    $hasil3 = mysqli_fetch_row($data3);

    // menghitung jumlah data yang ditemukan
    $cek = mysqli_num_rows($data);
    $cek2 = mysqli_num_rows($data2);
    $cek3 = mysqli_num_rows($data3);

    echo $cek;
    if($cek > 0){
        $_SESSION['username'] = $username;
        $_SESSION['tipe_user'] = "Administrator";
        $tipe_user = $_SESSION['tipe_user'];
        echo "<script>alert('Login Berhasil Selamat Datang - $tipe_user');window.location='backend/admin/index_admin.php';</script>";
        //header("location:admin/beranda.php?pesan=Selamat Datang ".$_SESSION['tipe_user']);
    }
    else if($cek2 > 0){
        $_SESSION['username'] = $username;
        $_SESSION['tipe_user'] = "Customer";
        $tipe_user = $_SESSION['tipe_user'];
        echo "<script>alert('Login Berhasil Selamat Datang - $tipe_user');window.location='backend/customer/index_customer.php';</script>";
    }
    else if($cek3 > 0){
        $_SESSION['username'] = $username;
        $_SESSION['tipe_user'] = "Supplier";
        $tipe_user = $_SESSION['tipe_user'];
        echo "<script>alert('Login Berhasil Selamat Datang - $tipe_user');window.location='backend/supplier/index_supplier.php';</script>";
    }
    else{
        echo "<script>alert('Login Gagal Username Password Tidak Sesuai !');window.location='login.php';</script>";
    }
}
else if($action == "logout")
{
    unset($_SESSION['username']);
    
    session_unset();
    session_destroy();

    echo "<script>alert('Anda berhasil logout. Terimakasih');window.location='index.php';</script>";
}

else if($action == "register")
{
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $tipe_user     = $_POST['tipe_user'];

    // CUSTOMER
    if($tipe_user == "Customer"){

        $cek = mysqli_query($koneksi, "SELECT * FROM tb_customer WHERE email_customer='$username'");
        if(mysqli_num_rows($cek) > 0){
            echo "<script>alert('Email sudah digunakan');window.location='register.php';</script>";
            exit;
        }

        $query = mysqli_query($koneksi, "
            INSERT INTO tb_customer 
            (nama_customer, email_customer, pass_customer) 
            VALUES 
            ('$nama','$username','$password')
        ");

        if($query){
            echo "<script>alert('Register Customer berhasil');window.location='login.php';</script>";
        } else {
            echo "<script>alert('Register gagal');window.location='register.php';</script>";
        }
    }

    // SUPPLIER
    else if($tipe_user == "Supplier"){

        $cek = mysqli_query($koneksi, "SELECT * FROM tb_supplier WHERE email_supplier='$username'");
        if(mysqli_num_rows($cek) > 0){
            echo "<script>alert('Email sudah digunakan');window.location='register.php';</script>";
            exit;
        }

        $query = mysqli_query($koneksi, "
            INSERT INTO tb_supplier 
            (nama_supplier, email_supplier, pass_supplier) 
            VALUES 
            ('$nama','$username','$password')
        ");

        if($query){
            echo "<script>alert('Register Supplier berhasil');window.location='login.php';</script>";
        } else {
            echo "<script>alert('Register gagal');window.location='register.php';</script>";
        }
    }

    else{
        echo "<script>alert('Tipe tidak valid');window.location='register.php';</script>";
    }
}
?>

