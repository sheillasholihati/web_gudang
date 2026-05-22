<?php include 'koneksi.php'; 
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
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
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
                                    <h4 class="card-title">Input Data Barang</h4>
                                    <a href="data_customer.php" class="btn btn-secondary mb-4">
                                        Lihat Semua Data
                                    </a>
                                      <form class="forms-sample" method="POST" action="input-aksi_customer.php" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="kd_barang">Nama Customer</label>
                                            <input type="text" class="form-control" id="nama_customer" name="nama_customer" placeholder="Nama Customer" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="nama_barang">Jenis Kelamin</label>
                                            <input type="text" class="form-control" id="jenis_kelamin" name="jenis_kelamin" placeholder="Jenis Kelamin" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="nama_barang">Alamat Customer</label>
                                            <input type="text" class="form-control" id="alamat_customer" name="alamat_customer" placeholder="Alamat Customer" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="stok">Telepon Customer</label>
                                            <input type="text" class="form-control" id="telepon_customer" name="telepon_customer" placeholder="Telepon Customer" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="harga_beli">Email Customer</label>
                                            <input type="text" class="form-control" id="email_customer" name="email_customer" placeholder="Email Customer" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="harga_jual">Password Customer</label>
                                            <input type="text" class="form-control" id="pass_customer" name="pass_customer" placeholder="Password Custome" required>
                                        </div>

                                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                                        <a href="data_barang.php" class="btn btn-light">Batal</a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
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
  </div>
  <!-- container-scroller -->
  <!-- base:js -->
  <script src="../../assets/template/spica/template/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="../../assets/template/spica/template/js/off-canvas.js"></script>
  <script src="../../assets/template/spica/template/js/hoverable-collapse.js"></script>
  <script src="../../assets/template/spica/template/js/template.js"></script>
  <!-- endinject -->
  <!-- plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- Custom js for this page-->
  <script src="../../assets/template/spica/template/js/file-upload.js"></script>
  <!-- End custom js for this page-->
</body>

</html>
