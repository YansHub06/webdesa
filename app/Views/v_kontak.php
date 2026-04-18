<main id="main">
    <!-- <div class="breadcrumbs" data-aos="fade-in">
        <div class="container">
            <h2>KONTAK</h2>
        </div>
    </div> -->

    <!-- custombred -->
    <div class="container mt-5">
        <nav aria-label="breadcrumb bg-black">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="Home">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kontak</li>
            </ol>
        </nav>
    </div>
    <!-- end custombred -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
        <div data-aos="fade-up">
            <!-- <iframe style="border:0; width: 100%; height: 400px;" 
                src="https://www.google.com/maps/d/embed?mid=17d7pqvSnLve9hJEbc3swAURsrv89R78&ehbc=2E312F" 
                frameborder="0" allowfullscreen>
            </iframe> -->
        </div>

        <div class="container" data-aos="fade-up">
            <div class="row mt-5">
                <div class="col-lg-4">
                    <div class="info">
                        <div class="address">
                            <i class="bi bi-geo-alt"></i>
                            <h4>Lokasi:</h4>
                            <p>Jl. Raya Gapurana, Nomor 29 Talango,</p>
                            <p>Telp( 0328 ) 673351</p>
                        </div>

                        <div class="email">
                            <i class="bi bi-envelope"></i>
                            <h4>Email:</h4>
                            <p>jayagapurana@gmail.com</p>
                        </div>

                        <div class="phone">
                            <i class="bi bi-phone"></i>
                            <h4>Telepon:</h4>
                            <p>WA. +62 856 5589 2270 (Dani)</p>
                            <p>WA. +62 819 1364 0304 (Riyan)</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 mt-5 mt-lg-0">
                <form action="<?= base_url('kontak/sendMessage') ?>" method="post" role="form" class="form-contact" enctype="multipart/form-data" novalidate>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama" required>
                        </div>
                        <div class="col-md-6 form-group mt-3 mt-md-0">
                            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
                    </div>
                    <div class="form-group mt-3">
                        <textarea class="form-control" name="pesan" rows="5" placeholder="Pesan" required></textarea>
                    </div>
                    <!-- Input untuk Upload Gambar -->
                    <div class="form-group mt-3">
                        <label for="gambar">Upload Gambar (Rekomendasi)</label>
                        <input type="file" class="form-control" name="gambar" id="gambar" accept="image/*">
                    </div>
                    <div class="text-center mt-3">
                    <button type="reset"  class="btn btn-secondary mb-6">Reset</button>
                        <button type="submit" class="btn btn-success" style="background-color: #66cc66; border-color: #4CAF50;">
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
            </div>
        </div>
    <!-- </section>End Contact Section -->

    <!-- ======= Testimonials Section ======= -->
    <!-- <section id="testimonials" class="testimonials"> -->
    <div class="container" data-aos="fade-up">

        <div class="section-title">
            <h2>Testimonials</h2>
            <p>Apa kata mereka?</p>
        </div>

        <div class="row">
            <?php if (!empty($testimoni)) : ?>
                <?php foreach ($testimoni as $t) : ?>
                    <div class="col-md-4 mb-4">
                        <div class="testimonial-wrap p-3 shadow-sm rounded bg-white h-100 position-relative">
                            <div class="testimonial-item text-center">
                                 <!-- Button Laporkan -->
                            <!-- <button 
                                type="button" 
                                class="btn btn-sm btn-danger position-absolute" 
                                style="top: 10px; right: 10px; z-index: 10;"
                                onclick="laporkanTestimoni(<?= $t['id'] ?>)"
                                title="Laporkan Testimoni"
                            >
                                Laporkan
                            </button> -->
                                <img src="<?= base_url('uploads/pesan/' . $t['gambar']) ?>" class="testimonial-img mb-3 rounded-circle" alt="Avatar" style="width: 100px; height: 100px; object-fit: cover;">
                                <h5 class="mb-1"><?= esc($t['nama']) ?></h5>
                                <small class="text-muted"><?= esc($t['email']) ?></small>
                                <p class="mt-3">
                                    <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                                    <?= esc($t['pesan']) ?>
                                    <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                                </p>
                                <?php if (!empty($t['tanggapan'])) : ?>
                                    <div class="alert alert-success mt-3 p-2">
                                        <strong>Tanggapan Admin:</strong><br>
                                        <?= esc($t['tanggapan']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12">
                    <p class="text-center">Belum ada testimoni.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<script>
    function laporkanTestimoni(id) {
        if (confirm('Apakah Anda yakin ingin melaporkan testimoni ini?')) {
            // Contoh redirect ke route laporan, sesuaikan URL-nya
            window.location.href = '<?= base_url("laporan/reportTestimoni/") ?>' + id;
        }
    }
</script>
<!-- End Testimonials Section -->

</main><!-- End #main -->
