<!-- star main -->
<main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs" style="background: url('front-end/assets/img/bg/hero-bg1.jpg') center center no-repeat; background-size: cover;">
        <div class="container">
            <h2>GALERI DESA</h2>
           
        </div>
    </div>
    <!-- End Breadcrumbs -->


    <!-- custombred -->
    <div class="container mt-5">
        <nav aria-label="breadcrumb bg-black">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="Home">Home</a></li>
                <li class="breadcrumb-item"><a href="Informasi">Informasi</a></li>
                <li class="breadcrumb-item active" aria-current="page">Galeri</li>
            </ol>
    </div>
    <!-- end custombred -->

    <!-- ======= About Section ======= -->
    <section id="galeri" class="galeri">
    <div class="container" data-aos="fade-up">
        <h4 class="text-center mb-4">Galeri Desa</h4>
        <div class="row">
            <?php if (!empty($galeri)) : ?>
                <?php foreach ($galeri as $s) : ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card h-100 text-center shadow">
                            <img src="<?= base_url('uploads/galeri/' . $s['gambar']) ?>" class="card-img-top img-fluid" alt="<?= esc($s['judul']); ?>" style="height: 300px; object-fit: cover;">
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12 text-center">
                    <p>Belum ada data galeri yang tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
    <!-- End About Section -->

</main>
<!-- End #main -->
