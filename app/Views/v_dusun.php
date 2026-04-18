<main id="main">

    <div class="container mt-5">
        <nav aria-label="breadcrumb bg-black">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="Home">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Batas Dusun</li>
            </ol>
        </nav>
    </div>

    <section id="batas-dusun" class="batas-dusun">
        <div data-aos="fade-up">
            <iframe style="border:0; width: 100%; height: 400px;" 
                src="https://www.google.com/maps/d/embed?mid=1oEgdvwIfQGy-qQ1PpMMDKRrYoE24c9E&ehbc=2E312F" 
                frameborder="0" allowfullscreen>
            </iframe>
        </div>

        <div class="container" data-aos="fade-up">
            <div class="row mt-5">
                <div class="col-lg-6">
                    <h4 class="mb-3">Data Penduduk</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Dusun</th>
                                <th>Kepala Dusun</th>
                                <th>Laki-Laki</th>
                                <th>Perempuan</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($penduduk as $p): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $p['nama_dusun']; ?></td>
                                <td><?= $p['kepala_dusun']; ?></td>
                                <td><?= $p['laki_laki']; ?></td>
                                <td><?= $p['perempuan']; ?></td>
                                <td><?= $p['jumlah_penduduk']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="col-lg-6">
                    <h4 class="mb-3">Grafik Jumlah Penduduk</h4>
                    <canvas id="chartPenduduk"></canvas>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctx = document.getElementById('chartPenduduk').getContext('2d');
var chartPenduduk = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Laki-laki', 'Perempuan', 'Total'],
        datasets: [{
            label: 'Jumlah Penduduk',
            data: [
                <?= array_sum(array_column($penduduk, 'laki_laki')) ?>,
                <?= array_sum(array_column($penduduk, 'perempuan')) ?>,
                <?= array_sum(array_column($penduduk, 'jumlah_penduduk')) ?>
            ],
            backgroundColor: ['blue', 'pink', 'red'], // Warna batang
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                display: true,
                labels: {
                    generateLabels: function(chart) {
                        return [
                            {
                                text: 'Laki-laki',
                                fillStyle: 'blue',
                            },
                            {
                                text: 'Perempuan',
                                fillStyle: 'pink',
                            },
                            {
                                text: 'Total',
                                fillStyle: 'red',
                            }
                        ];
                    }
                }
            }
        }
    }
});


</script>
