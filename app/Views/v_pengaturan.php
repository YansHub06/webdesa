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
            <div class="row ">
                <div class="col-12">
                    <div class="card prod-p-card bg-c-secondary">

                        <div class="card-header">
                            <div class="card-title"><i class="fa fa-table"></i> Data <?= $judul ?></div>
                        </div>
                        <div class="card-body">
                            <!-- Alert pake SweetAlert via flashdata -->
                            <?php if (session()->get('insert')) : ?>
                                <script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: '<?= session()->get('insert') ?>',
                                        timer: 2500,
                                        showConfirmButton: false
                                    });
                                </script>
                            <?php endif; ?>

                            <?php if (session()->get('update')) : ?>
                                <script>
                                    Swal.fire({
                                        icon: 'info',
                                        title: 'Update',
                                        text: '<?= session()->get('update') ?>',
                                        timer: 2500,
                                        showConfirmButton: false
                                    });
                                </script>
                            <?php endif; ?>

                            <?php if (session()->get('delete')) : ?>
                                <script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Dihapus',
                                        text: '<?= session()->get('delete') ?>',
                                        timer: 2500,
                                        showConfirmButton: false
                                    });
                                </script>
                            <?php endif; ?>

                            <!-- Button tambah -->
                            <a href="<?= base_url('Setting/Input') ?>" type="button" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah
                            </a>
                            <br><br>

                            <table id="basic-datatables"
                                class="table table-sm table-striped table-hover table-bordered-bd-primary table-head-bg-primary mt-4">
                                <thead>
                                    <tr class="text-center">
                                        <th width="50px">No</th>
                                        <th scope="col">User Name</th>
                                        <th scope="col">Gambar</th>
                                        <th scope="col">Nama</th>
                                        <th width="100px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($pengaturan as $p) { ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="text-center"><?= $p['username'] ?></td>
                                            <td class="text-center">
                                                <img src="<?= base_url('uploads/pengaturan/' . $p['gambar']) ?>" width="50px" onerror="this.onerror=null;this.src='<?= base_url('uploads/default.png') ?>';">
                                            </td>
                                            <td><?= $p['nama'] ?></td>
                                            <td class="text-center">
                                                <!-- Edit button -->
                                                <a href="<?= base_url('Setting/edit_user/' . $p['id_user']) ?>" class="btn btn-warning btn-xs">
                                                    <i class="fa fa-pencil-alt"></i>
                                                </a>

                                                <!-- Delete button with SweetAlert -->
                                                <a href="javascript:void(0);" 
                                                   onclick="confirmDelete('<?= base_url('Setting/Delete/' . $p['id_user']) ?>')" 
                                                   class="btn btn-danger btn-xs">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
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
    function confirmDelete(url) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Apakah Anda yakin ingin menghapus data ini?",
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

    $(document).ready(function () {
        $('#basic-datatables').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            columnDefs: [
                { orderable: false, targets: [2, 4] } // Kolom Gambar & Aksi
            ],
            dom: 'Bfrtip', // Menampilkan tombol di atas tabel
    buttons: [
        {
            extend: 'print',
			exportOptions: {
      		columns: [0, 1, 3] 
   			},
            text: '<i class="fa fa-print"></i> Print',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'excelHtml5',
			exportOptions: {
      		columns: [0, 1, 3] // abaikan kolom ke-3 (Foto)
   			},
            text: '<i class="fa fa-file-excel"></i> Excel',
            className: 'btn btn-success btn-sm'
        },
        {
            extend: 'pdfHtml5',
			exportOptions: {
      		columns: [0, 1, 3] // abaikan kolom ke-3 (Foto)
   			},
            text: '<i class="fa fa-file-pdf"></i> PDF',
            className: 'btn btn-danger btn-sm'
        }
	]
            
        });

        $('#multi-filter-select').DataTable({
            pageLength: 5,
            initComplete: function () {
                this.api().columns().every(function () {
                    var column = this;
                    var select = $('<select class="form-control"><option value=""></option></select>')
                        .appendTo($(column.footer()).empty())
                        .on('change', function () {
                            var val = $.fn.dataTable.util.escapeRegex($(this).val());
                            column.search(val ? '^' + val + '$' : '', true, false).draw();
                        });

                    column.data().unique().sort().each(function (d, j) {
                        select.append('<option value="' + d + '">' + d + '</option>')
                    });
                });
            }
        });
    });
</script>