<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container py-5">
    
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fa-solid fa-plus-circle me-2"></i>Tambah Menu Baru</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('/tambah-menu/simpan'); ?>" method="post" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Menu</label>
                                <input type="text" class="form-control" name="nama_menu" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kategori</label>
                                <select class="form-select" name="kategori" required>
                                    <option value="Makanan">Makanan</option>
                                    <option value="Minuman">Minuman</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" rows="2" required></textarea>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga (Angka Saja)</label>
                                <input type="number" class="form-control" name="harga" placeholder="Contoh: 15000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Upload Foto</label>
                                <input type="file" class="form-control" name="foto" accept="image/*">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-bold">Simpan Menu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold text-danger"><i class="fa-solid fa-list me-2"></i>Daftar Menu Saat Ini</h4>
            </div>
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 text-center align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Menu</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach($semua_menu as $m) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <img src="<?= base_url('img/' . $m['foto']); ?>" alt="Foto Menu" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td class="fw-bold"><?= $m['nama_menu']; ?></td>
                                    <td><?= $m['kategori']; ?></td>
                                    <td class="text-success fw-bold">Rp <?= number_format($m['harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <a href="<?= base_url('/hapus-menu/' . $m['id_menu']); ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus menu <?= $m['nama_menu']; ?>? Foto juga akan terhapus permanen.');">
                                           <i class="fa-solid fa-trash me-1"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>