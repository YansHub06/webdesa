<!-- ======= Detail Berita Section ======= -->
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<section class="container mt-5 mb-5">
  <div class="row">
    <div class="col-md-8 offset-md-2">

      <!-- Judul & Metadata -->
      <h2 class="mb-3"><?= esc($berita['judul_berita']) ?></h2>
      <small class="text-muted d-block mb-3">
        Diposting pada: <?= date('l, d F Y', strtotime($berita['tgl_berita'])) ?> - Jam 09:00 WIB
      </small>

      <!-- Gambar -->
      <div class="mb-4 d-flex gap-3 flex-wrap">
        <?php
          $gambarArray = json_decode($berita['gambar_berita'], true);
          if (!empty($gambarArray) && is_array($gambarArray)):
            foreach ($gambarArray as $gambar):
        ?>
            <img src="<?= base_url('uploads/berita/' . $gambar) ?>" class="img-fluid rounded" alt="Gambar Berita" style="max-width: 48%; height: auto;">
        <?php
            endforeach;
          else:
        ?>
            <img src="<?= base_url('uploads/berita/default.jpg') ?>" class="img-fluid rounded" alt="Gambar Default">
        <?php endif; ?>
      </div>

      <!-- Konten -->
      <p class="text-justify"><?= esc($berita['konten']) ?></p>

      <!-- Komentar -->
      <hr>
      <h5 class="mt-4">Komentar</h5>

      <?php if ($komentar): ?>
        <?php foreach ($komentar as $k): ?>
          <div class="mb-3 border-bottom pb-2">
            <strong><?= esc($k['nama']) ?></strong>
            <p><?= esc($k['isi_komentar']) ?></p>
            <small class="text-muted"><?= date('d M Y H:i', strtotime($k['created_at'])) ?></small>

            <div class="mt-2">
              <button class="btn btn-link btn-sm p-0" data-bs-toggle="collapse" data-bs-target="#reply-<?= $k['id_komentar'] ?>">Balas</button>

              <?php if (session()->get('nama_pengguna') === $k['nama']): ?>
                <button class="btn btn-sm btn-warning btn-edit-komentar" data-id="<?= $k['id_komentar'] ?>" data-isi="<?= htmlspecialchars($k['isi_komentar'], ENT_QUOTES, 'UTF-8') ?>">Edit</button>
                <a href="<?= base_url('komentar/delete/' . $k['id_komentar']) ?>" class="btn btn-sm btn-danger btn-hapus-komentar">Hapus</a>
              <?php endif; ?>
            </div>

            <div class="collapse mt-2" id="reply-<?= $k['id_komentar'] ?>">
              <form action="<?= base_url('komentar/simpan') ?>" method="post">
                <input type="hidden" name="id_berita" value="<?= $berita['id_berita'] ?>">
                <input type="hidden" name="parent_id" value="<?= $k['id_komentar'] ?>">
                <div class="mb-2">
                  <input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama Anda" required>
                </div>
                <div class="mb-2">
                  <textarea name="isi_komentar" class="form-control form-control-sm" rows="2" placeholder="Tulis balasan..." required></textarea>
                </div>
                <button type="reset" class="btn btn-primary mb-6">
                                        Reset
                                    </button>
                <button type="submit" class="btn btn-primary btn-sm">Kirim</button>
              </form>
            </div>

            <?php if (!empty($k['balasan'])): ?>
              <?php foreach ($k['balasan'] as $b): ?>
                <div class="mt-3 ms-4 p-2 bg-light rounded">
                  <strong><?= esc($b['nama']) ?></strong>
                  <p class="mb-1"><?= esc($b['isi_komentar']) ?></p>
                  <small class="text-muted"><?= date('d M Y H:i', strtotime($b['created_at'])) ?></small>
                  <?php if (session()->get('nama_pengguna') === $b['nama']): ?>
                    <div class="mt-2">
                    <button class="btn btn-sm btn-warning btn-edit-komentar" data-id="<?= $b['id_komentar'] ?>" data-isi="<?= htmlspecialchars($b['isi_komentar'], ENT_QUOTES, 'UTF-8') ?>">Edit</button>
                      <a href="<?= base_url('komentar/delete/' . $b['id_komentar']) ?>" class="btn btn-sm btn-danger btn-hapus-komentar">Hapus</a>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-muted">Belum ada komentar.</p>
      <?php endif; ?>

      <!-- Form Komentar Baru -->
      <hr>
      <h5 class="mt-4">Tinggalkan Komentar</h5>
      <form action="<?= base_url('komentar/simpan') ?>" method="post">
        <input type="hidden" name="id_berita" value="<?= $berita['id_berita'] ?>">
        <div class="mb-3">
          <label for="nama">Nama</label>
          <input type="text" name="nama" id="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="isi_komentar">Komentar</label>
          <textarea name="isi_komentar" id="isi_komentar" rows="4" class="form-control" required></textarea>
        </div>
        <div class="d-flex gap-2">
          <a href="<?= base_url('BeritaUser') ?>" class="btn btn-danger"><i class="bi bi-arrow-left"></i> Kembali</a>
          <button type="reset" class="btn btn-secondary">Reset</button>
          <button type="submit" class="btn btn-primary">Kirim Komentar</button>
        </div>
      </form>

    </div>
  </div>
</section>

<!-- Modal Edit Komentar -->
<div class="modal fade" id="editKomentarModal" tabindex="-1" aria-labelledby="editKomentarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= base_url('komentar/update') ?>" method="post">
      <input type="hidden" name="id_komentar" id="edit-id-komentar">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editKomentarLabel">Edit Komentar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <textarea name="isi_komentar" id="edit-isi-komentar" class="form-control" rows="4" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Script Modal Edit & SweetAlert -->
<script>
  // SweetAlert Hapus Komentar
  document.querySelectorAll('.btn-hapus-komentar').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const link = this.getAttribute('href');

      Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Komentar atau balasan ini akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = link;
        }
      });
    });
  });

  // Modal Edit Komentar
  document.querySelectorAll('.btn-edit-komentar').forEach(button => {
    button.addEventListener('click', function () {
      const id = this.dataset.id;
      const isi = this.dataset.isi;
      document.getElementById('edit-id-komentar').value = id;
      document.getElementById('edit-isi-komentar').value = isi;
      new bootstrap.Modal(document.getElementById('editKomentarModal')).show();
    });
  });

  // SweetAlert Flashdata (opsional, jika pakai session()->setFlashdata('pesan'))
  <?php if (session()->getFlashdata('pesan')): ?>
    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: '<?= session()->getFlashdata('pesan') ?>',
      timer: 2500,
      showConfirmButton: false
    });
  <?php endif; ?>
</script>
