<?php
include "koneksi.php";
 $no_pembelian = $_GET['no_pembelian']; ?>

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
  
  <div class="main-panel">
    <div class="content-wrapper">

    <!--Form Detail Transaksi Pembelian Faktur-->
    <div class="row mb-4">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Detail Transaksi Pembelian Faktur : <?php echo $no_pembelian; ?></h4>
                <form class="forms-sample" method="POST" action="proses.php?aksi=tambah_detail">

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Nomor Faktur Pembelian</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="no_pembelian" value="<?php echo $no_pembelian; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Kode Barang</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="kd_barang" name="kd_barang"
                                value="<?php echo isset($_GET['kd_barang']) ? $_GET['kd_barang'] : ''; ?>" readonly required>            
                        </div>
                        <div class="col-sm-2">
                            <a href="pembelian_barang.php?no_pembelian=<?php echo $no_pembelian; ?>&action=pilih_barang" class="btn btn-info btn-block">Cari Barang</a>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Nama Barang</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="nama_barang"
                                 value="<?php echo isset($_GET['nama_barang']) ? $_GET ['nama_barang'] : ''; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Kode Jenis Barang</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="kode_jenis" name="kode_jenis"
                                 value="<?php echo isset($_GET['kode_jenis']) ? $_GET ['kode_jenis'] : ''; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Jumlah Barang</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="jumlah_barang" placeholder="Jumlah Barang" required> 
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Harga Barang</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="harga_barang" name="harga_barang"
                                 value="<?php echo isset($_GET['harga_barang']) ? $_GET ['harga_barang'] : ''; ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                    <button type="reset" class="btn btn-warning mr-2">Reset</button>                                           
                    <a href="transaksi_pembelian.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

      <!-- partial -->
     <div class="row">
          <div class="col-lg-12 grid-margin stretch-card">
               <div class="card">
                   <div class="card-body">
                        <h4 class="card-title">Data Detail Transaksi Pembelian</h4>                                                                    

      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>No Faktur Pembelian</th>
              <th>Kode Barang</th>
              <th>Nama Barang</th>
              <th>Kode Jenis</th>
              <th>Jenis</th>
              <th>Jumlah Barang</th>
              <th>Harga Barang</th>
              <th>Total Harga</th>
            </tr>
          </thead>

          <tbody>

            <?php
            include "koneksi.php";

            $query_mysql = mysqli_query($koneksi, "SELECT dp.*, b.nama_barang, j.jenis FROM detail_pembelian dp LEFT JOIN tb_barang b ON dp.kd_barang = b.kd_barang LEFT JOIN tb_jenis j ON dp.kode_jenis = j.kode_jenis WHERE dp.no_pembelian='$no_pembelian'");

            $nomor = 1;

            while($data = mysqli_fetch_array($query_mysql)){
            ?>

            <tr>
              <td><?php echo $nomor++; ?></td>

              <td><?php echo $data['no_pembelian']; ?></td>

              <td><?php echo $data['kd_barang']; ?></td>

              <td><?php echo $data['nama_barang']; ?></td>

              <td><?php echo $data['kode_jenis']; ?></td>

              <td><?php echo $data['jenis']; ?></td>

              <td><?php echo $data['jumlah_barang']; ?></td>

              <td>
                Rp <?php echo number_format($data['harga_barang']); ?>
              </td>

              <td>
                Rp <?php echo number_format($data['total_harga']); ?>
              </td>
            </tr>

            <?php } ?>

          </tbody>
        </table>
      </div>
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
