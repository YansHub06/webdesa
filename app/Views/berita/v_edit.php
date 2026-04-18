<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title"><i class="fa fa-edit"></i> Edit Berita</div>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('Berita/update/' . $berita['id_berita']) ?>" method="post" enctype="multipart/form-data">
                                
                                <div class="form-group">
                                    <label>Judul Berita</label>
                                    <input type="text" name="judul_berita" class="form-control" value="<?= esc($berita['judul_berita']) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Isi Berita</label>
                                    <textarea name="konten" class="form-control" rows="5" required><?= esc($berita['konten']) ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Gambar Berita</label>
                                    <br>
                                    <?php 
                                    $gambarList = json_decode($berita['gambar_berita'], true);
                                    if (is_array($gambarList) && count($gambarList) > 0): 
                                    ?>
                                        <div class="row">
    <?php foreach ($gambarList as $gambar): ?>
        <div class="col-md-3 mb-3 text-center">
            <img src="<?= base_url('uploads/berita/' . $gambar) ?>" class="img-thumbnail" style="width:100%; height:auto;">
            
            <!-- Checkbox disembunyikan tapi tetap ada -->
            <input type="checkbox" name="hapus_gambar[]" value="<?= esc($gambar) ?>" id="cb_<?= md5($gambar) ?>" hidden>

            <!-- Link "Hapus" yang bisa diklik -->
            <a href="javascript:void(0);" 
               class="text-danger hapus-gambar-link d-block mt-1" 
               data-target="cb_<?= md5($gambar) ?>">
                Hapus
            </a>
        </div>
    <?php endforeach; ?>
</div>

                                    <?php else: ?>
                                        <p>Tidak ada gambar.</p>
                                    <?php endif; ?>
                                    <hr>
                                    <label>Tambah Gambar Baru</label>
                                    <div id="gambar-container">
                                        <div class="input-group mb-2">
                                            <input type="file" name="gambar_berita[]" class="form-control" accept="image/*">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-success btn-tambah"><strong>+</strong></button>
                                            </div>
                                        </div>
                                    </div>
                                    <small class="text-muted">Kosongkan jika tidak ingin menambah gambar baru.</small>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('Berita') ?>" class="btn btn-success">Kembali</a>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>

                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const container = document.getElementById('gambar-container');

                                    container.addEventListener('click', function (e) {
                                        if (e.target.classList.contains('btn-tambah')) {
                                            const newInput = document.createElement('div');
                                            newInput.classList.add('input-group', 'mb-2');
                                            newInput.innerHTML = `
                                                <input type="file" name="gambar_berita[]" class="form-control" accept="image/*">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-danger btn-hapus"><strong>−</strong></button>
                                                </div>
                                            `;
                                            container.appendChild(newInput);
                                        } else if (e.target.classList.contains('btn-hapus')) {
                                            e.target.closest('.input-group').remove();
                                        }
                                    });
                                });
                                document.querySelectorAll('.hapus-gambar-link').forEach(link => {
                                        link.addEventListener('click', function () {
                                            const checkboxId = this.getAttribute('data-target');
                                            const checkbox = document.getElementById(checkboxId);
                                            checkbox.checked = !checkbox.checked;

                                            // Ubah warna/text untuk memberi feedback ke user
                                            if (checkbox.checked) {
                                                this.classList.remove('text-danger');
                                                this.classList.add('text-success');
                                                this.innerText = 'Batal Hapus';
                                            } else {
                                                this.classList.remove('text-success');
                                                this.classList.add('text-danger');
                                                this.innerText = 'Hapus';
                                            }
                                        });
                                   });
                            </script>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
