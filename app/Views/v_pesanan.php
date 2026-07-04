<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-danger"><i class="fa-solid fa-receipt me-2"></i>Data Pesanan Masuk</h2>
        <a href="<?= base_url('/menu'); ?>" class="btn btn-warning fw-bold">
            <i class="fa-solid fa-plus me-1"></i> Tambah Pesanan
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 text-center">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Nama Pemesan</th>
                            <th>Menu yang Dipesan</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($pesanan)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fa-3x mb-3 text-secondary"></i>
                                <h5>Belum ada pesanan yang masuk.</h5>
                                <p>Silakan kembali ke halaman menu untuk membuat pesanan baru.</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            
                            <?php $no = 1; foreach($pesanan as $p) : ?>
                            <tr>
                                <td class="align-middle"><?= $no++; ?></td>
                                <td class="align-middle fw-bold"><?= $p['nama_pemesan']; ?></td>
                                <td class="align-middle"><?= $p['nama_menu']; ?></td>
                                <td class="align-middle"><?= $p['jumlah']; ?> porsi</td>
                                <td class="align-middle text-success fw-bold">Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?></td>
                                <td class="align-middle">
                                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> Menunggu</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>