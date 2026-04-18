<!-- DataTables Buttons -->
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
                            <div class="card-title"><i class="fa fa-table"></i> Data <?= $judul ?></div>
                        </div>
                        <div class="card-body">
                            <?php if (session()->getFlashdata('success')) : ?>
                                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                            <?php endif; ?>

                            <a href="<?= base_url('GaleriAdmin/Input') ?>" class="btn btn-primary btn-sm">
								<i class="fas fa-plus"></i> Tambah
							</a>

                            <br><br>
                            <table id="basic-datatables" class="table table-sm table-striped table-hover table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Deskripsi</th>
                                        <th>Gambar</th>
                                        <th width="100px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($galeri as $p) : ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= esc($p['judul']) ?></td>
                                            <td><?= esc($p['deskripsi']) ?></td>
                                            <td class="text-center">
                                                <?php if (!empty($p['gambar'])) : ?>
                                                    <img src="<?= base_url('uploads/galeri/' . $p['gambar']) ?>" width="80" height="80" style="object-fit: cover; border-radius: 5px;" onerror="this.src='<?= base_url('uploads/no-image.png') ?>';">
                                                <?php else : ?>
                                                    <img src="<?= base_url('uploads/no-image.png') ?>" width="80" height="80" style="object-fit: cover; border-radius: 5px;">
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= base_url('GaleriAdmin/Edit/' . $p['id_galeri']) ?>" class="btn btn-warning btn-xs">
													<i class="fa fa-pencil-alt"></i>
												</a>
                                                <a href="javascript:void(0);" onclick="confirmDelete('<?= base_url('GaleriAdmin/delete/' . $p['id_galeri']) ?>')" class="btn btn-danger btn-xs">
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

<script>
    $(document).ready(function () {
        $('#basic-datatables').DataTable({
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [
                { "orderable": false, "targets": [3, 4] } // Kolom Foto & Aksi
            ],
            dom: 'Bfrtip', // Menampilkan tombol di atas tabel
    buttons: [
        {
            extend: 'print',
			exportOptions: {
      		columns: [0, 1, 2] 
   			},
            text: '<i class="fa fa-print"></i> Print',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'excelHtml5',
			exportOptions: {
      		columns: [0, 1, 2] // abaikan kolom ke-3 (Foto)
   			},
            text: '<i class="fa fa-file-excel"></i> Excel',
            className: 'btn btn-success btn-sm'
        },
        {
            extend: 'pdfHtml5',
			exportOptions: {
      		columns: [0, 1, 2] // abaikan kolom ke-3 (Foto)
   			},
            text: '<i class="fa fa-file-pdf"></i> PDF',
            className: 'btn btn-danger btn-sm'
        }
	]
        });
    });

    function confirmDelete(url) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Apakah Anda yakin ingin menghapus gambar ini?",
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
