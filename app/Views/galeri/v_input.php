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
                            <form action="<?= base_url('GaleriAdmin/simpan') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?> <!-- Tambahkan ini untuk menghindari CSRF error -->
                                
                                <div class="form-group">
                                    <label>Judul Galeri</label>
                                    <input type="text" name="judul" class="form-control" placeholder="Judul Galeri" required>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <input type="textarea" name="deskripsi" class="form-control" required></input>
                                </div>

                                <div class="form-group">
                                    <label>Gambar</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('GaleriAdmin') ?>" class="btn btn-success">Kembali</a>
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

<script>
    $('#summernote').summernote({
        placeholder: 'Deskripsi',
        height: 250
    });
</script>
