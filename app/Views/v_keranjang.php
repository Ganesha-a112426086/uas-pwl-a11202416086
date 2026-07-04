<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-danger"><i class="fa-solid fa-cart-shopping me-2"></i>Keranjang Belanja</h2>
        <a href="<?= base_url('/menu'); ?>" class="btn btn-outline-danger fw-bold">
            <i class="fa-solid fa-arrow-left me-1"></i> Tambah Menu Lain
        </a>
    </div>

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

    <?php if (empty($cartItems)) : ?>
        <div class="card shadow-sm border-0 py-5 text-center">
            <div class="card-body">
                <i class="fa-solid fa-cart-arrow-down fa-4x text-muted mb-3"></i>
                <h4 class="fw-bold text-secondary">Keranjang belanja Anda masih kosong!</h4>
                <p class="text-muted mb-4">Silakan jelajahi menu lezat kami dan tambahkan beberapa porsi makanan.</p>
                <a href="<?= base_url('/menu'); ?>" class="btn btn-danger btn-lg fw-bold">Jelajahi Menu</a>
            </div>
        </div>
    <?php else : ?>
        <div class="row g-4">
            <!-- Cart Items Table -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-center">
                                <thead class="table-danger">
                                    <tr>
                                        <th>Foto</th>
                                        <th>Nama Menu</th>
                                        <th>Harga</th>
                                        <th style="width: 20%;">Porsi</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item) : ?>
                                        <tr>
                                            <td>
                                                <img src="<?= base_url('img/' . $item['foto']); ?>" alt="Foto" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            </td>
                                            <td class="fw-bold text-start"><?= esc($item['name']); ?></td>
                                            <td>Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>
                                            <td>
                                                <form action="<?= base_url('/cart/update'); ?>" method="post" class="d-flex justify-content-center align-items-center">
                                                    <input type="hidden" name="id" value="<?= $item['id']; ?>">
                                                    <input type="number" name="qty" class="form-control form-control-sm text-center me-2" value="<?= $item['qty']; ?>" min="1" style="width: 60px;">
                                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                                        <i class="fa-solid fa-rotate"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="fw-bold text-danger">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                            <td>
                                                <a href="<?= base_url('/cart/hapus/' . $item['id']); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus item ini dari keranjang?');">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-3 text-start">
                    <a href="<?= base_url('/cart/kosongkan'); ?>" class="btn btn-sm btn-outline-secondary fw-bold" onclick="return confirm('Yakin ingin mengosongkan keranjang belanja?');">
                        <i class="fa-solid fa-trash-can me-1"></i> Kosongkan Keranjang
                    </a>
                </div>
            </div>

            <!-- Checkout Form Card -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-danger text-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-credit-card me-2"></i>Ringkasan & Checkout</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Total Pembayaran:</span>
                            <span class="fs-4 fw-bold text-danger">Rp <?= number_format($cartTotal, 0, ',', '.'); ?></span>
                        </div>

                        <form action="<?= base_url('/cart/checkout'); ?>" method="post">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Nama Pemesan</label>
                                <input type="text" class="form-control" name="nama_pemesan" required placeholder="Nama pemesan..." value="<?= old('nama_pemesan'); ?>">
                                <div class="form-text">Penting untuk pencatatan di dapur.</div>
                            </div>
                            <button type="submit" class="btn btn-danger w-100 py-2 fw-bold fs-5 shadow-sm">
                                <i class="fa-solid fa-bowl-food me-2"></i>Kirim Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>
<?= $this->endSection(); ?>