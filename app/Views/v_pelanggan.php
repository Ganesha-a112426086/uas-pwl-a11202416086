<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container py-5">
    
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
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

            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i>Tambah Pelanggan Baru</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('/pelanggan/simpan'); ?>" method="post">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Pelanggan</label>
                                <input type="text" class="form-control" name="nama_pelanggan" required placeholder="Masukkan nama pelanggan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nomor HP (WhatsApp)</label>
                                <input type="text" class="form-control" name="no_hp" required placeholder="Contoh: 08123456789">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="2" required placeholder="Masukkan alamat lengkap"></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-bold">Simpan Pelanggan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <h4 class="fw-bold text-danger mb-3"><i class="fa-solid fa-users me-2"></i>Daftar Pelanggan</h4>
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 text-center align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pelanggan</th>
                                    <th>No HP</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($pelanggan)) : ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data pelanggan.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php $no = 1; foreach ($pelanggan as $p) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td class="fw-bold"><?= esc($p['nama_pelanggan']); ?></td>
                                            <td><?= esc($p['no_hp']); ?></td>
                                            <td><?= esc($p['alamat']); ?></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id_pelanggan']; ?>">
                                                    <i class="fa-solid fa-edit me-1"></i> Edit
                                                </button>
                                                <a href="<?= base_url('/pelanggan/hapus/' . $p['id_pelanggan']); ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan <?= esc($p['nama_pelanggan']); ?>?');">
                                                   <i class="fa-solid fa-trash me-1"></i> Hapus
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?= $p['id_pelanggan']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content text-start">
                                                    <div class="modal-header bg-warning text-dark">
                                                        <h5 class="modal-title fw-bold"><i class="fa-solid fa-edit me-2"></i>Edit Pelanggan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="<?= base_url('/pelanggan/update/' . $p['id_pelanggan']); ?>" method="post">
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Nama Pelanggan</label>
                                                                <input type="text" class="form-control" name="nama_pelanggan" value="<?= esc($p['nama_pelanggan']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Nomor HP</label>
                                                                <input type="text" class="form-control" name="no_hp" value="<?= esc($p['no_hp']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Alamat</label>
                                                                <textarea class="form-control" name="alamat" rows="3" required><?= esc($p['alamat']); ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-warning fw-bold">Perbarui</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>
