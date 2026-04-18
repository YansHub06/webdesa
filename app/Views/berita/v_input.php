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
                            <!-- Tambahkan form -->
                            <form action="<?= base_url('Berita/simpan') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?> <!-- CSRF Protection -->

                                <div class="form-group">
                                    <label>Judul Berita</label>
                                    <input type="text" name="judul_berita" class="form-control" placeholder="Judul Berita" required>
                                </div>

                                <div class="form-group">
                                    <label>Isi Berita</label>
                                    <textarea name="konten" class="form-control" placeholder="Isi Berita" rows="4" required></textarea>
                                </div>

                                <!-- <div class="form-group">
                                    <label>Gambar Berita (Bisa lebih dari 1)</label>
                                    <input type="file" name="gambar_berita[]" class="form-control" accept="image/*" multiple required>
                                </div> -->

                                <div class="form-group">
                                    <label>Gambar Berita</label>
                                    <div id="gambar-container">
                                        <div class="input-group mb-2">
                                            <input type="file" name="gambar_berita[]" class="form-control" accept="image/*" multiple required>
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-success btn-tambah"><strong>+</strong></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <a href="<?= base_url('Berita') ?>" class="btn btn-success">Kembali</a>
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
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
                                                <input type="file" name="gambar_berita[]" class="form-control" accept="image/*" required>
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
                            </script>

                            <!-- Akhir form -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

