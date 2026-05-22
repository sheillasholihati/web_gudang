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
                                    <h4 class="card-title">Data Customer</h4>

                                    <a href="input_customer.php" class="btn btn-primary btn-sm mb-3">
                                        <i class="mdi mdi-plus"></i> Tambah Data Customer
                                    </a>

      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>ID Costumer</th>
              <th>Nama Customer</th>
              <th>Jenis Kelamin</th>
              <th>Alamat Customer</th>
              <th>No Telepon</th>
              <th>Email</th>
              <th>Password</th>
              <th>Opsi</th>
            </tr>
          </thead>

          <tbody>

            <?php
            include "koneksi.php";

            $query_mysql = mysqli_query($koneksi, "SELECT * FROM tb_customer");

            $nomor = 1;

            while($data = mysqli_fetch_array($query_mysql)){
            ?>

            <tr>
              <td><?php echo $nomor++; ?></td>

              <td><?php echo $data['id_customer']; ?></td>

              <td><?php echo $data['nama_customer']; ?></td>

              <td><?php echo $data['jenis_kelamin']; ?></td>

              <td><?php echo $data['alamat_customer']; ?></td>

              <td><?php echo $data['telepon_customer']; ?></td>

              <td><?php echo $data['email_customer']; ?></td>

              <td><?php echo $data['pass_customer']; ?> </td>

              <td>
                <a class="btn btn-warning btn-sm"
                  href="edit_customer.php?id_customer=<?php echo $data['id_customer']; ?>">
                  Edit
                </a>

                <a class="btn btn-danger btn-sm"
                  href="hapus_customer.php?id_customer=<?php echo $data['id_customer']; ?>">
                  Hapus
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
