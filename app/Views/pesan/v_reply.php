<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"><i class="fa fa-reply"></i> Tanggapi Pesan</h4>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th width="30%">Nama</th>
                                    <td><?= esc($pesan['nama']) ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?= esc($pesan['email']) ?></td>
                                </tr>
                                <tr>
                                    <th>Subjek</th>
                                    <td><?= esc($pesan['subject']) ?></td>
                                </tr>
                                <tr>
                                    <th>Pesan</th>
                                    <td><?= nl2br(esc($pesan['pesan'])) ?></td>
                                </tr>
                                <tr>
                                    <th>Tanggal Dikirim</th>
                                    <td><?= date('d-m-Y H:i', strtotime($pesan['created_at'])) ?></td>
                                </tr>
                                <tr>
                                    <th>Gambar</th>
                                    <td class="text-center">
                                        <?php if (!empty($pesan['gambar'])) : ?>
                                            <img src="<?= base_url('uploads/pesan/' . $pesan['gambar']) ?>" width="150" height="150" style="object-fit: cover; border-radius: 5px;" onerror="this.src='<?= base_url('uploads/no-image.png') ?>';">
                                        <?php else : ?>
                                            <img src="<?= base_url('uploads/no-image.png') ?>" width="150" height="150" style="object-fit: cover; border-radius: 5px;">
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>

                            <hr>

                            <form action="<?= base_url('Pesan/updateReply/' . $pesan['id']) ?>" method="post">
                                <div class="form-group">
                                    <label for="tanggapan">Tanggapan Anda</label>
                                    <textarea name="tanggapan" id="tanggapan" class="form-control" rows="5" required><?= esc($pesan['tanggapan'] ?? '') ?></textarea>
                                </div>
                                <div class="text-right">
                                    <a href="<?= base_url('Pesan') ?>" class="btn btn-secondary">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </a>
                                    <button type="reset" class="btn btn-primary mb-6">
                                        Reset
                                    </button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa fa-paper-plane"></i> Kirim Tanggapan
                                    </button>
                                </div>
                            </form>
                        </div>
                        <!-- <div class="card-footer text-right">
                            <a href="javascript:void(0);" onclick="confirmDelete('<?= base_url('Pesan/delete/' . $pesan['id']) ?>')" class="btn btn-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(url) {
        if (confirm('Apakah Anda yakin ingin menghapus pesan ini?')) {
            window.location.href = url;
        }
    }
</script>
