<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use FlipPlay\Library;
use FlipPlay\User;
use FlipPlay\Media\Anime;

$library = new Library();
$user = new User('Farah', 'USR001');
$sampleAnime = require __DIR__ . '/data/anime.php';

foreach ($sampleAnime as $item) {
    $library->addMedia(new Anime(
        $item['id'], $item['title'], $item['creator'],
        $item['episodes'], $item['genre'], $item['score']
    ));
}

$line = str_repeat('=', 76);
echo $line . "\n                 FLIPPLAY — BACKEND ENGINE DEMO (MODUL 3)\n" . $line . "\n\n";

echo "[1] MENAMBAHKAN ANIME KE LIBRARY\n";
echo "Total anime berhasil dimuat: " . $library->getTotalMedia() . "\n\n";

echo "[2] DAFTAR MEDIA DI THE VIBE GRID\n";
$library->showAllMedia();

echo "\n[3] MENCARI ANIME BERDASARKAN JUDUL: 'Violet'\n";
$found = $library->findMediaByTitle('Violet');
echo $found?->getDetail() ?? "Anime tidak ditemukan.\n";

echo "\n[4] MENAMBAHKAN ANIME KE KOLEKSI PENGGUNA\n";
foreach (['AN001', 'AN003', 'AN003', 'AN999'] as $id) {
    $media = $library->findMediaById($id);
    $success = $user->addToCollection($media);
    $label = $media?->getTitle() ?? "ID {$id} (tidak ditemukan)";
    echo ($success ? '[BERHASIL] ' : '[DITOLAK]  ') . $label . "\n";
}

echo "\n[5] KOLEKSI MILIK " . strtoupper($user->getName()) . " ({$user->getUserId()})\n";
$user->showCollection();

echo "\n[6] RINGKASAN ENGINE\n";
echo "Total media di library : " . $library->getTotalMedia() . "\n";
echo "Total koleksi pengguna : " . $user->getCollectionCount() . "\n";
echo "\n" . $line . "\n                       SIMULASI SELESAI\n" . $line . "\n";
