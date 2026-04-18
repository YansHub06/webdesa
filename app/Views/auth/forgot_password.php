<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Lupa Password</title>
	<link rel="stylesheet" href="<?= base_url('back-end/assets/css/bootstrap.min.css') ?>">
</head>
<body class="login">
	<div class="container mt-5">
		<div class="card shadow">
			<div class="card-header bg-primary text-white">
				<h4 class="mb-0"><i class="fa fa-key"></i> Lupa Password</h4>
			</div>
			<div class="card-body">
				<?php if (session()->getFlashdata('pesan')): ?>
					<div class="alert alert-info"><?= session()->getFlashdata('pesan') ?></div>
				<?php endif; ?>

				<form action="<?= base_url('auth/sendResetToken') ?>" method="post">
					<?= csrf_field() ?>
					<div class="form-group">
						<label>Email Anda</label>
						<input type="email" name="email" class="form-control" placeholder="Masukkan email aktif" required>
					</div>
					<div class="form-group mt-3">
                        <a href="<?= base_url('Auth') ?>" class="btn btn-danger">Kembali</a>
                        <button type="reset"  class="btn btn-secondary">Reset</button>
						<button type="submit" class="btn btn-primary">Kirim Link Reset</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</body>
</html>
