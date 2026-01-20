<?php

use App\Models\User;

// Generate token untuk user pertama
$user = User::first();

if ($user) {
    $token = $user->generateProfileToken();
    echo "Token berhasil di-generate!" . PHP_EOL;
    echo "User: " . $user->name . PHP_EOL;
    echo "Email: " . $user->email . PHP_EOL;
    echo "Token: " . $token . PHP_EOL;
    echo PHP_EOL;
    echo "URL untuk edit profil:" . PHP_EOL;
    echo $user->getProfileEditUrl() . PHP_EOL;
} else {
    echo "Tidak ada user ditemukan di database!" . PHP_EOL;
}
