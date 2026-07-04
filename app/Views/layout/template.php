<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Warmindo / Burjo Modern'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
            color: #ffc107 !important; /* Warna khas warmindo/burjo kuning/merah */
        }
        .bg-burjo {
            background-color: #d63031 !important; /* Warna merah dominan burjo */
        }
        .footer {
            background-color: #2d3436;
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-burjo shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/'); ?>">
                <i class="fa-solid fa-bowl-food me-2"></i>BURJO KEKINIAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/'); ?>"><i class="fa-solid fa-house me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/menu'); ?>"><i class="fa-solid fa-utensils me-1"></i> Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/produk'); ?>"><i class="fa-solid fa-store me-1"></i> Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/cart'); ?>">
                            <i class="fa-solid fa-cart-shopping me-1"></i> Keranjang
                            <?php 
                                $session = \Config\Services::session();
                                $cartCount = $session->has('cart') ? count($session->get('cart')) : 0;
                                if ($cartCount > 0) {
                                    echo '<span class="badge bg-warning text-dark rounded-pill">' . $cartCount . '</span>';
                                }
                            ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/pesanan'); ?>"><i class="fa-solid fa-receipt me-1"></i> Pesanan</a>
                    </li>
                    <?php if (session()->get('isLoggedIn')) : ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/tambah-menu'); ?>"><i class="fa-solid fa-gear me-1"></i> Kelola Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/pelanggan'); ?>"><i class="fa-solid fa-users me-1"></i> Kelola Pelanggan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-warning fw-bold" href="<?= base_url('/logout'); ?>"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout (<?= session()->get('username'); ?>)</a>
                        </li>
                    <?php else : ?>
                        <li class="nav-item">
                            <a class="nav-link text-light fw-bold" href="<?= base_url('/login'); ?>"><i class="fa-solid fa-right-to-bracket me-1"></i> Login Admin</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <?= $this->renderSection('content'); ?>
    </main>

    <footer class="footer text-center py-3 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y'); ?> Burjo Kekinian - Buka 24 Jam Nonstop.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>