
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f8f8f4;
            font-family: Arial, sans-serif;
            color: #252c28;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 950px;
            min-height: 560px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,.07);
        }

        .auth-info {
            background: #e6f1e9;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            color: #286b52;
            font-size: 27px;
            font-weight: 700;
            text-decoration: none;
        }

        .auth-info h1 {
            font-size: 35px;
            font-weight: 750;
            margin-top: 55px;
            line-height: 1.25;
        }

        .auth-info p {
            color: #61746a;
            line-height: 1.7;
        }

        .auth-form {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-form h2 {
            font-weight: 750;
            margin-bottom: 8px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            min-height: 48px;
            border-radius: 9px;
            border-color: #e0e5e0;
        }

        .form-control:focus {
            border-color: #398467;
            box-shadow: 0 0 0 .2rem rgba(40,107,82,.12);
        }

        .btn-green {
            min-height: 48px;
            background: #286b52;
            color: white;
            border: 0;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: #1d503d;
            color: white;
        }

        .auth-link {
            color: #286b52;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        @media(max-width: 768px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
                max-width: 470px;
            }

            .auth-info {
                padding: 30px;
            }

            .auth-info h1 {
                font-size: 26px;
                margin-top: 25px;
            }

            .auth-form {
                padding: 35px 30px;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-info">

        <a href="<?= base_url('/') ?>" class="brand">
            BeepMart.
        </a>

        <h1>Temukan Kecantikan Versi Dirimu.</h1>

        <p class="mt-3">
            Dapatkan rekomendasi produk kecantikan yang sesuai
            dengan kebutuhan dan preferensimu.
        </p>

        <p class="small mt-4 mb-0">
            Your beauty, your choice.
        </p>

    </div>

    <div class="auth-form">

        <div class="mb-4">
            <h2>Selamat Datang!</h2>

            <p class="text-secondary">
                Silakan masuk ke akun BeepMart-mu.
            </p>
        </div>

        <form onsubmit="event.preventDefault(); alert('Login belum terhubung ke backend.');">

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input type="email"
                       class="form-control"
                       placeholder="nama@email.com"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input type="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>

            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           id="remember">

                    <label class="form-check-label small"
                           for="remember">
                        Ingat saya
                    </label>
                </div>

                <a href="#" class="auth-link small">
                    Lupa password?
                </a>

            </div>

            <button type="submit" class="btn btn-green w-100">
                Login
            </button>

        </form>

        <div class="text-center mt-4">

            <span class="text-secondary small">
                Belum memiliki akun?
            </span>

            <a href="<?= base_url('register') ?>"
               class="auth-link small">
                Daftar sekarang
            </a>

        </div>

        <div class="text-center mt-4">
            <a href="<?= base_url('/') ?>"
               class="text-secondary small text-decoration-none">
                ← Kembali ke Beranda
            </a>
        </div>

    </div>

</div>

</body>
</html>
