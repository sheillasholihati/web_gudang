<!DOCTYPE html>
<html>
<head>
    <title>Membuat CRUD Dengan PHP Dan MySQL - Menampilkan data dari database</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">		
        <h1>Membuat CRUD Dengan PHP Dan MySQL</h1>
        <h2>Menampilkan data dari database</h2>
    </div>
    <br/>

    <div class="navbar">

    <a href="index.php">Home</a>

          <ul class="dropdown">
            <li><a href="#">Data Master</a></li>
            <ul class="submenu">
                <li><a href="user.php">Data User</a></li>
                <li><a href="barang.php">Data Barang</a></li>
                <li><a href="customer.php">Data Customer</a></li>
                <li><a href="supplier.php">Data Supplier</a></li>
            </ul>
        </ul>
        <div class="dropdown">
            <a href="#">Transaksi</a>
            <div class="submenu">
                <a href="pembelian.php">Pembelian</a>
                <a href="penjualan.php">Penjualan</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="#">Laporan</a>
            <div class="submenu">
                <a href="laporan_barang.php">Laporan Barang</a>
                <a href="laporan_customer.php">Laporan Customer</a>
                <a href="laporan_supplier.php">Laporan Supplier</a>
                <a href="laporan_pembelian.php">Laporan Pembelian</a>
                <a href="laporan_penjualan.php">Laporan Penjualan</a>
            </div>
        </div>

    </div>

    <?php 
    if(isset($_GET['pesan'])){
        $pesan = $_GET['pesan'];
        if($pesan == "input"){
            echo "Data berhasil di input.";
        }else if($pesan == "update"){
            echo "Data berhasil di update.";
        }else if($pesan == "hapus"){
            echo "Data berhasil di hapus.";
        }
    }
    ?>
    <br/>

    <a class="tombol" href="input.php">+ Tambah Data Baru</a>

    <h3>Data user</h3>
    <table border="1" class="table">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Pekerjaan</th>
            <th>Opsi</th>		
        </tr>
        <?php 
        include "koneksi.php";
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM user");
        $nomor = 1;
        while($data = mysqli_fetch_array($query_mysql)){
        ?>
        <tr>
            <td><?php echo $nomor++; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['pekerjaan']; ?></td>
            <td>
                <a class="edit" href="edit.php?id=<?php echo $data['id']; ?>">Edit</a> |
                <a class="hapus" href="hapus.php?id=<?php echo $data['id']; ?>">Hapus</a>					
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>