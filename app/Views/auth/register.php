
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

        .register-card {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 42px;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(0,0,0,.07);
        }

        .brand {
            color: #286b52;
            font-size: 27px;
            font-weight: 700;
            text-decoration: none;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            min-height: 47px;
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

        @media(max-width: 500px) {
            .register-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<div class="register-card">

    <div class="text-center mb-4">

        <a href="<?= base_url('/') ?>" class="brand">
            BeepMart.
        </a>

        <h2 class="fw-bold mt-4">
            Buat Akun Baru
        </h2>

        <p class="text-secondary">
            Bergabunglah dan temukan produk kecantikan favoritmu.
        </p>

    </div>


    <form onsubmit="event.preventDefault(); alert('Registrasi belum terhubung ke backend.');">

        <div class="mb-3">

            <label class="form-label">
                Nama Lengkap
            </label>

            <input type="text"
                   class="form-control"
                   placeholder="Masukkan nama lengkap"
                   required>

        </div>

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
                   id="password"
                   class="form-control"
                   placeholder="Minimal 8 karakter"
                   minlength="8"
                   required>

        </div>

        <div class="mb-4">

            <label class="form-label">
                Konfirmasi Password
            </label>

            <input type="password"
                   id="confirmPassword"
                   class="form-control"
                   placeholder="Masukkan ulang password"
                   minlength="8"
                   required>

        </div>

        <button type="submit" class="btn btn-green w-100">
            Buat Akun
        </button>

    </form>


    <div class="text-center mt-4">

        <span class="text-secondary small">
            Sudah memiliki akun?
        </span>

        <a href="<?= base_url('login') ?>"
           class="auth-link small">
            Login
        </a>

    </div>

    <div class="text-center mt-3">

        <a href="<?= base_url('/') ?>"
           class="text-secondary small text-decoration-none">
            ← Kembali ke Beranda
        </a>

    </div>

</div>

<script>
    document.querySelector('form').addEventListener('submit', function(event) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (password !== confirmPassword) {
            event.preventDefault();
            alert('Konfirmasi password tidak sama!');
        }
    });
</script>

</body>
</html>
