<?php 

include 'koneksi.php';
$id_customer = $_GET['id_customer'];
mysqli_query($koneksi, "DELETE FROM tb_customer WHERE id_customer='$id_customer'");

header("location:data_customer.php");

?>