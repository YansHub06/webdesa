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

                            <br>
                            <table id="basic-datatables" class="table table-sm table-striped table-hover table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Subjek</th>
                                        <th>Pesan</th>
                                        <th>Gambar</th>
                                        <th>Dikirim Pada</th>
                                        <th>Tanggapan</th>
                                        <th width="100px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($pesan as $p) : ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= esc($p['nama']) ?></td>
                                            <td><?= esc($p['email']) ?></td>
                                            <td><?= esc($p['subject']) ?></td>
                                            <td><?= esc($p['pesan']) ?></td>
                                            <td><?= esc($p['tanggapan'] ?? '-') ?></td>
                                            <td class="text-center">
                                                <?php if (!empty($p['gambar'])) : ?>
                                                    <img src="<?= base_url('uploads/pesan/' . $p['gambar']) ?>" width="80" height="80" style="object-fit: cover; border-radius: 5px;" onerror="this.src='<?= base_url('uploads/no-image.png') ?>';">
                                                <?php else : ?>
                                                    <img src="<?= base_url('uploads/no-image.png') ?>" width="80" height="80" style="object-fit: cover; border-radius: 5px;">
                                                <?php endif; ?>
                                            </td>
                                            <td><?= date('d-m-Y H:i', strtotime($p['created_at'])) ?></td>
                                            <td class="text-center">
                                                <a href="<?= base_url('Pesan/show/' . $p['id']) ?>" class="btn btn-info btn-xs">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="javascript:void(0);" onclick="confirmDelete('<?= base_url('Pesan/delete/' . $p['id']) ?>')" class="btn btn-danger btn-xs">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                                <a href="<?= base_url('Pesan/reply/' . $p['id']) ?>" class="btn btn-success btn-xs">
                                                    <i class="fa fa-reply"></i>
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
            "pageLength": 10
        });
    });

    function confirmDelete(url) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Apakah Anda yakin ingin menghapus pesan ini?",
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
