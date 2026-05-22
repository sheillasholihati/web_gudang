<?php include 'koneksi.php'; ?>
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
                                    echo "<option value='" . $j['id_supplier']. "'>" . $sup['nama_supplier'] . "</option>";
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