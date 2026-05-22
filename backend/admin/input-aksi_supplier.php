<?php
include 'koneksi.php';

$nama_supplier         = $_POST['nama_supplier'];
$alamat_supplier         = $_POST['alamat_supplier'];
$telepon_supplier        = $_POST['telepon_supplier'];
$email_supplier          = $_POST['email_supplier'];
$pass_supplier           = $_POST['pass_supplier'];


mysqli_query($koneksi, "INSERT INTO tb_supplier (nama_supplier , alamat_supplier , telepon_supplier , email_supplier , pass_supplier ) VALUES ('$nama_supplier', '$alamat_supplier', '$telepon_supplier', '$email_supplier', '$pass_supplier')");


header("location:data_supplier.php");
?>