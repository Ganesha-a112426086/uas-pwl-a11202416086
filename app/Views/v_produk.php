<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-danger"><i class="fa-solid fa-store me-2"></i>Katalog Produk Burjo</h2>
        <a href="<?= base_url('/produk/pdf'); ?>" class="btn btn-success fw-bold" target="_blank">
            <i class="fa-solid fa-file-pdf me-2"></i>Unduh PDF
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 text-center align-middle">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($semua_menu)) : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada produk terdaftar.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($semua_menu as $m) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <img src="<?= base_url('img/' . $m['foto']); ?>" alt="Foto Menu" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td class="fw-bold text-start"><?= esc($m['nama_menu']); ?></td>
                                    <td>
                                        <span class="badge bg-<?= $m['kategori'] == 'Makanan' ? 'primary' : 'warning'; ?> text-white">
                                            <?= esc($m['kategori']); ?>
                                        </span>
                                    </td>
                                    <td class="text-start text-muted small"><?= esc($m['deskripsi']); ?></td>
                                    <td class="text-success fw-bold">Rp <?= number_format($m['harga'], 0, ',', '.'); ?></td>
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