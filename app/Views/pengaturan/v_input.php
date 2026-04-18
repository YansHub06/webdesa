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
                            <form action="<?= base_url('Setting/simpan') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>

                                <div class="form-group">
                                    <label>User Name</label>
                                    <input type="text" name="username" class="form-control" placeholder="username" required>
                                </div>

                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control" placeholder="nama" value="<?= old('nama') ?>" required>
                                </div>

                                <div class="form-group position-relative">
                                    <label>Password</label>
                                    <input type="password" id="password" name="password" class="form-control" placeholder="password" required>
                                    <div class="show-password" style="cursor:pointer; position:absolute; top:68%; right:25px; transform: translateY(-50%);">
                                        <i class="flaticon-interface"></i>
                                    </div>
                                </div>

                                <div class="form-group position-relative">
                                    <label>Konfirmasi Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="konfirmasi password" required>
                                    <div class="show-password" style="cursor:pointer; position:absolute; top:68%; right:25px; transform: translateY(-50%);">
                                        <i class="flaticon-interface"></i>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Gambar</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('Setting') ?>" class="btn btn-success">Kembali</a>
                                    <button type="reset" class="btn btn-secondary mb-6">Reset</button>
                                    <button type="submit" id="submitBtn" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>


<script>
    // Validasi konfirmasi password sebelum submit form
    document.getElementById('submitBtn').addEventListener('click', function(e) {
        const pwd = document.getElementById('password').value;
        const confPwd = document.getElementById('confirm_password').value;

        if (pwd !== confPwd) {
            e.preventDefault();
            alert('Password dan Konfirmasi Password harus sama!');
            return false;
        }
    });

    // Toggle show/hide password
    document.querySelectorAll('.show-password').forEach(function(toggle) {
        toggle.addEventListener('click', function () {
            // Cari input password terkait di dalam form-group yang sama
            const formGroup = this.closest('.form-group');
            const pwdInput = formGroup.querySelector('input[type="password"], input[type="text"]');

            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                this.querySelector('i').classList.add('active');
            } else {
                pwdInput.type = 'password';
                this.querySelector('i').classList.remove('active');
            }
        });
    });
</script>