# BeepMart

### 1. Persyaratan

Pastikan perangkat sudah memiliki:
- PHP
- Composer
- MySQL (XAMPP atau Laragon)
- Git

### 2. Clone Repository

```bash
git clone https://github.com/hannnz-02/BeepMart
cd beepmart
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Buat Database Lokal

1. Jalankan MySQL melalui XAMPP atau Laragon.
2. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
3. Buat database baru, misalnya dengan nama `beepmart`.

Atau jalankan perintah SQL berikut:

```sql
CREATE DATABASE beepmart;
```

### 5. Konfigurasi Database

Buka file:

`app/Config/Database.php`

Sesuaikan konfigurasi `$default` dengan pengaturan MySQL lokal masing-masing:

```php
public array $default = [
    'DSN'      => '',
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'beepmart',
    'DBDriver' => 'MySQLi',
];
```

Keterangan:
- `hostname`: alamat server MySQL.
- `username`: username MySQL.
- `password`: password MySQL.
- `database`: nama database yang sudah dibuat.

Sesuaikan nilai tersebut dengan konfigurasi MySQL pada perangkat masing-masing.

### 6. Jalankan Migration

Untuk membuat tabel database, jalankan:

```bash
php spark migrate
```

### 7. Jalankan Aplikasi

```bash
php spark serve
```

Buka browser dan akses:

`http://localhost:8080`

---

**Catatan:**
- Database dibuat secara lokal oleh masing-masing pengguna.
- Konfigurasi database disesuaikan pada `app/Config/Database.php`.

