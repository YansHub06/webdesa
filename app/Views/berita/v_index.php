<!-- DataTables Buttons CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<div class="main-panel">
	<div class="content">
		<div class="page-inner">
			<div class="row">
				<div class="col-12">
					<div class="card prod-p-card bg-c-secondary">
						<div class="card-header">
							<div class="card-title"><i class="fa fa-table"></i> Data <?= esc($judul) ?></div>
						</div>
						<div class="card-body">

							<!-- Flash Messages -->
							<?php if (session()->getFlashdata('success')) : ?>
								<div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
							<?php endif; ?>
							<?php if (session()->getFlashdata('error')) : ?>
								<div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
							<?php endif; ?>

							<a href="<?= base_url('Berita/Input') ?>" class="btn btn-primary btn-sm mb-3">
								<i class="fas fa-plus"></i> Tambah
							</a>

							<table id="basic-datatables" class="table table-sm table-striped table-hover table-bordered">
								<thead class="text-center">
									<tr>
										<th width="50px">No</th>
										<th>Judul Berita</th>
										<th>Gambar</th>
										<th>Tanggal</th>
										<th width="100px">Aksi</th>
									</tr>
								</thead>
								<tbody>
									<?php $no = 1; foreach ($berita as $p) : ?>
										<tr>
											<td class="text-center"><?= $no++ ?></td>
											<td><?= esc($p['judul_berita']) ?></td>
											<td class="text-center">
												<?php
												$gambarList = json_decode($p['gambar_berita'], true);
												if (is_array($gambarList)) {
													foreach ($gambarList as $img) {
														echo '<img src="' . base_url('uploads/berita/' . $img) . '" width="70" class="m-1" onerror="this.src=\'' . base_url('uploads/no-image.png') . '\';">';
													}
												} else {
													echo '<img src="' . base_url('uploads/berita/' . $p['gambar_berita']) . '" width="70" onerror="this.src=\'' . base_url('uploads/no-image.png') . '\';">';
												}
												?>
											</td>
											<td class="text-center"><?= esc($p['tgl_berita']) ?></td>
											<td class="text-center">
												<a href="<?= base_url('Berita/Edit/' . $p['id_berita']) ?>" class="btn btn-warning btn-xs m-1">
													<i class="fa fa-pencil-alt"></i>
												</a>
												<a href="javascript:void(0);" onclick="confirmDelete('<?= base_url('Berita/Delete/' . $p['id_berita']) ?>')" class="btn btn-danger btn-xs m-1">
													<i class="fa fa-trash"></i>
												</a>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- DataTables Init -->
<script>
	$(document).ready(function () {
		$('#basic-datatables').DataTable({
			columnDefs: [
				{ orderable: false, targets: [2, 4] }
			],
			dom: 'Bfrtip',
			buttons: [
				{
					extend: 'print',
					exportOptions: { columns: [0, 1, 3] },
					text: '<i class="fa fa-print"></i> Print',
					className: 'btn btn-secondary btn-sm'
				},
				{
					extend: 'excelHtml5',
					exportOptions: { columns: [0, 1, 3] },
					text: '<i class="fa fa-file-excel"></i> Excel',
					className: 'btn btn-success btn-sm'
				},
				{
					extend: 'pdfHtml5',
					exportOptions: { columns: [0, 1, 3] },
					text: '<i class="fa fa-file-pdf"></i> PDF',
					className: 'btn btn-danger btn-sm'
				}
			]
		});
	});

	function confirmDelete(url) {
		Swal.fire({
			title: 'Hapus Data?',
			text: "Apakah Anda yakin ingin menghapus berita ini?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#d33',
			cancelButtonColor: '#3085d6',
			confirmButtonText: 'Ya, hapus!',
			cancelButtonText: 'Batal'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = url;
			}
		});
	}
</script>
