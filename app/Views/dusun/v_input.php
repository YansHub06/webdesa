<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="row">
                <div class="col-12">
                    <div class="card prod-p-card bg-c-secondary">
                        <div class="card-header">
                            <div class="card-title"><i class="fa fa-table"></i> Data <?= $judul ?></div>
                        </div>
                        <div class="card-body">
                            <!-- Tambahkan form -->
                            <form action="<?= base_url('Penduduk/simpan') ?>" method="post">
                                <?= csrf_field() ?> <!-- Tambahkan ini untuk menghindari CSRF error -->
                                
                                <div class="form-group">
                                    <label>Nama Dusun</label>
                                    <input type="text" name="nama_dusun" class="form-control" placeholder="Nama Dusun" required>
                                </div>

                                <div class="form-group">
                                    <label>Kepala Dusun</label>
                                    <input type="text" name="kepala_dusun" class="form-control" placeholder="Kepala Dusun" required>
                                </div>

                                <div class="form-group">
                                    <label>Jumlah Laki-Laki</label>
                                    <input type="number" name="laki_laki" class="form-control" placeholder="Jumlah Laki-Laki" required>
                                </div>

                                <div class="form-group">
                                    <label>Jumlah Perempuan</label>
                                    <input type="number" name="perempuan" class="form-control" placeholder="Jumlah Perempuan" required>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('Penduduk') ?>" class="btn btn-success">Kembali</a>
                                    <button type="reset"  class="btn btn-secondary mb-6">Reset</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                            <!-- Akhir form -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>