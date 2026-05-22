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

<?php
include "koneksi.php";
 $no_pembelian_otomatis = "BUY-" . date('YmdHis'); ?>

<body>
  <div class="container-scroller d-flex">
    <!-- partial:../../partials/_sidebar.html -->
   <?php
     include('navbar.php')?>
  
  <!--Form Pembelian-->
  <div class="main-panel">
    <div class="content-wrapper">
      <div class="row mb-4">
        <div class="col-lg-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
                <h4 class="card-title">Form Transaksi Pembelian (Barang Masuk)</h4>
                <form class="forms-sample" method="POST" action="proses.php?aksi=tambah_pembelian">

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Nomor Faktur Pembelian</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="no_pembelian" value="<?php echo $no_pembelian_otomatis; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tanggal Pembelian</label>
                        <div class="col-sm-6">
                            <input type="date" class="form-control" name="tanggal_pembelian" value="<?php echo date('Y-m-d'); ?>" required>            
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Supplier</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="id_supplier" required>
                                <option value="">-- Pilih Supplier --</option>
                                <?php
                                $query_supplier = mysqli_query($koneksi, "SELECT * FROM tb_supplier");
                                while($sup = mysqli_fetch_array($query_supplier)){
                                    echo "<option value='" . $sup['id_supplier']. "'>" . $sup['nama_supplier'] . "</option>";
                                } 
                                ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                    <button type="reset" class="btn btn-warning mr-2">Reset</button>                                           
                    <a href="index_admin.php" class="btn btn-secondary">Back</a>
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
                        <h4 class="card-title">Data Transaksi Pembelian (Barang Masuk)</h4>                                                                    

      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>No Faktur Pembelian</th>
              <th>Tanggal Pembelian</th>
              <th>ID Supplier</th>
              <th>Nama Supplier</th>
              <th>Total Barang</th>
              <th>Total Harga</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>

            <?php
            include "koneksi.php";

            $query_mysql = mysqli_query($koneksi, "SELECT p.*, s.nama_supplier FROM tb_pembelian p LEFT JOIN tb_supplier s ON p.id_supplier = s.id_supplier ORDER BY p.tanggal_pembelian DESC");

            $nomor = 1;

            while($data = mysqli_fetch_array($query_mysql)){
            ?>

            <tr>
              <td><?php echo $nomor++; ?></td>

              <td><?php echo $data['no_pembelian']; ?></td>

              <td><?php echo $data['tanggal_pembelian']; ?></td>

              <td><?php echo $data['id_supplier']; ?></td>

              <td><?php echo $data['nama_supplier']; ?></td>

              <td><?php echo $data['total_barangall']; ?></td>

              <td>
                Rp <?php echo number_format($data['total_hargaall']); ?>
              </td>

              <td>
                <a class="btn btn-warning btn-sm"
                  href="detail_pembelian.php?no_pembelian=<?php echo $data['no_pembelian']; ?>">
                  Detail Transaksi
                </a>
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
