<!-- star main -->
<main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs" style="background: url('front-end/assets/img/bg/danau-sentani.jpg') center center no-repeat; background-size: cover;">
        <div class="container">
            <h2>SEJARAH</h2>
            <!-- <p>Selamat datang di [Nama Perusahaan], tempat di mana inovasi bertemu dengan komitmen untuk menyediakan solusi terbaik bagi Anda. -->
            <!-- Kami berdedikasi untuk membantu Anda mencapai tujuan melalui produk dan layanan berkualitas tinggi, dengan pendekatan yang didorong oleh integritas dan keahlian.</p> -->
        </div>
    </div>

    <section>
        <div class="container" data-aos="fade-up">

            <div class="row">
                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left" data-aos-delay="100">
                    <img src="<?= base_url('foto') ?>/history.jpg" width="500px">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1 content">
                    <h3>Desa Gapurana</h3>
                    <p class="fst-italic">
                    Pada zaman Kerajaan Batu Putih (yang sekarang menjadi Kecamatan Batu Putih), ada seorang kepala perang kerajaan tersebut yang tinggal menetap dipulau poteran,tepatnya disebelah utara pertigaan Kalenang yang sekarang bernama Buju’ Kapala Perang.Dipulau poteran sendiri dulu ada pintu gerbang atau gapura tepatnya sebelah barat pertigaan Kalenang (600 meter). Pintu gerbang tersebut merupakan pintu masuk sekaligus tempat pemberhentian atau tempat singgah orang-orang yang telah menempuh perjalanan jauh. Pintu gerbang itu juga merupakan tempat bertemunya orang-orang pendatang dengan masyarakat sekitarnya. Selain kisah Buju’ Kepala Perang tinggallah seorang perempuan yang dijuluki Nyi Koning dan tempatnya sekarang bernama Buju’ Koning. Nyi Koning adalah orang yang ahli tabib dan nujum, sehingga banyak orang-orang yang datang untuk meminta petuah keselamatan kepadanya.
                    Selain itu di pulau poteran, dulu ada dua pelabuhan besar yaitu pelabuhan Ju’aji sebelah barat gapura dan pelabuhan Kalenang. Orang – orang yang mau ke pulau Poteran selalu melewati gapura tersebut dan digapura itu merupakan bertemunya orang-orang yang keluar masuk pulau Poteran, Sehingga orang-orang menyebut tempat itu dengan gapura yang kemudian tempat sekitar pintu gerbang dijadikan sebuah perkampungan atau desa yang diberi nama “GAPURANA.”

                    </p>
                    <ul>
                        <a href="https://doi.org/10.33019/society.v9i2.271" target="_blank" class="btn btn-primary" data-aos="fade-left" data-aos-delay="100">Baca Selanjutnya</a>
                    </ul>
                </div>

            </div>
    </section>
    <!-- End Breadcrumbs -->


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
        if (confirm('Apakah Anda yakin ingin melaporkan testimoni ini?')) {
            // Contoh redirect ke route laporan, sesuaikan URL-nya
            window.location.href = '<?= base_url("laporan/reportTestimoni/") ?>' + id;
        }
    }
</script>
<!-- End Testimonials Section -->


</main>
<!-- End #main -->