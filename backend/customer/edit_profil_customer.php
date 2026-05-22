<?php
include "../../koneksi.php";
session_start();

$id = $_GET['id'];

$query = mysqli_query($koneksi,"
SELECT * FROM tb_customer
WHERE id_customer='$id'
");

$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit Profil Customer</title>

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
                  Edit Profil Customer
                </h4>

                <form action="proses_edit_customer.php" method="POST">

                  <input type="hidden" name="id_customer"
                  value="<?php echo $data['id_customer']; ?>">

                  <div class="form-group">
                    <label>Nama Customer</label>
                    <input type="text"
                    name="nama_customer"
                    class="form-control"
                    value="<?php echo $data['nama_customer']; ?>">
                  </div>

                  <div class="form-group">
                    <label>Jenis Kelamin</label>

                    <select name="jenis_kelamin"
                    class="form-control">

                      <option value="Laki-laki"
                      <?php
                      if($data['jenis_kelamin']=="Laki-laki"){
                        echo "selected";
                      }
                      ?>>
                        Laki-laki
                      </option>

                      <option value="Perempuan"
                      <?php
                      if($data['jenis_kelamin']=="Perempuan"){
                        echo "selected";
                      }
                      ?>>
                        Perempuan
                      </option>

                    </select>
                  </div>

                  <div class="form-group">
                    <label>Alamat</label>

                    <textarea name="alamat_customer"
                    class="form-control"
                    rows="4"><?php echo $data['alamat_customer']; ?></textarea>
                  </div>

                  <div class="form-group">
                    <label>Telepon</label>

                    <input type="text"
                    name="telepon_customer"
                    class="form-control"
                    value="<?php echo $data['telepon_customer']; ?>">
                  </div>

                  <div class="form-group">
                    <label>Email</label>

                    <input type="email"
                    name="email_customer"
                    class="form-control"
                    value="<?php echo $data['email_customer']; ?>">
                  </div>

                  <button type="submit"
                  class="btn btn-primary me-2">
                    Simpan
                  </button>

                  <a href="profil_customer.php"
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