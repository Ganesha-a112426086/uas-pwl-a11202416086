<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container py-4">
    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i><?= session()->getFlashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('failed')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-xmark me-2"></i><?= session()->getFlashdata('failed'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="text-center mb-5">
        <h2 class="fw-bold text-danger">Daftar Menu Andalan</h2>
        <p class="text-muted">Pilih menu favoritmu. Dari Indomie sampai Nasi Telur, semua ada!</p>
    </div>

    <div class="row g-4">
        <?php foreach($semua_menu as $m) : ?>
        
        <div class="col-md-4 col-sm-6">
            <div class="card h-100 shadow-sm border-0">
                
                <img src="<?= base_url('img/' . $m['foto']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= $m['nama_menu']; ?>">
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold"><?= $m['nama_menu']; ?></h5>
                    <p class="card-text text-muted small"><?= $m['deskripsi']; ?></p>
                    
                    <div class="mt-auto pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fs-5 fw-bold text-success">Rp <?= number_format($m['harga'], 0, ',', '.'); ?></span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="<?= base_url('/cart/tambah/' . $m['id_menu']); ?>" class="btn btn-sm btn-danger fw-bold">
                                <i class="fa-solid fa-cart-plus me-1"></i> Tambah Keranjang
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalPesan<?= $m['id_menu']; ?>">
                                Pesan Langsung
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalPesan<?= $m['id_menu']; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-start">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Pesan <?= $m['nama_menu']; ?></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <form action="<?= base_url('/pesanan/simpan'); ?>" method="post">
                        <div class="modal-body">
                            <input type="hidden" name="nama_menu" value="<?= $m['nama_menu']; ?>">
                            <input type="hidden" name="harga_satuan" value="<?= $m['harga']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Pemesan</label>
                                <input type="text" class="form-control" name="nama_pemesan" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Jumlah Porsi</label>
                                <input type="number" class="form-control" name="jumlah" value="1" min="1" required>
                            </div>
                            <div class="alert alert-warning p-2 mb-0 small">
                                Total harga akan dikalkulasi otomatis oleh sistem.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger fw-bold">Kirim Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection(); ?>