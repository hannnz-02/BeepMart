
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

        .page-title {
            font-weight: 750;
        }

        .summary-card,
        .dashboard-card {
            background: white;
            border: 0;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
        }

        .summary-number {
            color: #286b52;
            font-size: 28px;
            font-weight: 750;
        }

        .section-title {
            font-weight: 750;
            font-size: 20px;
        }

        .progress {
            height: 10px;
            background: #edf0ed;
            border-radius: 20px;
        }

        .progress-bar {
            background: #398467;
            border-radius: 20px;
        }

        .stat-row {
            margin-bottom: 20px;
        }

        .product-image {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 12px;
        }

        .product-card {
            background: white;
            border: 0;
            border-radius: 15px;
            padding: 12px;
            height: 100%;
        }

        .category-tag {
            display: inline-block;
            background: #e5f1e9;
            color: #286b52;
            border-radius: 20px;
            padding: 7px 12px;
            font-size: 12px;
            margin: 4px;
        }

        .text-green {
            color: #286b52;
        }

        .small-note {
            color: #858585;
            font-size: 12px;
        }

        .btn-update {
            background: #286b52;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .btn-update:hover {
            background: #20543f;
            color: white;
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
    <div class="mb-4">

        <p class="text-green fw-bold small mb-2">
            ANALISIS PREFERENSI PELANGGAN
        </p>

        <h1 class="page-title">
            Ringkasan Preferensimu
        </h1>

        <p class="text-secondary">
            Kenali kategori, toko, dan produk kecantikan yang paling kamu minati.
        </p>
        <div class="mt-3">
            <a href="<?= base_url('onboarding') ?>" class="btn-update">
                ✎ Perbarui Preferensi
            </a>
        </div>

    </div>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>
    <div class="dashboard-card shadow-sm mb-4">

        <div class="d-flex align-items-center gap-3">

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:55px;height:55px;background:#e5f1e9;color:#286b52;font-size:23px;">

                <strong>
                    <?= strtoupper(substr($customer['name'], 0, 1)) ?>
                </strong>

            </div>

            <div>
                <h5 class="fw-bold mb-1">
                    <?= esc($customer['name']) ?>
                </h5>

                <p class="text-secondary small mb-0">
                    ID Pelanggan: <?= esc($customer['user_id']) ?>
                </p>
            </div>

        </div>

    </div>
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="summary-card shadow-sm">

                <p class="text-secondary mb-2">
                    Kategori Diminati
                </p>

                <div class="summary-number">
                    <?= count($categoryStats) ?>
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card shadow-sm">

                <p class="text-secondary mb-2">
                    Toko Diminati
                </p>

                <div class="summary-number">
                    <?= count($storeStats) ?>
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card shadow-sm">

                <p class="text-secondary mb-2">
                    Produk Favorit
                </p>

                <div class="summary-number">
                    <?= count($favoriteProducts) ?>
                </div>
            </div>
        </div>

    </div>
    <div class="row g-4">

        <div class="col-lg-6">

            <div class="dashboard-card shadow-sm">

                <h5 class="section-title mb-4">
                    Kategori yang Diminati
                </h5>

                <?php
                    $maxCategory = max($categoryStats ?: [1]);
                ?>

                <?php if (!empty($categoryStats)): ?>

                    <?php foreach ($categoryStats as $category => $total): ?>

                        <div class="stat-row">

                            <div class="d-flex justify-content-between mb-2">

                                <strong>
                                    <?= esc($category) ?>
                                </strong>

                                <span class="text-secondary small">
                                    <?= $total ?> pilihan
                                </span>

                            </div>

                            <div class="progress">

                                <div class="progress-bar"
                                     style="width: <?= ($total / $maxCategory) * 100 ?>%">
                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="text-secondary">
                        Belum ada kategori yang dipilih.
                    </p>

                <?php endif; ?>

                <p class="small-note mb-0">
                    Kategori ditampilkan berdasarkan pilihan onboarding.
                </p>

            </div>

        </div>
        <div class="col-lg-6">

            <div class="dashboard-card shadow-sm">

                <h5 class="section-title mb-4">
                    Toko yang Diminati
                </h5>

                <?php
                    $maxStore = max($storeStats ?: [1]);
                ?>

                <?php if (!empty($storeStats)): ?>

                    <?php foreach ($storeStats as $store => $total): ?>

                        <div class="stat-row">

                            <div class="d-flex justify-content-between mb-2">

                                <strong>
                                    <?= esc($store) ?>
                                </strong>

                                <span class="text-secondary small">
                                    <?= $total ?> aktivitas
                                </span>

                            </div>

                            <div class="progress">

                                <div class="progress-bar"
                                     style="width: <?= ($total / $maxStore) * 100 ?>%">
                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="text-secondary">
                        Data toko belum tersedia.
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </div>
    <section class="mt-4">

        <div class="dashboard-card shadow-sm">

            <h5 class="section-title mb-3">
                Preferensi Pilihanmu
            </h5>

            <!-- KATEGORI -->
            <div class="mb-4">

                <strong>Kategori yang Diminati</strong>

                <div class="mt-2">

                    <?php if (!empty($savedPreferences['categories'])): ?>

                        <?php foreach ($savedPreferences['categories'] as $item): ?>

                            <span class="category-tag">
                                <?= esc($item) ?>
                            </span>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <span class="text-secondary small">
                            Belum ada kategori yang dipilih.
                        </span>

                    <?php endif; ?>

                </div>

            </div>
            <div class="mb-4">

                <strong>Kebutuhan Utama</strong>

                <div class="mt-2">

                    <?php if (!empty($savedPreferences['needs'])): ?>

                        <?php foreach ($savedPreferences['needs'] as $item): ?>

                            <span class="category-tag">
                                <?= esc($item) ?>
                            </span>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <span class="text-secondary small">
                            Belum ada kebutuhan yang dipilih.
                        </span>

                    <?php endif; ?>

                </div>

            </div>
            <div class="mb-4">

                <strong>Faktor Pertimbangan</strong>

                <div class="mt-2">

                    <?php if (!empty($savedPreferences['priorities'])): ?>

                        <?php foreach ($savedPreferences['priorities'] as $item): ?>

                            <span class="category-tag">
                                <?= esc($item) ?>
                            </span>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <span class="text-secondary small">
                            Belum ada faktor yang dipilih.
                        </span>

                    <?php endif; ?>

                </div>

            </div>
            <div>

                <strong>Rating Minimum</strong>

                <p class="text-secondary mt-2 mb-0">

                    <?php
                        $minimumRating = $savedPreferences['minimum_rating'] ?? 'any';

                        echo $minimumRating === 'any'
                            ? 'Tidak ada batasan'
                            : esc($minimumRating) . ' bintang ke atas';
                    ?>

                </p>

            </div>

        </div>

    </section>
    <section class="mt-4">

        <div class="dashboard-card shadow-sm">

            <h5 class="section-title mb-2">
                Distribusi Rating Produk
            </h5>

            <p class="text-secondary small">
                Pengelompokan rating dari produk yang tersedia pada katalog.
            </p>

            <div class="row g-3 mt-2">

                <?php foreach ($ratingStats as $range => $total): ?>

                    <div class="col-md-4">

                        <div class="p-3 rounded-3"
                             style="background:#f5f7f4;">

                            <h6 class="fw-bold">
                                <?= esc($range) ?> bintang
                            </h6>

                            <div class="summary-number">
                                <?= $total ?>
                            </div>

                            <small class="text-secondary">
                                Produk
                            </small>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>
    <section class="mt-5">

        <h3 class="section-title mb-2">
            Produk Favorit
        </h3>

        <p class="text-secondary">
            Produk yang sesuai dengan kategori yang kamu pilih.
        </p>

        <div class="row g-4">

            <?php if (!empty($favoriteProducts)): ?>

                <?php foreach ($favoriteProducts as $product): ?>

                    <div class="col-md-6 col-lg-4">

                        <div class="product-card shadow-sm">

                            <img
                                src="<?= esc($product['images'][0] ?? '') ?>"
                                class="product-image"
                                alt="<?= esc($product['title']) ?>">

                            <div class="mt-3">

                                <small class="text-green fw-bold">
                                    <?= esc($product['categories'][1] ?? 'Kecantikan') ?>
                                </small>

                                <h6 class="fw-bold mt-2">
                                    <?= esc($product['title']) ?>
                                </h6>

                                <div class="text-warning">
                                    ★ <?= esc($product['average_rating']) ?>
                                </div>

                                <p class="text-green fw-bold mt-2">
                                    $<?= number_format($product['price'], 2) ?>
                                </p>

                                <a href="<?= base_url('products/detail/' . $product['parent_asin']) ?>"
                                   class="btn btn-outline-success w-100">
                                    Lihat Detail
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">
                    <div class="dashboard-card shadow-sm">
                        <p class="text-secondary mb-0">
                            Belum ada produk yang sesuai dengan kategori pilihanmu.
                        </p>
                    </div>
                </div>

            <?php endif; ?>

        </div>

    </section>

</div>

<footer class="text-center bg-white py-4 mt-5">

    <p class="text-secondary small mb-0">
        © 2026 BeepMart. Platform Penemuan Produk Kecantikan.
    </p>

</footer>

</body>
</html>
