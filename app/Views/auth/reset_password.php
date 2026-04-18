<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="<?= base_url('back-end/assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> <!-- ICON -->
</head>
<body class="login">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="fa fa-lock"></i> Atur Ulang Password</h4>
        </div>
        <div class="card-body">
            <form action="<?= base_url('auth/saveNewPassword') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= $token ?>">

                <div class="form-group position-relative">
                    <label>Password Baru</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password baru" required>
                    <span class="toggle-password" toggle="#password" style="position:absolute; top:54%; right:15px; cursor:pointer;">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>

                <div class="form-group position-relative mt-3">
                    <label>Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Konfirmasi password" required>
                    <span class="toggle-password" toggle="#confirm_password" style="position:absolute; top:54%; right:15px; cursor:pointer;">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>

                <div class="form-group mt-4">
                    <a href="<?= base_url('Auth') ?>" class="btn btn-danger">Batal</a>
                    <button type="reset"  class="btn btn-secondary">Reset</button>
                    <button type="submit" id="submitBtn" class="btn btn-success">Ubah Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT UNTUK TOGGLE PASSWORD -->
<script>
    document.querySelectorAll(".toggle-password").forEach(function (el) {
        el.addEventListener("click", function () {
            const input = document.querySelector(this.getAttribute("toggle"));
            const icon = this.querySelector("i");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        });
    });

    // Validasi password sama
    document.getElementById('submitBtn').addEventListener('click', function(e) {
        const pwd = document.getElementById('password').value;
        const confPwd = document.getElementById('confirm_password').value;

        if (pwd !== confPwd) {
            e.preventDefault();
            alert('Password dan konfirmasi harus sama!');
        }
    });
</script>
</body>
</html>
