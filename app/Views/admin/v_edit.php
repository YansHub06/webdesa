<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title"><i class="fa fa-edit"></i> Edit Struktur</div>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('StrukturUser/update/' . $struktur['id_struktur']) ?>" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control" value="<?= $struktur['nama'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control" value="<?= $struktur['jabatan'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Gambar Struktur</label>
                                    <br>
                                    <img src="<?= base_url('uploads/struktur/' . $struktur['gambar']) ?>" width="250px">
                                    <br><br>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                    <small class="text-danger">Kosongkan jika tidak ingin mengganti gambar.</small>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('StrukturUser') ?>" class="btn btn-success">Kembali</a>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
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
