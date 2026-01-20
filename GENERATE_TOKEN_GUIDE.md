# Panduan Generate Token untuk Edit Profil

## Cara Generate Token untuk User

Gunakan Laravel Tinker untuk generate token:

```bash
php artisan tinker
```

Kemudian jalankan:

```php
$user = App\Models\User::first(); // atau User::find(ID)
$token = $user->generateProfileToken();
echo "URL Edit Profil: " . $user->getProfileEditUrl();
exit;
```

## Atau menggunakan script:

Buat file `generate_token.php` di root project dengan isi:

```php
<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

// Ganti dengan ID atau email user yang ingin di-generate tokennya
$user = User::where('email', 'admin@example.com')->first();
// atau menggunakan ID: User::find(1);

if ($user) {
    $token = $user->generateProfileToken();
    echo "Token berhasil di-generate!" . PHP_EOL;
    echo "URL: " . $user->getProfileEditUrl() . PHP_EOL;
} else {
    echo "User tidak ditemukan!" . PHP_EOL;
}
```

Jalankan dengan:

```bash
php generate_token.php
```

## Format URL

URL untuk edit profil tanpa login:
```
http://localhost/profile/edit/{TOKEN_DARI_DATABASE}
```

atau jika menggunakan domain lain:
```
http://yourdomain.com/profile/edit/{TOKEN}
```

## Contoh Penggunaan

1. Generate token untuk user tertentu
2. Salin URL yang muncul
3. Akses URL tersebut di browser tanpa login
4. Edit profil dan simpan perubahan
5. Link akan tetap aktif sampai token di-generate ulang
