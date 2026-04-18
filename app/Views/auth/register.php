<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Register</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" href="<?= base_url('back-end') ?>/assets/img/icon.ico" type="image/x-icon"/>

    <!-- CSS Files -->
    <link rel="stylesheet" href="<?= base_url('back-end') ?>/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('back-end') ?>/assets/css/azzara.min.css">
</head>
<body class="login">
    <div class="wrapper wrapper-login">
        <div class="container container-login animated fadeIn">
            <center>
                <img src="<?= base_url('logo') ?>/logo.jpg" width="120px" height="120px">
            </center>
            <div class="text-center">
                <a href="<?= base_url('Home') ?>" style="font-size: 20px; font-weight:bold;" class="text-center">DESA GAPURANA</a>
            </div>
            <h3 class="text-center">Silahkan Register</h3>
            <?php
            $validasi = \Config\Services::validation();
            if (session()->get('pesan')) {
                echo '<div class="alert alert-success">';
                echo session()->get('pesan');
                echo '</div>';
            }
            ?>
            <?php echo form_open('Auth/register') ?>
            <div class="login-form">
                <div class="form-group">
                    <label><b>Username</b></label>
                    <input id="username" name="username" type="text" class="form-control" value="<?= old('username') ?>">
                    <p class="text-danger"><?= $validasi->getError('username') ?></p>
                </div>  
                <div class="form-group">
                    <label><b>Password</b></label>
                    <input id="password" name="password" type="password" class="form-control">
                    <p class="text-danger"><?= $validasi->getError('password') ?></p>
                </div>
                <div class="form-group">
                    <label><b>Confirm Password</b></label>
                    <input id="confirm_password" name="confirm_password" type="password" class="form-control">
                    <p class="text-danger"><?= $validasi->getError('confirm_password') ?></p>
                </div>
                <div class="form-group">
                    <label><b>Nama Lengkap</b></label>
                    <input id="nama_user" name="nama_user" type="text" class="form-control" value="<?= old('nama_user') ?>">
                    <p class="text-danger"><?= $validasi->getError('nama_user') ?></p>
                </div>
                <div class="form-group">
                    <label><b>Level</b></label>
                    <select name="level" class="form-control">
                        <option value="">--level--</option>
                        <option value="1" <?= old('level') == '1' ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <p class="text-danger"><?= $validasi->getError('level') ?></p>
                </div>
                <div class="form-group form-action-d-flex mb-3">
                    <button class="btn btn-primary col-md-5 float-right mt-3 mt-sm-0 fw-bold">Register</button>
                </div>
            </div>
            <?php echo form_close() ?>
        </div>
    </div>
    <script src="<?= base_url('back-end') ?>/assets/js/core/jquery.3.2.1.min.js"></script>
    <script src="<?= base_url('back-end') ?>/assets/js/core/bootstrap.min.js"></script>
</body>
</html>
