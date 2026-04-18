<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title"><i class="fa fa-edit"></i> Edit User</div>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('Setting/update_user/' . $pengaturan['id_user']) ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>

                                <div class="form-group">
                                    <label>User Name</label>
                                    <input type="text" name="username" class="form-control" value="<?= old('username', $pengaturan['username']) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control" value="<?= old('nama', $pengaturan['nama']) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Gambar</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">

                                    <?php if (!empty($pengaturan['gambar'])) : ?>
                                        <div class="mt-2">
                                            <img src="<?= base_url('uploads/pengaturan/' . $pengaturan['gambar']) ?>" 
                                                alt="Gambar Lama" width="120" class="img-thumbnail">
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('Setting') ?>" class="btn btn-success">Kembali</a>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.querySelector('.show-password').addEventListener('click', function () {
        const pwd = document.getElementById('edit_password');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            this.querySelector('i').classList.add('active');
        } else {
            pwd.type = 'password';
            this.querySelector('i').classList.remove('active');
        }
    });
</script>
