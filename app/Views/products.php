
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #286b52;
            --green-light: #eaf3ed;
            --page-bg: #f8f8f4;
            --text-main: #252c28;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            color: var(--text-main);
            font-family: Arial, sans-serif;
        }

        /* NAVBAR */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            min-height: 65px;
            background: white;
            z-index: 1030;
        }

        .navbar .container {
            min-height: 65px;
        }

        .navbar-brand {
            color: var(--green) !important;
            font-size: 25px;
            font-weight: 700;
        }

        /* MAIN CONTENT */
        .product-page {
            padding-top: 105px;
            padding-bottom: 40px;
        }

        .page-title {
            font-size: clamp(28px, 3vw, 38px);
            font-weight: 750;
            margin-bottom: 10px;
        }

        .page-intro {
            color: #777;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .category-label {
            color: #398467;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        /* TOOLBAR */
        .product-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .filter-button {
            background: white;
            color: var(--green);
            border: 1px solid #dce7df;
            border-radius: 9px;
            padding: 10px 17px;
            font-weight: 600;
            transition: .2s;
        }

        .filter-button:hover,
        .filter-button[aria-expanded="true"] {
            background: var(--green-light);
            border-color: var(--green);
        }

        .filter-button .arrow {
            display: inline-block;
            margin-left: 8px;
            transition: transform .2s;
        }

        .filter-button[aria-expanded="true"] .arrow {
            transform: rotate(180deg);
        }

        .sort-select {
            width: 210px;
            min-height: 42px;
            border-radius: 9px;
        }

        /* FILTER PANEL */
        .filter-panel {
            background: white;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 24px;
            border: 1px solid #edf0ed;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .filter-panel .form-control,
        .filter-panel .form-select {
            min-height: 42px;
            border-radius: 9px;
        }

        .filter-panel label {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .filter-panel .form-control:focus,
        .filter-panel .form-select:focus {
            border-color: #78a891;
            box-shadow: 0 0 0 .2rem rgba(40,107,82,.12);
        }

        .btn-reset {
            min-height: 42px;
            border-radius: 9px;
        }

        /* PRODUCT CARD */
        .product-card {
            height: 100%;
            overflow: hidden;
            background: white;
            border: 0;
            border-radius: 15px;
            transition: .2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,.08) !important;
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #eee;
        }

        .product-card .card-body {
            display: flex;
            flex-direction: column;
            padding: 18px;
        }

        .product-card h6 {
            min-height: 40px;
            line-height: 1.4;
        }

        .product-price {
            color: var(--green);
            font-size: 18px;
            font-weight: 750;
            margin-top: auto;
            margin-bottom: 14px;
        }

        .btn-green {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px;
        }

        .btn-green:hover {
            background: #1d503d;
            color: white;
        }

        /* EMPTY MESSAGE */
        #emptyMessage {
            background: white;
            border-radius: 15px;
            padding: 55px 20px;
        }

        footer {
            border-top: 1px solid #edf0ed;
        }

        @media (max-width: 575px) {
            .product-page {
                padding-top: 90px;
            }

            .product-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .toolbar-left {
                justify-content: space-between;
            }

            .sort-select {
                width: 100%;
            }

            .product-image {
                height: 200px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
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
                    <a href="<?= base_url('/') ?>" class="nav-link text-dark">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('products') ?>" class="nav-link text-success fw-bold">
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('recommendations') ?>" class="nav-link text-dark">
                        Rekomendasi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('preferences') ?>" class="nav-link text-dark">
                        Preferensi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('profile') ?>" class="nav-link text-dark">
                        Profil
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- MAIN CONTENT -->
<main class="container product-page">

    <!-- HEADER -->
    <div class="mb-4">

        <p class="category-label mb-2">
            KOLEKSI KECANTIKAN
        </p>

        <h1 class="page-title">
            Temukan Produk Kecantikan
        </h1>

        <p class="page-intro">
            Jelajahi berbagai produk kecantikan berdasarkan kategori,
            fitur, dan penilaian pelanggan.
        </p>

    </div>


    <!-- TOOLBAR -->
    <div class="product-toolbar">

        <div class="toolbar-left">

            <button class="filter-button"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#filterPanel"
                    aria-expanded="false"
                    aria-controls="filterPanel">

                <span>☷</span>
                Filter Produk
                <span class="arrow">⌄</span>

            </button>

            <span id="resultCount" class="text-secondary small">
                <?= count($products) ?> produk ditemukan
            </span>

        </div>

        <select id="sortFilter"
                class="form-select sort-select">

            <option value="default">Pilihan Unggulan</option>
            <option value="low">Harga Terendah</option>
            <option value="high">Harga Tertinggi</option>
            <option value="rating">Rating Tertinggi</option>
            <option value="name">Nama A-Z</option>

        </select>

    </div>


    <!-- FILTER PANEL: MUNCUL SAAT BUTTON DIKLIK -->
    <div class="collapse" id="filterPanel">

        <div class="filter-panel">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h5 class="fw-bold mb-0">
                    Filter Produk
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-toggle="collapse"
                        data-bs-target="#filterPanel"
                        aria-label="Tutup filter">
                </button>

            </div>

            <div class="row g-3">

                <!-- SEARCH -->
                <div class="col-md-4">

                    <label for="searchInput" class="form-label">
                        Cari Produk
                    </label>

                    <input type="text"
                           id="searchInput"
                           class="form-control"
                           placeholder="Masukkan nama produk...">

                </div>


                <!-- CATEGORY -->
                <div class="col-md-4">

                    <label for="categoryFilter" class="form-label">
                        Kategori
                    </label>

                    <select id="categoryFilter" class="form-select">

                        <option value="">Semua Kategori</option>
                        <option value="Skin Care">Perawatan Kulit</option>
                        <option value="Makeup">Riasan</option>
                        <option value="Hair Care">Perawatan Rambut</option>
                        <option value="Body Care">Perawatan Tubuh</option>

                    </select>

                </div>


                <!-- RATING -->
                <div class="col-md-4">

                    <label for="ratingFilter" class="form-label">
                        Rating Minimum
                    </label>

                    <select id="ratingFilter" class="form-select">

                        <option value="0">Semua Rating</option>
                        <option value="4">4 bintang ke atas</option>
                        <option value="4.5">4,5 bintang ke atas</option>

                    </select>

                </div>

            </div>


            <div class="d-flex justify-content-end mt-4">

                <button type="button"
                        class="btn btn-outline-secondary btn-reset"
                        onclick="resetFilters()">

                    Atur Ulang Filter

                </button>

            </div>

        </div>
    </div>


    <!-- PRODUCT LIST -->
    <div class="row g-4" id="productList">

        <?php foreach ($products as $product): ?>

            <?php
                $categoryText = implode(' ', $product['categories']);
                $image = $product['images'][0] ?? '';
            ?>

            <div class="col-md-6 col-lg-4 product-item"
                 data-name="<?= esc(strtolower($product['title'])) ?>"
                 data-category="<?= esc($categoryText) ?>"
                 data-price="<?= esc($product['price']) ?>"
                 data-rating="<?= esc($product['average_rating']) ?>">

                <div class="card product-card shadow-sm">

                    <img src="<?= esc($image) ?>"
                         class="product-image"
                         alt="<?= esc($product['title']) ?>">

                    <div class="card-body">

                        <span class="category-label">
                            <?= esc($product['categories'][1] ?? 'Kecantikan') ?>
                        </span>

                        <h6 class="fw-bold mt-2 mb-1">
                            <?= esc($product['title']) ?>
                        </h6>

                        <p class="text-secondary small mb-2">
                            <?= esc($product['store']) ?>
                        </p>

                        <div class="mb-3">

                            <span class="text-warning">★</span>

                            <strong>
                                <?= esc($product['average_rating']) ?>
                            </strong>

                            <small class="text-secondary">
                                (<?= number_format($product['rating_number']) ?> penilaian)
                            </small>

                        </div>

                        <div class="product-price">
                            $<?= number_format($product['price'], 2) ?>
                        </div>

                        <a href="<?= base_url('products/detail/' . $product['parent_asin']) ?>"
                           class="btn btn-green w-100">

                            Lihat Detail

                        </a>

                    </div>
                </div>

            </div>

        <?php endforeach; ?>

    </div>


    <!-- EMPTY MESSAGE -->
    <div id="emptyMessage" class="text-center mt-4 d-none">

        <h5>Produk Tidak Ditemukan</h5>

        <p class="text-secondary">
            Coba ubah kata pencarian atau filter yang digunakan.
        </p>

    </div>

</main>


<!-- FOOTER -->
<footer class="text-center py-4 mt-4 bg-white">

    <p class="text-secondary small mb-0">
        © 2026 BeepMart. Platform Penemuan Produk Kecantikan.
    </p>

</footer>


<!-- JAVASCRIPT -->
<script>

    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const ratingFilter = document.getElementById('ratingFilter');
    const sortFilter = document.getElementById('sortFilter');


    // FILTER PRODUK
    function filterProducts() {

        const search = searchInput.value.toLowerCase();
        const category = categoryFilter.value.toLowerCase();
        const minRating = parseFloat(ratingFilter.value);

        const items = Array.from(
            document.querySelectorAll('.product-item')
        );

        let visibleCount = 0;

        items.forEach(item => {

            const name = item.dataset.name;
            const categories = item.dataset.category.toLowerCase();
            const rating = parseFloat(item.dataset.rating);

            const matchSearch = name.includes(search);

            const matchCategory = !category ||
                categories.includes(category);

            const matchRating = rating >= minRating;

            const visible =
                matchSearch && matchCategory && matchRating;

            item.classList.toggle('d-none', !visible);

            if (visible) {
                visibleCount++;
            }

        });

        document.getElementById('resultCount').textContent =
            visibleCount + ' produk ditemukan';

        document.getElementById('emptyMessage')
            .classList.toggle('d-none', visibleCount !== 0);

    }


    // SORT PRODUK
    function sortProducts() {

        const container = document.getElementById('productList');

        const items = Array.from(
            container.querySelectorAll('.product-item')
        );

        const sort = sortFilter.value;

        items.sort((a, b) => {

            if (sort === 'low') {
                return parseFloat(a.dataset.price) -
                       parseFloat(b.dataset.price);
            }

            if (sort === 'high') {
                return parseFloat(b.dataset.price) -
                       parseFloat(a.dataset.price);
            }

            if (sort === 'rating') {
                return parseFloat(b.dataset.rating) -
                       parseFloat(a.dataset.rating);
            }

            if (sort === 'name') {
                return a.dataset.name.localeCompare(b.dataset.name);
            }

            return 0;

        });

        items.forEach(item => container.appendChild(item));

        filterProducts();

    }


    // RESET FILTER
    function resetFilters() {

        searchInput.value = '';
        categoryFilter.value = '';
        ratingFilter.value = '0';
        sortFilter.value = 'default';

        sortProducts();

    }


    // EVENT LISTENERS
    searchInput.addEventListener('input', filterProducts);

    categoryFilter.addEventListener('change', filterProducts);

    ratingFilter.addEventListener('change', filterProducts);

    sortFilter.addEventListener('change', sortProducts);

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
