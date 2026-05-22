<?php
include "../../koneksi.php";
session_start();

$username = $_SESSION['username'];

$query = mysqli_query($koneksi,"
SELECT * FROM tb_supplier
WHERE email_supplier='$username'
");

$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Profil Supplier</title>

  <link rel="stylesheet" href="../../assets/template/spica/template/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../../assets/template/spica/template/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/template/spica/template/css/style.css">
</head>

<body>

<div class="container-scroller d-flex">

  <?php include("navbar.php"); ?>

  <div class="container-fluid page-body-wrapper">

    <div class="main-panel w-100">
      <div class="content-wrapper">

        <div class="row">
          <div class="col-md-12 grid-margin stretch-card">

            <div class="card">
              <div class="card-body">

                <h4 class="card-title">
                  Profil Supplier
                </h4>

                <div class="form-group">
                  <label>Nama Supplier</label>
                  <input type="text" class="form-control"
                  value="<?php echo $data['nama_supplier']; ?>" readonly>
                </div>

                <div class="form-group">
                  <label>Alamat</label>
                  <textarea class="form-control" rows="4" readonly><?php echo $data['alamat_supplier']; ?></textarea>
                </div>

                <div class="form-group">
                  <label>Telepon</label>
                  <input type="text" class="form-control"
                  value="<?php echo $data['telepon_supplier']; ?>" readonly>
                </div>

                <div class="form-group">
                  <label>Email</label>
                  <input type="email" class="form-control"
                  value="<?php echo $data['email_supplier']; ?>" readonly>
                </div>

                <a href="edit_profil_supplier.php?id=<?php echo $data['id_supplier']; ?>"
                class="btn btn-primary">
                  Edit Profil
                </a>

                <a href="index_supplier.php"
                class="btn btn-secondary">
                  Kembali
                </a>

              </div>
            </div>

          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<script src="../../assets/template/spica/template/vendors/js/vendor.bundle.base.js"></script>
<script src="../../assets/template/spica/template/js/off-canvas.js"></script>
<script src="../../assets/template/spica/template/js/hoverable-collapse.js"></script>
<script src="../../assets/template/spica/template/js/template.js"></script>

</body>
</html>