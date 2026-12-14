
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Beranda - BeepMart') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8f8f4;
            color: #252c28;
            font-family: Arial, sans-serif;
        }

        .hero {
            background: #e6f1e9;
            border-radius: 20px;
            padding: 55px 45px;
            overflow: hidden;
        }

        .hero-label {
            color: #398467;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 800;
            line-height: 1.2;
            color: #252c28;
        }

        .hero p {
            color: #68736c;
            max-width: 520px;
            line-height: 1.8;
        }

        .hero-image {
            width: 100%;
            max-height: 340px;
            object-fit: cover;
            border-radius: 18px;
        }

        .btn-green {
            background: #286b52;
            color: white;
            border-radius: 9px;
            padding: 11px 22px;
            border: 1px solid #286b52;
        }

        .btn-green:hover {
            background: #1d503d;
            color: white;
        }

        .btn-outline-green {
            color: #286b52;
            border: 1px solid #286b52;
            border-radius: 9px;
            padding: 11px 22px;
        }

        .btn-outline-green:hover {
            background: #286b52;
            color: white;
        }

        .section-title {
            font-weight: 750;
        }

        .section-subtitle {
            color: #888;
        }

        .category-card {
            background: white;
            border: 0;
            border-radius: 15px;
            padding: 25px 15px;
            height: 100%;
            text-align: center;
            transition: .2s;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }

        .category-icon {
            width: 65px;
            height: 65px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #e5f1e9;
            color: #286b52;
            font-size: 27px;
        }

        .category-card h6 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .category-card p {
            font-size: 12px;
            color: #888;
            margin: 0;
        }

        .feature-card {
            background: white;
            border: 0;
            border-radius: 16px;
            padding: 25px;
            height: 100%;
        }

        .feature-icon {
            color: #286b52;
            font-size: 25px;
            margin-bottom: 15px;
        }

        .cta-section {
            background: #286b52;
            color: white;
            border-radius: 18px;
            padding: 35px;
        }

        .cta-section p {
            color: #e1eee6;
        }

        .section-space {
            margin-top: 55px;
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

        @media (max-width: 767px) {
            .hero {
                padding: 30px 22px;
            }

            .hero-image {
                margin-top: 25px;
                max-height: 250px;
            }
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
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto gap-lg-3">

                <li class="nav-item">
                    <a href="<?= base_url('/') ?>"
                       class="nav-link text-success fw-bold">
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
                       class="nav-link text-dark">
                        Profil
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<div class="container py-5">

    <section class="hero mb-5">

        <div class="row align-items-center g-4">

            <div class="col-lg-7">

                <span class="hero-label">
                    SELAMAT DATANG DI BeepMart
                </span>

                <h1 class="mt-3 mb-3">
                    Temukan Produk Kecantikan Favoritmu
                </h1>

                <p class="mb-4">
                    Jelajahi berbagai produk kecantikan dan temukan
                    pilihan yang sesuai dengan minat serta kebutuhanmu.
                    BeepMart membantu kamu menemukan produk
                    menjadi lebih mudah dan menyenangkan.
                </p>

                <div class="d-flex flex-wrap gap-2">

                    <a href="<?= base_url('products') ?>"
                       class="btn btn-green">
                        Jelajahi Produk
                    </a>

                    <a href="<?= base_url('recommendations') ?>"
                       class="btn btn-outline-green">
                        Lihat Rekomendasi
                    </a>

                </div>

            </div>

            <div class="col-lg-5">

                <img
                    src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=900"
                    class="hero-image"
                    alt="Produk kecantikan"
                    onerror="this.onerror=null;this.src='https://placehold.co/600x400/e6f1e9/286b52?text=Beauty+Products';"
                >

            </div>

        </div>

    </section>

    <section>

        <div class="mb-4">
            <h3 class="section-title">Jelajahi Kategori</h3>
            <p class="section-subtitle">
                Temukan produk berdasarkan kategori yang kamu minati.
            </p>
        </div>

        <div class="row g-3">

            <div class="col-6 col-md-3">
                <a href="<?= base_url('products') ?>"
                   class="text-decoration-none text-dark">

                    <div class="category-card shadow-sm">
                        <div class="category-icon">🧴</div>
                        <h6>Perawatan Kulit</h6>
                        <p>Skincare dan perawatan wajah</p>
                    </div>

                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="<?= base_url('products') ?>"
                   class="text-decoration-none text-dark">

                    <div class="category-card shadow-sm">
                        <div class="category-icon">💄</div>
                        <h6>Riasan</h6>
                        <p>Produk makeup dan kosmetik</p>
                    </div>

                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="<?= base_url('products') ?>"
                   class="text-decoration-none text-dark">

                    <div class="category-card shadow-sm">
                        <div class="category-icon">🧖</div>
                        <h6>Perawatan Rambut</h6>
                        <p>Shampoo dan perawatan rambut</p>
                    </div>

                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="<?= base_url('products') ?>"
                   class="text-decoration-none text-dark">

                    <div class="category-card shadow-sm">
                        <div class="category-icon">🧴</div>
                        <h6>Perawatan Tubuh</h6>
                        <p>Produk perawatan tubuh</p>
                    </div>

                </a>
            </div>

        </div>

    </section>

    <section class="section-space">

        <div class="row g-4 align-items-stretch">

            <div class="col-lg-6">

                <div class="feature-card shadow-sm">

                    <div class="feature-icon">✦</div>

                    <h5 class="fw-bold">
                        Temukan Produk yang Sesuai
                    </h5>

                    <p class="text-secondary mb-0">
                        Jelajahi berbagai produk kecantikan berdasarkan
                        kategori, rating, dan informasi produk untuk
                        membantumu menentukan pilihan.
                    </p>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="feature-card shadow-sm">

                    <div class="feature-icon">♡</div>

                    <h5 class="fw-bold">
                        Rekomendasi Produk
                    </h5>

                    <p class="text-secondary mb-0">
                        Lihat pilihan produk berdasarkan kategori dan
                        preferensi pelanggan melalui halaman rekomendasi
                        BeepMart.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <section class="section-space">

        <div class="cta-section text-center">

            <h3 class="fw-bold">
                Siap Menemukan Produk Favoritmu?
            </h3>

            <p class="mt-2 mb-4">
                Mulai jelajahi berbagai produk kecantikan di BeepMart.
            </p>

            <a href="<?= base_url('products') ?>"
               class="btn btn-light text-success fw-bold px-4">
                Lihat Semua Produk
            </a>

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
