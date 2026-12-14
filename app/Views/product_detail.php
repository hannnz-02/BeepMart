
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f8f4;
            color: #252c28;
            font-family: Arial, sans-serif;
        }

        .navbar { background: white; }

        .brand {
            color: #286b52;
            font-size: 25px;
            font-weight: 800;
        }

        .main-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 18px;
            background: #eee;
        }

        .product-info, .review-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
        }

        .category-label {
            color: #398467;
            font-size: 13px;
            font-weight: 700;
        }

        .product-price {
            font-size: 27px;
            color: #286b52;
            font-weight: 750;
        }

        .btn-green {
            background: #286b52;
            color: white;
            border-radius: 9px;
        }

        .btn-green:hover {
            background: #1d503d;
            color: white;
        }

        .feature-item {
            padding: 9px 0;
            border-bottom: 1px solid #eee;
        }

        .related-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .review-card {
            margin-bottom: 15px;
        }

        .verified {
            color: #286b52;
            font-size: 12px;
            font-weight: 600;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 65px;
            padding: 8px 0;
            z-index: 1000;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container py-2">

        <a href="<?= base_url('/') ?>"
           class="navbar-brand fw-bold"
           style="color:#286b52; font-size:25px;">
            BeepMart.
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto gap-lg-3">

                <li class="nav-item">
                    <a href="<?= base_url('/') ?>"
                       class="nav-link text-dark">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('products') ?>"
                       class="nav-link text-success fw-bold">
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('recommendations') ?>"
                       class="nav-link text-dark">
                        Rekomendasi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('preferences') ?>"
                       class="nav-link text-dark">
                        Preferensi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('profile') ?>"
                       class="nav-link text-dark">
                        Profil
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>


<div class="container py-5">
    <div class="mb-4 small text-secondary">
        <a href="<?= base_url('products') ?>"
           class="text-decoration-none text-secondary">
            Produk
        </a>
        /
        <?= esc($product['title']) ?>
    </div>
    <div class="row g-4">

        <div class="col-lg-6">
            <img
                src="<?= esc($product['images'][0] ?? '') ?>"
                class="main-image"
                alt="<?= esc($product['title']) ?>">
        </div>

        <div class="col-lg-6">

            <div class="product-info shadow-sm h-100">

                <span class="category-label">
                    <?= esc($product['main_category']) ?>
                </span>

                <h2 class="fw-bold mt-2">
                    <?= esc($product['title']) ?>
                </h2>

                <p class="text-secondary mb-3">
                    Toko: <?= esc($product['store']) ?>
                </p>

                <div class="mb-3">
                    <span class="text-warning fs-5">★</span>

                    <strong>
                        <?= esc($product['average_rating']) ?>
                    </strong>

                    <span class="text-secondary">
                        (<?= number_format($product['rating_number']) ?> penilaian)
                    </span>
                </div>

                <div class="product-price mb-3">
                    $<?= number_format($product['price'], 2) ?>
                </div>

                <hr>

                <h6 class="fw-bold">Deskripsi Produk</h6>

                <p class="text-secondary">
                    <?= esc($product['description']) ?>
                </p>

                <h6 class="fw-bold mt-4">Fitur Produk</h6>

                <?php foreach ($product['features'] as $feature): ?>

                    <div class="feature-item">
                        <span class="text-success">✓</span>
                        <?= esc($feature) ?>
                    </div>

                <?php endforeach; ?>

                <h6 class="fw-bold mt-4">Kategori Produk</h6>

                <div class="d-flex flex-wrap gap-2">

                    <?php foreach ($product['categories'] as $category): ?>

                        <span class="badge rounded-pill text-bg-light border">
                            <?= esc($category) ?>
                        </span>

                    <?php endforeach; ?>

                </div>

                <p class="small text-secondary mt-4">
                    ID Produk: <?= esc($product['parent_asin']) ?>
                </p>

                <button class="btn btn-green w-100 mt-2"
                        onclick="addToCart()">
                    Tambahkan ke Keranjang
                </button>

                <button class="btn btn-outline-success w-100 mt-2"
                        onclick="toggleWishlist(this)">
                    ♡ Tambahkan ke Favorit
                </button>

            </div>
        </div>
    </div>
    <section class="mt-5">

        <h3 class="fw-bold mb-3">Ulasan Pelanggan</h3>

        <p class="text-secondary">
            Pendapat dan penilaian pelanggan terhadap produk ini.
        </p>

        <?php foreach ($reviews as $review): ?>

            <div class="review-card shadow-sm">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <div>
                        <strong>
                            <?= esc($review['user_id']) ?>
                        </strong>

                        <div class="text-warning">
                            <?= str_repeat('★', (int) $review['rating']) ?>

                            <span class="text-secondary small">
                                <?= esc($review['rating']) ?>/5
                            </span>
                        </div>
                    </div>

                    <small class="text-secondary">
                        <?= esc($review['timestamp']) ?>
                    </small>

                </div>

                <h6 class="fw-bold mt-3">
                    <?= esc($review['title']) ?>
                </h6>

                <p class="text-secondary mb-2">
                    <?= esc($review['text']) ?>
                </p>

                <?php if ($review['verified_purchase']): ?>

                    <span class="verified">
                        ✓ Pembelian Terverifikasi
                    </span>

                <?php endif; ?>

                <div class="small text-secondary mt-2">
                    <?= esc($review['helpful_vote']) ?>
                    orang merasa ulasan ini bermanfaat
                </div>

            </div>

        <?php endforeach; ?>

    </section>
    <section class="mt-5">

        <h3 class="fw-bold mb-2">Produk Terkait</h3>

        <p class="text-secondary">
            Temukan produk lain yang memiliki kesamaan kategori
            dengan produk yang sedang kamu lihat.
        </p>

        <div class="row g-4">

            <?php if (!empty($relatedProducts)): ?>

                <?php foreach ($relatedProducts as $related): ?>

                    <div class="col-md-6 col-lg-3">

                        <div class="card border-0 shadow-sm h-100"
                             style="border-radius: 15px; overflow:hidden;">

                            <img
                                src="<?= esc($related['images'][0] ?? '') ?>"
                                class="related-image"
                                alt="<?= esc($related['title']) ?>">

                            <div class="card-body d-flex flex-column">

                                <small class="text-success fw-bold">
                                    <?= esc($related['categories'][1] ?? 'Kecantikan') ?>
                                </small>

                                <h6 class="fw-bold mt-2">
                                    <?= esc($related['title']) ?>
                                </h6>

                                <div class="text-warning">
                                    ★ <?= esc($related['average_rating']) ?>
                                </div>

                                <p class="fw-bold text-success mt-2">
                                    $<?= number_format($related['price'], 2) ?>
                                </p>

                                <a href="<?= base_url('products/detail/' . $related['parent_asin']) ?>"
                                   class="btn btn-green w-100 mt-auto">
                                    Lihat Detail
                                </a>

                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="text-secondary">
                    Belum ada produk terkait.
                </p>

            <?php endif; ?>

        </div>
    </section>

</div>

<footer class="text-center bg-white py-4 mt-5">
    <p class="text-secondary small mb-0">
        © 2026 BeepMart. Platform Penemuan Produk Kecantikan.
    </p>
</footer>

<script>
    function addToCart() {
        alert('Produk berhasil ditambahkan ke keranjang! (Simulasi frontend)');
    }

    function toggleWishlist(button) {
        if (button.dataset.active === 'true') {
            button.dataset.active = 'false';
            button.innerHTML = '♡ Tambahkan ke Favorit';
        } else {
            button.dataset.active = 'true';
            button.innerHTML = '♥ Ditambahkan ke Favorit';
        }
    }
</script>

</body>
</html>
