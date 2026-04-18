<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title"><i class="fa fa-edit"></i> Edit Galeri</div>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('GaleriAdmin/update/' . $galeri['id_galeri']) ?>" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Judul</label>
                                    <input type="text" name="judul" class="form-control" value="<?= $galeri['judul'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <input type="textarea" name="deskripsi" class="form-control" value="<?= $galeri['deskripsi'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Gambar</label>
                                    <br>
                                    <img src="<?= base_url('uploads/galeri/' . $galeri['gambar']) ?>" width="250px">
                                    <br><br>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                    <small class="text-danger">Kosongkan jika tidak ingin mengganti gambar.</small>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('GaleriAdmin') ?>" class="btn btn-success">Kembali</a>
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

