
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Profil Saya - BeepMart') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8f8f4;
            color: #252c28;
            font-family: Arial, sans-serif;
        }

        .profile-card,
        .content-card {
            background: white;
            border: 0;
            border-radius: 16px;
            padding: 25px;
        }

        .avatar {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #e5f1e9;
            color: #286b52;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            font-weight: 750;
            flex-shrink: 0;
        }

        .section-title {
            font-weight: 750;
        }

        .category-tag {
            display: inline-block;
            background: #e5f1e9;
            color: #286b52;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 13px;
            margin: 4px;
        }

        .product-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 12px;
            background: #f2f2f2;
        }

        .product-card {
            border: 0;
            background: white;
            border-radius: 15px;
            padding: 12px;
            height: 100%;
            transition: .2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }

        .product-price {
            color: #286b52;
            font-weight: 750;
        }

        .activity-item {
            padding: 16px 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: 0;
        }

        .btn-green {
            background: #286b52;
            color: white;
            border-radius: 9px;
            border: none;
        }

        .btn-green:hover {
            background: #1d503d;
            color: white;
        }

        .info-box {
            background: #eaf3ed;
            color: #286b52;
            border: 0;
            border-radius: 12px;
        }

        footer {
            margin-top: 60px;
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
                       class="nav-link text-dark">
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
                       class="nav-link text-success fw-bold">
                        Profil
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>


<div class="container py-5">
    <div class="mb-4">

        <p class="text-success fw-bold small mb-2">
            AKUN PELANGGAN
        </p>

        <h1 class="fw-bold">
            Profil Saya
        </h1>

        <p class="text-secondary">
            Informasi akun dan aktivitasmu di BeepMart.
        </p>

    </div>
    <div class="profile-card shadow-sm mb-4">

        <div class="d-flex align-items-center gap-4 flex-wrap">

            <div class="avatar">
                <?= strtoupper(substr($customer['name'] ?? 'P', 0, 1)) ?>
            </div>

            <div class="flex-grow-1">

                <h4 class="fw-bold mb-1">
                    <?= esc($customer['name'] ?? 'Pelanggan BeepMart') ?>
                </h4>

                <p class="text-secondary mb-1">
                    <?= esc($customer['email'] ?? '-') ?>
                </p>

                <small class="text-secondary">
                    ID Pelanggan: <?= esc($customer['user_id'] ?? '-') ?>
                </small>

                <div class="small text-secondary mt-1">
                    Bergabung sejak <?= esc($customer['joined_date'] ?? '-') ?>
                </div>

            </div>

            <a href="<?= base_url('preferences') ?>"
               class="btn btn-outline-success">
                Lihat Preferensi
            </a>

        </div>

    </div>
    <div class="row g-4">

        <div class="col-lg-5">

            <div class="content-card shadow-sm h-100">

                <h5 class="section-title mb-3">
                    Kategori Favorit
                </h5>

                <p class="text-secondary small">
                    Kategori kecantikan yang diminati.
                </p>

                <div class="mt-3">

                    <?php foreach (($customer['favorite_categories'] ?? []) as $category): ?>

                        <span class="category-tag">
                            <?= esc($category) ?>
                        </span>

                    <?php endforeach; ?>

                </div>

                <a href="<?= base_url('preferences') ?>"
                   class="btn btn-outline-success w-100 mt-4">
                    Lihat Analisis Preferensi
                </a>

            </div>

        </div>

        <div class="col-lg-7">

            <div class="content-card shadow-sm h-100">

                <h5 class="section-title mb-3">
                    Ringkasan Akun
                </h5>

                <div class="d-flex justify-content-between py-3 border-bottom">

                    <span class="text-secondary">
                        Jumlah Produk Favorit
                    </span>

                    <strong>
                        <?= count($favoriteProducts ?? []) ?> produk
                    </strong>

                </div>

                <div class="d-flex justify-content-between py-3 border-bottom">

                    <span class="text-secondary">
                        Kategori yang Diminati
                    </span>

                    <strong>
                        <?= count($customer['favorite_categories'] ?? []) ?> kategori
                    </strong>

                </div>

                <div class="d-flex justify-content-between py-3">

                    <span class="text-secondary">
                        Aktivitas Terakhir
                    </span>

                    <strong>
                        <?= count($activities ?? []) ?> aktivitas
                    </strong>

                </div>

            </div>

        </div>

    </div>

    <section class="mt-5">

        <h4 class="section-title mb-2">
            Produk Favorit Saya
        </h4>

        <p class="text-secondary">
            Produk yang tersimpan dalam daftar favorit.
        </p>

        <div class="row g-4">

            <?php if (!empty($favoriteProducts)): ?>

                <?php foreach ($favoriteProducts as $product): ?>

                    <div class="col-md-6 col-lg-4">

                        <div class="product-card shadow-sm d-flex flex-column">

                            <img
                                src="<?= esc($product['images'][0] ?? 'https://placehold.co/600x400/f3f3ef/286b52?text=Gambar+Produk') ?>"
                                class="product-image"
                                alt="<?= esc($product['title']) ?>"
                                onerror="this.onerror=null;this.src='https://placehold.co/600x400/f3f3ef/286b52?text=Gambar+Produk';"
                            >

                            <div class="mt-3 d-flex flex-column flex-grow-1">

                                <small class="text-success fw-bold">
                                    <?= esc($product['categories'][1] ?? 'Kecantikan') ?>
                                </small>

                                <h6 class="fw-bold mt-2">
                                    <?= esc($product['title']) ?>
                                </h6>

                                <p class="text-secondary small mb-2">
                                    <?= esc($product['store']) ?>
                                </p>

                                <div class="text-warning">
                                    ★ <?= esc($product['average_rating']) ?>

                                    <small class="text-secondary">
                                        (<?= number_format($product['rating_number']) ?> penilaian)
                                    </small>
                                </div>

                                <p class="product-price mt-2">
                                    $<?= number_format($product['price'], 2) ?>
                                </p>

                                <a href="<?= base_url('products/detail/' . $product['parent_asin']) ?>"
                                   class="btn btn-green w-100 mt-auto">
                                    Lihat Detail
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="content-card text-center">

                        <p class="text-secondary mb-0">
                            Belum ada produk favorit.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </section>

    <section class="mt-5">

        <div class="content-card shadow-sm">

            <h4 class="section-title mb-2">
                Aktivitas Terakhir
            </h4>

            <p class="text-secondary">
                Ringkasan aktivitas pelanggan di BeepMart.
            </p>

            <?php if (!empty($activities)): ?>

                <?php foreach ($activities as $activity): ?>

                    <div class="activity-item">

                        <div class="d-flex justify-content-between flex-wrap gap-2">

                            <div>

                                <strong>
                                    <?= esc($activity['activity']) ?>
                                </strong>

                                <p class="text-secondary mb-0 mt-1">
                                    <?= esc($activity['product']) ?>
                                </p>

                            </div>

                            <small class="text-secondary">
                                <?= esc($activity['date']) ?>
                            </small>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="text-secondary">
                    Belum ada aktivitas pelanggan.
                </p>

            <?php endif; ?>

        </div>

    </section>

</div>

<footer class="text-center bg-white py-4">

    <p class="text-secondary small mb-0">
        © 2026 BeepMart. Platform Penemuan Produk Kecantikan.
    </p>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
