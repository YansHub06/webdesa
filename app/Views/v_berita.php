<main id="main" data-aos="fade-in">

    <!-- ======= Hero Section ======= -->
    <section id="hero" class="d-flex justify-content-center align-items-center">
        <div class="container position-relative" data-aos="zoom-in" data-aos-delay="100">
            <h1>Selamat Datang,<br>Di Desa Gapurana.</h1>
            <h2>Bersama Menuju Desa Digital.</h2>
        </div>
    </section><!-- End Hero -->

    <!-- ======= Breadcrumb (optional) ======= -->
    <!--
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light px-3 py-2 rounded shadow-sm">
                <li class="breadcrumb-item active" aria-current="page">Berita</li>
            </ol>
        </nav>
    </div>
    -->

    <!-- ======= Berita Section ======= -->
    <section class="mt-5">
        <div class="container">
            <h2 class="text-center mb-4">Berita Desa</h2>
            <p class="text-center mb-5">
                Menyajikan informasi terbaru tentang berita terkini dari Desa Gapurana.
            </p>
            <div class="row">
                <?php foreach ($berita as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <?php
                                $gambarList = json_decode($item['gambar_berita'], true);
                                $gambarUtama = is_array($gambarList) ? $gambarList[0] : $item['gambar_berita'];
                            ?>
                            <img src="<?= base_url('uploads/berita/' . $gambarUtama); ?>" 
                                 class="card-img-top" 
                                 alt="Gambar Berita" 
                                 style="height: 220px; object-fit: cover;"
                                 onerror="this.src='<?= base_url('uploads/berita/default.jpg') ?>';">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= esc($item['judul_berita']) ?></h5>
                                <p class="card-text">
                                    <?= esc(word_limiter(strip_tags($item['konten']), 20)) ?>
                                </p>
                                <a href="<?= base_url('berita/detail/' . $item['id_berita']) ?>" class="btn btn-sm btn-primary mt-auto">
                                    Selengkapnya
                                </a>
                            </div>

                            <div class="card-footer bg-white">
                                <small class="text-muted">
                                    <?= date('l, d F Y', strtotime($item['tgl_berita'])) ?> - Pukul 09:00 WIB
                                </small><br>
                                <small class="text-muted">
                                    Tempat: Aula Kantor Desa Gapurana
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</main>
