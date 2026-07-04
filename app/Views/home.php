<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <div class="p-5 mb-4 bg-light rounded-3 border shadow-sm position-relative overflow-hidden">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold text-danger">Lapar Melanda di Akhir Bulan?</h1>
            <p class="col-md-8 fs-4 text-muted">Tenang, Burjo Kekinian siap menyelamatkan perut dan dompet Anda. Tempat nongkrong asik, harga mahasiswa, rasa bintang lima!</p>
            <a href="<?= base_url('/menu'); ?>" class="btn btn-warning btn-lg fw-bold px-4">
                <i class="fa-solid fa-circle-arrow-right me-2"></i>Lihat Menu Sekarang
            </a>
        </div>
    </div>

    <div class="row text-center my-5">
        <div class="col-md-4 mb-3">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body">
                    <i class="fa-solid fa-clock fa-3x text-danger mb-3"></i>
                    <h5 class="card-title fw-bold">Buka 24 Jam</h5>
                    <p class="card-text text-muted">Mau makan jam 2 pagi atau jam 2 siang? Aa Burjo selalu siap melayani Anda.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body">
                    <i class="fa-solid fa-wifi fa-3x text-warning mb-3"></i>
                    <h5 class="card-title fw-bold">Free Wi-Fi & Colokan</h5>
                    <p class="card-text text-muted">Cocok buat ngerjain tugas kuliah, mabar game, atau sekadar scrolling media sosial.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body">
                    <i class="fa-solid fa-tags fa-3x text-success mb-3"></i>
                    <h5 class="card-title fw-bold">Harga Ramah Kantong</h5>
                    <p class="card-text text-muted">Mulai dari Indomie Dok-dok sampai Nasi Goreng, semua pas dengan budget anak kos.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>