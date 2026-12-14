
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kenali Preferensimu - BeepMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f7f6ef;
            color: #34483b;
        }

        .navbar {
            background: #fff;
            padding: 17px 7%;
            border-bottom: 1px solid #e9eadf;
        }

        .brand {
            font-size: 25px;
            font-weight: 700;
            color: #486b50;
            text-decoration: none;
        }

        .page-container {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .intro {
            text-align: center;
            margin-bottom: 35px;
        }

        .intro h1 {
            font-size: 29px;
            font-weight: 700;
            color: #355b40;
            margin-bottom: 12px;
        }

        .intro p {
            color: #7b877d;
            font-size: 14px;
        }

        .form-card {
            background: #fff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(50, 70, 50, 0.06);
            margin-bottom: 25px;
        }

        .question {
            margin-bottom: 30px;
        }

        .question h3 {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #355b40;
        }

        .question small {
            display: block;
            color: #929b91;
            font-size: 12px;
            margin-bottom: 16px;
        }

        .options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            border: 1px solid #e5e9df;
            border-radius: 10px;
            cursor: pointer;
            transition: .2s;
            font-size: 13px;
            color: #526356;
        }

        .option:hover {
            border-color: #75977b;
            background: #f7faf5;
        }

        .option:has(input:checked) {
            background: #edf4eb;
            border-color: #63876a;
            color: #355b40;
            font-weight: 600;
        }

        .option input {
            accent-color: #63876a;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .rating-select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e6dc;
            border-radius: 9px;
            color: #526356;
            outline: none;
            background: #fff;
            font-family: inherit;
            font-size: 13px;
        }

        .btn-save {
            width: 100%;
            padding: 14px;
            background: #557b5d;
            border: none;
            border-radius: 10px;
            color: white;
            font-family: inherit;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: .2s;
        }

        .btn-save:hover {
            background: #3f6548;
        }

        .footer-note {
            text-align: center;
            color: #9aa397;
            font-size: 11px;
            margin-top: 18px;
        }

        @media (max-width: 600px) {
            .form-card {
                padding: 22px 18px;
            }

            .options {
                grid-template-columns: 1fr;
            }

            .intro h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="<?= base_url('/') ?>" class="brand">BeepMart.</a>
</nav>

<div class="page-container">

    <div class="intro">
        <h1>Kenali Preferensi Kecantikanmu</h1>
        <p>
            Ceritakan produk dan kebutuhan kecantikanmu agar kami
            dapat memberikan rekomendasi yang lebih sesuai.
        </p>
    </div>

    <form action="<?= base_url('onboarding/save') ?>" method="post">
        <?= csrf_field() ?>

        <div class="form-card">

            <div class="question">
                <h3>01. Kategori produk apa yang kamu minati?</h3>
                <small>Pilih semua kategori yang menarik bagimu.</small>

                <div class="options">
                    <?php foreach ([
                        'Skin Care',
                        'Hair Care',
                        'Makeup',
                        'Beauty Tools',
                        'Body Care',
                        'Nail Care'
                    ] as $category): ?>
                        <label class="option">
                            <input type="checkbox"
                                   name="categories[]"
                                   value="<?= esc($category) ?>">
                            <?= esc($category) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <hr>

            <div class="question mt-4">
                <h3>02. Apa kebutuhan kecantikan utamamu?</h3>
                <small>Pilih kebutuhan yang ingin kamu penuhi.</small>

                <div class="options">
                    <?php foreach ([
                        'Perawatan wajah',
                        'Perawatan rambut',
                        'Makeup sehari-hari',
                        'Perawatan tubuh',
                        'Perawatan kuku'
                    ] as $need): ?>
                        <label class="option">
                            <input type="checkbox"
                                   name="needs[]"
                                   value="<?= esc($need) ?>">
                            <?= esc($need) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <hr>

            <div class="question mt-4">
                <h3>03. Faktor apa yang kamu pertimbangkan saat memilih produk?</h3>
                <small>Pilih faktor yang paling penting bagimu.</small>

                <div class="options">
                    <?php foreach ([
                        'Rating dan ulasan pelanggan',
                        'Popularitas produk',
                        'Merek produk',
                        'Harga produk',
                        'Kesesuaian dengan kebutuhan'
                    ] as $priority): ?>
                        <label class="option">
                            <input type="checkbox"
                                   name="priorities[]"
                                   value="<?= esc($priority) ?>">
                            <?= esc($priority) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <hr>

            <div class="question mt-4 mb-0">
                <h3>04. Berapa rating minimum produk yang kamu inginkan?</h3>
                <small>Tentukan standar rating produk yang ingin direkomendasikan.</small>

                <select name="minimum_rating" class="rating-select">
                    <option value="any">Tidak ada batasan</option>
                    <option value="3">3 bintang ke atas</option>
                    <option value="4">4 bintang ke atas</option>
                    <option value="4.5">4,5 bintang ke atas</option>
                </select>
            </div>

        </div>

        <button type="submit" class="btn-save">
            Simpan Preferensi →
        </button>

        <div class="footer-note">
            Preferensimu akan membantu BeepMart memberikan rekomendasi produk.
        </div>

    </form>
</div>

</body>
</html>
