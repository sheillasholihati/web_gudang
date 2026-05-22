<?php 
    include "koneksi.php";
    $kd_barang = $_GET['kd_barang'];
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM tb_barang WHERE kd_barang='$kd_barang'");
    $nomor = 1;
    while($data = mysqli_fetch_array($query_mysql)){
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
                                    <a href="barang.php" class="btn btn-secondary mb-4">
                                        Lihat Semua Data
                                    </a>
                                       <h4 class="card-title">Edit Data Barang</h4>

                                    <!-- Kirim juga gambar lama agar bisa dihapus jika diganti baru -->
                                    <form class="forms-sample" method="POST" action="update_barang.php" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="kd_barang">Kode Barang</label>
                                            <input type="text" class="form-control" id="kd_barang" name="kd_barang" value="<?php echo $data['kd_barang']; ?>" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="kode_jenis">Jenis Barang</label>
                                            <select class="form-control" id="kode_jenis" name="kode_jenis" required>
                                                <?php
                                                $query_jenis = mysqli_query($koneksi, "SELECT * FROM tb_jenis");
                                                while ($j = mysqli_fetch_array($query_jenis)) {
                                                    // Mengecek apakah kode_jenis sama dengan data saat ini, jika ya beri tag selected
                                                    $selected = ($j['kode_jenis'] == $data['kode_jenis']) ? 'selected' : '';
                                                    echo "<option value='" . $j['kode_jenis'] . "' $selected>" . $j['kode_jenis'] . " - " . $j['jenis'] . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="nama_barang">Nama Barang</label>
                                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="<?php echo $data['nama_barang']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="stok">Stok</label>
                                            <input type="number" class="form-control" id="stok" name="stok" value="<?php echo $data['stok']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="harga_beli">Harga Beli</label>
                                            <input type="number" class="form-control" id="harga_beli" name="harga_beli" value="<?php echo $data['harga_beli']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="harga_jual">Harga Jual</label>
                                            <input type="number" class="form-control" id="harga_jual" name="harga_jual" value="<?php echo $data['harga_jual']; ?>" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Gambar Produk Saat Ini:</label><br>
                                            <img src="images/<?php echo $data['gambar_produk']; ?>" style="width: 100px; border-radius: 10px; margin-bottom: 10px;">

                                            <!-- Hidden input untuk menyimpan nama gambar lama -->
                                            <input type="hidden" name="gambar_lama" value="<?php echo $data['gambar_produk']; ?>">

                                            <label for="gambar_produk">Ganti Gambar (Kosongkan jika tidak ingin mengganti)</label>
                                            <input type="file" class="form-control" id="gambar_produk" name="gambar_produk" accept="image/*">
                                        </div>

                                        <button type="submit" class="btn btn-primary mr-2">Simpan Perubahan</button>
                                        <a href="barang.php" class="btn btn-light">Batal</a>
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
   <?php } ?>
</body>

</html>
