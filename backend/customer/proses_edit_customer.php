<?php
include "../../koneksi.php";

$id = $_POST['id_customer'];
$nama = $_POST['nama_customer'];
$jk = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat_customer'];
$telepon = $_POST['telepon_customer'];
$email = $_POST['email_customer'];

mysqli_query($koneksi,"
UPDATE tb_customer SET
nama_customer='$nama',
jenis_kelamin='$jk',
alamat_customer='$alamat',
telepon_customer='$telepon',
email_customer='$email'
WHERE id_customer='$id'
");

header("location:profil_customer.php");
?>