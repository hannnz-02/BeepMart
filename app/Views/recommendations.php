
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8f8f4;
            color: #252c28;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: white;
        }

        .brand {
            color: #286b52;
            font-size: 25px;
            font-weight: 800;
        }

        .hero {
            background: #e6f1e9;
            border-radius: 20px;
            padding: 35px;
        }

        .section-title {
            font-weight: 750;
        }

        .section-subtitle {
            color: #777;
        }

        .product-card {
            background: white;
            border: 0;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            transition: .2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }

        .product-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .category-label {
            color: #398467;
            font-size: 12px;
            font-weight: 700;
        }

        .product-price {
            color: #286b52;
            font-size: 18px;
            font-weight: 750;
        }

        .reason-box {
            background: #eef6f0;
            color: #286b52;
            border-radius: 9px;
            padding: 10px;
            font-size: 12px;
            margin-top: 10px;
        }

        .preference-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            height: 100%;
        }

        .preference-tag {
            background: #e5f1e9;
            color: #286b52;
            padding: 7px 12px;
            border-radius: 20px;
            display: inline-block;
            font-size: 13px;
            margin: 4px;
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

        .section-space {
            margin-top: 55px;
        }

        .product-card {
            background: white;
            border: 0;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            transition: .2s;
        }

        .product-card .card-body {
            display: flex;
            flex-direction: column;
        }

        .reason-box {
            background: #eef6f0;
            color: #286b52;
            border-radius: 9px;
            padding: 10px;
            font-size: 12px;
            margin-top: 10px;
            flex-grow: 1;
        }

        .product-card .btn {
            margin-top: auto !important;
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

<?php $currentPage = service('uri')->getSegment(1); ?>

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
                       class="nav-link <?= empty($currentPage) ? 'text-success fw-bold' : 'text-dark' ?>">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('products') ?>"
                       class="nav-link <?= $currentPage === 'products' ? 'text-success fw-bold' : 'text-dark' ?>">
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('recommendations') ?>"
                       class="nav-link <?= $currentPage === 'recommendations' ? 'text-success fw-bold' : 'text-dark' ?>">
                        Rekomendasi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('preferences') ?>"
                       class="nav-link <?= $currentPage === 'preferences' ? 'text-success fw-bold' : 'text-dark' ?>">
                        Preferensi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('profile') ?>"
                       class="nav-link <?= $currentPage === 'profile' ? 'text-success fw-bold' : 'text-dark' ?>">
                        Profil
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>


<div class="container py-5">

    <section class="hero mb-5">

        <span class="category-label">REKOMENDASI PERSONAL</span>

        <h1 class="fw-bold mt-2">
            Produk Pilihan untukmu
        </h1>

        <p class="text-secondary mb-0">
            Temukan produk kecantikan berdasarkan preferensi,
            kategori, dan karakteristik produk yang kamu sukai.
        </p>

    </section>

    <section>

        <h3 class="section-title">Direkomendasikan untukmu</h3>

        <p class="section-subtitle">
            Produk yang dipilih berdasarkan preferensi pelanggan.
        </p>

        <div class="row g-4">

            <?php foreach ($recommendedProducts as $product): ?>

                <div class="col-md-6 col-lg-3">

                    <div class="card product-card shadow-sm h-100">

                        <img
                            src="<?= esc($product['images'][0] ?? '') ?>"
                            class="product-image"
                            alt="<?= esc($product['title']) ?>">

                        <div class="card-body d-flex flex-column">

                            <span class="category-label">
                                <?= esc($product['categories'][1] ?? 'Kecantikan') ?>
                            </span>

                            <h6 class="fw-bold mt-2">
                                <?= esc($product['title']) ?>
                            </h6>

                            <p class="text-secondary small">
                                <?= esc($product['store']) ?>
                            </p>

                            <div class="text-warning mb-2">
                                ★ <?= esc($product['average_rating']) ?>
                                <small class="text-secondary">
                                    (<?= number_format($product['rating_number']) ?>)
                                </small>
                            </div>

                            <div class="product-price">
                                $<?= number_format($product['price'], 2) ?>
                            </div>

                            <div class="reason-box">
                                <strong>Mengapa produk ini?</strong>

                                <?php foreach ($product['recommendation_reasons'] as $reason): ?>
                                    <div class="mt-1">
                                        ✓ <?= esc($reason) ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <a href="<?= base_url('products/detail/' . $product['parent_asin']) ?>"
                            class="btn btn-green w-100 mt-auto">
                                Lihat Detail
                            </a>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <section class="section-space">

        <h3 class="section-title">Preferensi Pelanggan</h3>

        <p class="section-subtitle">
            Gambaran kategori dan toko yang diminati pelanggan.
        </p>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="preference-card shadow-sm">

                    <h6 class="fw-bold">Kategori Favorit</h6>

                    <div class="mt-3">
                        <?php foreach ($preferences['favorite_categories'] as $category): ?>

                            <span class="preference-tag">
                                <?= esc($category) ?>
                            </span>

                        <?php endforeach; ?>
                    </div>

                </div>
            </div>

            <div class="col-md-6">
                <div class="preference-card shadow-sm">

                    <h6 class="fw-bold">Toko yang Diminati</h6>

                    <h5 class="text-success mt-3">
                        <?= esc($preferences['favorite_store']) ?>
                    </h5>

                </div>
            </div>

        </div>

    </section>

    <section class="section-space">

        <h3 class="section-title">Produk dengan Rating dan Popularitas Tinggi</h3>

        <p class="section-subtitle">
            Produk yang memiliki jumlah penilaian pelanggan terbanyak.
        </p>

        <div class="row g-4">

            <?php foreach ($popularProducts as $product): ?>

                <div class="col-md-6 col-lg-3">

                    <div class="card product-card shadow-sm">

                        <img
                            src="<?= esc($product['images'][0] ?? '') ?>"
                            class="product-image"
                            alt="<?= esc($product['title']) ?>">

                        <div class="card-body">

                            <h6 class="fw-bold">
                                <?= esc($product['title']) ?>
                            </h6>

                            <div class="text-warning">
                                ★ <?= esc($product['average_rating']) ?>
                            </div>

                            <p class="small text-secondary">
                                <?= number_format($product['rating_number']) ?> penilaian
                            </p>

                            <div class="product-price">
                                $<?= number_format($product['price'], 2) ?>
                            </div>

                            <a href="<?= base_url('products/detail/' . $product['parent_asin']) ?>"
                               class="btn btn-green w-100 mt-3">
                                Lihat Detail
                            </a>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <section class="section-space">

        <h3 class="section-title">Produk Serupa</h3>

        <p class="section-subtitle">
            Produk yang memiliki kesamaan kategori dengan preferensi skincare.
        </p>

        <div class="row g-4">

            <?php foreach ($similarProducts as $product): ?>

                <div class="col-md-6 col-lg-3">

                    <div class="card product-card shadow-sm">

                        <img
                            src="<?= esc($product['images'][0] ?? '') ?>"
                            class="product-image"
                            alt="<?= esc($product['title']) ?>">

                        <div class="card-body">

                            <h6 class="fw-bold">
                                <?= esc($product['title']) ?>
                            </h6>

                            <div class="product-price">
                                $<?= number_format($product['price'], 2) ?>
                            </div>

                            <a href="<?= base_url('products/detail/' . $product['parent_asin']) ?>"
                               class="btn btn-green w-100 mt-3">
                                Lihat Produk
                            </a>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <section class="section-space">

        <h3 class="section-title">Sering Dibeli Bersamaan</h3>

        <p class="section-subtitle">
            Contoh kombinasi produk untuk melengkapi rutinitas kecantikan.
        </p>

        <div class="row g-4">

            <?php foreach ($frequentlyBoughtTogether as $product): ?>

                <div class="col-md-6 col-lg-3">

                    <div class="card product-card shadow-sm">

                        <img
                            src="<?= esc($product['images'][0] ?? '') ?>"
                            class="product-image"
                            alt="<?= esc($product['title']) ?>">

                        <div class="card-body">

                            <h6 class="fw-bold">
                                <?= esc($product['title']) ?>
                            </h6>

                            <div class="product-price">
                                $<?= number_format($product['price'], 2) ?>
                            </div>

                            <a href="<?= base_url('products/detail/' . $product['parent_asin']) ?>"
                               class="btn btn-green w-100 mt-3">
                                Lihat Detail
                            </a>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

</div>

<footer class="bg-white text-center py-4 mt-5">

    <p class="text-secondary small mb-0">
        © 2026 BeepMart. Platform Penemuan Produk Kecantikan.
    </p>

</footer>

</body>
</html>
