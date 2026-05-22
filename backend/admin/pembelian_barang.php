<?php
include "koneksi.php";
$no_pembelian = isset($_GET['no_pembelian']) ? $_GET['no_pembelian'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Spica Admin</title>
  <!-- base:css -->
  <link rel="stylesheet" href="../../assets/template/spica/template/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../../assets/template/spica/template/vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- inject:css -->
  <link rel="stylesheet" href="../../assets/template/spica/template/css/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="../../assets/template/spica/template/images/favicon.png" />
</head>

<body>
  <div class="container-scroller d-flex">
    <!-- partial:../../partials/_sidebar.html -->
   <?php
     include('navbar.php')?>

      <!-- partial -->
  <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Pilih Data Barang</h4>

      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Barang</th>
              <th>Kode Jenis</th>
              <th>Nama Barang</th>
              <th>Stok</th>
              <th>Harga Beli</th>
              <th>Harga Jual</th>
              <th>Gambar Produk</th>
              <th>Opsi</th>
            </tr>
          </thead>

          <tbody>

            <?php
            include "koneksi.php";

            $query_mysql = mysqli_query($koneksi, "SELECT tb_barang.*, tb_jenis.jenis FROM tb_barang LEFT JOIN tb_jenis ON tb_barang.kode_jenis = tb_jenis.kode_jenis ORDER BY tb_barang.kd_barang ASC");

            $nomor = 1;

            while($data = mysqli_fetch_array($query_mysql)){
            ?>

            <tr>
              <td><?php echo $nomor++; ?></td>

              <td><?php echo $data['kd_barang']; ?></td>

              <td><?php echo $data['kode_jenis']; ?></td>

              <td><?php echo $data['nama_barang']; ?></td>

              <td><?php echo $data['stok']; ?></td>
                
              <td>
                Rp <?php echo number_format($data['harga_beli']); ?>
              </td>

              <td>
                Rp <?php echo number_format($data['harga_jual']); ?>
              </td>

              <td>
                <?php if ($data['gambar_produk'] != ""): ?>
                  <img src="images/<?php echo $data['gambar_produk']; ?>" width="70">
                <?php else: ?>
                  <span class="text-muted">No Image</span>
                <?php endif; ?>
              </td>

              <td>
                  <a href="detail_pembelian.php?no_pembelian=<?php echo $no_pembelian; ?>&kd_barang=<?php echo $data['kd_barang']; ?>&nama_barang=<?php echo urlencode($data['nama_barang']); ?>&kode_jenis=<?php echo $data['kode_jenis']; ?>&stok=<?php echo $data['stok']; ?>&harga_barang=<?php echo $data['harga_beli']; ?>"
                      class="btn btn-sm btn-primary">Pilih</a>
              </td>
            </tr>

            <?php } ?>

          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        <footer class="footer">
          <div class="card">
            <div class="card-body">
              <div class="d-sm-flex justify-content-center justify-content-sm-between py-2">
                <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">bootstrapdash.com </a>2021</span>
                <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Only the best <a href="https://www.bootstrapdash.com/" target="_blank"> Bootstrap dashboard </a> templates</span>
              </div>
            </div>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- base:js -->
  <script src="../../assets/template/spica/template/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src="../../assets/template/spica/template/js/jquery.cookie.js" type="text/javascript"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="../../assets/template/spica/template/js/off-canvas.js"></script>
  <script src="../../assets/template/spica/template/js/hoverable-collapse.js"></script>
  <script src="../../assets/template/spica/template/js/template.js"></script>
  <!-- endinject -->
  <!-- End custom js for this page-->
</body>

</html>
