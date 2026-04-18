<!-- Start Main -->
<main id="main">
    <!-- Breadcrumbs -->
    <div class="breadcrumbs" data-aos="fade-in">
        <div class="container">
            <h2>STRUKTUR ORGANISASI</h2>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container" data-aos="fade-up">
            <div class="row">
                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left" data-aos-delay="200">
                    <img src="<?= base_url('foto/struktur.png') ?>" width="650px" alt="Struktur Organisasi">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1 content">
                    <h3>Struktur Organisasi</h3>
                    <p class="fst-italic">
                        Berikut merupakan Struktur Organisasi di Desa Gapurana.
                    </p>
                    <ul>
                        <?php if (!empty($struktur)) : ?>
                            <?php foreach ($struktur as $s) : ?>
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <strong><?= esc($s['jabatan']); ?></strong>: <?= esc($s['nama']); ?>
                                </li>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <li>Belum ada data struktur organisasi.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- End About Section -->

    <!-- Struktur Section -->
<section id="struktur" class="struktur">
    <div class="container" data-aos="fade-up">
        <h4 class="text-center mb-4">Struktur Organisasi</h4>
        <div class="row">
            <?php if (!empty($struktur)) : ?>
                <?php foreach ($struktur as $s) : ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card h-100 text-center shadow">
                            <img src="<?= base_url('uploads/struktur/' . $s['gambar']) ?>" class="card-img-top img-fluid" alt="<?= esc($s['nama']); ?>" style="height: 300px; object-fit: cover;">
                            <div class="card-body bg-success text-white">
                                <h5 class="card-title text-uppercase"><?= esc($s['nama']); ?></h5>
                                <p class="card-text"><?= esc($s['jabatan']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12 text-center">
                    <p>Belum ada data struktur organisasi yang tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- End Struktur Section -->


</main>
<!-- End #main -->
