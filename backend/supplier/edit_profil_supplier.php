<?php
include "../../koneksi.php";
session_start();

$id = $_GET['id'];

$query = mysqli_query($koneksi,"
SELECT * FROM tb_supplier
WHERE id_supplier='$id'
");

$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit Profil Supplier</title>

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
                  Edit Profil Supplier
                </h4>

                <form action="proses_edit_supplier.php" method="POST">

                  <input type="hidden" name="id_supplier"
                  value="<?php echo $data['id_supplier']; ?>">

                  <div class="form-group">
                    <label>Nama Supplier</label>
                    <input type="text"
                    name="nama_supplier"
                    class="form-control"
                    value="<?php echo $data['nama_supplier']; ?>">
                  </div>

                  <div class="form-group">
                    <label>Alamat</label>

                    <textarea name="alamat_supplier"
                    class="form-control"
                    rows="4"><?php echo $data['alamat_supplier']; ?></textarea>
                  </div>

                  <div class="form-group">
                    <label>Telepon</label>

                    <input type="text"
                    name="telepon_supplier"
                    class="form-control"
                    value="<?php echo $data['telepon_supplier']; ?>">
                  </div>

                  <div class="form-group">
                    <label>Email</label>

                    <input type="email"
                    name="email_supplier"
                    class="form-control"
                    value="<?php echo $data['email_supplier']; ?>">
                  </div>

                  <button type="submit"
                  class="btn btn-primary me-2">
                    Simpan
                  </button>

                  <a href="profil_supplier.php"
                  class="btn btn-light">
                    Kembali
                  </a>

                </form>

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