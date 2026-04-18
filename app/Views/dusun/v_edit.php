<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title"><i class="fa fa-edit"></i> Edit Data Penduduk</div>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('Penduduk/update/' . $penduduk['id']) ?>" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Nama Dusun</label>
                                    <input type="text" name="nama_dusun" class="form-control" value="<?= $penduduk['nama_dusun'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Kepala Dusun</label>
                                    <input type="text" name="kepala_dusun" class="form-control" value="<?= $penduduk['kepala_dusun'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Laki-laki</label>
                                    <input type="number" name="laki_laki" class="form-control" value="<?= $penduduk['laki_laki'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Perempuan</label>
                                    <input type="number" name="perempuan" class="form-control" value="<?= $penduduk['perempuan'] ?>" required>
                                </div>


                                <div class="form-group">
                                    <a href="<?= base_url('Penduduk') ?>" class="btn btn-success">Kembali</a>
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