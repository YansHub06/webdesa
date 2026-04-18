<!-- star main -->
<main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs" data-aos="fade-in">
        <div class="container">
            <h2>PELAYANAN</h2>
            <!-- <p>Selamat datang di [Nama Perusahaan], tempat di mana inovasi bertemu dengan komitmen untuk menyediakan solusi terbaik bagi Anda. -->
            <!-- Kami berdedikasi untuk membantu Anda mencapai tujuan melalui produk dan layanan berkualitas tinggi, dengan pendekatan yang didorong oleh integritas dan keahlian.</p> -->
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
        <div class="container" data-aos="fade-up">

            <div class="row">
                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left" data-aos-delay="100">
                    <img src="<?= base_url('foto') ?>/rumah-honai.jpg" width="650px">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1 content">
                    <h3>Pelayanan Kami</h3>
                    <ul>
                        <li><i class="bi bi-check-circle"></i>Di Desa Gapurana, kami percaya bahwa pelayanan yang baik adalah fondasi utama dalam membangun kepercayaan dan kesejahteraan masyarakat. Oleh karena itu, kami berkomitmen untuk menghadirkan layanan yang cepat, tepat, dan mudah diakses oleh seluruh warga.</li>
                        <li><i class="bi bi-check-circle"></i> Dengan mengedepankan prinsip transparansi, tanggung jawab, dan kepedulian, seluruh perangkat desa siap melayani kebutuhan masyarakat, mulai dari pengurusan administrasi kependudukan, surat menyurat, hingga pelayanan sosial lainnya.</li>
                        <li><i class="bi bi-check-circle"></i> Kami menyadari bahwa setiap warga memiliki hak untuk mendapatkan pelayanan yang adil dan bermartabat. Oleh karena itu, kami senantiasa berupaya memperbaiki kualitas layanan, mendengarkan aspirasi, serta menjadikan masukan masyarakat sebagai bahan evaluasi untuk terus berkembang.</li>
                    </ul>
                    <p>
                    Desa Gapurana bukan hanya tempat tinggal, tetapi juga rumah bersama yang kami rawat dengan penuh tanggung jawab. Mari bersama-sama mewujudkan desa yang lebih maju, terbuka, dan harmonis melalui pelayanan publik yang berorientasi pada kebaikan bersama.
                    </p>

                </div>
            </div>

        </div>
    </section>
    <!-- End About Section -->

    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials">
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
        Swal.fire({
            title: 'Laporkan Testimoni?',
            text: "Apakah Anda yakin ingin melaporkan testimoni ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, laporkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url("laporan/reportTestimoni/") ?>' + id;
            }
        });
    }
</script>



<!-- End Testimonials Section -->

</main>
<!-- End #main -->