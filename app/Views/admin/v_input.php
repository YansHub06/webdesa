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
                            <form action="<?= base_url('StrukturUser/simpan') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?> <!-- Tambahkan ini untuk menghindari CSRF error -->
                                
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control" placeholder="nama" required>
                                </div>

                                <div class="form-group">
                                    <label>Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control" placeholder="jabatan" required>
                                </div>

                                <div class="form-group">
                                    <label>Foto</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('StrukturUser') ?>" class="btn btn-success">Kembali</a>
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

<!-- <script>
    $('#summernote').summernote({
        placeholder: 'Isi Berita',
        height: 250
    });
</script> -->
