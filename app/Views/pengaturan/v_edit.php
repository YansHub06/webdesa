<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title"><i class="fa fa-edit"></i> Ubah Password</div>
                        </div>

                        <div class="card-body">
                        <?php if (session()->getFlashdata('error_password')): ?>
                                    <div class="alert alert-danger">
                                        <?= session()->getFlashdata('error_password') ?>
                                    </div>
                                <?php endif; ?>

                                <form action="<?= base_url('Setting/update/' . $pengaturan['id_user']) ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>

                                <div class="form-group">
                                    <label>User Name</label>
                                    <input type="text" name="username" class="form-control" value="<?= old('username', $pengaturan['username']) ?>" required>
                                </div>

                                <!-- Password Lama -->
                                <div class="form-group">
                                    <label>Password Lama</label>
                                    <div class="position-relative">
                                        <input type="password" name="password_lama" id="password_lama" class="form-control" placeholder="Masukkan password lama">
                                        <div class="toggle-password" toggle="#password_lama" style="cursor:pointer; position:absolute; top:10px; right:10px;">
                                            <i class="fa fa-eye"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Password Baru</label>
                                    <div class="position-relative">
                                        <input type="password" name="password_baru" id="password_baru" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                                        <div class="toggle-password" toggle="#password_baru" style="cursor:pointer; position:absolute; top:10px; right:10px;">
                                            <i class="fa fa-eye"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Ulangi Password Baru</label>
                                    <div class="position-relative">
                                        <input type="password" name="password_baru_konfirmasi" id="password_konfirmasi" class="form-control" placeholder="Ulangi password baru">
                                        <div class="toggle-password" toggle="#password_konfirmasi" style="cursor:pointer; position:absolute; top:10px; right:10px;">
                                            <i class="fa fa-eye"></i>
                                        </div>
                                    </div>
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
                                    <button type="reset" class="btn btn-secondary mb-6">Reset</button>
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
    document.querySelectorAll('.toggle-password').forEach(function (el) {
        el.addEventListener('click', function () {
            const input = document.querySelector(this.getAttribute('toggle'));
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>
